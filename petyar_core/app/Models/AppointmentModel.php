<?php
namespace App\Models;

class AppointmentModel
{
    public function __construct(private \PDO $pdo) {}

    public function findDetailed(int $id): ?array
    {
        $s = $this->pdo->prepare(
            "SELECT a.*, c.full_name customer_name, c.mobile customer_mobile,
                    d.full_name doctor_name, p.name pet_name
             FROM appointments a
             JOIN users c ON c.id=a.customer_user_id
             JOIN users d ON d.id=a.doctor_user_id
             JOIN pets p ON p.id=a.pet_id
             WHERE a.id=?"
        );
        $s->execute([$id]);
        $r = $s->fetch();
        return $r ?: null;
    }

    private function detailedListSql(): string
    {
        return "SELECT a.*, c.full_name customer_name, d.full_name doctor_name, p.name pet_name
                FROM appointments a
                JOIN users c ON c.id=a.customer_user_id
                JOIN users d ON d.id=a.doctor_user_id
                JOIN pets p ON p.id=a.pet_id";
    }

    public function findOverlaps(int $doctorId, int $petId, string $startUtc, string $endUtc, ?int $excludeId = null): array
    {
        $ex = $excludeId ? " AND id<>?" : "";
        $mk = function (string $whereCol, int $val) use ($startUtc, $endUtc, $ex, $excludeId) {
            $sql = "SELECT * FROM appointments WHERE $whereCol=? AND status IN ('pending','confirmed') AND starts_at < ? AND ends_at > ? $ex LIMIT 1";
            $args = [$val, $endUtc, $startUtc];
            if ($excludeId) $args[] = $excludeId;
            $s = $this->pdo->prepare($sql);
            $s->execute($args);
            $r = $s->fetch();
            return $r ?: null;
        };
        return ['doctor' => $mk('doctor_user_id', $doctorId), 'pet' => $mk('pet_id', $petId)];
    }

    public function listFiltered(array $f = []): array
    {
        $sql = $this->detailedListSql() . " WHERE 1=1";
        $args = [];
        if (!empty($f['doctor_id'])) { $sql .= " AND a.doctor_user_id=?"; $args[] = $f['doctor_id']; }
        if (!empty($f['customer_id'])) { $sql .= " AND a.customer_user_id=?"; $args[] = $f['customer_id']; }
        if (!empty($f['date'])) { $sql .= " AND a.appointment_date=?"; $args[] = $f['date']; }
        if (!empty($f['status'])) { $sql .= " AND a.status=?"; $args[] = $f['status']; }
        if (!empty($f['upcoming'])) { $sql .= " AND a.appointment_date >= ?"; $args[] = today_local_date(); }
        $sql .= " ORDER BY a.appointment_date ASC, a.starts_at ASC LIMIT 200";
        $s = $this->pdo->prepare($sql);
        $s->execute($args);
        return $s->fetchAll();
    }

    public function historyFor(int $appointmentId): array
    {
        $s = $this->pdo->prepare(
            "SELECT h.*, u.full_name changed_by_name FROM appointment_status_history h
             LEFT JOIN users u ON u.id=h.changed_by WHERE h.appointment_id=? ORDER BY h.id"
        );
        $s->execute([$appointmentId]);
        return $s->fetchAll();
    }

    public static function allowedTransitions(): array
    {
        return [
            'pending'   => ['confirmed', 'cancelled'],
            'confirmed' => ['completed', 'cancelled'],
            'completed' => [],
            'cancelled' => [],
            'no_show'   => [],
        ];
    }

    /** Update status (+history, +pet visited on completion) inside a transaction. */
    public function changeStatus(int $id, string $newStatus, int $changedBy, ?string $notes = null): void
    {
        $this->pdo->beginTransaction();
        try {
            $s = $this->pdo->prepare("SELECT * FROM appointments WHERE id=?");
            $s->execute([$id]);
            $appt = $s->fetch();
            if (!$appt) throw new \RuntimeException('نوبت یافت نشد.');
            $old = $appt['status'];
            $allowed = self::allowedTransitions()[$old] ?? [];
            if (!in_array($newStatus, $allowed, true)) {
                throw new \RuntimeException('تغییر وضعیت از «' . $old . '» به «' . $newStatus . '» مجاز نیست.');
            }
            $now = \Database::isMysql($this->pdo) ? "NOW()" : "datetime('now')";
            $this->pdo->prepare("UPDATE appointments SET status=?, updated_at=$now WHERE id=?")->execute([$newStatus, $id]);
            $this->pdo->prepare("INSERT INTO appointment_status_history (appointment_id, old_status, new_status, changed_by, notes) VALUES (?,?,?,?,?)")
                ->execute([$id, $old, $newStatus, $changedBy, $notes]);
            if ($newStatus === 'completed') {
                $this->pdo->prepare("UPDATE pets SET status='visited', updated_at=$now WHERE id=?")->execute([(int)$appt['pet_id']]);
            }
            $this->pdo->commit();
        } catch (\Throwable $e) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            throw $e;
        }
    }


    /** Cancel all future pending/confirmed occurrences of a recurring series. */
    public function cancelSeries(string $groupId, int $changedBy): int
    {
        $this->pdo->beginTransaction();
        try {
            $today = today_local_date();
            $s = $this->pdo->prepare("SELECT id, status FROM appointments WHERE recurrence_group_id=? AND status IN ('pending','confirmed') AND appointment_date >= ?");
            $s->execute([$groupId, $today]);
            $rows = $s->fetchAll();
            $now = \Database::isMysql($this->pdo) ? "NOW()" : "datetime('now')";
            $upd = $this->pdo->prepare("UPDATE appointments SET status='cancelled', updated_at=$now WHERE id=?");
            $hist = $this->pdo->prepare("INSERT INTO appointment_status_history (appointment_id, old_status, new_status, changed_by, notes) VALUES (?,?,'cancelled',?,'لغو کل سری دوره‌ای')");
            foreach ($rows as $r) {
                $upd->execute([(int)$r['id']]);
                $hist->execute([(int)$r['id'], $r['status'], $changedBy]);
            }
            $this->pdo->commit();
            return count($rows);
        } catch (\Throwable $e) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            throw $e;
        }
    }

    public function countWhere(string $where, array $args = []): int
    {
        $s = $this->pdo->prepare("SELECT COUNT(*) c FROM appointments a " . ($where ? "WHERE $where" : ""));
        $s->execute($args);
        return (int)$s->fetch()['c'];
    }
}
