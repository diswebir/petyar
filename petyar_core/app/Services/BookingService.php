<?php
namespace App\Services;

use App\Models\AppointmentModel;
use App\Models\ScheduleModel;

/**
 * Booking engine v0.2: clinic hours intersected with the doctor's weekly
 * schedule, leave/holiday exceptions and extra shifts; per-doctor buffer;
 * anti double-booking via transaction + doctor-row lock (MySQL FOR UPDATE /
 * SQLite BEGIN IMMEDIATE) with an in-lock re-check of overlaps and ranges.
 */
class BookingService
{
    public function __construct(private \PDO $pdo, private array $settings = []) {}

    private function setting(string $k, string $default): string
    {
        $v = $this->settings[$k] ?? null;
        return ($v === null || $v === '') ? $default : (string)$v;
    }

    private function doctorBuffer(int $doctorId): int
    {
        $s = $this->pdo->prepare("SELECT buffer_minutes FROM doctor_profiles WHERE user_id=?");
        $s->execute([$doctorId]);
        $r = $s->fetch();
        return $r ? (int)$r['buffer_minutes'] : 0;
    }

    private function service(int $serviceId): ?array
    {
        $s = $this->pdo->prepare("SELECT * FROM service_types WHERE id=? AND is_active=1");
        $s->execute([$serviceId]);
        $r = $s->fetch();
        return $r ?: null;
    }

    private static function toMin(string $hm): int
    {
        $p = explode(':', substr($hm, 0, 5));
        return ((int)($p[0] ?? 0)) * 60 + (int)($p[1] ?? 0);
    }

    private static function toHM(int $min): string
    {
        return sprintf('%02d:%02d', intdiv($min, 60), $min % 60);
    }

    /**
     * Available working ranges (local clinic time) for a doctor on a Gregorian date.
     * Falls back to clinic hours when the doctor has no weekly schedule configured.
     * @return array<int,array{start:string,end:string}>
     */
    public function rangesFor(int $doctorId, string $gregDate): array
    {
        $clinicOpen = self::toMin($this->setting('clinic_open_time', '09:00'));
        $clinicClose = self::toMin($this->setting('clinic_close_time', '21:00'));
        $model = new ScheduleModel($this->pdo);

        $hasAny = $model->hasAnySchedule($doctorId);
        $ranges = [];
        if (!$hasAny) {
            $ranges = [[$clinicOpen, $clinicClose]];
        } else {
            $weekday = ScheduleModel::satFirstWeekday($gregDate);
            foreach ($model->weeklyForDoctor($doctorId) as $row) {
                if ((int)$row['weekday'] === $weekday) {
                    $ranges[] = [self::toMin((string)$row['start_time']), self::toMin((string)$row['end_time'])];
                }
            }
        }

        $extras = [];
        foreach ($model->exceptionsOn($doctorId, $gregDate) as $exc) {
            $isClinicWide = empty($exc['doctor_user_id']);
            if ($exc['exception_type'] === 'extra_shift') {
                if ((int)($exc['doctor_user_id'] ?? 0) === $doctorId && !empty($exc['start_time']) && !empty($exc['end_time'])) {
                    $extras[] = [self::toMin((string)$exc['start_time']), self::toMin((string)$exc['end_time'])];
                }
                continue;
            }
            // leave / holiday blocks
            if (empty($exc['start_time']) || empty($exc['end_time'])) {
                $ranges = [];
            } else {
                $ranges = self::subtractRange($ranges, self::toMin((string)$exc['start_time']), self::toMin((string)$exc['end_time']));
            }
        }

        $all = array_merge($ranges, $extras);
        $clipped = [];
        foreach ($all as [$s, $e]) {
            $s = max($s, $clinicOpen);
            $e = min($e, $clinicClose);
            if ($e > $s) $clipped[] = [$s, $e];
        }
        $merged = self::mergeRanges($clipped);
        return array_map(fn($r) => ['start' => self::toHM($r[0]), 'end' => self::toHM($r[1])], $merged);
    }

    private static function subtractRange(array $ranges, int $bs, int $be): array
    {
        $out = [];
        foreach ($ranges as [$s, $e]) {
            if ($be <= $s || $bs >= $e) { $out[] = [$s, $e]; continue; }
            if ($bs > $s) $out[] = [$s, $bs];
            if ($be < $e) $out[] = [$be, $e];
        }
        return $out;
    }

    private static function mergeRanges(array $ranges): array
    {
        if (!$ranges) return [];
        usort($ranges, fn($a, $b) => $a[0] <=> $b[0]);
        $out = [$ranges[0]];
        foreach (array_slice($ranges, 1) as $r) {
            $last = count($out) - 1;
            if ($r[0] <= $out[$last][1]) {
                $out[$last][1] = max($out[$last][1], $r[1]);
            } else {
                $out[] = $r;
            }
        }
        return $out;
    }

    /** Human-readable reason when no working range exists on that date (for the booking form). */
    public function availabilityNote(int $doctorId, string $gregDate): ?string
    {
        if ($this->rangesFor($doctorId, $gregDate)) return null;
        $model = new ScheduleModel($this->pdo);
        foreach ($model->exceptionsOn($doctorId, $gregDate) as $exc) {
            if (empty($exc['start_time']) && $exc['exception_type'] === 'holiday') {
                return 'کلینیک در این تاریخ تعطیل است.';
            }
            if (empty($exc['start_time']) && $exc['exception_type'] === 'leave' && (int)($exc['doctor_user_id'] ?? 0) === $doctorId) {
                return 'پزشک در این تاریخ مرخصی است.';
            }
        }
        if ($model->hasAnySchedule($doctorId)) {
            return 'پزشک در این روز برنامه کاری ندارد.';
        }
        return 'در این تاریخ ساعت کاری تعریف نشده است.';
    }

    /** Existing busy intervals (local times, incl. buffer) for a doctor on a Gregorian date. */
    private function busyIntervalsLocal(int $doctorId, string $gregDate): array
    {
        $s = $this->pdo->prepare(
            "SELECT starts_at, ends_at FROM appointments
             WHERE doctor_user_id=? AND appointment_date=? AND status IN ('pending','confirmed')"
        );
        $s->execute([$doctorId, $gregDate]);
        $buffer = $this->doctorBuffer($doctorId);
        $out = [];
        foreach ($s->fetchAll() as $r) {
            $start = substr(utc_to_local($r['starts_at']) ?? $r['starts_at'], 11, 5);
            $endLocal = utc_to_local($r['ends_at']) ?? $r['ends_at'];
            $endTs = strtotime(substr($endLocal, 0, 10) . ' ' . substr($endLocal, 11, 5)) + $buffer * 60;
            $out[] = [self::toMin($start), self::toMin(date('H:i', $endTs))];
        }
        return $out;
    }

    /**
     * @return array<int,array{start:string,end:string,available:bool}>
     */
    public function slotsFor(int $doctorId, ?int $serviceId, string $gregDate): array
    {
        $duration = 30;
        if ($serviceId) {
            $svc = $this->service($serviceId);
            if ($svc) $duration = (int)$svc['duration_minutes'];
        }
        $buffer = $this->doctorBuffer($doctorId);
        $busy = $this->busyIntervalsLocal($doctorId, $gregDate);
        $nowLocal = (new \DateTimeImmutable('now', new \DateTimeZone(tz_name())))->format('Y-m-d H:i');
        $isToday = $gregDate === today_local_date();
        $step = $duration + $buffer;
        if ($step <= 0) $step = 30;

        $slots = [];
        foreach ($this->rangesFor($doctorId, $gregDate) as $range) {
            $t = self::toMin($range['start']);
            $rangeEnd = self::toMin($range['end']);
            while ($t + $duration <= $rangeEnd) {
                $start = self::toHM($t);
                $end = self::toHM($t + $duration);
                $available = true;
                if ($isToday && $gregDate . ' ' . $start <= $nowLocal) $available = false;
                if ($available) {
                    foreach ($busy as [$bs, $be]) {
                        if ($t < $be && $t + $duration > $bs) { $available = false; break; }
                    }
                }
                $slots[] = ['start' => $start, 'end' => $end, 'available' => $available];
                $t += $step;
            }
        }
        return $slots;
    }

    private function withinRanges(int $doctorId, string $gregDate, int $startMin, int $endMin): bool
    {
        foreach ($this->rangesFor($doctorId, $gregDate) as $range) {
            if ($startMin >= self::toMin($range['start']) && $endMin <= self::toMin($range['end'])) return true;
        }
        return false;
    }

    /**
     * Book a single appointment. $data keys: customer_user_id, pet_id, doctor_user_id,
     * service_type_id, local_start ('Y-m-d H:i'), source, notes, created_by,
     * optional recurrence_group_id, recurrence_index, recurrence_rule.
     * @return array{ok:bool,message:string,id:?int}
     */
    public function book(array $data): array
    {
        $doctorId = (int)$data['doctor_user_id'];
        $petId = (int)$data['pet_id'];
        $customerId = (int)$data['customer_user_id'];
        $serviceId = isset($data['service_type_id']) && $data['service_type_id'] !== '' ? (int)$data['service_type_id'] : null;
        $localStart = (string)$data['local_start'];

        $svc = $serviceId ? $this->service($serviceId) : null;
        if ($serviceId && !$svc) return ['ok' => false, 'message' => 'خدمت انتخاب‌شده معتبر نیست.', 'id' => null];
        $duration = $svc ? (int)$svc['duration_minutes'] : 30;
        $title = $svc ? $svc['name'] : ($data['service_title'] ?? 'ویزیت');

        $petStmt = $this->pdo->prepare("SELECT * FROM pets WHERE id=?");
        $petStmt->execute([$petId]);
        $pet = $petStmt->fetch();
        if (!$pet) return ['ok' => false, 'message' => 'حیوان یافت نشد.', 'id' => null];
        if ((int)$pet['owner_user_id'] !== $customerId) {
            return ['ok' => false, 'message' => 'این حیوان متعلق به مشتری انتخاب‌شده نیست.', 'id' => null];
        }

        $docStmt = $this->pdo->prepare(
            "SELECT u.id FROM users u LEFT JOIN doctor_profiles dp ON dp.user_id=u.id JOIN roles r ON r.id=u.role_id
             WHERE u.id=? AND r.name='doctor' AND u.status='active' AND COALESCE(dp.booking_enabled,1)=1"
        );
        $docStmt->execute([$doctorId]);
        if (!$docStmt->fetch()) return ['ok' => false, 'message' => 'پزشک انتخاب‌شده برای رزرو فعال نیست.', 'id' => null];
        $buffer = $this->doctorBuffer($doctorId);

        $localDate = substr($localStart, 0, 10);
        $localEndTs = strtotime($localStart) + $duration * 60;
        $localEnd = date('Y-m-d H:i:s', $localEndTs);
        if ($localStart < (new \DateTimeImmutable('now', new \DateTimeZone(tz_name())))->format('Y-m-d H:i')) {
            return ['ok' => false, 'message' => 'زمان انتخاب‌شده در گذشته است.', 'id' => null];
        }
        $open = $this->setting('clinic_open_time', '09:00');
        $close = $this->setting('clinic_close_time', '21:00');
        if (substr($localStart, 11, 5) < $open || substr($localEnd, 11, 5) > $close) {
            return ['ok' => false, 'message' => 'زمان انتخاب‌شده خارج از ساعات کاری کلینیک است.', 'id' => null];
        }

        $startUtc = local_to_utc($localStart);
        $endUtc = local_to_utc($localEnd);
        $isSqlite = !\Database::isMysql($this->pdo);
        $started = false;
        try {
            if ($isSqlite) {
                $this->pdo->exec('BEGIN IMMEDIATE');
                $started = true;
            } else {
                $this->pdo->beginTransaction();
                $started = true;
                $this->pdo->prepare("SELECT id FROM users WHERE id=? FOR UPDATE")->execute([$doctorId]);
            }

            // Working-range check inside the lock (schedule may have just changed).
            $startMin = self::toMin(substr($localStart, 11, 5));
            $endMin = self::toMin(substr($localEnd, 11, 5));
            if (!$this->withinRanges($doctorId, $localDate, $startMin, $endMin)) {
                throw new \RuntimeException('زمان انتخاب‌شده خارج از برنامه کاری پزشک در این تاریخ است.');
            }

            $model = new AppointmentModel($this->pdo);
            $overlaps = $model->findOverlaps($doctorId, $petId, $startUtc, $endUtc);
            if ($overlaps['doctor']) {
                throw new \RuntimeException('این بازه زمانی برای پزشک انتخاب‌شده پر است. لطفاً زمان دیگری انتخاب کنید.');
            }
            if ($overlaps['pet']) {
                throw new \RuntimeException('این حیوان در زمان انتخاب‌شده نوبت دیگری دارد.');
            }
            if ($buffer > 0) {
                $bufEndUtc = date('Y-m-d H:i:s', strtotime($endUtc) + $buffer * 60);
                $s = $this->pdo->prepare(
                    "SELECT id FROM appointments WHERE doctor_user_id=? AND status IN ('pending','confirmed') AND starts_at >= ? AND starts_at < ? LIMIT 1"
                );
                $s->execute([$doctorId, $endUtc, $bufEndUtc]);
                if ($s->fetch()) {
                    throw new \RuntimeException("بین این نوبت و نوبت بعدی باید دست‌کم $buffer دقیقه فاصله (استراحت پزشک) باشد.");
                }
            }

            $ins = $this->pdo->prepare(
                "INSERT INTO appointments (customer_user_id, pet_id, doctor_user_id, service_type_id, service_title, starts_at, ends_at, appointment_date, status, source, notes, created_by, recurrence_group_id, recurrence_index, recurrence_rule)
                 VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)"
            );
            $ins->execute([
                $customerId, $petId, $doctorId, $serviceId, $title, $startUtc, $endUtc, $localDate,
                'pending', $data['source'] ?? 'admin', $data['notes'] ?? null, $data['created_by'] ?? null,
                $data['recurrence_group_id'] ?? null,
                isset($data['recurrence_index']) ? (int)$data['recurrence_index'] : null,
                $data['recurrence_rule'] ?? null,
            ]);
            $id = (int)$this->pdo->lastInsertId();
            $this->pdo->prepare("INSERT INTO appointment_status_history (appointment_id, old_status, new_status, changed_by, notes) VALUES (?,?, 'pending', ?, ?)")
                ->execute([$id, null, $data['created_by'] ?? null, 'ثبت اولیه نوبت']);

            if ($isSqlite) $this->pdo->exec('COMMIT'); else $this->pdo->commit();
            $started = false;
            return ['ok' => true, 'message' => 'نوبت با موفقیت ثبت شد.', 'id' => $id];
        } catch (\Throwable $e) {
            if ($started) {
                try { if ($isSqlite) $this->pdo->exec('ROLLBACK'); elseif ($this->pdo->inTransaction()) $this->pdo->rollBack(); } catch (\Throwable $ignored) {}
            }
            return ['ok' => false, 'message' => $e->getMessage(), 'id' => null];
        }
    }

    /**
     * Book a recurring series (weekly / every two weeks). Each occurrence is an
     * independent locked booking; failures are reported per date (partial success
     * is allowed and shown to the user — already-booked occurrences stay booked).
     * @return array{group_id:?string, results:array<int,array{date_greg:string,date_jalali:string,ok:bool,message:string,id:?int}>}
     */
    public function bookRecurring(array $data, string $freq, int $count): array
    {
        $firstLocal = (string)$data['local_start'];
        $firstDate = substr($firstLocal, 0, 10);
        $timeOfDay = substr($firstLocal, 11, 5);
        if (!in_array($freq, ['weekly', 'biweekly'], true) || $count < 2 || $count > 12) {
            return ['group_id' => null, 'results' => [[
                'date_greg' => $firstDate, 'date_jalali' => \Jalali::toInputValue($firstDate),
                'ok' => false, 'message' => 'تناوب یا تعداد تکرار معتبر نیست (۲ تا ۱۲ نوبت).', 'id' => null,
            ]]];
        }
        $stepDays = $freq === 'weekly' ? 7 : 14;
        $rule = ($freq === 'weekly' ? 'هفتگی' : 'دوهفته‌ای') . ' × ' . $count;
        $raw = bin2hex(random_bytes(16));
        $groupId = substr($raw, 0, 8) . '-' . substr($raw, 8, 4) . '-' . substr($raw, 12, 4) . '-' . substr($raw, 16, 4) . '-' . substr($raw, 20, 12);

        $results = [];
        for ($i = 0; $i < $count; $i++) {
            $date = date('Y-m-d', strtotime($firstDate) + $i * $stepDays * 86400);
            $d = $data;
            $d['local_start'] = $date . ' ' . $timeOfDay;
            $d['recurrence_group_id'] = $groupId;
            $d['recurrence_index'] = $i + 1;
            $d['recurrence_rule'] = $rule;
            $r = $this->book($d);
            $results[] = [
                'date_greg' => $date, 'date_jalali' => \Jalali::toInputValue($date),
                'ok' => $r['ok'], 'message' => $r['message'], 'id' => $r['id'],
            ];
        }
        return ['group_id' => $groupId, 'results' => $results];
    }
}
