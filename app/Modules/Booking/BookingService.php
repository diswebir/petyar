<?php
declare(strict_types=1);

namespace App\Modules\Booking;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Jalali;
use App\Core\SettingsService;
use App\Modules\Core\AccessPolicy;
use App\Modules\Core\CodeGenerator;
use App\Modules\Core\NotificationService;
use PDO;
use RuntimeException;

/**
 * Availability + booking engine.
 * Overlap rule: candidate blocked range [start, start+duration+buffer) must not intersect
 * any blocking appointment [start_time, blocked_until) for the same doctor/day.
 * Creation runs in a transaction with a per doctor+day lock row (SELECT ... FOR UPDATE on MySQL).
 */
final class BookingService
{
    public const BLOCKING_STATUSES = ['pending', 'confirmed', 'in_progress'];
    public const COUNTING_STATUSES = ['pending', 'confirmed', 'in_progress', 'completed', 'no_show'];

    public function __construct(
        private PDO $pdo,
        private SettingsService $settings,
        private AccessPolicy $policy,
        private ?\App\Core\ActivityLogger $logger = null,
    ) {}

    /** @param array<string,mixed> $doctor @param array<string,mixed> $visitType @return array{0:int,1:int} duration, buffer */
    public function resolveDurationBuffer(array $doctor, array $visitType): array
    {
        $duration = $visitType['duration_override_minutes'] !== null
            ? (int)$visitType['duration_override_minutes']
            : (int)$doctor['default_visit_duration_minutes'];
        $buffer = $visitType['buffer_override_minutes'] !== null
            ? (int)$visitType['buffer_override_minutes']
            : (int)$doctor['default_buffer_minutes'];
        return [max(1, $duration), max(0, $buffer)];
    }

    /** Lazy expiry: pending appointments past expires_at become expired (scoped optionally). */
    public function expirePending(?int $doctorId = null, ?string $date = null): int
    {
        $now = date('Y-m-d H:i:s');
        $sql = "SELECT id, status FROM appointments WHERE status = 'pending' AND expires_at IS NOT NULL AND expires_at <= ?";
        $params = [$now];
        if ($doctorId !== null) {
            $sql .= ' AND doctor_id = ?';
            $params[] = $doctorId;
        }
        if ($date !== null) {
            $sql .= ' AND appointment_date = ?';
            $params[] = $date;
        }
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();
        foreach ($rows as $row) {
            $this->pdo->prepare("UPDATE appointments SET status = 'expired', updated_at = ? WHERE id = ? AND status = 'pending'")
                ->execute([$now, (int)$row['id']]);
            $this->insertHistory((int)$row['id'], 'pending', 'expired', null, 'system', 'انقضای خودکار نوبت pending');
        }
        return count($rows);
    }

    /**
     * Available slots for a doctor on a Gregorian date (Y-m-d).
     * @return list<array{start:string,end:string,blocked_until:string}>
     */
    public function availability(int $doctorId, string $date, int $duration, int $buffer, int $minNoticeMinutes = 0, ?int $nowTs = null, ?int $excludeAppointmentId = null): array
    {
        $nowTs ??= time();
        if ($date < date('Y-m-d', $nowTs)) {
            return [];
        }
        $doctor = $this->findDoctor($doctorId);
        if ($doctor === null || (int)$doctor['is_accepting_bookings'] !== 1) {
            return [];
        }
        $this->expirePending($doctorId, $date);
        $intervals = $this->intersectedIntervals($doctorId, $date);
        if ($intervals === []) {
            return [];
        }
        // Existing blockers
        $blockerSql = "SELECT start_time, blocked_until FROM appointments
             WHERE doctor_id = ? AND appointment_date = ? AND is_reminder_only = 0
               AND status IN ('pending','confirmed','in_progress')";
        $blockerParams = [$doctorId, $date];
        if ($excludeAppointmentId !== null) {
            // Reschedule: the appointment being moved must not block itself.
            $blockerSql .= ' AND id <> ?';
            $blockerParams[] = $excludeAppointmentId;
        }
        $stmt = $this->pdo->prepare($blockerSql);
        $stmt->execute($blockerParams);
        $blockers = [];
        foreach ($stmt->fetchAll() as $r) {
            $blockers[] = [time_to_minutes((string)$r['start_time']), time_to_minutes((string)$r['blocked_until'])];
        }
        $slots = [];
        $earliestTs = $nowTs + $minNoticeMinutes * 60;
        foreach ($intervals as [$open, $close]) {
            for ($start = $open; $start + $duration + $buffer <= $close; $start += 5) {
                $end = $start + $duration;
                $blocked = $end + $buffer;
                $slotTs = strtotime($date . ' ' . minutes_to_time($start));
                if ($slotTs !== false && $slotTs < $earliestTs) {
                    continue;
                }
                $conflict = false;
                foreach ($blockers as [$bs, $bb]) {
                    if ($start < $bb && $bs < $blocked) {
                        $conflict = true;
                        break;
                    }
                }
                if (!$conflict) {
                    $slots[] = [
                        'start' => minutes_to_time($start),
                        'end' => minutes_to_time($end),
                        'blocked_until' => minutes_to_time($blocked),
                    ];
                }
            }
        }
        return $slots;
    }

    /**
     * Intersected clinic ∩ doctor intervals (minutes) for a date.
     * @return list<array{0:int,1:int}>
     */
    private function intersectedIntervals(int $doctorId, string $date): array
    {
        $weekday = Jalali::weekdaySaturdayFirst($date);
        // Clinic intervals
        $stmt = $this->pdo->prepare('SELECT start_time, end_time FROM clinic_schedules WHERE day_of_week = ? AND is_active = 1 ORDER BY start_time');
        $stmt->execute([$weekday]);
        $clinic = [];
        foreach ($stmt->fetchAll() as $r) {
            $clinic[] = [time_to_minutes((string)$r['start_time']), time_to_minutes((string)$r['end_time'])];
        }
        // Holiday exceptions
        $stmt = $this->pdo->prepare('SELECT * FROM holidays_and_exceptions WHERE exception_date = ? ORDER BY start_time');
        $stmt->execute([$date]);
        $holidays = $stmt->fetchAll();
        foreach ($holidays as $h) {
            if ($h['exception_type'] === 'special_hours' && $h['start_time'] !== null) {
                $clinic = [[time_to_minutes((string)$h['start_time']), time_to_minutes((string)$h['end_time'])]];
            } elseif ($h['start_time'] === null) {
                return [];
            } else {
                $clinic = self::subtract($clinic, time_to_minutes((string)$h['start_time']), time_to_minutes((string)$h['end_time']));
            }
        }
        if ($clinic === []) {
            return [];
        }
        // Doctor intervals (+ breaks), custom shift & leaves
        $stmt = $this->pdo->prepare(
            "SELECT * FROM doctor_schedules WHERE doctor_id = ? AND day_of_week = ? AND is_active = 1 AND approval_status = 'approved' ORDER BY start_time"
        );
        $stmt->execute([$doctorId, $weekday]);
        $doctorRows = $stmt->fetchAll();
        $doctor = [];
        $breaks = [];
        foreach ($doctorRows as $r) {
            $doctor[] = [time_to_minutes((string)$r['start_time']), time_to_minutes((string)$r['end_time'])];
            if ($r['break_start_time'] !== null && $r['break_end_time'] !== null) {
                $breaks[] = [time_to_minutes((string)$r['break_start_time']), time_to_minutes((string)$r['break_end_time'])];
            }
        }
        $stmt = $this->pdo->prepare(
            "SELECT * FROM doctor_leaves_and_exceptions WHERE doctor_id = ? AND approval_status = 'approved' AND start_date <= ? AND end_date >= ?"
        );
        $stmt->execute([$doctorId, $date, $date]);
        foreach ($stmt->fetchAll() as $leave) {
            // UI forms send leave/day_off/special_hours; service names are full_day_leave/custom_shift/partial_leave. Support both.
            $leaveType = (string)$leave['exception_type'];
            $hasTimes = $leave['start_time'] !== null && $leave['end_time'] !== null;
            if (in_array($leaveType, ['special_hours', 'custom_shift'], true) && $hasTimes) {
                $doctor = [[time_to_minutes((string)$leave['start_time']), time_to_minutes((string)$leave['end_time'])]];
                $breaks = [];
            } elseif ($hasTimes && in_array($leaveType, ['partial_leave', 'leave'], true)) {
                $doctor = self::subtract($doctor, time_to_minutes((string)$leave['start_time']), time_to_minutes((string)$leave['end_time']));
                $clinic = self::subtract($clinic, time_to_minutes((string)$leave['start_time']), time_to_minutes((string)$leave['end_time']));
            } elseif (in_array($leaveType, ['full_day_leave', 'leave', 'day_off'], true)) {
                return [];
            }
        }
        foreach ($breaks as [$bs, $be]) {
            $doctor = self::subtract($doctor, $bs, $be);
        }
        if ($clinic === [] || $doctor === []) {
            return [];
        }
        $result = [];
        foreach ($clinic as [$cs, $ce]) {
            foreach ($doctor as [$ds, $de]) {
                $s = max($cs, $ds);
                $e = min($ce, $de);
                if ($s < $e) {
                    $result[] = [$s, $e];
                }
            }
        }
        usort($result, static fn($a, $b) => $a[0] <=> $b[0]);
        return $result;
    }

    /**
     * @param list<array{0:int,1:int}> $intervals
     * @return list<array{0:int,1:int}>
     */
    private static function subtract(array $intervals, int $from, int $to): array
    {
        $out = [];
        foreach ($intervals as [$s, $e]) {
            if ($to <= $s || $from >= $e) {
                $out[] = [$s, $e];
                continue;
            }
            if ($from > $s) {
                $out[] = [$s, $from];
            }
            if ($to < $e) {
                $out[] = [$to, $e];
            }
        }
        return array_values(array_filter($out, static fn($i) => $i[0] < $i[1]));
    }

    /**
     * Create one appointment. $data keys: customer_id, pet_id, doctor_id, visit_type_id,
     * appointment_date (Y-m-d), start_time (H:i), customer_notes?, internal_notes?,
     * is_reminder_only?, recurring_series_id?
     * $opts: source, initial_status ('pending'|'confirmed'), min_notice_minutes, allow_not_accepting
     * @param array<string,mixed> $data @param array<string,mixed> $opts
     * @return array<string,mixed> appointment row
     */
    public function createAppointment(array $data, int $actorId, string $actorRole, array $opts = []): array
    {
        $customerId = (int)$data['customer_id'];
        $petId = (int)$data['pet_id'];
        $doctorId = (int)$data['doctor_id'];
        $visitTypeId = (int)$data['visit_type_id'];
        $date = (string)$data['appointment_date'];
        $startTime = $this->normalizeTime((string)$data['start_time']);
        $reminderOnly = !empty($data['is_reminder_only']);
        $source = (string)($opts['source'] ?? 'admin_panel');
        $initialStatus = (string)($opts['initial_status'] ?? ($source === 'customer_panel' ? 'pending' : 'confirmed'));
        $minNotice = (int)($opts['min_notice_minutes'] ?? $this->settings->int('booking.min_notice_minutes', 60));

        $doctor = $this->findDoctor($doctorId);
        if ($doctor === null) {
            throw new RuntimeException('پزشک یافت نشد.');
        }
        $visitType = $this->findVisitType($visitTypeId);
        if ($visitType === null) {
            throw new RuntimeException('نوع مراجعه یافت نشد.');
        }
        $petStmt = $this->pdo->prepare('SELECT customer_id, deleted_at FROM pets WHERE id = ?');
        $petStmt->execute([$petId]);
        $pet = $petStmt->fetch();
        if ($pet === false || $pet['deleted_at'] !== null) {
            throw new RuntimeException('حیوان یافت نشد.');
        }
        if ((int)$pet['customer_id'] !== $customerId) {
            throw new RuntimeException('حیوان متعلق به این مشتری نیست.');
        }
        $custStmt = $this->pdo->prepare('SELECT id FROM customers WHERE id = ? AND deleted_at IS NULL');
        $custStmt->execute([$customerId]);
        if ($custStmt->fetchColumn() === false) {
            throw new RuntimeException('مشتری یافت نشد.');
        }
        if (!$reminderOnly && (int)$doctor['is_accepting_bookings'] !== 1 && empty($opts['allow_not_accepting'])) {
            throw new RuntimeException('این پزشک در حال حاضر نوبت جدید نمی‌پذیرد.');
        }
        [$duration, $buffer] = $this->resolveDurationBuffer($doctor, $visitType);

        Database::beginImmediate($this->pdo);
        try {
            $this->lockDoctorDay($doctorId, $date);
            $this->expirePending($doctorId, $date);

            if (!$reminderOnly) {
                $slots = $this->availability($doctorId, $date, $duration, $buffer, $minNotice);
                $chosen = null;
                foreach ($slots as $slot) {
                    if ($slot['start'] === $startTime) {
                        $chosen = $slot;
                        break;
                    }
                }
                if ($chosen === null) {
                    throw new RuntimeException('این زمان قابل رزرو نیست؛ ممکن است پر شده باشد یا خارج از ساعات کاری باشد. لطفاً زمان دیگری انتخاب کنید.');
                }
                $this->assertBookingLimits($customerId, $date);
            }

            $startTs = strtotime($date . ' ' . $startTime);
            $expiresAt = null;
            if ($initialStatus === 'pending' && $startTs !== false) {
                $byHours = time() + $this->settings->int('booking.pending_expiry_hours', 24) * 3600;
                $byStart = $startTs - 2 * 3600;
                $expiresAt = date('Y-m-d H:i:s', min($byHours, $byStart));
            }
            $codes = new CodeGenerator($this->pdo);
            $now = date('Y-m-d H:i:s');
            $stmt = $this->pdo->prepare(
                'INSERT INTO appointments (appointment_code, customer_id, pet_id, doctor_id, visit_type_id, recurring_series_id,
                   is_reminder_only, appointment_date, start_time, end_time, duration_minutes, buffer_minutes, blocked_until,
                   status, source, customer_notes, internal_notes, expires_at, created_by, created_at, updated_at)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $codes->appointmentCode(), $customerId, $petId, $doctorId, $visitTypeId,
                isset($data['recurring_series_id']) ? (int)$data['recurring_series_id'] : null,
                $reminderOnly ? 1 : 0, $date, $startTime, minutes_to_time(time_to_minutes($startTime) + $duration),
                $duration, $buffer, minutes_to_time(time_to_minutes($startTime) + $duration + $buffer),
                $initialStatus, $source,
                $this->nullIfEmpty($data['customer_notes'] ?? null), $this->nullIfEmpty($data['internal_notes'] ?? null),
                $expiresAt, $actorId, $now, $now,
            ]);
            $appointmentId = (int)$this->pdo->lastInsertId();
            $this->insertHistory($appointmentId, null, $initialStatus, $actorId, $actorRole, 'ایجاد نوبت');
            Database::commit($this->pdo);
        } catch (\Throwable $e) {
            Database::rollBack($this->pdo);
            throw $e;
        }

        $row = $this->getAppointment($appointmentId);
        if ($row !== null) {
            $notifier = new NotificationService($this->pdo);
            $apptFa = jalali($row['appointment_date'], 'Y/m/d') . ' ساعت ' . fa_digits(substr((string)$row['start_time'], 0, 5));
            if ($initialStatus === 'pending') {
                $notifier->notifyDoctor($doctorId, 'appointment.pending', 'نوبت جدید در انتظار تأیید', 'برای ' . $apptFa . ' ثبت شده است.', '/doctor/appointments/' . $appointmentId, 'info');
            }
            $notifier->notifyCustomer($customerId, $initialStatus === 'pending' ? 'appointment.requested' : 'appointment.confirmed',
                $initialStatus === 'pending' ? 'درخواست نوبت ثبت شد' : 'نوبت شما ثبت شد',
                'نوبت شما در تاریخ ' . $apptFa . ' ثبت شد.', '/customer/appointments/' . $appointmentId, 'success');
            $this->logger?->log('booking', 'booking', 'appointment.created', 'ایجاد نوبت ' . $row['appointment_code'], 'success', 'info', [], 'appointment', $appointmentId);
        }
        return $row ?? [];
    }

    private function lockDoctorDay(int $doctorId, string $date): void
    {
        try {
            $ins = $this->pdo->prepare('INSERT INTO doctor_booking_locks (doctor_id, lock_date, created_at) VALUES (?, ?, ?)');
            $ins->execute([$doctorId, $date, date('Y-m-d H:i:s')]);
        } catch (\Throwable) {
            // Unique constraint: row already exists.
        }
        if (Database::driver($this->pdo) === 'mysql') {
            $stmt = $this->pdo->prepare('SELECT id FROM doctor_booking_locks WHERE doctor_id = ? AND lock_date = ? FOR UPDATE');
            $stmt->execute([$doctorId, $date]);
            $stmt->fetch();
        }
        // SQLite: BEGIN IMMEDIATE already holds the write lock.
    }

    /**
     * Admin-only reschedule (P11-T010): moves a pending/confirmed appointment to a
     * new date/time in one transaction, locking BOTH days in sorted order
     * (anti-deadlock). The appointment itself is excluded from blocker checks.
     * On any failure the transaction rolls back and the original slot is untouched.
     * Customer limits are not re-asserted: a move creates no new booking.
     */
    public function reschedule(int $appointmentId, string $newDate, string $newStartTime, int $actorId, string $actorRole, array $opts = []): array
    {
        if ($actorRole !== 'admin') {
            throw new RuntimeException('تغییر زمان نوبت فقط توسط مدیر انجام می‌شود.');
        }
        $newStartTime = $this->normalizeTime($newStartTime);
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $newDate) !== 1) {
            throw new RuntimeException('تاریخ جدید معتبر نیست.');
        }
        $current = $this->getAppointment($appointmentId);
        if ($current === null) {
            throw new RuntimeException('نوبت یافت نشد.');
        }
        $status = (string)$current['status'];
        if (!in_array($status, ['pending', 'confirmed'], true)) {
            throw new RuntimeException('فقط نوبت‌های در انتظار تأیید یا تأییدشده قابل تغییر زمان هستند.');
        }
        $oldDate = (string)$current['appointment_date'];
        if ($newDate === $oldDate && time_to_minutes($newStartTime) === time_to_minutes((string)$current['start_time'])) {
            throw new RuntimeException('زمان جدید با زمان فعلی نوبت یکسان است.');
        }
        $doctorId = (int)$current['doctor_id'];
        $duration = max(1, (int)$current['duration_minutes']);
        $buffer = max(0, (int)$current['buffer_minutes']);
        $reminderOnly = (int)$current['is_reminder_only'] === 1;
        $minNotice = (int)($opts['min_notice_minutes'] ?? $this->settings->int('booking.min_notice_minutes', 60));
        $newEnd = minutes_to_time(time_to_minutes($newStartTime) + $duration);
        $newBlocked = minutes_to_time(time_to_minutes($newStartTime) + $duration + $buffer);
        $expiresAt = null;
        if ($status === 'pending') {
            $startTs = strtotime($newDate . ' ' . $newStartTime);
            if ($startTs !== false) {
                $byHours = time() + $this->settings->int('booking.pending_expiry_hours', 24) * 3600;
                $byStart = $startTs - 2 * 3600;
                $expiresAt = date('Y-m-d H:i:s', min($byHours, $byStart));
            }
        }
        $now = date('Y-m-d H:i:s');
        Database::beginImmediate($this->pdo);
        try {
            $days = array_values(array_unique([$oldDate, $newDate]));
            sort($days, SORT_STRING);
            foreach ($days as $day) {
                $this->lockDoctorDay($doctorId, $day);
            }
            $this->expirePending($doctorId, $oldDate);
            $this->expirePending($doctorId, $newDate);
            $check = $this->pdo->prepare('SELECT status FROM appointments WHERE id = ?');
            $check->execute([$appointmentId]);
            if ((string)$check->fetchColumn() !== $status) {
                throw new RuntimeException('وضعیت نوبت در همین لحظه تغییر کرده است؛ صفحه را تازه‌سازی کنید.');
            }
            if (!$reminderOnly) {
                $slots = $this->availability($doctorId, $newDate, $duration, $buffer, $minNotice, null, $appointmentId);
                $free = false;
                foreach ($slots as $slot) {
                    if (time_to_minutes((string)$slot['start']) === time_to_minutes($newStartTime)) {
                        $free = true;
                        break;
                    }
                }
                if (!$free) {
                    throw new RuntimeException('این زمان آزاد نیست؛ ممکن است پر شده باشد یا خارج از ساعات کاری باشد. زمان دیگری انتخاب کنید.');
                }
            }
            $upd = $this->pdo->prepare(
                'UPDATE appointments SET appointment_date = ?, start_time = ?, end_time = ?, blocked_until = ?, expires_at = ?, updated_at = ?
                 WHERE id = ? AND status = ?'
            );
            $upd->execute([$newDate, $newStartTime, $newEnd, $newBlocked, $expiresAt, $now, $appointmentId, $status]);
            if ($upd->rowCount() === 0) {
                throw new RuntimeException('وضعیت نوبت در همین لحظه تغییر کرده است؛ صفحه را تازه‌سازی کنید.');
            }
            $reason = 'تغییر زمان نوبت از ' . jalali($oldDate, 'Y/m/d') . ' ساعت ' . fa_digits(substr((string)$current['start_time'], 0, 5))
                . ' به ' . jalali($newDate, 'Y/m/d') . ' ساعت ' . fa_digits(substr($newStartTime, 0, 5));
            $this->insertHistory($appointmentId, $status, $status, $actorId, $actorRole, $reason);
            Database::commit($this->pdo);
        } catch (\Throwable $e) {
            Database::rollBack($this->pdo);
            throw $e;
        }

        $row = $this->getAppointment($appointmentId);
        if ($row !== null) {
            $notifier = new NotificationService($this->pdo);
            $apptFa = jalali($newDate, 'Y/m/d') . ' ساعت ' . fa_digits(substr($newStartTime, 0, 5));
            $notifier->notifyCustomer((int)$row['customer_id'], 'appointment.rescheduled', 'تغییر زمان نوبت',
                'زمان نوبت شما به ' . $apptFa . ' تغییر کرد.', '/customer/appointments/' . $appointmentId, 'info');
            $notifier->notifyDoctor($doctorId, 'appointment.rescheduled', 'تغییر زمان نوبت',
                'نوبت ' . $row['appointment_code'] . ' به ' . $apptFa . ' منتقل شد.', '/doctor/appointments/' . $appointmentId, 'info');
            $this->logger?->log('booking', 'booking', 'appointment.rescheduled', 'تغییر زمان نوبت ' . $row['appointment_code'], 'success', 'info', [], 'appointment', $appointmentId);
        }
        return $row ?? [];
    }

    private function assertBookingLimits(int $customerId, string $date): void
    {
        $today = date('Y-m-d');
        $inList = "'" . implode("','", self::COUNTING_STATUSES) . "'";
        // Active limits (future + today pending/confirmed/in_progress)
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) FROM appointments WHERE customer_id = ? AND is_reminder_only = 0
             AND status IN ('pending','confirmed','in_progress') AND appointment_date >= ?"
        );
        $stmt->execute([$customerId, $today]);
        if ((int)$stmt->fetchColumn() >= $this->settings->int('booking.max_active_per_customer', 5)) {
            throw new RuntimeException('سقف تعداد رزروهای فعال شما تکمیل شده است.');
        }
        // Daily
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) FROM appointments WHERE customer_id = ? AND is_reminder_only = 0 AND appointment_date = ? AND status IN ({$inList})"
        );
        $stmt->execute([$customerId, $date]);
        if ((int)$stmt->fetchColumn() >= $this->settings->int('booking.max_daily_per_customer', 3)) {
            throw new RuntimeException('سقف رزرو روزانه شما برای این تاریخ تکمیل شده است.');
        }
        // Weekly (Saturday..Friday containing $date)
        $satIdx = Jalali::weekdaySaturdayFirst($date);
        $weekStart = date('Y-m-d', strtotime($date . ' -' . $satIdx . ' days'));
        $weekEnd = date('Y-m-d', strtotime($weekStart . ' +6 days'));
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) FROM appointments WHERE customer_id = ? AND is_reminder_only = 0
             AND appointment_date BETWEEN ? AND ? AND status IN ({$inList})"
        );
        $stmt->execute([$customerId, $weekStart, $weekEnd]);
        if ((int)$stmt->fetchColumn() >= $this->settings->int('booking.max_weekly_per_customer', 7)) {
            throw new RuntimeException('سقف رزرو هفتگی شما تکمیل شده است.');
        }
    }

    /** @return array<string,mixed>|null */
    public function getAppointment(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT a.*, vt.name_fa AS visit_type_name,
                    c.first_name AS customer_first_name, c.last_name AS customer_last_name, c.customer_code,
                    p.name AS pet_name, p.pet_code,
                    d.first_name AS doctor_first_name, d.last_name AS doctor_last_name, d.specialty AS doctor_specialty
             FROM appointments a
             JOIN visit_types vt ON vt.id = a.visit_type_id
             JOIN customers c ON c.id = a.customer_id
             JOIN pets p ON p.id = a.pet_id
             JOIN doctors d ON d.id = a.doctor_id
             WHERE a.id = ?'
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    public function canView(Auth $auth, array $appointment): bool
    {
        if ($this->policy->isAdmin($auth)) {
            return true;
        }
        if ($auth->hasRole('doctor')) {
            return $auth->doctorId() === (int)$appointment['doctor_id'];
        }
        if ($auth->hasRole('customer')) {
            return $auth->customerId() === (int)$appointment['customer_id'];
        }
        return false;
    }

    /**
     * Status transition with role + lead-time rules. $actorRole: admin|doctor|customer|system
     * Completion goes through MedicalService (which calls applyStatus internally) - here completed is rejected.
     */
    public function transition(int $appointmentId, string $toStatus, int $actorId, string $actorRole, ?string $reason = null): array
    {
        $appointment = $this->getAppointment($appointmentId);
        if ($appointment === null) {
            throw new RuntimeException('نوبت یافت نشد.');
        }
        $from = (string)$appointment['status'];
        $allowed = [
            'pending' => ['confirmed', 'rejected', 'cancelled', 'expired'],
            'confirmed' => ['in_progress', 'cancelled', 'no_show'],
            'in_progress' => [],
        ];
        if (!in_array($toStatus, $allowed[$from] ?? [], true)) {
            throw new RuntimeException('تغییر وضعیت از «' . $from . '» به «' . $toStatus . '» مجاز نیست.');
        }
        $isDoctorOwner = $actorRole === 'doctor' && $appointment['doctor_id'] !== null && $this->isDoctorActor($actorId, (int)$appointment['doctor_id']);
        $isStaff = $actorRole === 'admin' || $isDoctorOwner;
        if ($actorRole === 'customer') {
            if ($toStatus !== 'cancelled') {
                throw new RuntimeException('مشتری فقط می‌تواند نوبت خود را لغو کند.');
            }
            $leadHours = $this->settings->int('booking.customer_cancel_lead_hours', 6);
            $startTs = strtotime($appointment['appointment_date'] . ' ' . $appointment['start_time']);
            if ($startTs !== false && $startTs - time() < $leadHours * 3600) {
                throw new RuntimeException('مهلت لغو نوبت گذشته است (حداقل ' . $leadHours . ' ساعت قبل از نوبت). برای لغو با کلینیک تماس بگیرید.');
            }
        } elseif ($actorRole === 'system') {
            if ($toStatus !== 'expired') {
                throw new RuntimeException('سیستم فقط می‌تواند نوبت را منقضی کند.');
            }
        } elseif (!$isStaff) {
            throw new RuntimeException('شما مجاز به این تغییر وضعیت نیستید.');
        }
        if ($toStatus === 'expired' && $actorRole !== 'system' && $actorRole !== 'admin') {
            throw new RuntimeException('انقضای نوبت فقط توسط سیستم انجام می‌شود.');
        }
        $now = date('Y-m-d H:i:s');
        $stmt = $this->pdo->prepare(
            'UPDATE appointments SET status = ?, cancellation_reason = CASE WHEN ? IS NOT NULL THEN ? ELSE cancellation_reason END,
             cancelled_by = CASE WHEN ? IN (\'cancelled\',\'rejected\') THEN ? ELSE cancelled_by END,
             cancelled_by_role = CASE WHEN ? IN (\'cancelled\',\'rejected\') THEN ? ELSE cancelled_by_role END,
             updated_at = ? WHERE id = ? AND status = ?'
        );
        $stmt->execute([$toStatus, $reason, $reason, $toStatus, $actorId, $toStatus, $actorRole, $now, $appointmentId, $from]);
        if ($stmt->rowCount() === 0) {
            throw new RuntimeException('وضعیت نوبت در همین لحظه تغییر کرده است؛ صفحه را تازه‌سازی کنید.');
        }
        $this->insertHistory($appointmentId, $from, $toStatus, $actorId === 0 ? null : $actorId, $actorRole, $reason);
        $notifier = new NotificationService($this->pdo);
        $apptFa = jalali($appointment['appointment_date'], 'Y/m/d') . ' ساعت ' . fa_digits(substr((string)$appointment['start_time'], 0, 5));
        $titles = [
            'confirmed' => ['نوبت تأیید شد', 'نوبت شما در تاریخ ' . $apptFa . ' تأیید شد.'],
            'rejected' => ['نوبت رد شد', 'متأسفانه نوبت شما در تاریخ ' . $apptFa . ' تأیید نشد.' . ($reason ? ' دلیل: ' . $reason : '')],
            'cancelled' => ['نوبت لغو شد', 'نوبت شما در تاریخ ' . $apptFa . ' لغو شد.' . ($reason ? ' دلیل: ' . $reason : '')],
            'no_show' => ['عدم حضور ثبت شد', 'برای نوبت ' . $apptFa . ' عدم حضور ثبت شد.'],
            'in_progress' => ['ویزیت شروع شد', 'ویزیت نوبت ' . $apptFa . ' در حال انجام است.'],
        ];
        if (isset($titles[$toStatus])) {
            [$t, $b] = $titles[$toStatus];
            $severity = in_array($toStatus, ['rejected', 'cancelled'], true) ? 'warning' : 'success';
            if ($actorRole === 'customer') {
                $notifier->notifyDoctor((int)$appointment['doctor_id'], 'appointment.cancelled', $t, $b, '/doctor/appointments/' . $appointmentId, 'warning');
            } else {
                $notifier->notifyCustomer((int)$appointment['customer_id'], 'appointment.' . $toStatus, $t, $b, '/customer/appointments/' . $appointmentId, $severity);
                if ($actorRole === 'admin') {
                    $notifier->notifyDoctor((int)$appointment['doctor_id'], 'appointment.' . $toStatus, $t, $b, '/doctor/appointments/' . $appointmentId, $severity);
                }
            }
        }
        $this->logger?->log('booking', 'booking', 'appointment.' . $toStatus, 'تغییر وضعیت نوبت به ' . $toStatus, 'success', 'info', [], 'appointment', $appointmentId);
        $updated = $this->getAppointment($appointmentId);
        return $updated ?? [];
    }

    private function isDoctorActor(int $actorUserId, int $doctorId): bool
    {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM doctors WHERE id = ? AND user_id = ?');
        $stmt->execute([$doctorId, $actorUserId]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function insertHistory(int $appointmentId, ?string $from, string $to, ?int $changedBy, string $changedByRole, ?string $reason = null): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO appointment_status_history (appointment_id, from_status, to_status, changed_by, changed_by_role, reason, changed_at)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([$appointmentId, $from, $to, $changedBy, $changedByRole, $reason, date('Y-m-d H:i:s')]);
    }

    /** @return list<array<string,mixed>> status history rows */
    public function statusHistory(int $appointmentId): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM appointment_status_history WHERE appointment_id = ? ORDER BY id');
        $stmt->execute([$appointmentId]);
        return $stmt->fetchAll();
    }

    /**
     * Scoped list.
     * @param array<string,mixed> $filters status,date_from,date_to,doctor_id,customer_id,pet_id,search
     * @return array{rows:list<array<string,mixed>>,total:int}
     */
    public function listFor(Auth $auth, array $filters, int $offset, int $limit): array
    {
        $this->expirePending();
        $where = ['1 = 1'];
        $params = [];
        if ($auth->hasRole('doctor')) {
            $where[] = 'a.doctor_id = ?';
            $params[] = $auth->doctorId();
        } elseif ($auth->hasRole('customer')) {
            $where[] = 'a.customer_id = ?';
            $params[] = $auth->customerId();
        }
        if (!empty($filters['status'])) {
            $where[] = 'a.status = ?';
            $params[] = $filters['status'];
        }
        if (!empty($filters['date_from'])) {
            $where[] = 'a.appointment_date >= ?';
            $params[] = $filters['date_from'];
        }
        if (!empty($filters['date_to'])) {
            $where[] = 'a.appointment_date <= ?';
            $params[] = $filters['date_to'];
        }
        if (!empty($filters['doctor_id'])) {
            $where[] = 'a.doctor_id = ?';
            $params[] = (int)$filters['doctor_id'];
        }
        if (!empty($filters['customer_id'])) {
            $where[] = 'a.customer_id = ?';
            $params[] = (int)$filters['customer_id'];
        }
        if (!empty($filters['pet_id'])) {
            $where[] = 'a.pet_id = ?';
            $params[] = (int)$filters['pet_id'];
        }
        if (!empty($filters['search'])) {
            $like = '%' . $filters['search'] . '%';
            $where[] = '(a.appointment_code LIKE ? OR p.name LIKE ? OR c.first_name LIKE ? OR c.last_name LIKE ?)';
            array_push($params, $like, $like, $like, $like);
        }
        $whereSql = implode(' AND ', $where);
        $join = 'FROM appointments a JOIN customers c ON c.id = a.customer_id JOIN pets p ON p.id = a.pet_id
                 JOIN doctors d ON d.id = a.doctor_id JOIN visit_types vt ON vt.id = a.visit_type_id';
        $countStmt = $this->pdo->prepare('SELECT COUNT(*) ' . $join . ' WHERE ' . $whereSql);
        $countStmt->execute($params);
        $total = (int)$countStmt->fetchColumn();
        $stmt = $this->pdo->prepare(
            'SELECT a.*, vt.name_fa AS visit_type_name, c.first_name AS customer_first_name, c.last_name AS customer_last_name,
                    c.customer_code, p.name AS pet_name, p.pet_code, d.first_name AS doctor_first_name,
                    d.last_name AS doctor_last_name, d.specialty AS doctor_specialty '
            . $join . ' WHERE ' . $whereSql
            . ' ORDER BY a.appointment_date DESC, a.start_time DESC LIMIT ' . (int)$limit . ' OFFSET ' . (int)$offset
        );
        $stmt->execute($params);
        return ['rows' => $stmt->fetchAll(), 'total' => $total];
    }

    /**
     * Create a recurring series. Supported: weekly, every_n_weeks, custom_days, monthly_jalali, every_n_months_jalali, yearly_jalali.
     * conflict_policy: skip (default) | shift_next_available | fail_series
     * @param array<string,mixed> $data @param array<string,mixed> $opts forwarded to createAppointment
     * @return array{series:array<string,mixed>, created:list<array<string,mixed>>, skipped:list<string>}
     */
    public function createRecurring(array $data, int $actorId, string $actorRole, array $opts = []): array
    {
        $dates = $this->recurrenceDates($data);
        $policy = (string)($data['conflict_policy'] ?? 'skip');
        $now = date('Y-m-d H:i:s');
        $stmt = $this->pdo->prepare(
            'INSERT INTO recurring_appointment_series (customer_id, pet_id, doctor_id, visit_type_id, series_mode, recurrence_type,
               interval_value, anchor_jalali_day, start_date, end_date, max_occurrences, preferred_start_time, conflict_policy,
               max_shift_days, status, notes, created_by, created_at, updated_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $startTime = $this->normalizeTime((string)$data['preferred_start_time']);
        $stmt->execute([
            (int)$data['customer_id'], (int)$data['pet_id'], (int)$data['doctor_id'], (int)$data['visit_type_id'],
            ($data['series_mode'] ?? 'confirmed_booking') === 'reminder_only' ? 'reminder_only' : 'confirmed_booking',
            $data['recurrence_type'], (int)($data['interval_value'] ?? 1),
            isset($data['anchor_jalali_day']) && $data['anchor_jalali_day'] !== '' ? (int)$data['anchor_jalali_day'] : null,
            $data['start_date'], $this->nullIfEmpty($data['end_date'] ?? null),
            isset($data['max_occurrences']) && $data['max_occurrences'] !== '' ? min(52, (int)$data['max_occurrences']) : null,
            $startTime, in_array($policy, ['skip', 'shift_next_available', 'fail_series'], true) ? $policy : 'skip',
            (int)($data['max_shift_days'] ?? 7),
            'active', $this->nullIfEmpty($data['notes'] ?? null), $actorId, $now, $now,
        ]);
        $seriesId = (int)$this->pdo->lastInsertId();
        $reminderOnly = ($data['series_mode'] ?? '') === 'reminder_only';
        $created = [];
        $skipped = [];
        $singleOpts = $opts;
        $singleOpts['source'] = $opts['source'] ?? 'recurring';
        $singleOpts['initial_status'] = 'confirmed';
        try {
            foreach ($dates as $date) {
                $attemptDate = $date;
                $booked = null;
                $lastError = null;
                $maxShift = $policy === 'shift_next_available' ? (int)($data['max_shift_days'] ?? 7) : 0;
                for ($shift = 0; $shift <= $maxShift; $shift++) {
                    try {
                        $booked = $this->createAppointment([
                            'customer_id' => $data['customer_id'], 'pet_id' => $data['pet_id'], 'doctor_id' => $data['doctor_id'],
                            'visit_type_id' => $data['visit_type_id'], 'appointment_date' => $attemptDate, 'start_time' => $startTime,
                            'customer_notes' => $data['customer_notes'] ?? null, 'internal_notes' => $data['internal_notes'] ?? null,
                            'is_reminder_only' => $reminderOnly, 'recurring_series_id' => $seriesId,
                        ], $actorId, $actorRole, $singleOpts);
                        break;
                    } catch (RuntimeException $e) {
                        $lastError = $e;
                        $attemptDate = date('Y-m-d', strtotime($attemptDate . ' +1 day'));
                    }
                }
                if ($booked === null) {
                    if ($policy === 'fail_series') {
                        throw new RuntimeException('یکی از رخدادهای سری قابل ثبت نیست (' . $date . '): ' . ($lastError?->getMessage() ?? ''));
                    }
                    $skipped[] = $date;
                    continue;
                }
                $created[] = $booked;
            }
        } catch (\Throwable $e) {
            // Compensate: cancel created occurrences and soft-delete the series.
            foreach ($created as $appt) {
                try {
                    $this->transition((int)$appt['id'], 'cancelled', $actorId, $actorRole, 'لغو سری دوره‌ای به علت خطا');
                } catch (\Throwable) {
                }
            }
            $this->pdo->prepare('UPDATE recurring_appointment_series SET status = \'cancelled\', deleted_at = ?, updated_at = ? WHERE id = ?')
                ->execute([date('Y-m-d H:i:s'), date('Y-m-d H:i:s'), $seriesId]);
            throw $e;
        }
        $seriesStmt = $this->pdo->prepare('SELECT * FROM recurring_appointment_series WHERE id = ?');
        $seriesStmt->execute([$seriesId]);
        $series = $seriesStmt->fetch();
        return ['series' => $series === false ? [] : $series, 'created' => $created, 'skipped' => $skipped];
    }

    /** @param array<string,mixed> $data @return list<string> Gregorian dates (unique, sorted) */
    public function recurrenceDates(array $data): array
    {
        $type = (string)$data['recurrence_type'];
        $interval = max(1, (int)($data['interval_value'] ?? 1));
        $start = (string)$data['start_date'];
        $end = isset($data['end_date']) && $data['end_date'] !== '' ? (string)$data['end_date'] : null;
        $max = isset($data['max_occurrences']) && $data['max_occurrences'] !== '' ? min(52, (int)$data['max_occurrences']) : 52;
        $dates = [];
        if (in_array($type, ['weekly', 'every_n_weeks'], true)) {
            $current = $start;
            while (count($dates) < $max) {
                if ($end !== null && $current > $end) {
                    break;
                }
                $dates[] = $current;
                $current = date('Y-m-d', strtotime($current . ' +' . ($interval * 7) . ' days'));
            }
            return $dates;
        }
        if ($type === 'custom_days') {
            $current = $start;
            while (count($dates) < $max) {
                if ($end !== null && $current > $end) {
                    break;
                }
                $dates[] = $current;
                $current = date('Y-m-d', strtotime($current . ' +' . $interval . ' days'));
            }
            return $dates;
        }
        if (in_array($type, ['monthly_jalali', 'every_n_months_jalali', 'yearly_jalali'], true)) {
            $j = Jalali::toJalaali((int)substr($start, 0, 4), (int)substr($start, 5, 2), (int)substr($start, 8, 2));
            $anchor = isset($data['anchor_jalali_day']) && $data['anchor_jalali_day'] !== '' ? (int)$data['anchor_jalali_day'] : $j['jd'];
            $jm = $j['jm'];
            $stepMonths = $type === 'yearly_jalali' ? 12 : $interval;
            while (count($dates) < $max) {
                $day = min($anchor, Jalali::monthLength($j['jy'], $jm));
                $greg = Jalali::jalaliToGregorianString($j['jy'], $jm, $day);
                if ($end !== null && $greg > $end) {
                    break;
                }
                if ($greg >= $start) {
                    $dates[] = $greg;
                }
                $jm += $stepMonths;
                while ($jm > 12) {
                    $jm -= 12;
                    $j['jy']++;
                }
                if ($j['jy'] > $j['jy'] + 0 && $dates === [] && count($dates) >= $max) {
                    break;
                }
                // Safety guard against infinite loops when start is far in the past.
                if (count($dates) >= $max) {
                    break;
                }
            }
            return array_values(array_unique($dates));
        }
        throw new RuntimeException('نوع تکرار پشتیبانی نمی‌شود.');
    }

    public function cancelSeries(int $seriesId, int $actorId, string $actorRole, ?string $reason = null): int
    {
        $stmt = $this->pdo->prepare("SELECT id FROM appointments WHERE recurring_series_id = ? AND status IN ('pending','confirmed') AND appointment_date >= ?");
        $stmt->execute([$seriesId, date('Y-m-d')]);
        $ids = array_column($stmt->fetchAll(), 'id');
        $cancelled = 0;
        foreach ($ids as $id) {
            try {
                $this->transition((int)$id, 'cancelled', $actorId, $actorRole, $reason ?? 'لغو سری دوره‌ای');
                $cancelled++;
            } catch (\Throwable) {
            }
        }
        $now = date('Y-m-d H:i:s');
        $this->pdo->prepare("UPDATE recurring_appointment_series SET status = 'cancelled', deleted_at = ?, updated_at = ? WHERE id = ?")
            ->execute([$now, $now, $seriesId]);
        return $cancelled;
    }

    /** @return list<array<string,mixed>> */
    public function seriesList(Auth $auth): array
    {
        $sql = 'SELECT s.*, c.first_name AS customer_first_name, c.last_name AS customer_last_name,
                       p.name AS pet_name, d.first_name AS doctor_first_name, d.last_name AS doctor_last_name
                FROM recurring_appointment_series s
                JOIN customers c ON c.id = s.customer_id JOIN pets p ON p.id = s.pet_id JOIN doctors d ON d.id = s.doctor_id
                WHERE s.deleted_at IS NULL';
        $params = [];
        if ($auth->hasRole('doctor')) {
            $sql .= ' AND s.doctor_id = ?';
            $params[] = $auth->doctorId();
        } elseif ($auth->hasRole('customer')) {
            $sql .= ' AND s.customer_id = ?';
            $params[] = $auth->customerId();
        }
        $sql .= ' ORDER BY s.id DESC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /** Appointment counts per Gregorian date in a Jalali month (for calendar grids). */
    public function calendarCounts(int $jy, int $jm, ?int $doctorId = null, ?int $customerId = null): array
    {
        $start = Jalali::jalaliToGregorianString($jy, $jm, 1);
        $nextJm = $jm === 12 ? 1 : $jm + 1;
        $nextJy = $jm === 12 ? $jy + 1 : $jy;
        $endExclusive = Jalali::jalaliToGregorianString($nextJy, $nextJm, 1);
        $sql = "SELECT appointment_date, COUNT(*) AS c FROM appointments
                WHERE appointment_date >= ? AND appointment_date < ? AND status NOT IN ('cancelled','rejected','expired')";
        $params = [$start, $endExclusive];
        if ($doctorId !== null) {
            $sql .= ' AND doctor_id = ?';
            $params[] = $doctorId;
        }
        if ($customerId !== null) {
            $sql .= ' AND customer_id = ?';
            $params[] = $customerId;
        }
        $sql .= ' GROUP BY appointment_date';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        $map = [];
        foreach ($stmt->fetchAll() as $r) {
            $map[(string)$r['appointment_date']] = (int)$r['c'];
        }
        return $map;
    }

    public function findDoctor(int $doctorId): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM doctors WHERE id = ? AND deleted_at IS NULL');
        $stmt->execute([$doctorId]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    public function findVisitType(int $visitTypeId): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM visit_types WHERE id = ? AND deleted_at IS NULL AND is_active = 1');
        $stmt->execute([$visitTypeId]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    private function normalizeTime(string $time): string
    {
        $time = trim($time);
        if (preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $time) === 1) {
            return $time . ':00';
        }
        if (preg_match('/^([01]\d|2[0-3]):[0-5]\d:[0-5]\d$/', $time) === 1) {
            return $time;
        }
        throw new RuntimeException('زمان شروع معتبر نیست.');
    }

    private function nullIfEmpty(mixed $v): ?string
    {
        $s = trim((string)($v ?? ''));
        return $s === '' ? null : $s;
    }
}
