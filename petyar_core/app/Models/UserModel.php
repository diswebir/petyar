<?php
namespace App\Models;

class UserModel
{
    public function __construct(private \PDO $pdo) {}

    public function findById(int $id): ?array
    {
        $s = $this->pdo->prepare("SELECT u.*, r.name role_name, r.label role_label FROM users u JOIN roles r ON r.id=u.role_id WHERE u.id=?");
        $s->execute([$id]);
        $r = $s->fetch();
        return $r ?: null;
    }

    public function roleIdByName(string $name): ?int
    {
        $s = $this->pdo->prepare("SELECT id FROM roles WHERE name=?");
        $s->execute([$name]);
        $r = $s->fetch();
        return $r ? (int)$r['id'] : null;
    }

    public function create(array $f): int
    {
        $s = $this->pdo->prepare(
            "INSERT INTO users (role_id, full_name, mobile, username, email, password_hash, status, assigned_doctor_id)
             VALUES (?,?,?,?,?,?,?,?)"
        );
        $s->execute([
            $f['role_id'], $f['full_name'], $f['mobile'] ?: null, $f['username'] ?: null, $f['email'] ?: null,
            $f['password_hash'], $f['status'] ?? 'active', $f['assigned_doctor_id'] ?? null,
        ]);
        return (int)$this->pdo->lastInsertId();
    }

    public function update(int $id, array $f): void
    {
        $allowed = ['full_name','mobile','username','email','status','assigned_doctor_id'];
        if (isset($f['password_hash']) && $f['password_hash'] !== '') $allowed[] = 'password_hash';
        $sets = [];
        $vals = [];
        foreach ($allowed as $col) {
            if (array_key_exists($col, $f)) { $sets[] = "`$col`=?"; $vals[] = $f[$col] === '' ? null : $f[$col]; }
        }
        if (!$sets) return;
        $now = \Database::isMysql($this->pdo) ? "NOW()" : "datetime('now')";
        $vals[] = $id;
        $this->pdo->prepare("UPDATE users SET " . implode(',', $sets) . ", updated_at=$now WHERE id=?")->execute($vals);
    }

    public function listByRole(string $role, string $q = '', int $limit = 100): array
    {
        $sql = "SELECT u.*, r.name role_name FROM users u JOIN roles r ON r.id=u.role_id WHERE r.name=?";
        $args = [$role];
        if ($q !== '') { $sql .= " AND (u.full_name LIKE ? OR u.mobile LIKE ? OR u.username LIKE ?)"; $args = array_merge($args, ["%$q%", "%$q%", "%$q%"]); }
        $sql .= " ORDER BY u.full_name LIMIT $limit";
        $s = $this->pdo->prepare($sql);
        $s->execute($args);
        return $s->fetchAll();
    }

    public function countByRole(string $role): int
    {
        $s = $this->pdo->prepare("SELECT COUNT(*) c FROM users u JOIN roles r ON r.id=u.role_id WHERE r.name=?");
        $s->execute([$role]);
        return (int)$s->fetch()['c'];
    }

    public function upsertDoctorProfile(int $userId, array $f): void
    {
        if (\Database::isMysql($this->pdo)) {
            $s = $this->pdo->prepare(
                "INSERT INTO doctor_profiles (user_id, specialty, license_no, bio, buffer_minutes, booking_enabled)
                 VALUES (?,?,?,?,?,?)
                 ON DUPLICATE KEY UPDATE specialty=VALUES(specialty), license_no=VALUES(license_no), bio=VALUES(bio), buffer_minutes=VALUES(buffer_minutes), booking_enabled=VALUES(booking_enabled)"
            );
        } else {
            $s = $this->pdo->prepare(
                "INSERT INTO doctor_profiles (user_id, specialty, license_no, bio, buffer_minutes, booking_enabled)
                 VALUES (?,?,?,?,?,?)
                 ON CONFLICT(user_id) DO UPDATE SET specialty=excluded.specialty, license_no=excluded.license_no, bio=excluded.bio, buffer_minutes=excluded.buffer_minutes, booking_enabled=excluded.booking_enabled"
            );
        }
        $s->execute([$userId, $f['specialty'] ?? null, $f['license_no'] ?? null, $f['bio'] ?? null,
            (int)($f['buffer_minutes'] ?? 0), !empty($f['booking_enabled']) ? 1 : 0]);
    }

    public function doctorProfile(int $userId): ?array
    {
        $s = $this->pdo->prepare("SELECT * FROM doctor_profiles WHERE user_id=?");
        $s->execute([$userId]);
        $r = $s->fetch();
        return $r ?: null;
    }

    /** Active doctors available for booking (with profile info). */
    public function listBookableDoctors(): array
    {
        $s = $this->pdo->query(
            "SELECT u.id, u.full_name, u.mobile, dp.specialty, dp.buffer_minutes
             FROM users u JOIN roles r ON r.id=u.role_id
             LEFT JOIN doctor_profiles dp ON dp.user_id=u.id
             WHERE r.name='doctor' AND u.status='active' AND COALESCE(dp.booking_enabled,1)=1
             ORDER BY u.full_name"
        );
        return $s->fetchAll();
    }

    public function listAllDoctors(): array
    {
        $s = $this->pdo->query(
            "SELECT u.*, dp.specialty, dp.license_no, dp.bio, dp.buffer_minutes, dp.booking_enabled
             FROM users u JOIN roles r ON r.id=u.role_id
             LEFT JOIN doctor_profiles dp ON dp.user_id=u.id
             WHERE r.name='doctor' ORDER BY u.full_name"
        );
        return $s->fetchAll();
    }

    /** Customer user ids a doctor may see: assigned to him, or with an appointment with him. */
    public function customerIdsForDoctor(int $doctorId): array
    {
        $s = $this->pdo->prepare(
            "SELECT id FROM users WHERE assigned_doctor_id=?
             UNION SELECT customer_user_id FROM appointments WHERE doctor_user_id=?"
        );
        $s->execute([$doctorId, $doctorId]);
        return array_map('intval', array_column($s->fetchAll(), 'id'));
    }

    public function existsMobileOrUsername(string $login, ?int $excludeId = null): bool
    {
        $sql = "SELECT COUNT(*) c FROM users WHERE (mobile=? OR username=?)";
        $args = [$login, $login];
        if ($excludeId) { $sql .= " AND id<>?"; $args[] = $excludeId; }
        $s = $this->pdo->prepare($sql);
        $s->execute($args);
        return (int)$s->fetch()['c'] > 0;
    }
}
