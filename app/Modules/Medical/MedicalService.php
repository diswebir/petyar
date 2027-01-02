<?php
declare(strict_types=1);

namespace App\Modules\Medical;

use App\Core\Auth;
use App\Core\Database;
use App\Modules\Booking\BookingService;
use App\Modules\Core\AccessPolicy;
use App\Modules\Core\NotificationService;
use PDO;
use RuntimeException;

/** Medical visits (append-only), diseases, allergies, vaccinations. */
final class MedicalService
{
    public function __construct(
        private PDO $pdo,
        private AccessPolicy $policy,
        private ?\App\Core\ActivityLogger $logger = null,
    ) {}

    /**
     * Complete an appointment with a visit record (single transaction).
     * $data: chief_complaint, examination_summary?, actions_taken, recommendations?, internal_doctor_note?,
     *        weight_kg?, temperature_c?, next_visit_date? (Y-m-d)
     * $diagnoses: list of {disease_name, severity?, notes?, is_visible_to_customer?}
     * $vaccinations: list of {vaccine_name, batch_number?, manufacturer?, administered_date, next_due_date?, notes?}
     * $allergies: list of {allergen, allergy_type?, severity?, reaction?}
     */
    public function completeAppointment(int $appointmentId, array $data, array $diagnoses, array $vaccinations, array $allergies, int $actorUserId, int $doctorId): array
    {
        $booking = new BookingService($this->pdo, new \App\Core\SettingsService($this->pdo), $this->policy, $this->logger);
        $appointment = $booking->getAppointment($appointmentId);
        if ($appointment === null) {
            throw new RuntimeException('نوبت یافت نشد.');
        }
        if (!in_array($appointment['status'], ['confirmed', 'in_progress'], true)) {
            throw new RuntimeException('فقط نوبت‌های تأییدشده یا در حال انجام قابل تکمیل هستند.');
        }
        if ((int)$appointment['doctor_id'] !== $doctorId) {
            throw new RuntimeException('این نوبت متعلق به شما نیست.');
        }
        Database::beginImmediate($this->pdo);
        try {
            $now = date('Y-m-d H:i:s');
            $stmt = $this->pdo->prepare(
                'INSERT INTO visits (appointment_id, pet_id, customer_id, doctor_id, visited_at, weight_kg, temperature_c,
                   chief_complaint, examination_summary, actions_taken, recommendations, internal_doctor_note, next_visit_date, recorded_by, created_at, updated_at)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $appointmentId, (int)$appointment['pet_id'], (int)$appointment['customer_id'], $doctorId, $now,
                isset($data['weight_kg']) && $data['weight_kg'] !== '' ? (float)$data['weight_kg'] : null,
                isset($data['temperature_c']) && $data['temperature_c'] !== '' ? (float)$data['temperature_c'] : null,
                trim((string)$data['chief_complaint']), $this->nullIfEmpty($data['examination_summary'] ?? null),
                trim((string)$data['actions_taken']), $this->nullIfEmpty($data['recommendations'] ?? null),
                $this->nullIfEmpty($data['internal_doctor_note'] ?? null),
                $this->nullIfEmpty($data['next_visit_date'] ?? null), $actorUserId, $now, $now,
            ]);
            $visitId = (int)$this->pdo->lastInsertId();

            // Flip pet to visited (first visit stamps first_visited_at).
            $hasWeight = isset($data['weight_kg']) && $data['weight_kg'] !== '';
            $weightSql = $hasWeight ? ', weight_kg = ?' : '';
            // Placeholder order: first_visited_at, [weight], updated_at, id
            $params = [$now];
            if ($hasWeight) {
                $params[] = (float)$data['weight_kg'];
            }
            $params[] = $now;
            $params[] = (int)$appointment['pet_id'];
            $this->pdo->prepare(
                "UPDATE pets SET visit_status = 'visited', first_visited_at = COALESCE(first_visited_at, ?){$weightSql}, updated_at = ? WHERE id = ? AND deleted_at IS NULL"
            )->execute($params);

            // Medical record entries (public summary + internal note)
            $recordId = $this->medicalRecordId((int)$appointment['pet_id']);
            $this->addEntry($recordId, $visitId, $doctorId, 'clinical_note', 'خلاصه ویزیت', trim((string)($data['examination_summary'] ?? '')) ?: '—', false, $actorUserId);
            if (!empty($data['internal_doctor_note'])) {
                $this->addEntry($recordId, $visitId, $doctorId, 'clinical_note', 'یادداشت داخلی پزشک', (string)$data['internal_doctor_note'], true, $actorUserId);
            }
            $visitedDate = date('Y-m-d');
            foreach ($diagnoses as $d) {
                if (trim((string)($d['disease_name'] ?? '')) === '') {
                    continue;
                }
                $this->pdo->prepare(
                    'INSERT INTO pet_diseases (pet_id, visit_id, doctor_id, disease_name, severity, status, diagnosed_date, notes, is_visible_to_customer, recorded_by, created_at)
                     VALUES (?, ?, ?, ?, ?, \'active\', ?, ?, ?, ?, ?)'
                )->execute([
                    (int)$appointment['pet_id'], $visitId, $doctorId, trim((string)$d['disease_name']),
                    in_array($d['severity'] ?? 'moderate', ['mild', 'moderate', 'severe'], true) ? $d['severity'] : 'moderate',
                    $visitedDate, $this->nullIfEmpty($d['notes'] ?? null),
                    isset($d['is_visible_to_customer']) ? (int)(bool)$d['is_visible_to_customer'] : 1,
                    $actorUserId, $now,
                ]);
            }
            foreach ($vaccinations as $vac) {
                if (trim((string)($vac['vaccine_name'] ?? '')) === '') {
                    continue;
                }
                $this->addVaccinationRow((int)$appointment['pet_id'], $visitId, $doctorId, $vac, $actorUserId, $now);
            }
            foreach ($allergies as $alg) {
                if (trim((string)($alg['allergen'] ?? '')) === '') {
                    continue;
                }
                $this->addAllergyRow((int)$appointment['pet_id'], $visitId, $doctorId, $alg, $actorUserId);
            }
            // Appointment → completed
            $upd = $this->pdo->prepare("UPDATE appointments SET status = 'completed', updated_at = ? WHERE id = ? AND status IN ('confirmed','in_progress')");
            $upd->execute([$now, $appointmentId]);
            if ($upd->rowCount() === 0) {
                throw new RuntimeException('وضعیت نوبت قبلاً تغییر کرده است.');
            }
            $booking->insertHistory($appointmentId, (string)$appointment['status'], 'completed', $actorUserId, 'doctor', 'تکمیل ویزیت');
            Database::commit($this->pdo);
        } catch (\Throwable $e) {
            Database::rollBack($this->pdo);
            throw $e;
        }
        $visitStmt = $this->pdo->prepare('SELECT * FROM visits WHERE id = ?');
        $visitStmt->execute([$visitId]);
        $visit = $visitStmt->fetch();
        $notifier = new NotificationService($this->pdo);
        $notifier->notifyCustomer((int)$appointment['customer_id'], 'medical.visit_completed', 'ویزیت تکمیل شد', 'پرونده پزشکی حیوان شما به‌روز شد.', '/customer/pets/' . (int)$appointment['pet_id'], 'success');
        $this->logger?->log('activity', 'medical', 'visit.completed', 'تکمیل ویزیت حیوان', 'success', 'info', [], 'visit', $visitId);
        $this->logger?->audit('created', 'visit', $visitId, [], ['appointment_id' => $appointmentId]);
        return $visit === false ? [] : $visit;
    }

    /** Amend a visit (allowed fields only) with reason; writes amendment entry + audit. */
    public function amendVisit(int $visitId, array $data, string $reason, int $actorUserId, bool $isAdmin): void
    {
        $stmt = $this->pdo->prepare('SELECT * FROM visits WHERE id = ?');
        $stmt->execute([$visitId]);
        $visit = $stmt->fetch();
        if ($visit === false) {
            throw new RuntimeException('ویزیت یافت نشد.');
        }
        if (!$isAdmin && (int)$visit['recorded_by'] !== $actorUserId) {
            throw new RuntimeException('فقط ثبت‌کننده ویزیت یا مدیر می‌تواند اصلاحیه ثبت کند.');
        }
        if (trim($reason) === '') {
            throw new RuntimeException('دلیل اصلاحیه الزامی است.');
        }
        Database::beginImmediate($this->pdo);
        try {
            $now = date('Y-m-d H:i:s');
            $this->pdo->prepare(
                'UPDATE visits SET examination_summary = ?, actions_taken = ?, recommendations = ?, amended_at = ?, amendment_reason = ?, updated_at = ? WHERE id = ?'
            )->execute([
                $this->nullIfEmpty($data['examination_summary'] ?? $visit['examination_summary']),
                trim((string)($data['actions_taken'] ?? $visit['actions_taken'])),
                $this->nullIfEmpty($data['recommendations'] ?? $visit['recommendations']),
                $now, $reason, $now, $visitId,
            ]);
            $recordId = $this->medicalRecordId((int)$visit['pet_id']);
            $this->addEntry($recordId, $visitId, (int)$visit['doctor_id'], 'amendment', 'اصلاحیه ویزیت', $reason, false, $actorUserId);
            Database::commit($this->pdo);
        } catch (\Throwable $e) {
            Database::rollBack($this->pdo);
            throw $e;
        }
        $this->logger?->audit('amended', 'visit', $visitId, [], ['reason' => $reason], $reason);
    }

    public function addVaccination(int $petId, array $data, int $doctorId, int $actorUserId): int
    {
        return $this->addVaccinationRow($petId, null, $doctorId, $data, $actorUserId, date('Y-m-d H:i:s'));
    }

    public function addAllergy(int $petId, array $data, ?int $doctorId, int $actorUserId): int
    {
        return $this->addAllergyRow($petId, null, $doctorId, $data, $actorUserId);
    }

    public function setAllergyActive(int $allergyId, bool $active, int $actorUserId, bool $isAdmin, Auth $auth, int $petId): void
    {
        $stmt = $this->pdo->prepare('SELECT recorded_by FROM pet_allergies WHERE id = ? AND pet_id = ?');
        $stmt->execute([$allergyId, $petId]);
        $recorder = $stmt->fetchColumn();
        if ($recorder === false) {
            throw new RuntimeException('حساسیت یافت نشد.');
        }
        if (!$isAdmin && (int)$recorder !== $actorUserId && !$auth->hasRole('doctor')) {
            throw new RuntimeException('مجوز کافی ندارید.');
        }
        $this->pdo->prepare('UPDATE pet_allergies SET is_active = ? WHERE id = ?')
            ->execute([$active ? 1 : 0, $allergyId]);
    }

    public function updateDiseaseStatus(int $diseaseId, string $status, ?string $resolvedDate): void
    {
        if (!in_array($status, ['active', 'chronic', 'resolved'], true)) {
            throw new RuntimeException('وضعیت بیماری معتبر نیست.');
        }
        $this->pdo->prepare('UPDATE pet_diseases SET status = ?, resolved_date = ? WHERE id = ?')
            ->execute([$status, $status === 'resolved' ? ($resolvedDate ?: date('Y-m-d')) : null, $diseaseId]);
    }

    private function addVaccinationRow(int $petId, ?int $visitId, int $doctorId, array $vac, int $actorUserId, string $now): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO vaccination_records (pet_id, visit_id, doctor_id, vaccine_name, batch_number, manufacturer, administered_date, next_due_date, notes, recorded_by, created_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $petId, $visitId, $doctorId, trim((string)$vac['vaccine_name']),
            $this->nullIfEmpty($vac['batch_number'] ?? null), $this->nullIfEmpty($vac['manufacturer'] ?? null),
            $vac['administered_date'] ?? date('Y-m-d'), $this->nullIfEmpty($vac['next_due_date'] ?? null),
            $this->nullIfEmpty($vac['notes'] ?? null), $actorUserId, $now,
        ]);
        return (int)$this->pdo->lastInsertId();
    }

    private function addAllergyRow(int $petId, ?int $visitId, ?int $doctorId, array $alg, int $actorUserId): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO pet_allergies (pet_id, visit_id, doctor_id, allergen, allergy_type, severity, reaction, is_active, recorded_by, created_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, 1, ?, ?)'
        );
        $stmt->execute([
            $petId, $visitId, $doctorId, trim((string)$alg['allergen']),
            in_array($alg['allergy_type'] ?? 'other', ['drug', 'food', 'environmental', 'other'], true) ? $alg['allergy_type'] : 'other',
            in_array($alg['severity'] ?? 'moderate', ['mild', 'moderate', 'severe', 'life_threatening'], true) ? $alg['severity'] : 'moderate',
            $this->nullIfEmpty($alg['reaction'] ?? null), $actorUserId, date('Y-m-d H:i:s'),
        ]);
        return (int)$this->pdo->lastInsertId();
    }

    private function addEntry(int $recordId, ?int $visitId, int $doctorId, string $type, string $title, string $content, bool $internal, int $actorUserId): void
    {
        $now = date('Y-m-d H:i:s');
        $this->pdo->prepare(
            'INSERT INTO medical_record_entries (medical_record_id, visit_id, doctor_id, entry_type, title, content, is_internal_note, recorded_by, created_at, updated_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        )->execute([$recordId, $visitId, $doctorId, $type, $title, $content, $internal ? 1 : 0, $actorUserId, $now, $now]);
    }

    public function medicalRecordId(int $petId): int
    {
        $stmt = $this->pdo->prepare('SELECT id FROM medical_records WHERE pet_id = ?');
        $stmt->execute([$petId]);
        $id = $stmt->fetchColumn();
        if ($id !== false) {
            return (int)$id;
        }
        $now = date('Y-m-d H:i:s');
        $this->pdo->prepare('INSERT INTO medical_records (pet_id, created_at, updated_at) VALUES (?, ?, ?)')->execute([$petId, $now, $now]);
        return (int)$this->pdo->lastInsertId();
    }

    /**
     * Medical bundle for a pet, scoped by auth:
     * - customer: public visit fields only, visible diseases, active allergies, vaccinations (no internal notes, no internal_doctor_note)
     * - doctor all: everything; doctor own_visits: only own visits (with internals of own visits)
     * @return array<string,mixed>
     */
    public function petMedical(Auth $auth, int $petId): array
    {
        $isCustomer = $auth->hasRole('customer');
        $scope = $this->policy->doctorMedicalScope($auth, $petId);
        $stmt = $this->pdo->prepare('SELECT * FROM medical_records WHERE pet_id = ?');
        $stmt->execute([$petId]);
        $record = $stmt->fetch() ?: null;

        $visitSql = 'SELECT * FROM visits WHERE pet_id = ?';
        $visitParams = [$petId];
        if ($isCustomer) {
            $visitSql .= "";
        } elseif ($auth->hasRole('doctor') && $scope === 'own_visits') {
            $visitSql .= ' AND doctor_id = ?';
            $visitParams[] = $auth->doctorId();
        }
        $visitSql .= ' ORDER BY visited_at DESC, id DESC';
        $stmt = $this->pdo->prepare($visitSql);
        $stmt->execute($visitParams);
        $visits = $stmt->fetchAll();
        if ($isCustomer) {
            foreach ($visits as &$v) {
                $v['internal_doctor_note'] = null;
            }
            unset($v);
        }
        $visitIds = array_map(static fn($v) => (int)$v['id'], $visits);

        $entries = [];
        if ($record !== null) {
            $stmt = $this->pdo->prepare('SELECT * FROM medical_record_entries WHERE medical_record_id = ? ORDER BY created_at DESC, id DESC');
            $stmt->execute([(int)$record['id']]);
            $entries = $stmt->fetchAll();
            $entries = array_values(array_filter($entries, static function ($en) use ($isCustomer, $auth, $scope, $visitIds): bool {
                if ($isCustomer) {
                    return (int)$en['is_internal_note'] !== 1;
                }
                if ($auth->hasRole('doctor') && $scope === 'own_visits') {
                    return $en['visit_id'] === null || in_array((int)$en['visit_id'], $visitIds, true);
                }
                return true;
            }));
        }

        $dSql = 'SELECT * FROM pet_diseases WHERE pet_id = ?';
        $dParams = [$petId];
        if ($isCustomer) {
            $dSql .= ' AND is_visible_to_customer = 1';
        } elseif ($auth->hasRole('doctor') && $scope === 'own_visits') {
            $dSql .= ' AND (doctor_id = ? OR visit_id IN (SELECT id FROM visits WHERE pet_id = ? AND doctor_id = ?))';
            array_push($dParams, $auth->doctorId(), $petId, $auth->doctorId());
        }
        $dSql .= ' ORDER BY diagnosed_date DESC, id DESC';
        $stmt = $this->pdo->prepare($dSql);
        $stmt->execute($dParams);
        $diseases = $stmt->fetchAll();

        $stmt = $this->pdo->prepare('SELECT * FROM pet_allergies WHERE pet_id = ? ORDER BY is_active DESC, id DESC');
        $stmt->execute([$petId]);
        $allergies = $stmt->fetchAll();

        $stmt = $this->pdo->prepare('SELECT * FROM vaccination_records WHERE pet_id = ? ORDER BY administered_date DESC, id DESC');
        $stmt->execute([$petId]);
        $vaccinations = $stmt->fetchAll();

        return [
            'record' => $record,
            'visits' => $visits,
            'entries' => $entries,
            'diseases' => $diseases,
            'allergies' => $allergies,
            'vaccinations' => $vaccinations,
            'scope' => $isCustomer ? 'customer' : $scope,
        ];
    }

    private function nullIfEmpty(mixed $v): ?string
    {
        $s = trim((string)($v ?? ''));
        return $s === '' ? null : $s;
    }
}
