<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Core\HttpException;
use App\Core\Settings;
use App\Support\Jalali;

/**
 * Availability + appointment booking engine.
 *
 * Concurrency: bookings run in a transaction with a doctor-row lock on MySQL
 * (SELECT ... FOR UPDATE) and BEGIN IMMEDIATE on SQLite; conflicts are always
 * re-checked inside the transaction.
 */
final class BookingService
{
    public const ACTIVE_STATUSES = ['pending', 'confirmed', 'in_progress'];
    public const TERMINAL_STATUSES = ['completed', 'cancelled', 'rejected', 'no_show', 'expired'];

    /** @var array<string,array<int,string>> */
    private const TRANSITIONS = [
        'pending' => ['confirmed', 'rejected', 'cancelled', 'expired'],
        'confirmed' => ['in_progress', 'completed', 'cancelled', 'no_show'],
        'in_progress' => ['completed', 'cancelled'],
        'completed' => [],
        'cancelled' => [],
        'rejected' => [],
        'no_show' => [],
        'expired' => [],
    ];

    /** @var array<string,array<int,string>> role → allowed target statuses */
    private const ROLE_TRANSITIONS = [
        'admin' => ['confirmed', 'rejected', 'cancelled', 'in_progress', 'completed', 'no_show', 'expired'],
        'doctor' => ['confirmed', 'rejected', 'cancelled', 'in_progress', 'completed', 'no_show'],
        'customer' => ['cancelled'],
        // Automated cron maintenance (expiry / end-of-day closure).
        'system' => ['expired', 'no_show'],
    ];

    public function __construct(
        private Database $db,
        private Settings $settings
    ) {
    }

    /**
     * @return array<int,array{start:string,end:string,blocked_until:string,start_minute:int,label:string}>
     */
    public function availableSlots(int $doctorId, string $isoDate, int $visitTypeId, ?int $ignoreAppointmentId = null): array
    {
        $visitType = $this->db->first('SELECT * FROM visit_types WHERE id = ? AND is_active = 1', [$visitTypeId]);
        $doctor = $this->db->first('SELECT * FROM doctors WHERE id = ? AND is_active = 1 AND deleted_at IS NULL', [$doctorId]);

        if ($visitType === null || $doctor === null) {
            return [];
        }

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $isoDate)) {
            return [];
        }

        $today = local_today();
        if ($isoDate < $today) {
            return [];
        }

        $weekday = self::weekdayIndex($isoDate);
        $window = $this->openingWindow($isoDate, $weekday);

        if ($window === null) {
            return [];
        }

        if ($this->doctorOnLeave($doctorId, $isoDate)) {
            return [];
        }

        $schedule = $this->db->first(
            'SELECT * FROM doctor_schedules WHERE doctor_id = ? AND weekday = ? AND is_active = 1',
            [$doctorId, $weekday]
        );

        if ($schedule === null) {
            return [];
        }

        $duration = $this->effectiveDuration($visitType, $schedule);
        $buffer = max(0, (int) $visitType['buffer_minutes']);
        $start = max(time_to_minutes((string) $schedule['start_time']), $window[0]);
        $end = min(time_to_minutes((string) $schedule['end_time']), $window[1]);

        if ($end - $start < $duration) {
            return [];
        }

        $booked = $this->bookedIntervals($doctorId, $isoDate, $ignoreAppointmentId);
        $minNotice = max(0, $this->settings->int('min_notice_minutes', 60));
        $maxAdvance = max(1, $this->settings->int('max_advance_days', 60));
        $nowMinutes = (int) local_now()->format('G') * 60 + (int) local_now()->format('i');

        $limitDate = local_now()->modify('+' . $maxAdvance . ' days')->format('Y-m-d');
        if ($isoDate > $limitDate) {
            return [];
        }

        $slots = [];
        $step = $duration + $buffer;
        $cursor = $start;

        while ($cursor + $duration <= $end) {
            $blockedUntil = min($end, $cursor + $duration + $buffer);

            if ($isoDate === $today && $cursor < $nowMinutes + $minNotice) {
                $cursor += $step;
                continue;
            }

            $conflict = false;
            foreach ($booked as $interval) {
                if ($cursor < $interval['blocked_until'] && $interval['start'] < $blockedUntil) {
                    $conflict = true;
                    break;
                }
            }

            if (!$conflict) {
                $slots[] = [
                    'start' => minutes_to_time($cursor),
                    'end' => minutes_to_time($cursor + $duration),
                    'blocked_until' => minutes_to_time($blockedUntil),
                    'start_minute' => $cursor,
                    'label' => fa_num(minutes_to_time($cursor)) . ' تا ' . fa_num(minutes_to_time($cursor + $duration)),
                ];
            }

            $cursor += $step;
        }

        return $slots;
    }

    /**
     * Creates an appointment after validating ownership, business rules and conflicts.
     *
     * @param array{customer_id:int,pet_id:int,doctor_id:int,visit_type_id:int,appointment_date:string,start_time:string,customer_notes?:string,internal_notes?:string} $data
     * @param array{user_id:int,roles:array<int,string>,permissions?:array<int,string>,doctor_id?:?int,customer_id?:?int} $actor
     * @return array<string,mixed>
     */
    public function book(array $data, array $actor, string $source = 'admin_panel'): array
    {
        $date = $this->normalizeDate($data['appointment_date'] ?? '');
        $startInput = substr(trim((string) ($data['start_time'] ?? '')), 0, 5) . ':00';

        if ($date === null || preg_match('/^[0-2][0-9]:[0-5][0-9]:00$/', $startInput) !== 1) {
            throw HttpException::unprocessable('تاریخ یا ساعت نوبت معتبر نیست.');
        }

        $customer = $this->db->first(
            'SELECT * FROM customers WHERE id = ? AND is_active = 1 AND deleted_at IS NULL',
            [(int) ($data['customer_id'] ?? 0)]
        );
        $pet = $this->db->first(
            'SELECT * FROM pets WHERE id = ? AND customer_id = ? AND is_active = 1 AND deleted_at IS NULL',
            [(int) ($data['pet_id'] ?? 0), (int) ($data['customer_id'] ?? 0)]
        );
        $doctor = $this->db->first(
            'SELECT * FROM doctors WHERE id = ? AND is_active = 1 AND deleted_at IS NULL',
            [(int) ($data['doctor_id'] ?? 0)]
        );
        $visitType = $this->db->first(
            'SELECT * FROM visit_types WHERE id = ? AND is_active = 1',
            [(int) ($data['visit_type_id'] ?? 0)]
        );

        if ($customer === null) {
            throw HttpException::unprocessable('مشتری انتخابی معتبر نیست.');
        }

        if ($pet === null) {
            throw HttpException::unprocessable('حیوان انتخابی متعلق به این مشتری نیست.');
        }

        if ($doctor === null) {
            throw HttpException::unprocessable('پزشک انتخابی معتبر نیست.');
        }

        if ($visitType === null) {
            throw HttpException::unprocessable('نوع مراجعه معتبر نیست.');
        }

        if ($this->isCustomerOnly($actor)) {
            $ownCustomerId = $actor['customer_id'] ?? null;
            if ($ownCustomerId === null || (int) $ownCustomerId !== (int) $customer['id']) {
                throw HttpException::forbidden('ثبت نوبت برای این مشتری مجاز نیست.');
            }
        }

        $weekday = self::weekdayIndex($date);
        $window = $this->openingWindow($date, $weekday);

        if ($window === null) {
            throw HttpException::conflict('کلینیک در این تاریخ تعطیل است.');
        }

        if ($this->doctorOnLeave((int) $doctor['id'], $date)) {
            throw HttpException::conflict('پزشک در این تاریخ در دسترس نیست.');
        }

        $schedule = $this->db->first(
            'SELECT * FROM doctor_schedules WHERE doctor_id = ? AND weekday = ? AND is_active = 1',
            [(int) $doctor['id'], $weekday]
        );

        if ($schedule === null) {
            throw HttpException::conflict('پزشک در این روز شیفت کاری ندارد.');
        }

        $startMinute = time_to_minutes($startInput);
        $duration = $this->effectiveDuration($visitType, $schedule);
        $buffer = max(0, (int) $visitType['buffer_minutes']);
        $endMinute = $startMinute + $duration;
        $blockedUntilMinute = $endMinute + $buffer;

        $scheduleStart = max(time_to_minutes((string) $schedule['start_time']), $window[0]);
        $scheduleEnd = min(time_to_minutes((string) $schedule['end_time']), $window[1]);

        if ($startMinute < $scheduleStart || $endMinute > $scheduleEnd) {
            throw HttpException::conflict('این ساعت خارج از بازه کاری پزشک است.');
        }

        $this->assertNoticeWindow($date, $startMinute, $actor);

        $initialStatus = $source === 'customer_panel'
            ? ($this->settings->bool('auto_confirm_customer_bookings', false) ? 'confirmed' : 'pending')
            : 'confirmed';

        $expiresAt = null;
        if ($initialStatus === 'pending') {
            $hours = max(1, $this->settings->int('pending_expiry_hours', 24));
            $expiresAt = local_now()->modify('+' . $hours . ' hours')->setTimezone(new \DateTimeZone('UTC'))->format('Y-m-d H:i:s');
        }

        return $this->db->transaction(function (Database $db) use (
            $data,
            $actor,
            $source,
            $customer,
            $pet,
            $doctor,
            $visitType,
            $date,
            $startInput,
            $duration,
            $buffer,
            $endMinute,
            $blockedUntilMinute,
            $initialStatus,
            $expiresAt
        ): array {
            // Serialize bookings per doctor (MySQL row lock; SQLite already holds the write lock).
            if (!$db->isSqlite()) {
                $db->first('SELECT id FROM doctors WHERE id = ? FOR UPDATE', [(int) $doctor['id']]);
            }

            $this->expirePendingFor((int) $doctor['id'], $date);

            if ($this->hasDoctorConflict((int) $doctor['id'], $date, $startInput, minutes_to_time($blockedUntilMinute))) {
                throw HttpException::conflict('این بازه زمانی قبلاً رزرو شده است. لطفاً ساعت دیگری انتخاب کنید.');
            }

            if ($this->hasPetConflict((int) $pet['id'], $date, $startInput, minutes_to_time($blockedUntilMinute))) {
                throw HttpException::conflict('برای این حیوان در این بازه نوبت فعال دیگری ثبت شده است.');
            }

            $now = gmdate('Y-m-d H:i:s');
            $id = $db->insert('appointments', [
                'appointment_code' => 'TMP-' . bin2hex(random_bytes(8)),
                'customer_id' => (int) $customer['id'],
                'pet_id' => (int) $pet['id'],
                'doctor_id' => (int) $doctor['id'],
                'visit_type_id' => (int) $visitType['id'],
                'appointment_date' => $date,
                'start_time' => $startInput,
                'end_time' => minutes_to_time($endMinute) . ':00',
                'duration_minutes' => $duration,
                'buffer_minutes' => $buffer,
                'blocked_until' => minutes_to_time($blockedUntilMinute) . ':00',
                'status' => $initialStatus,
                'source' => $source,
                'customer_notes' => $data['customer_notes'] ?? null,
                'internal_notes' => $data['internal_notes'] ?? null,
                'expires_at' => $expiresAt,
                'created_by' => (int) $actor['user_id'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $jalaliYear = Jalali::fromIsoDate($date)[0] ?? (int) date('Y');
            $code = sprintf('APT-%d-%06d', $jalaliYear, $id);
            $db->update('appointments', ['appointment_code' => $code], ['id' => $id]);

            $db->insert('appointment_status_history', [
                'appointment_id' => $id,
                'from_status' => null,
                'to_status' => $initialStatus,
                'changed_by' => (int) $actor['user_id'],
                'reason' => 'ایجاد نوبت',
                'created_at' => $now,
            ]);

            $db->insert('activity_logs', [
                'user_id' => (int) $actor['user_id'],
                'channel' => 'booking',
                'action' => 'appointment.created',
                'entity_type' => 'appointment',
                'entity_id' => $id,
                'description' => 'ثبت نوبت ' . $code,
                'ip_address' => null,
                'created_at' => $now,
            ]);

            /** @var array<string,mixed> $created */
            $created = $db->first('SELECT * FROM appointments WHERE id = ?', [$id]);

            $this->notifyCreated(new NotificationService($db), $created, $customer, $doctor);

            return $created;
        });
    }

    /**
     * @param array{user_id:int,roles:array<int,string>,doctor_id?:?int,customer_id?:?int} $actor
     * @return array<string,mixed>
     */
    public function transition(int $appointmentId, string $toStatus, array $actor, ?string $reason = null): array
    {
        $appointment = $this->db->first('SELECT * FROM appointments WHERE id = ?', [$appointmentId]);

        if ($appointment === null) {
            throw HttpException::notFound('نوبت یافت نشد.');
        }

        $fromStatus = (string) $appointment['status'];

        if (!in_array($toStatus, self::TRANSITIONS[$fromStatus] ?? [], true)) {
            throw HttpException::unprocessable('تغییر وضعیت از «' . appointment_status_label($fromStatus) . '» به «' . appointment_status_label($toStatus) . '» مجاز نیست.');
        }

        $this->assertActorCanTransition($appointment, $toStatus, $actor);

        if ($toStatus === 'completed') {
            $hasVisit = (int) $this->db->scalar('SELECT COUNT(*) FROM visits WHERE appointment_id = ?', [$appointmentId]);
            if ($hasVisit === 0) {
                throw HttpException::unprocessable('پیش از تکمیل نوبت باید ویزیت و پرونده ثبت شود.');
            }
        }

        if (in_array($toStatus, ['cancelled', 'rejected'], true) && trim((string) $reason) === '' && !$this->isCustomerOnly($actor)) {
            throw HttpException::unprocessable('ثبت دلیل برای لغو یا رد نوبت الزامی است.');
        }

        $now = gmdate('Y-m-d H:i:s');
        $actorId = isset($actor['user_id']) && $actor['user_id'] !== null ? (int) $actor['user_id'] : null;

        $this->db->transaction(function (Database $db) use ($appointment, $toStatus, $actor, $actorId, $reason, $now): void {
            $db->update('appointments', [
                'status' => $toStatus,
                'cancellation_reason' => in_array($toStatus, ['cancelled', 'rejected'], true) ? $reason : $appointment['cancellation_reason'],
                'cancelled_by' => in_array($toStatus, ['cancelled', 'rejected'], true) ? $actorId : null,
                'updated_at' => $now,
            ], ['id' => (int) $appointment['id']]);

            $db->insert('appointment_status_history', [
                'appointment_id' => (int) $appointment['id'],
                'from_status' => (string) $appointment['status'],
                'to_status' => $toStatus,
                'changed_by' => $actorId,
                'reason' => $reason,
                'created_at' => $now,
            ]);

            if ($toStatus === 'completed') {
                $db->update('pets', [
                    'visit_status' => 'visited',
                    'updated_at' => $now,
                ], ['id' => (int) $appointment['pet_id']]);
            }

            $db->insert('activity_logs', [
                'user_id' => $actorId,
                'channel' => 'booking',
                'action' => 'appointment.status_changed',
                'entity_type' => 'appointment',
                'entity_id' => (int) $appointment['id'],
                'description' => sprintf(
                    'نوبت %s از %s به %s تغییر کرد',
                    $appointment['appointment_code'],
                    appointment_status_label((string) $appointment['status']),
                    appointment_status_label($toStatus)
                ),
                'ip_address' => null,
                'created_at' => $now,
            ]);
        });

        /** @var array<string,mixed> $updated */
        $updated = $this->db->first('SELECT * FROM appointments WHERE id = ?', [$appointmentId]);

        if ($fromStatus !== $toStatus) {
            $this->notifyStatusChanged(new NotificationService($this->db), $updated, $toStatus);
        }

        return $updated;
    }

    /**
     * @param array<string,mixed> $appointment
     * @param array<string,mixed> $customer
     * @param array<string,mixed> $doctor
     */
    private function notifyCreated(NotificationService $notifier, array $appointment, array $customer, array $doctor): void
    {
        $id = (int) $appointment['id'];
        $when = jdate((string) $appointment['appointment_date']) . ' ساعت ' . substr((string) $appointment['start_time'], 0, 5);
        $who = $appointment['appointment_code'] . ' — ' . $customer['full_name'] . ' / ' . $doctor['full_name'];
        $body = $when . '\n' . $who;
        $dedupe = 'appt:' . $id . ':created';

        $notifier->notifyRoles(
            ['admin'],
            'appointment.created',
            'نوبت جدید ثبت شد',
            $body,
            '/admin/appointments/' . $id,
            $dedupe
        );

        $notifier->notifyDoctor(
            (int) $doctor['id'],
            'appointment.created',
            'نوبت جدید برای شما',
            $body,
            '/doctor/appointments/' . $id,
            $dedupe
        );

        $notifier->notifyCustomer(
            (int) $customer['id'],
            'appointment.created',
            $appointment['status'] === 'pending' ? 'درخواست نوبت ثبت شد' : 'نوبت شما ثبت شد',
            $body,
            '/customer/appointments/' . $id,
            $dedupe
        );
    }

    /** @param array<string,mixed> $appointment */
    private function notifyStatusChanged(NotificationService $notifier, array $appointment, string $toStatus): void
    {
        $id = (int) $appointment['id'];
        $label = appointment_status_label($toStatus);
        $body = $appointment['appointment_code'] . ' — ' . jdate((string) $appointment['appointment_date'])
            . ' ساعت ' . substr((string) $appointment['start_time'], 0, 5);
        $dedupe = 'appt:' . $id . ':' . $toStatus;

        $notifier->notifyCustomer(
            (int) $appointment['customer_id'],
            'appointment.status',
            'وضعیت نوبت: ' . $label,
            $body,
            '/customer/appointments/' . $id,
            $dedupe
        );

        $notifier->notifyDoctor(
            (int) $appointment['doctor_id'],
            'appointment.status',
            'نوبت ' . $appointment['appointment_code'] . ': ' . $label,
            $body,
            '/doctor/appointments/' . $id,
            $dedupe
        );

        if (in_array($toStatus, ['cancelled', 'rejected', 'no_show'], true)) {
            $notifier->notifyRoles(
                ['admin'],
                'appointment.status',
                'نوبت ' . $appointment['appointment_code'] . ': ' . $label,
                $body,
                '/admin/appointments/' . $id,
                $dedupe
            );
        }
    }

    public function expirePendingFor(int $doctorId, string $date): int
    {
        $expired = $this->db->select(
            "SELECT id FROM appointments
             WHERE doctor_id = ? AND appointment_date = ? AND status = 'pending'
               AND expires_at IS NOT NULL AND expires_at <= ?",
            [$doctorId, $date, gmdate('Y-m-d H:i:s')]
        );

        foreach ($expired as $row) {
            $this->db->update('appointments', ['status' => 'expired', 'updated_at' => gmdate('Y-m-d H:i:s')], ['id' => (int) $row['id']]);
            $this->db->insert('appointment_status_history', [
                'appointment_id' => (int) $row['id'],
                'from_status' => 'pending',
                'to_status' => 'expired',
                'changed_by' => null,
                'reason' => 'انقضای خودکار',
                'created_at' => gmdate('Y-m-d H:i:s'),
            ]);
        }

        return count($expired);
    }

    public function expirePendingAll(): int
    {
        $total = 0;
        $doctors = $this->db->select('SELECT id FROM doctors');
        $today = local_today();

        foreach ($doctors as $doctor) {
            $total += $this->expirePendingFor((int) $doctor['id'], $today);
        }

        return $total;
    }

    /** @param array<int,string> $statuses */
    public function appointmentsForDate(string $date, ?int $doctorId = null, array $statuses = []): array
    {
        $sql = 'SELECT a.*, c.full_name AS customer_name, c.mobile AS customer_mobile,
                       p.name AS pet_name, pt.name_fa AS pet_type_name,
                       d.full_name AS doctor_name, vt.name_fa AS visit_type_name, vt.color AS visit_type_color
                FROM appointments a
                INNER JOIN customers c ON c.id = a.customer_id
                INNER JOIN pets p ON p.id = a.pet_id
                INNER JOIN pet_types pt ON pt.id = p.pet_type_id
                INNER JOIN doctors d ON d.id = a.doctor_id
                INNER JOIN visit_types vt ON vt.id = a.visit_type_id
                WHERE a.appointment_date = ?';
        $bindings = [$date];

        if ($doctorId !== null) {
            $sql .= ' AND a.doctor_id = ?';
            $bindings[] = $doctorId;
        }

        if ($statuses !== []) {
            $placeholders = implode(',', array_fill(0, count($statuses), '?'));
            $sql .= ' AND a.status IN (' . $placeholders . ')';
            $bindings = array_merge($bindings, $statuses);
        }

        $sql .= ' ORDER BY a.start_time ASC, a.id ASC';

        return $this->db->select($sql, $bindings);
    }

    /** @param array<string,mixed> $actor */
    public function assertCanView(array $appointment, array $actor): void
    {
        if (in_array('admin', $actor['roles'], true)) {
            return;
        }

        if (in_array('doctor', $actor['roles'], true) && (int) ($actor['doctor_id'] ?? 0) === (int) $appointment['doctor_id']) {
            return;
        }

        if (in_array('customer', $actor['roles'], true) && (int) ($actor['customer_id'] ?? 0) === (int) $appointment['customer_id']) {
            return;
        }

        throw HttpException::forbidden('دسترسی به این نوبت مجاز نیست.');
    }

    public function isCustomerOnly(array $actor): bool
    {
        $roles = $actor['roles'] ?? [];

        return in_array('customer', $roles, true) && !in_array('admin', $roles, true) && !in_array('doctor', $roles, true);
    }

    /** @param array<string,mixed> $appointment, @param array<string,mixed> $actor */
    private function assertActorCanTransition(array $appointment, string $toStatus, array $actor): void
    {
        $roles = $actor['roles'] ?? [];
        $allowed = false;

        foreach ($roles as $role) {
            if (in_array($toStatus, self::ROLE_TRANSITIONS[$role] ?? [], true)) {
                $allowed = true;
                break;
            }
        }

        if (!$allowed) {
            throw HttpException::forbidden('شما مجاز به این تغییر وضعیت نیستید.');
        }

        if (in_array('admin', $roles, true) || in_array('system', $roles, true)) {
            return;
        }

        if (in_array('doctor', $roles, true) && (int) ($actor['doctor_id'] ?? 0) === (int) $appointment['doctor_id']) {
            return;
        }

        if (in_array('customer', $roles, true)
            && (int) ($actor['customer_id'] ?? 0) === (int) $appointment['customer_id']
            && $toStatus === 'cancelled'
        ) {
            $start = $appointment['appointment_date'] . ' ' . substr((string) $appointment['start_time'], 0, 8);
            $timezone = new \DateTimeZone((string) setting('timezone', 'Asia/Tehran'));
            $localStart = \DateTimeImmutable::createFromFormat('!Y-m-d H:i:s', $start, $timezone);

            if ($localStart === false || $localStart <= local_now()) {
                throw HttpException::unprocessable('نوبت‌های گذشته قابل لغو نیستند.');
            }

            return;
        }

        throw HttpException::forbidden('این نوبت به شما تعلق ندارد.');
    }

    private function assertNoticeWindow(string $date, int $startMinute, array $actor): void
    {
        $roles = $actor['roles'] ?? [];
        $canOverride = in_array('admin', $roles, true) || in_array('doctor', $roles, true);

        if ($canOverride) {
            return;
        }

        $minNotice = max(0, $this->settings->int('min_notice_minutes', 60));
        $maxAdvance = max(1, $this->settings->int('max_advance_days', 60));

        $limit = local_now()->modify('+' . $maxAdvance . ' days')->format('Y-m-d');
        if ($date > $limit) {
            throw HttpException::unprocessable('رزرو بیش از ' . fa_num($maxAdvance) . ' روز آینده امکان‌پذیر نیست.');
        }

        if ($date < local_today()) {
            throw HttpException::unprocessable('رزرو در تاریخ گذشته امکان‌پذیر نیست.');
        }

        if ($date === local_today()) {
            $nowMinutes = (int) local_now()->format('G') * 60 + (int) local_now()->format('i');
            if ($startMinute < $nowMinutes + $minNotice) {
                throw HttpException::unprocessable('حداقل فاصله رزرو تا شروع نوبت ' . fa_num($minNotice) . ' دقیقه است.');
            }
        }
    }

    private function hasDoctorConflict(int $doctorId, string $date, string $start, string $blockedUntil): bool
    {
        return (int) $this->db->scalar(
            "SELECT COUNT(*) FROM appointments
             WHERE doctor_id = ? AND appointment_date = ?
               AND status IN ('pending', 'confirmed', 'in_progress')
               AND start_time < ? AND ? < blocked_until",
            [$doctorId, $date, $blockedUntil, $start]
        ) > 0;
    }

    private function hasPetConflict(int $petId, string $date, string $start, string $blockedUntil): bool
    {
        return (int) $this->db->scalar(
            "SELECT COUNT(*) FROM appointments
             WHERE pet_id = ? AND appointment_date = ?
               AND status IN ('pending', 'confirmed', 'in_progress')
               AND start_time < ? AND ? < blocked_until",
            [$petId, $date, $blockedUntil, $start]
        ) > 0;
    }

    /** @return array<int,array{start:int,blocked_until:int}> */
    private function bookedIntervals(int $doctorId, string $date, ?int $ignoreId): array
    {
        $sql = "SELECT start_time, blocked_until FROM appointments
                WHERE doctor_id = ? AND appointment_date = ?
                  AND status IN ('pending', 'confirmed', 'in_progress')";
        $bindings = [$doctorId, $date];

        if ($ignoreId !== null) {
            $sql .= ' AND id <> ?';
            $bindings[] = $ignoreId;
        }

        return array_map(static fn (array $row): array => [
            'start' => time_to_minutes((string) $row['start_time']),
            'blocked_until' => time_to_minutes((string) $row['blocked_until']),
        ], $this->db->select($sql, $bindings));
    }

    /** @return array{0:int,1:int}|null [open, close] in minutes */
    private function openingWindow(string $date, int $weekday): ?array
    {
        $holiday = $this->db->first('SELECT * FROM holidays_and_exceptions WHERE date = ?', [$date]);
        if ($holiday !== null) {
            if ((int) $holiday['is_closed'] === 1 || $holiday['open_time'] === null || $holiday['close_time'] === null) {
                return null;
            }

            return [time_to_minutes((string) $holiday['open_time']), time_to_minutes((string) $holiday['close_time'])];
        }

        $schedule = $this->db->first('SELECT * FROM clinic_schedules WHERE weekday = ?', [$weekday]);
        if ($schedule === null || (int) $schedule['is_open'] !== 1) {
            return null;
        }

        $open = time_to_minutes((string) $schedule['open_time']);
        $close = time_to_minutes((string) $schedule['close_time']);

        return $close > $open ? [$open, $close] : null;
    }

    private function doctorOnLeave(int $doctorId, string $date): bool
    {
        $leave = $this->db->first(
            'SELECT * FROM doctor_leaves_and_exceptions WHERE doctor_id = ? AND date = ?',
            [$doctorId, $date]
        );

        return $leave !== null && (int) $leave['is_available'] === 0;
    }

    /** @param array<string,mixed> $visitType, @param array<string,mixed> $schedule */
    private function effectiveDuration(array $visitType, array $schedule): int
    {
        $duration = (int) ($schedule['slot_duration'] ?? 0);

        return $duration > 0 ? $duration : max(5, (int) $visitType['duration_minutes']);
    }

    private function normalizeDate(string $value): ?string
    {
        return parse_date_input($value);
    }

    public static function weekdayIndex(string $isoDate): int
    {
        // PHP w: Sunday=0 .. Saturday=6 → Saturday=0 .. Friday=6
        return ((int) date('w', strtotime($isoDate)) + 1) % 7;
    }
}
