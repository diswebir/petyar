<?php
namespace App\Models;

class MedicalModel
{
    public function __construct(private \PDO $pdo) {}

    public function addVisit(array $f): int
    {
        $s = $this->pdo->prepare(
            "INSERT INTO medical_visits (pet_id, doctor_user_id, visited_at, chief_complaint, diagnosis, treatment, notes, created_by)
             VALUES (?,?,?,?,?,?,?,?)"
        );
        $s->execute([
            $f['pet_id'], $f['doctor_user_id'], $f['visited_at'],
            $f['chief_complaint'] ?? null, $f['diagnosis'] ?? null, $f['treatment'] ?? null,
            $f['notes'] ?? null, $f['created_by'] ?? null,
        ]);
        return (int)$this->pdo->lastInsertId();
    }

    public function visitsForPet(int $petId): array
    {
        $s = $this->pdo->prepare(
            "SELECT v.*, d.full_name doctor_name FROM medical_visits v JOIN users d ON d.id=v.doctor_user_id
             WHERE v.pet_id=? ORDER BY v.visited_at DESC, v.id DESC"
        );
        $s->execute([$petId]);
        return $s->fetchAll();
    }

    public function addDocument(array $f): int
    {
        $s = $this->pdo->prepare(
            "INSERT INTO medical_documents (pet_id, visit_id, title, file_path, mime_type, file_size, uploaded_by)
             VALUES (?,?,?,?,?,?,?)"
        );
        $s->execute([$f['pet_id'], $f['visit_id'] ?? null, $f['title'] ?? null, $f['file_path'], $f['mime_type'] ?? null, $f['file_size'] ?? null, $f['uploaded_by'] ?? null]);
        return (int)$this->pdo->lastInsertId();
    }

    public function documentsForPet(int $petId): array
    {
        $s = $this->pdo->prepare(
            "SELECT md.*, u.full_name uploaded_by_name FROM medical_documents md
             LEFT JOIN users u ON u.id=md.uploaded_by WHERE md.pet_id=? ORDER BY md.id DESC"
        );
        $s->execute([$petId]);
        return $s->fetchAll();
    }

    public function findDocument(int $id): ?array
    {
        $s = $this->pdo->prepare("SELECT * FROM medical_documents WHERE id=?");
        $s->execute([$id]);
        $r = $s->fetch();
        return $r ?: null;
    }
}
