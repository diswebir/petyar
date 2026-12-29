<?php
namespace App\Models;

class PetModel
{
    public function __construct(private \PDO $pdo) {}

    private function detailedSelect(): string
    {
        return "SELECT p.*, o.full_name owner_name, o.mobile owner_mobile,
                       d.full_name doctor_name,
                       t.name type_name, b.name breed_name
                FROM pets p
                JOIN users o ON o.id=p.owner_user_id
                LEFT JOIN users d ON d.id=p.assigned_doctor_id
                LEFT JOIN pet_types t ON t.id=p.pet_type_id
                LEFT JOIN pet_breeds b ON b.id=p.breed_id";
    }

    public function findDetailed(int $id): ?array
    {
        $s = $this->pdo->prepare($this->detailedSelect() . " WHERE p.id=?");
        $s->execute([$id]);
        $r = $s->fetch();
        return $r ?: null;
    }

    public function find(int $id): ?array
    {
        $s = $this->pdo->prepare("SELECT * FROM pets WHERE id=?");
        $s->execute([$id]);
        $r = $s->fetch();
        return $r ?: null;
    }

    public function create(array $f): int
    {
        $s = $this->pdo->prepare(
            "INSERT INTO pets (owner_user_id, assigned_doctor_id, name, pet_type_id, breed_id, breed_custom,
                               gender, birth_date, color, weight_kg, status,
                               insurance_company, insurance_policy_no, insurance_expiry_date, notes_admin, photo_path)
             VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)"
        );
        $s->execute([
            $f['owner_user_id'], $f['assigned_doctor_id'] ?? null, $f['name'],
            ($f['pet_type_id'] ?? null) ?: null, ($f['breed_id'] ?? null) ?: null, $f['breed_custom'] ?? null,
            ($f['gender'] ?? null) ?: null, ($f['birth_date'] ?? null) ?: null, $f['color'] ?? null,
            ($f['weight_kg'] ?? '') === '' ? null : $f['weight_kg'],
            $f['status'] ?? 'unvisited',
            $f['insurance_company'] ?? null, $f['insurance_policy_no'] ?? null,
            ($f['insurance_expiry_date'] ?? null) ?: null, $f['notes_admin'] ?? null, $f['photo_path'] ?? null,
        ]);
        return (int)$this->pdo->lastInsertId();
    }

    public function update(int $id, array $f): void
    {
        $allowed = ['owner_user_id','assigned_doctor_id','name','pet_type_id','breed_id','breed_custom','gender',
                    'birth_date','color','weight_kg','status','insurance_company','insurance_policy_no',
                    'insurance_expiry_date','notes_admin','photo_path'];
        $sets = []; $vals = [];
        foreach ($allowed as $col) {
            if (array_key_exists($col, $f)) {
                $sets[] = "`$col`=?";
                $v = $f[$col];
                $vals[] = ($v === '' ? null : $v);
            }
        }
        if (!$sets) return;
        $now = \Database::isMysql($this->pdo) ? "NOW()" : "datetime('now')";
        $vals[] = $id;
        $this->pdo->prepare("UPDATE pets SET " . implode(',', $sets) . ", updated_at=$now WHERE id=?")->execute($vals);
    }

    public function listAll(string $q = '', int $limit = 100): array
    {
        $sql = $this->detailedSelect() . " WHERE 1=1";
        $args = [];
        if ($q !== '') { $sql .= " AND (p.name LIKE ? OR o.full_name LIKE ? OR o.mobile LIKE ?)"; $args = ["%$q%", "%$q%", "%$q%"]; }
        $sql .= " ORDER BY p.created_at DESC LIMIT $limit";
        $s = $this->pdo->prepare($sql); $s->execute($args);
        return $s->fetchAll();
    }

    public function listForOwner(int $ownerId, string $q = ''): array
    {
        $sql = $this->detailedSelect() . " WHERE p.owner_user_id=?";
        $args = [$ownerId];
        if ($q !== '') { $sql .= " AND p.name LIKE ?"; $args[] = "%$q%"; }
        $sql .= " ORDER BY p.created_at DESC LIMIT 100";
        $s = $this->pdo->prepare($sql); $s->execute($args);
        return $s->fetchAll();
    }

    public function listForDoctor(int $doctorId, string $q = ''): array
    {
        $sql = $this->detailedSelect() .
            " WHERE p.assigned_doctor_id=? OR EXISTS (SELECT 1 FROM users u WHERE u.id=p.owner_user_id AND u.assigned_doctor_id=?)
                    OR EXISTS (SELECT 1 FROM appointments a WHERE a.pet_id=p.id AND a.doctor_user_id=?)";
        $args = [$doctorId, $doctorId, $doctorId];
        if ($q !== '') { $sql .= " AND (p.name LIKE ? OR o.full_name LIKE ?)"; $args[] = "%$q%"; $args[] = "%$q%"; }
        $sql .= " ORDER BY p.created_at DESC LIMIT 100";
        $s = $this->pdo->prepare($sql); $s->execute($args);
        return $s->fetchAll();
    }

    public function countUnvisitedByOwner(int $ownerId): int
    {
        $s = $this->pdo->prepare("SELECT COUNT(*) c FROM pets WHERE owner_user_id=? AND status='unvisited'");
        $s->execute([$ownerId]);
        return (int)$s->fetch()['c'];
    }

    public function countAll(): int
    {
        return (int)$this->pdo->query("SELECT COUNT(*) c FROM pets")->fetch()['c'];
    }

    /** Insurance expiring within $days (Gregorian dates). */
    public function expiringInsurance(int $days = 30, int $limit = 20): array
    {
        $today = today_local_date();
        $until = date('Y-m-d', strtotime($today . " +$days days"));
        $s = $this->pdo->prepare(
            $this->detailedSelect() . " WHERE p.insurance_expiry_date IS NOT NULL AND p.insurance_expiry_date BETWEEN ? AND ? ORDER BY p.insurance_expiry_date LIMIT $limit"
        );
        $s->execute([$today, $until]);
        return $s->fetchAll();
    }

    public function petTypes(): array
    {
        return $this->pdo->query("SELECT * FROM pet_types WHERE is_active=1 ORDER BY name")->fetchAll();
    }

    public function petBreeds(): array
    {
        return $this->pdo->query("SELECT * FROM pet_breeds WHERE is_active=1 ORDER BY name")->fetchAll();
    }

    public function serviceTypes(): array
    {
        return $this->pdo->query("SELECT * FROM service_types WHERE is_active=1 ORDER BY sort_order, name")->fetchAll();
    }
}
