<?php
declare(strict_types=1);

namespace App\Modules\Scheduling;

use PDO;
use RuntimeException;

/** Clinic/doctor schedules, holidays, leaves, visit types CRUD. */
final class SchedulingService
{
    public function __construct(private PDO $pdo) {}

    // ---------- Clinic schedules ----------
    /** @return list<array<string,mixed>> */
    public function clinicSchedules(): array
    {
        return $this->pdo->query('SELECT * FROM clinic_schedules ORDER BY day_of_week, start_time')->fetchAll();
    }

    /** @param array<string,mixed> $data */
    public function createClinicSchedule(array $data): int
    {
        $this->assertTimeRange((string)$data['start_time'], (string)$data['end_time']);
        $now = date('Y-m-d H:i:s');
        $stmt = $this->pdo->prepare('INSERT INTO clinic_schedules (day_of_week, shift_label, start_time, end_time, is_active, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([(int)$data['day_of_week'], $this->nullIfEmpty($data['shift_label'] ?? null), $data['start_time'], $data['end_time'], isset($data['is_active']) ? (int)(bool)$data['is_active'] : 1, $now, $now]);
        return (int)$this->pdo->lastInsertId();
    }

    /** @param array<string,mixed> $data */
    public function updateClinicSchedule(int $id, array $data): void
    {
        $row = $this->findClinicSchedule($id);
        if ($row === null) {
            throw new RuntimeException('شیفت کلینیک یافت نشد.');
        }
        $start = (string)($data['start_time'] ?? $row['start_time']);
        $end = (string)($data['end_time'] ?? $row['end_time']);
        $this->assertTimeRange($start, $end);
        $now = date('Y-m-d H:i:s');
        $this->pdo->prepare('UPDATE clinic_schedules SET day_of_week = ?, shift_label = ?, start_time = ?, end_time = ?, is_active = ?, updated_at = ? WHERE id = ?')
            ->execute([
                isset($data['day_of_week']) ? (int)$data['day_of_week'] : (int)$row['day_of_week'],
                $this->nullIfEmpty($data['shift_label'] ?? $row['shift_label']),
                $start, $end,
                isset($data['is_active']) ? (int)(bool)$data['is_active'] : (int)$row['is_active'],
                $now, $id,
            ]);
    }

    public function deleteClinicSchedule(int $id): void
    {
        $this->pdo->prepare('DELETE FROM clinic_schedules WHERE id = ?')->execute([$id]);
    }

    public function findClinicSchedule(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM clinic_schedules WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    // ---------- Holidays / exceptions ----------
    /** @return list<array<string,mixed>> */
    public function holidays(): array
    {
        return $this->pdo->query('SELECT * FROM holidays_and_exceptions ORDER BY exception_date, start_time')->fetchAll();
    }

    /** @param array<string,mixed> $data */
    public function createHoliday(array $data, ?int $createdBy): int
    {
        $type = (string)$data['exception_type'];
        if ($type === 'special_hours') {
            $this->assertTimeRange((string)($data['start_time'] ?? ''), (string)($data['end_time'] ?? ''));
        } elseif (!empty($data['start_time']) && !empty($data['end_time'])) {
            $this->assertTimeRange((string)$data['start_time'], (string)$data['end_time']);
        }
        $stmt = $this->pdo->prepare('INSERT INTO holidays_and_exceptions (exception_date, exception_type, title, start_time, end_time, notes, created_by, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $data['exception_date'], $type, trim((string)$data['title']),
            $this->nullIfEmpty($data['start_time'] ?? null), $this->nullIfEmpty($data['end_time'] ?? null),
            $this->nullIfEmpty($data['notes'] ?? null), $createdBy, date('Y-m-d H:i:s'),
        ]);
        return (int)$this->pdo->lastInsertId();
    }

    public function deleteHoliday(int $id): void
    {
        $this->pdo->prepare('DELETE FROM holidays_and_exceptions WHERE id = ?')->execute([$id]);
    }

    // ---------- Doctor schedules ----------
    /** @return list<array<string,mixed>> */
    public function doctorSchedules(int $doctorId): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM doctor_schedules WHERE doctor_id = ? ORDER BY day_of_week, start_time');
        $stmt->execute([$doctorId]);
        return $stmt->fetchAll();
    }

    /** @param array<string,mixed> $data */
    public function createDoctorSchedule(array $data, string $approvalStatus = 'approved'): int
    {
        $this->assertTimeRange((string)$data['start_time'], (string)$data['end_time']);
        if (!empty($data['break_start_time']) && !empty($data['break_end_time'])) {
            $this->assertTimeRange((string)$data['break_start_time'], (string)$data['break_end_time']);
        }
        $now = date('Y-m-d H:i:s');
        $stmt = $this->pdo->prepare(
            'INSERT INTO doctor_schedules (doctor_id, day_of_week, shift_label, start_time, end_time, break_start_time, break_end_time, is_active, approval_status, created_at, updated_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            (int)$data['doctor_id'], (int)$data['day_of_week'], $this->nullIfEmpty($data['shift_label'] ?? null),
            $data['start_time'], $data['end_time'],
            $this->nullIfEmpty($data['break_start_time'] ?? null), $this->nullIfEmpty($data['break_end_time'] ?? null),
            isset($data['is_active']) ? (int)(bool)$data['is_active'] : 1,
            in_array($approvalStatus, ['approved', 'pending', 'rejected'], true) ? $approvalStatus : 'approved',
            $now, $now,
        ]);
        return (int)$this->pdo->lastInsertId();
    }

    /** @param array<string,mixed> $data */
    public function updateDoctorSchedule(int $id, array $data): void
    {
        $stmt = $this->pdo->prepare('SELECT * FROM doctor_schedules WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        if ($row === false) {
            throw new RuntimeException('شیفت پزشک یافت نشد.');
        }
        $start = (string)($data['start_time'] ?? $row['start_time']);
        $end = (string)($data['end_time'] ?? $row['end_time']);
        $this->assertTimeRange($start, $end);
        $now = date('Y-m-d H:i:s');
        $this->pdo->prepare(
            'UPDATE doctor_schedules SET day_of_week = ?, shift_label = ?, start_time = ?, end_time = ?,
             break_start_time = ?, break_end_time = ?, is_active = ?, approval_status = ?, updated_at = ? WHERE id = ?'
        )->execute([
            isset($data['day_of_week']) ? (int)$data['day_of_week'] : (int)$row['day_of_week'],
            $this->nullIfEmpty($data['shift_label'] ?? $row['shift_label']),
            $start, $end,
            $this->nullIfEmpty($data['break_start_time'] ?? $row['break_start_time']),
            $this->nullIfEmpty($data['break_end_time'] ?? $row['break_end_time']),
            isset($data['is_active']) ? (int)(bool)$data['is_active'] : (int)$row['is_active'],
            isset($data['approval_status']) && in_array($data['approval_status'], ['approved', 'pending', 'rejected'], true) ? $data['approval_status'] : $row['approval_status'],
            $now, $id,
        ]);
    }

    public function deleteDoctorSchedule(int $id): void
    {
        $this->pdo->prepare('DELETE FROM doctor_schedules WHERE id = ?')->execute([$id]);
    }

    // ---------- Doctor leaves ----------
    /** @return list<array<string,mixed>> */
    public function doctorLeaves(int $doctorId): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM doctor_leaves_and_exceptions WHERE doctor_id = ? ORDER BY start_date DESC');
        $stmt->execute([$doctorId]);
        return $stmt->fetchAll();
    }

    /** @param array<string,mixed> $data */
    public function createDoctorLeave(array $data, string $approvalStatus = 'approved'): int
    {
        if ((string)$data['start_date'] > (string)$data['end_date']) {
            throw new RuntimeException('تاریخ پایان مرخصی قبل از تاریخ شروع است.');
        }
        $now = date('Y-m-d H:i:s');
        $stmt = $this->pdo->prepare(
            'INSERT INTO doctor_leaves_and_exceptions (doctor_id, exception_type, start_date, end_date, start_time, end_time, reason, approval_status, created_at, updated_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            (int)$data['doctor_id'], $data['exception_type'], $data['start_date'], $data['end_date'],
            $this->nullIfEmpty($data['start_time'] ?? null), $this->nullIfEmpty($data['end_time'] ?? null),
            $this->nullIfEmpty($data['reason'] ?? null),
            in_array($approvalStatus, ['approved', 'pending', 'rejected'], true) ? $approvalStatus : 'approved',
            $now, $now,
        ]);
        return (int)$this->pdo->lastInsertId();
    }

    public function deleteDoctorLeave(int $id): void
    {
        $this->pdo->prepare('DELETE FROM doctor_leaves_and_exceptions WHERE id = ?')->execute([$id]);
    }

    // ---------- Visit types ----------
    /** @return list<array<string,mixed>> */
    public function visitTypes(bool $activeOnly = false): array
    {
        $sql = 'SELECT * FROM visit_types WHERE deleted_at IS NULL';
        if ($activeOnly) {
            $sql .= ' AND is_active = 1';
        }
        $sql .= ' ORDER BY sort_order, id';
        return $this->pdo->query($sql)->fetchAll();
    }

    public function findVisitType(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM visit_types WHERE id = ? AND deleted_at IS NULL');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    /** @param array<string,mixed> $data */
    public function saveVisitType(?int $id, array $data): int
    {
        $now = date('Y-m-d H:i:s');
        if ($id === null) {
            $stmt = $this->pdo->prepare(
                'INSERT INTO visit_types (name_fa, duration_override_minutes, buffer_override_minutes, is_clinical, allow_customer_booking, is_active, color, sort_order, created_at)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                trim((string)$data['name_fa']),
                isset($data['duration_override_minutes']) && $data['duration_override_minutes'] !== '' ? (int)$data['duration_override_minutes'] : null,
                isset($data['buffer_override_minutes']) && $data['buffer_override_minutes'] !== '' ? (int)$data['buffer_override_minutes'] : null,
                isset($data['is_clinical']) ? (int)(bool)$data['is_clinical'] : 1,
                isset($data['allow_customer_booking']) ? (int)(bool)$data['allow_customer_booking'] : 1,
                isset($data['is_active']) ? (int)(bool)$data['is_active'] : 1,
                trim((string)($data['color'] ?? '#0284C7')) ?: '#0284C7',
                (int)($data['sort_order'] ?? 0), $now,
            ]);
            return (int)$this->pdo->lastInsertId();
        }
        $this->pdo->prepare(
            'UPDATE visit_types SET name_fa = ?, duration_override_minutes = ?, buffer_override_minutes = ?, is_clinical = ?,
             allow_customer_booking = ?, is_active = ?, color = ?, sort_order = ? WHERE id = ?'
        )->execute([
            trim((string)$data['name_fa']),
            isset($data['duration_override_minutes']) && $data['duration_override_minutes'] !== '' ? (int)$data['duration_override_minutes'] : null,
            isset($data['buffer_override_minutes']) && $data['buffer_override_minutes'] !== '' ? (int)$data['buffer_override_minutes'] : null,
            isset($data['is_clinical']) ? (int)(bool)$data['is_clinical'] : 1,
            isset($data['allow_customer_booking']) ? (int)(bool)$data['allow_customer_booking'] : 1,
            isset($data['is_active']) ? (int)(bool)$data['is_active'] : 1,
            trim((string)($data['color'] ?? '#0284C7')) ?: '#0284C7',
            (int)($data['sort_order'] ?? 0), $id,
        ]);
        return $id;
    }

    public function deleteVisitType(int $id): void
    {
        $now = date('Y-m-d H:i:s');
        $this->pdo->prepare('UPDATE visit_types SET deleted_at = ? WHERE id = ?')->execute([$now, $id]);
    }

    private function assertTimeRange(string $start, string $end): void
    {
        if (preg_match('/^([01]\d|2[0-3]):[0-5]\d/', $start) !== 1 || preg_match('/^([01]\d|2[0-3]):[0-5]\d/', $end) !== 1) {
            throw new RuntimeException('ساعت شروع و پایان معتبر نیست.');
        }
        if (time_to_minutes($start) >= time_to_minutes($end)) {
            throw new RuntimeException('ساعت پایان باید بعد از ساعت شروع باشد.');
        }
    }

    private function nullIfEmpty(mixed $v): ?string
    {
        $s = trim((string)($v ?? ''));
        return $s === '' ? null : $s;
    }
}
