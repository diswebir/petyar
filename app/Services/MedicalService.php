<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\App;
use App\Core\HttpException;
use Throwable;

/**
 * Append-only visit / medical record handling.
 */
final class MedicalService
{
    public function __construct(private App $app)
    {
    }

    /**
     * @param array<string,mixed> $appointment
     * @param array<string,mixed> $data
     * @param array{user_id:int,roles:array<int,string>,doctor_id?:?int} $actor
     * @return array<string,mixed>
     */
    public function recordVisit(array $appointment, array $data, array $actor): array
    {
        $status = (string) $appointment['status'];

        if (!in_array($status, ['confirmed', 'in_progress'], true)) {
            throw HttpException::unprocessable('ثبت ویزیت فقط برای نوبت تأییدشده یا در حال انجام امکان‌پذیر است.');
        }

        $roles = $actor['roles'];
        $isAdmin = in_array('admin', $roles, true);
        $isOwnerDoctor = in_array('doctor', $roles, true)
            && (int) ($actor['doctor_id'] ?? 0) === (int) $appointment['doctor_id'];

        if (!$isAdmin && !$isOwnerDoctor) {
            throw HttpException::forbidden('ثبت ویزیت برای این نوبت مجاز نیست.');
        }

        $diagnosis = trim((string) ($data['diagnosis'] ?? ''));
        if ($diagnosis === '') {
            throw HttpException::unprocessable('ثبت تشخیص اولیه الزامی است.');
        }

        $existing = $this->app->db()->first(
            'SELECT id FROM visits WHERE appointment_id = ?',
            [(int) $appointment['id']]
        );

        if ($existing !== null) {
            throw HttpException::unprocessable('برای این نوبت قبلاً پرونده ویزیت ثبت شده است.');
        }

        $now = gmdate('Y-m-d H:i:s');

        return $this->app->db()->transaction(function ($db) use ($appointment, $data, $actor, $diagnosis, $now): array {
            $visitId = $db->insert('visits', [
                'appointment_id' => (int) $appointment['id'],
                'customer_id' => (int) $appointment['customer_id'],
                'pet_id' => (int) $appointment['pet_id'],
                'doctor_id' => (int) $appointment['doctor_id'],
                'visit_date' => (string) $appointment['appointment_date'],
                'chief_complaint' => $data['chief_complaint'] ?? null,
                'examination' => $data['examination'] ?? null,
                'diagnosis' => $diagnosis,
                'treatment' => $data['treatment'] ?? null,
                'prescription' => $data['prescription'] ?? null,
                'notes' => $data['notes'] ?? null,
                'weight' => isset($data['weight']) && $data['weight'] !== '' ? (float) $data['weight'] : null,
                'outcome' => in_array($data['outcome'] ?? 'treated', ['treated', 'follow_up', 'referred'], true)
                    ? $data['outcome']
                    : 'treated',
                'created_by' => (int) $actor['user_id'],
                'created_at' => $now,
            ]);

            $entries = [
                'diagnosis' => $diagnosis,
                'treatment' => trim((string) ($data['treatment'] ?? '')),
                'prescription' => trim((string) ($data['prescription'] ?? '')),
            ];

            foreach ($entries as $type => $body) {
                if ($body === '') {
                    continue;
                }

                $db->insert('medical_record_entries', [
                    'pet_id' => (int) $appointment['pet_id'],
                    'visit_id' => $visitId,
                    'entry_type' => $type,
                    'title' => match ($type) {
                        'diagnosis' => 'تشخیص',
                        'treatment' => 'درمان',
                        default => 'نسخه',
                    },
                    'body' => $body,
                    'created_at' => $now,
                ]);
            }

            $petUpdate = ['visit_status' => 'visited', 'updated_at' => $now];
            if (isset($data['weight']) && $data['weight'] !== '') {
                $petUpdate['weight'] = (float) $data['weight'];
            }
            $db->update('pets', $petUpdate, ['id' => (int) $appointment['pet_id']]);

            $db->insert('activity_logs', [
                'user_id' => (int) $actor['user_id'],
                'channel' => 'medical',
                'action' => 'visit.created',
                'entity_type' => 'visit',
                'entity_id' => $visitId,
                'description' => 'ثبت ویزیت برای نوبت ' . $appointment['appointment_code'],
                'ip_address' => null,
                'created_at' => $now,
            ]);

            /** @var array<string,mixed> $visit */
            $visit = $db->first('SELECT * FROM visits WHERE id = ?', [$visitId]);

            (new NotificationService($db))->notifyCustomer(
                (int) $appointment['customer_id'],
                'visit.recorded',
                'پرونده ویزیت ثبت شد',
                'ویزیت ' . jdate((string) $appointment['appointment_date']) . ' ثبت شد؛ می‌توانید نتیجه را در پرونده حیوان ببینید.',
                '/customer/visits/' . $visitId,
                'visit:' . $visitId
            );

            return $visit;
        });
    }

    /** @return array<string,mixed>|null */
    public function findVisit(int $visitId): ?array
    {
        return $this->app->db()->first(
            'SELECT v.*, p.name AS pet_name, pt.name_fa AS pet_type_name,
                    c.full_name AS customer_name, c.mobile AS customer_mobile,
                    d.full_name AS doctor_name, a.appointment_code
             FROM visits v
             INNER JOIN pets p ON p.id = v.pet_id
             INNER JOIN pet_types pt ON pt.id = p.pet_type_id
             INNER JOIN customers c ON c.id = v.customer_id
             INNER JOIN doctors d ON d.id = v.doctor_id
             INNER JOIN appointments a ON a.id = v.appointment_id
             WHERE v.id = ?',
            [$visitId]
        );
    }

    /** @return array<string,mixed>|null */
    public function findByAppointment(int $appointmentId): ?array
    {
        return $this->app->db()->first('SELECT * FROM visits WHERE appointment_id = ?', [$appointmentId]);
    }

    /** @return array<int,array<string,mixed>> */
    public function entriesForVisit(int $visitId): array
    {
        return $this->app->db()->select(
            'SELECT * FROM medical_record_entries WHERE visit_id = ? ORDER BY id ASC',
            [$visitId]
        );
    }

    /** @return array<int,array<string,mixed>> */
    public function visitsForDoctor(int $doctorId, int $limit = 20): array
    {
        $limit = max(1, min(100, $limit));

        return $this->app->db()->select(
            'SELECT v.*, p.name AS pet_name, c.full_name AS customer_name
             FROM visits v
             INNER JOIN pets p ON p.id = v.pet_id
             INNER JOIN customers c ON c.id = v.customer_id
             WHERE v.doctor_id = ?
             ORDER BY v.visit_date DESC, v.id DESC
             LIMIT ' . $limit,
            [$doctorId]
        );
    }
}
