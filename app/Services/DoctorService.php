<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\App;
use App\Core\HttpException;
use Throwable;

/**
 * Doctor management, weekly schedules and leave days.
 */
final class DoctorService
{
    public function __construct(private App $app)
    {
    }

    /** @return array<int,array<string,mixed>> */
    public function all(bool $activeOnly = true): array
    {
        $sql = 'SELECT d.*, u.mobile AS user_mobile, u.username AS user_username, u.is_active AS user_is_active
                FROM doctors d
                INNER JOIN users u ON u.id = d.user_id';

        if ($activeOnly) {
            $sql .= ' WHERE d.is_active = 1 AND d.deleted_at IS NULL';
        }

        $sql .= ' ORDER BY d.full_name ASC';

        return $this->app->db()->select($sql);
    }

    /** @return array<string,mixed>|null */
    public function find(int $id): ?array
    {
        return $this->app->db()->first(
            'SELECT d.*, u.mobile AS user_mobile, u.username AS user_username, u.is_active AS user_is_active
             FROM doctors d
             INNER JOIN users u ON u.id = d.user_id
             WHERE d.id = ? AND d.deleted_at IS NULL',
            [$id]
        );
    }

    /** @return array<string,mixed>|null */
    public function findByUserId(int $userId): ?array
    {
        return $this->app->db()->first(
            'SELECT * FROM doctors WHERE user_id = ? AND deleted_at IS NULL',
            [$userId]
        );
    }

    /** @param array<string,mixed> $data */
    public function create(array $data, int $actorId): array
    {
        $db = $this->app->db();
        $mobile = \App\Core\Auth::normalizeMobile((string) ($data['mobile'] ?? ''));

        if ($mobile === null) {
            throw HttpException::unprocessable('شماره موبایل پزشک معتبر نیست.');
        }

        $duplicate = (int) $db->scalar('SELECT COUNT(*) FROM users WHERE mobile = ? AND deleted_at IS NULL', [$mobile]);
        if ($duplicate > 0) {
            throw HttpException::unprocessable('کاربری با این شماره موبایل وجود دارد.');
        }

        $password = (string) ($data['password'] ?? '');
        if (mb_strlen($password) < 8) {
            throw HttpException::unprocessable('رمز عبور پزشک باید حداقل ۸ کاراکتر باشد.');
        }

        return $db->transaction(function ($db) use ($data, $mobile, $password, $actorId): array {
            $now = gmdate('Y-m-d H:i:s');

            $userId = $db->insert('users', [
                'full_name' => (string) $data['full_name'],
                'mobile' => $mobile,
                'username' => $mobile,
                'password' => $this->app->auth()->hashPassword($password),
                'is_active' => 1,
                'must_change_password' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $roleId = (int) $db->scalar("SELECT id FROM roles WHERE slug = 'doctor'");
            if ($roleId > 0) {
                $db->insert('user_role', ['user_id' => $userId, 'role_id' => $roleId, 'assigned_at' => $now]);
            }

            $doctorId = $db->insert('doctors', [
                'user_id' => $userId,
                'full_name' => (string) $data['full_name'],
                'specialty' => $data['specialty'] ?? null,
                'medical_code' => $data['medical_code'] ?? null,
                'bio' => $data['bio'] ?? null,
                'color' => $data['color'] ?? '#0f766e',
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            // Default weekly schedule: Sat..Wed 09-17, Thu 09-13, Fri off.
            foreach (range(0, 6) as $weekday) {
                $isActive = $weekday <= 4 || $weekday === 5;
                $db->insert('doctor_schedules', [
                    'doctor_id' => $doctorId,
                    'weekday' => $weekday,
                    'is_active' => $isActive ? 1 : 0,
                    'start_time' => '09:00:00',
                    'end_time' => $weekday === 5 ? '13:00:00' : '17:00:00',
                    'slot_duration' => null,
                ]);
            }

            (new ActivityLogger($db))->log($actorId, 'doctors', 'doctor.created', 'doctor', $doctorId, 'ثبت پزشک ' . $data['full_name']);

            /** @var array<string,mixed> $doctor */
            $doctor = $db->first('SELECT * FROM doctors WHERE id = ?', [$doctorId]);

            return $doctor;
        });
    }

    /** @param array<string,mixed> $data */
    public function update(int $doctorId, array $data, int $actorId): array
    {
        $db = $this->app->db();
        $doctor = $this->find($doctorId);

        if ($doctor === null) {
            throw HttpException::notFound('پزشک یافت نشد.');
        }

        $now = gmdate('Y-m-d H:i:s');
        $db->update('doctors', [
            'full_name' => (string) ($data['full_name'] ?? $doctor['full_name']),
            'specialty' => $data['specialty'] ?? null,
            'medical_code' => $data['medical_code'] ?? null,
            'bio' => $data['bio'] ?? null,
            'color' => $data['color'] ?? $doctor['color'],
            'is_active' => isset($data['is_active']) ? 1 : 0,
            'updated_at' => $now,
        ], ['id' => $doctorId]);

        $db->update('users', [
            'full_name' => (string) ($data['full_name'] ?? $doctor['full_name']),
            'is_active' => isset($data['is_active']) ? 1 : 0,
            'updated_at' => $now,
        ], ['id' => (int) $doctor['user_id']]);

        if (!empty($data['password'])) {
            if (mb_strlen((string) $data['password']) < 8) {
                throw HttpException::unprocessable('رمز عبور باید حداقل ۸ کاراکتر باشد.');
            }

            $db->update('users', [
                'password' => $this->app->auth()->hashPassword((string) $data['password']),
                'must_change_password' => 1,
                'updated_at' => $now,
            ], ['id' => (int) $doctor['user_id']]);
        }

        try {
            (new ActivityLogger($db))->log($actorId, 'doctors', 'doctor.updated', 'doctor', $doctorId, 'ویرایش پزشک ' . ($data['full_name'] ?? $doctor['full_name']));
        } catch (Throwable) {
        }

        /** @var array<string,mixed> $updated */
        $updated = $db->first('SELECT * FROM doctors WHERE id = ?', [$doctorId]);

        return $updated;
    }

    /**
     * @return array<int,array<string,mixed>> seven rows, Saturday..Friday
     */
    public function schedule(int $doctorId): array
    {
        $existing = $this->app->db()->select(
            'SELECT * FROM doctor_schedules WHERE doctor_id = ? ORDER BY weekday ASC',
            [$doctorId]
        );

        $byWeekday = [];
        foreach ($existing as $row) {
            $byWeekday[(int) $row['weekday']] = $row;
        }

        $schedule = [];
        foreach (range(0, 6) as $weekday) {
            $row = $byWeekday[$weekday] ?? null;
            $schedule[] = [
                'weekday' => $weekday,
                'is_active' => $row === null ? ($weekday <= 4 ? 1 : 0) : (int) $row['is_active'],
                'start_time' => $row['start_time'] ?? '09:00:00',
                'end_time' => $row['end_time'] ?? ($weekday === 5 ? '13:00:00' : '17:00:00'),
                'slot_duration' => $row['slot_duration'] ?? null,
            ];
        }

        return $schedule;
    }

    /**
     * @param array<int,array{weekday:int,is_active:bool|int,start_time:string,end_time:string,slot_duration?:?int}> $days
     */
    public function saveSchedule(int $doctorId, array $days, int $actorId): void
    {
        $db = $this->app->db();

        foreach ($days as $day) {
            $weekday = (int) $day['weekday'];
            if ($weekday < 0 || $weekday > 6) {
                continue;
            }

            $start = substr((string) $day['start_time'], 0, 5) . ':00';
            $end = substr((string) $day['end_time'], 0, 5) . ':00';

            if (time_to_minutes($start) >= time_to_minutes($end)) {
                throw HttpException::unprocessable('ساعت پایان هر شیفت باید بعد از ساعت شروع باشد.');
            }

            $existing = $db->first(
                'SELECT id FROM doctor_schedules WHERE doctor_id = ? AND weekday = ?',
                [$doctorId, $weekday]
            );

            $payload = [
                'is_active' => (int) $day['is_active'] === 1 || $day['is_active'] === true ? 1 : 0,
                'start_time' => $start,
                'end_time' => $end,
                'slot_duration' => empty($day['slot_duration']) ? null : (int) $day['slot_duration'],
            ];

            if ($existing !== null) {
                $db->update('doctor_schedules', $payload, ['id' => (int) $existing['id']]);
            } else {
                $db->insert('doctor_schedules', $payload + ['doctor_id' => $doctorId, 'weekday' => $weekday]);
            }
        }

        try {
            (new ActivityLogger($db))->log($actorId, 'doctors', 'doctor.schedule_saved', 'doctor', $doctorId, 'به‌روزرسانی برنامه هفتگی پزشک');
        } catch (Throwable) {
        }
    }

    /** @return array<int,array<string,mixed>> */
    public function leaves(int $doctorId): array
    {
        return $this->app->db()->select(
            'SELECT * FROM doctor_leaves_and_exceptions WHERE doctor_id = ? AND date >= ? ORDER BY date ASC',
            [$doctorId, local_today()]
        );
    }

    public function addLeave(int $doctorId, string $date, ?string $reason, int $actorId): void
    {
        $iso = parse_date_input($date);
        if ($iso === null) {
            throw HttpException::unprocessable('تاریخ مرخصی معتبر نیست.');
        }

        $db = $this->app->db();
        $existing = $db->first(
            'SELECT id FROM doctor_leaves_and_exceptions WHERE doctor_id = ? AND date = ?',
            [$doctorId, $iso]
        );

        if ($existing !== null) {
            throw HttpException::unprocessable('برای این تاریخ قبلاً مرخصی ثبت شده است.');
        }

        $db->insert('doctor_leaves_and_exceptions', [
            'doctor_id' => $doctorId,
            'date' => $iso,
            'is_available' => 0,
            'reason' => $reason,
            'created_at' => gmdate('Y-m-d H:i:s'),
        ]);

        try {
            (new ActivityLogger($db))->log($actorId, 'doctors', 'doctor.leave_added', 'doctor', $doctorId, 'ثبت مرخصی برای ' . $iso);
        } catch (Throwable) {
        }
    }

    public function removeLeave(int $leaveId, int $doctorId): void
    {
        $this->app->db()->delete('doctor_leaves_and_exceptions', ['id' => $leaveId, 'doctor_id' => $doctorId]);
    }

    /** @return array<int,array<string,mixed>> */
    public function assignedCustomers(int $doctorId): array
    {
        return $this->app->db()->select(
            'SELECT c.*, (SELECT COUNT(*) FROM pets p WHERE p.customer_id = c.id AND p.deleted_at IS NULL) AS pets_count
             FROM doctor_customer_assignments dca
             INNER JOIN customers c ON c.id = dca.customer_id
             WHERE dca.doctor_id = ? AND dca.is_current = 1 AND c.deleted_at IS NULL
             ORDER BY c.full_name ASC',
            [$doctorId]
        );
    }

    /** @return array<int,array<string,mixed>> */
    public function visitTypes(): array
    {
        return $this->app->db()->select('SELECT * FROM visit_types WHERE is_active = 1 ORDER BY sort_order ASC, id ASC');
    }
}
