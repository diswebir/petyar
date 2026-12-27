<?php
declare(strict_types=1);

namespace App\Modules\Pets;

use App\Core\Auth;
use App\Core\Database;
use App\Core\SettingsService;
use App\Modules\Core\AccessPolicy;
use App\Modules\Core\CodeGenerator;
use PDO;
use RuntimeException;

/** Pets, taxonomy, passport/insurance/documents domain logic. */
final class PetService
{
    public function __construct(
        private PDO $pdo,
        private AccessPolicy $policy,
        private SettingsService $settings,
    ) {}

    // ---------- Pets ----------

    /** @param array<string,mixed> $data @param array{allow_override:bool} $opts */
    public function create(int $customerId, array $data, int $actorId, array $opts = []): array
    {
        Database::beginImmediate($this->pdo);
        try {
            if (empty($opts['allow_override'])) {
                $max = $this->settings->int('pet.max_unvisited_per_customer', 3);
                $stmt = $this->pdo->prepare(
                    "SELECT COUNT(*) FROM pets WHERE customer_id = ? AND visit_status = 'unvisited' AND deleted_at IS NULL"
                );
                $stmt->execute([$customerId]);
                if ((int)$stmt->fetchColumn() >= $max) {
                    throw new RuntimeException(
                        'سقف مجاز حیوان ویزیت‌نشده برای این مشتری تکمیل شده است (حداکثر ' . $max . ' حیوان). پس از ویزیت بعدی، امکان ثبت حیوان جدید فراهم می‌شود.'
                    );
                }
            }
            $now = date('Y-m-d H:i:s');
            $codes = new CodeGenerator($this->pdo);
            $stmt = $this->pdo->prepare(
                'INSERT INTO pets (customer_id, pet_code, name, pet_type_id, species, pet_breed_id, gender, is_neutered,
                   birth_date, weight_kg, color, microchip_number, initial_allergies_summary, notes, visit_status, created_by, created_at, updated_at)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $customerId, $codes->petCode(), trim((string)$data['name']),
                (int)$data['pet_type_id'], $this->nullIfEmpty($data['species'] ?? null),
                isset($data['pet_breed_id']) && $data['pet_breed_id'] !== '' ? (int)$data['pet_breed_id'] : null,
                in_array($data['gender'] ?? 'unknown', ['male', 'female', 'unknown'], true) ? $data['gender'] : 'unknown',
                isset($data['is_neutered']) && $data['is_neutered'] !== '' ? (int)(bool)$data['is_neutered'] : null,
                $this->nullIfEmpty($data['birth_date'] ?? null),
                isset($data['weight_kg']) && $data['weight_kg'] !== '' ? (float)$data['weight_kg'] : null,
                $this->nullIfEmpty($data['color'] ?? null), $this->nullIfEmpty($data['microchip_number'] ?? null),
                $this->nullIfEmpty($data['initial_allergies_summary'] ?? null), $this->nullIfEmpty($data['notes'] ?? null),
                'unvisited', $actorId, $now, $now,
            ]);
            $petId = (int)$this->pdo->lastInsertId();
            $ins = $this->pdo->prepare('INSERT INTO medical_records (pet_id, created_at, updated_at) VALUES (?, ?, ?)');
            $ins->execute([$petId, $now, $now]);
            Database::commit($this->pdo);
        } catch (\Throwable $e) {
            Database::rollBack($this->pdo);
            throw $e;
        }
        $row = $this->find($petId);
        if ($row === null) {
            throw new RuntimeException('ایجاد حیوان انجام نشد.');
        }
        return $row;
    }

    /** @param array<string,mixed> $data */
    public function update(int $petId, array $data): void
    {
        $pet = $this->find($petId);
        if ($pet === null) {
            throw new RuntimeException('حیوان یافت نشد.');
        }
        // Breed must belong to the pet type.
        $typeId = isset($data['pet_type_id']) && $data['pet_type_id'] !== '' ? (int)$data['pet_type_id'] : (int)$pet['pet_type_id'];
        $breedId = $pet['pet_breed_id'];
        if (array_key_exists('pet_breed_id', $data)) {
            $breedId = $data['pet_breed_id'] === '' || $data['pet_breed_id'] === null ? null : (int)$data['pet_breed_id'];
            if ($breedId !== null) {
                $stmt = $this->pdo->prepare('SELECT pet_type_id FROM pet_breeds WHERE id = ? AND deleted_at IS NULL');
                $stmt->execute([$breedId]);
                $bt = $stmt->fetchColumn();
                if ($bt === false || (int)$bt !== $typeId) {
                    throw new RuntimeException('نژاد انتخاب‌شده متعلق به نوع حیوان نیست.');
                }
            }
        }
        $now = date('Y-m-d H:i:s');
        $stmt = $this->pdo->prepare(
            'UPDATE pets SET name = ?, pet_type_id = ?, species = ?, pet_breed_id = ?, gender = ?, is_neutered = ?,
             birth_date = ?, weight_kg = ?, color = ?, microchip_number = ?, initial_allergies_summary = ?, notes = ?, updated_at = ?
             WHERE id = ?'
        );
        $stmt->execute([
            trim((string)($data['name'] ?? $pet['name'])), $typeId,
            $this->nullIfEmpty($data['species'] ?? $pet['species']), $breedId,
            in_array($data['gender'] ?? $pet['gender'], ['male', 'female', 'unknown'], true) ? ($data['gender'] ?? $pet['gender']) : $pet['gender'],
            array_key_exists('is_neutered', $data) ? ($data['is_neutered'] === '' || $data['is_neutered'] === null ? null : (int)(bool)$data['is_neutered']) : $pet['is_neutered'],
            array_key_exists('birth_date', $data) ? $this->nullIfEmpty($data['birth_date']) : $pet['birth_date'],
            array_key_exists('weight_kg', $data) ? ($data['weight_kg'] === '' || $data['weight_kg'] === null ? null : (float)$data['weight_kg']) : $pet['weight_kg'],
            $this->nullIfEmpty($data['color'] ?? $pet['color']),
            $this->nullIfEmpty($data['microchip_number'] ?? $pet['microchip_number']),
            $this->nullIfEmpty($data['initial_allergies_summary'] ?? $pet['initial_allergies_summary']),
            $this->nullIfEmpty($data['notes'] ?? $pet['notes']),
            $now, $petId,
        ]);
    }

    public function archive(int $petId): void
    {
        $pet = $this->find($petId);
        if ($pet === null) {
            throw new RuntimeException('حیوان یافت نشد.');
        }
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM visits WHERE pet_id = ?');
        $stmt->execute([$petId]);
        if ((int)$stmt->fetchColumn() > 0) {
            throw new RuntimeException('این حیوان سابقه ویزیت دارد و قابل حذف نیست؛ پرونده پزشکی باید حفظ شود.');
        }
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) FROM appointments WHERE pet_id = ? AND status IN ('pending','confirmed','in_progress') AND appointment_date >= ?"
        );
        $stmt->execute([$petId, date('Y-m-d')]);
        if ((int)$stmt->fetchColumn() > 0) {
            throw new RuntimeException('این حیوان نوبت فعال آینده دارد و قابل حذف نیست.');
        }
        $now = date('Y-m-d H:i:s');
        $this->pdo->prepare('UPDATE pets SET deleted_at = ?, updated_at = ? WHERE id = ?')->execute([$now, $now, $petId]);
    }

    /** @return array<string,mixed>|null pet row joined with type/breed/customer names */
    public function find(int $petId, bool $withDeleted = false): ?array
    {
        $sql = 'SELECT p.*, t.name_fa AS type_name, b.name_fa AS breed_name,
                       c.first_name AS customer_first_name, c.last_name AS customer_last_name, c.customer_code,
                       u.mobile AS customer_mobile
                FROM pets p
                JOIN pet_types t ON t.id = p.pet_type_id
                LEFT JOIN pet_breeds b ON b.id = p.pet_breed_id
                JOIN customers c ON c.id = p.customer_id
                JOIN users u ON u.id = c.user_id
                WHERE p.id = ?';
        if (!$withDeleted) {
            $sql .= ' AND p.deleted_at IS NULL';
        }
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$petId]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    /** @return array{rows:list<array<string,mixed>>, total:int} */
    public function listFor(Auth $auth, array $filters, int $offset, int $limit): array
    {
        $where = ['p.deleted_at IS NULL'];
        $params = [];
        if ($auth->hasRole('customer')) {
            $where[] = 'p.customer_id = ?';
            $params[] = $auth->customerId();
        } elseif ($auth->hasRole('doctor')) {
            $doctorId = $auth->doctorId();
            $where[] = '(EXISTS (SELECT 1 FROM doctor_customer_assignments a WHERE a.customer_id = p.customer_id AND a.doctor_id = ? AND a.is_active = 1)
                        OR EXISTS (SELECT 1 FROM appointments ap WHERE ap.pet_id = p.id AND ap.doctor_id = ?)
                        OR EXISTS (SELECT 1 FROM visits v WHERE v.pet_id = p.id AND v.doctor_id = ?))';
            array_push($params, $doctorId, $doctorId, $doctorId);
        }
        if (!empty($filters['customer_id'])) {
            $where[] = 'p.customer_id = ?';
            $params[] = (int)$filters['customer_id'];
        }
        if (!empty($filters['search'])) {
            $like = '%' . $filters['search'] . '%';
            $where[] = '(p.name LIKE ? OR p.pet_code LIKE ? OR c.first_name LIKE ? OR c.last_name LIKE ?)';
            array_push($params, $like, $like, $like, $like);
        }
        if (!empty($filters['visit_status']) && in_array($filters['visit_status'], ['visited', 'unvisited'], true)) {
            $where[] = 'p.visit_status = ?';
            $params[] = $filters['visit_status'];
        }
        if (!empty($filters['pet_type_id'])) {
            $where[] = 'p.pet_type_id = ?';
            $params[] = (int)$filters['pet_type_id'];
        }
        $whereSql = implode(' AND ', $where);
        $countStmt = $this->pdo->prepare(
            'SELECT COUNT(*) FROM pets p JOIN customers c ON c.id = p.customer_id WHERE ' . $whereSql
        );
        $countStmt->execute($params);
        $total = (int)$countStmt->fetchColumn();
        $stmt = $this->pdo->prepare(
            'SELECT p.*, t.name_fa AS type_name, b.name_fa AS breed_name, c.first_name AS customer_first_name,
                    c.last_name AS customer_last_name, c.customer_code
             FROM pets p JOIN pet_types t ON t.id = p.pet_type_id LEFT JOIN pet_breeds b ON b.id = p.pet_breed_id
             JOIN customers c ON c.id = p.customer_id JOIN users u ON u.id = c.user_id
             WHERE ' . $whereSql . ' ORDER BY p.id DESC LIMIT ' . (int)$limit . ' OFFSET ' . (int)$offset
        );
        $stmt->execute($params);
        return ['rows' => $stmt->fetchAll(), 'total' => $total];
    }

    public function unvisitedCount(int $customerId): int
    {
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) FROM pets WHERE customer_id = ? AND visit_status = 'unvisited' AND deleted_at IS NULL"
        );
        $stmt->execute([$customerId]);
        return (int)$stmt->fetchColumn();
    }

    // ---------- Taxonomy ----------

    /** @return list<array<string,mixed>> */
    public function types(bool $activeOnly = false): array
    {
        $sql = 'SELECT * FROM pet_types WHERE deleted_at IS NULL';
        if ($activeOnly) {
            $sql .= ' AND is_active = 1';
        }
        $sql .= ' ORDER BY sort_order, id';
        return $this->pdo->query($sql)->fetchAll();
    }

    /** @return list<array<string,mixed>> */
    public function breeds(int $typeId, bool $activeOnly = false): array
    {
        $sql = 'SELECT * FROM pet_breeds WHERE deleted_at IS NULL AND pet_type_id = ?';
        if ($activeOnly) {
            $sql .= ' AND is_active = 1';
        }
        $sql .= ' ORDER BY sort_order, id';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$typeId]);
        return $stmt->fetchAll();
    }

    public function createType(string $nameFa, ?string $nameEn, int $sortOrder): int
    {
        $now = date('Y-m-d H:i:s');
        $stmt = $this->pdo->prepare('INSERT INTO pet_types (name_fa, name_en, is_active, sort_order, created_at, updated_at) VALUES (?, ?, 1, ?, ?, ?)');
        $stmt->execute([$nameFa, $this->nullIfEmpty($nameEn), $sortOrder, $now, $now]);
        return (int)$this->pdo->lastInsertId();
    }

    public function createBreed(int $typeId, string $nameFa, ?string $nameEn, int $sortOrder): int
    {
        $now = date('Y-m-d H:i:s');
        $stmt = $this->pdo->prepare('INSERT INTO pet_breeds (pet_type_id, name_fa, name_en, is_active, sort_order, created_at, updated_at) VALUES (?, ?, ?, 1, ?, ?, ?)');
        $stmt->execute([$typeId, $nameFa, $this->nullIfEmpty($nameEn), $sortOrder, $now, $now]);
        return (int)$this->pdo->lastInsertId();
    }

    public function deleteType(int $typeId): void
    {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM pets WHERE pet_type_id = ? AND deleted_at IS NULL');
        $stmt->execute([$typeId]);
        if ((int)$stmt->fetchColumn() > 0) {
            throw new RuntimeException('این نوع دارای حیوان فعال است و قابل حذف نیست؛ می‌توانید آن را غیرفعال کنید.');
        }
        $now = date('Y-m-d H:i:s');
        $this->pdo->prepare('UPDATE pet_types SET deleted_at = ?, updated_at = ? WHERE id = ?')->execute([$now, $now, $typeId]);
    }

    public function deleteBreed(int $breedId): void
    {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM pets WHERE pet_breed_id = ? AND deleted_at IS NULL');
        $stmt->execute([$breedId]);
        if ((int)$stmt->fetchColumn() > 0) {
            throw new RuntimeException('این نژاد دارای حیوان فعال است و قابل حذف نیست.');
        }
        $now = date('Y-m-d H:i:s');
        $this->pdo->prepare('UPDATE pet_breeds SET deleted_at = ?, updated_at = ? WHERE id = ?')->execute([$now, $now, $breedId]);
    }

    public function setTypeActive(int $typeId, bool $active): void
    {
        $now = date('Y-m-d H:i:s');
        $this->pdo->prepare('UPDATE pet_types SET is_active = ?, updated_at = ? WHERE id = ?')
            ->execute([$active ? 1 : 0, $now, $typeId]);
    }

    // ---------- Passport / Insurance ----------

    /** @return array<string,mixed>|null */
    public function passport(int $petId): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM pet_passports WHERE pet_id = ? AND deleted_at IS NULL');
        $stmt->execute([$petId]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    /** @param array<string,mixed> $data */
    public function savePassport(int $petId, array $data, ?int $fileId): void
    {
        $now = date('Y-m-d H:i:s');
        $existing = $this->passport($petId);
        if ($existing !== null) {
            $stmt = $this->pdo->prepare(
                'UPDATE pet_passports SET passport_number = ?, issued_date = ?, issuing_authority = ?, document_file_id = COALESCE(?, document_file_id), updated_at = ? WHERE id = ?'
            );
            $stmt->execute([
                trim((string)$data['passport_number']), $this->nullIfEmpty($data['issued_date'] ?? null),
                $this->nullIfEmpty($data['issuing_authority'] ?? null), $fileId, $now, (int)$existing['id'],
            ]);
            return;
        }
        $stmt = $this->pdo->prepare(
            'INSERT INTO pet_passports (pet_id, passport_number, issued_date, issuing_authority, document_file_id, created_at, updated_at)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $petId, trim((string)$data['passport_number']), $this->nullIfEmpty($data['issued_date'] ?? null),
            $this->nullIfEmpty($data['issuing_authority'] ?? null), $fileId, $now, $now,
        ]);
    }

    /** @return list<array<string,mixed>> */
    public function insurances(int $petId): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM insurance_records WHERE pet_id = ? AND deleted_at IS NULL ORDER BY end_date DESC');
        $stmt->execute([$petId]);
        return $stmt->fetchAll();
    }

    /** @param array<string,mixed> $data */
    public function addInsurance(int $petId, array $data, ?int $fileId): int
    {
        if ((string)($data['start_date'] ?? '') > (string)($data['end_date'] ?? '')) {
            throw new RuntimeException('تاریخ پایان بیمه نمی‌تواند قبل از تاریخ شروع باشد.');
        }
        $now = date('Y-m-d H:i:s');
        $stmt = $this->pdo->prepare(
            'INSERT INTO insurance_records (pet_id, policy_number, provider_name, coverage_type, start_date, end_date, document_file_id, notes, created_at, updated_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $petId, trim((string)$data['policy_number']), trim((string)$data['provider_name']), trim((string)$data['coverage_type']),
            $data['start_date'], $data['end_date'], $fileId, $this->nullIfEmpty($data['notes'] ?? null), $now, $now,
        ]);
        return (int)$this->pdo->lastInsertId();
    }

    public function deleteInsurance(int $id): void
    {
        $now = date('Y-m-d H:i:s');
        $this->pdo->prepare('UPDATE insurance_records SET deleted_at = ?, updated_at = ? WHERE id = ?')->execute([$now, $now, $id]);
    }

    /** Insurance display status: active | expiring_soon (<=30d) | expired */
    public static function insuranceStatus(array $row): string
    {
        $today = date('Y-m-d');
        $end = (string)$row['end_date'];
        if ($end < $today) {
            return 'expired';
        }
        $soon = date('Y-m-d', strtotime('+30 days'));
        return $end <= $soon ? 'expiring_soon' : 'active';
    }

    // ---------- Documents ----------

    /** @return list<array<string,mixed>> */
    public function documents(int $petId, bool $customerVisibleOnly = false): array
    {
        $sql = 'SELECT d.*, f.uuid AS file_uuid, f.original_name, f.mime_type, f.size_bytes
                FROM pet_documents d JOIN uploaded_files f ON f.id = d.file_id
                WHERE d.pet_id = ? AND d.deleted_at IS NULL';
        if ($customerVisibleOnly) {
            $sql .= ' AND d.is_visible_to_customer = 1';
        }
        $sql .= ' ORDER BY d.id DESC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$petId]);
        return $stmt->fetchAll();
    }

    public function deleteDocument(int $documentId): void
    {
        $now = date('Y-m-d H:i:s');
        $this->pdo->prepare('UPDATE pet_documents SET deleted_at = ? WHERE id = ?')->execute([$now, $documentId]);
    }

    private function nullIfEmpty(mixed $v): ?string
    {
        $s = trim((string)($v ?? ''));
        return $s === '' ? null : $s;
    }
}
