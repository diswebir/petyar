<?php
namespace App\Models;

class ScheduleModel
{
    public function __construct(private \PDO $pdo) {}

    /** Weekday convention: 0=Saturday ... 6=Friday (Jalali week). */
    public static function weekdayNames(): array
    {
        return ['شنبه', 'یکشنبه', 'دوشنبه', 'سه‌شنبه', 'چهارشنبه', 'پنجشنبه', 'جمعه'];
    }

    public static function satFirstWeekday(string $gregDate): int
    {
        $w = (int)date('w', strtotime($gregDate)); // 0=Sunday .. 6=Saturday
        return ($w + 1) % 7; // Saturday(6)->0, Sunday(0)->1, ..., Friday(5)->6
    }

    public function weeklyForDoctor(int $doctorId): array
    {
        $s = $this->pdo->prepare("SELECT * FROM doctor_schedules WHERE user_id=? ORDER BY weekday, start_time");
        $s->execute([$doctorId]);
        return $s->fetchAll();
    }

    public function hasAnySchedule(int $doctorId): bool
    {
        $s = $this->pdo->prepare("SELECT COUNT(*) c FROM doctor_schedules WHERE user_id=? AND is_active=1");
        $s->execute([$doctorId]);
        return (int)$s->fetch()['c'] > 0;
    }

    /** Replace the doctor's weekly schedule. $rows: list of ['weekday','start_time','end_time'] */
    public function replaceWeekly(int $doctorId, array $rows): void
    {
        $this->pdo->beginTransaction();
        try {
            $this->pdo->prepare("DELETE FROM doctor_schedules WHERE user_id=?")->execute([$doctorId]);
            $ins = $this->pdo->prepare("INSERT INTO doctor_schedules (user_id, weekday, start_time, end_time, is_active) VALUES (?,?,?,?,1)");
            foreach ($rows as $r) {
                $ins->execute([$doctorId, (int)$r['weekday'], $r['start_time'], $r['end_time']]);
            }
            $this->pdo->commit();
        } catch (\Throwable $e) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            throw $e;
        }
    }

    /** Exceptions relevant to a doctor: own rows + clinic-wide rows (doctor_user_id IS NULL). */
    public function exceptionsForDoctor(int $doctorId, bool $upcomingOnly = false): array
    {
        $sql = "SELECT e.*, d.full_name doctor_name FROM schedule_exceptions e
                LEFT JOIN users d ON d.id=e.doctor_user_id
                WHERE (e.doctor_user_id=? OR e.doctor_user_id IS NULL)";
        $args = [$doctorId];
        if ($upcomingOnly) { $sql .= " AND e.exception_date >= ?"; $args[] = today_local_date(); }
        $sql .= " ORDER BY e.exception_date ASC, e.start_time ASC LIMIT 100";
        $s = $this->pdo->prepare($sql);
        $s->execute($args);
        return $s->fetchAll();
    }

    public function exceptionsOn(int $doctorId, string $gregDate): array
    {
        $s = $this->pdo->prepare(
            "SELECT * FROM schedule_exceptions WHERE exception_date=? AND (doctor_user_id=? OR doctor_user_id IS NULL) ORDER BY start_time"
        );
        $s->execute([$gregDate, $doctorId]);
        return $s->fetchAll();
    }

    public function createException(array $f): int
    {
        $s = $this->pdo->prepare(
            "INSERT INTO schedule_exceptions (doctor_user_id, exception_type, exception_date, start_time, end_time, title, notes, created_by)
             VALUES (?,?,?,?,?,?,?,?)"
        );
        $s->execute([
            $f['doctor_user_id'] ?? null, $f['exception_type'], $f['exception_date'],
            $f['start_time'] ?? null, $f['end_time'] ?? null, $f['title'] ?? null, $f['notes'] ?? null, $f['created_by'] ?? null,
        ]);
        return (int)$this->pdo->lastInsertId();
    }

    public function findException(int $id): ?array
    {
        $s = $this->pdo->prepare("SELECT * FROM schedule_exceptions WHERE id=?");
        $s->execute([$id]);
        $r = $s->fetch();
        return $r ?: null;
    }

    public function deleteException(int $id): void
    {
        $this->pdo->prepare("DELETE FROM schedule_exceptions WHERE id=?")->execute([$id]);
    }
}
