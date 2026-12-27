<?php
declare(strict_types=1);

namespace App\Modules\Doctors;

use App\Core\Auth;
use App\Core\Database;
use App\Modules\Core\CodeGenerator;
use App\Modules\Customers\CustomerService;
use PDO;
use RuntimeException;

/** Doctor profiles + customer assignment history. */
final class DoctorService
{
    public function __construct(private PDO $pdo) {}

    /** @return array<string,mixed> doctor row */
    public function createByAdmin(array $data, int $actorId): array
    {
        $mobile = normalize_mobile((string)($data['mobile'] ?? ''));
        if ($mobile === null) {
            throw new RuntimeException('شماره موبایل معتبر نیست.');
        }
        $password = (string)($data['password'] ?? '');
        if (strlen($password) < 10) {
            throw new RuntimeException('رمز اولیه باید حداقل ۱۰ نویسه باشد.');
        }
        $customers = new CustomerService($this->pdo, new \App\Modules\Core\AccessPolicy($this->pdo));
        $username = trim((string)($data['username'] ?? ''));
        $customers->assertUserIdentifierFree($mobile, $username !== '' ? $username : null);
        $duration = max(5, min(480, (int)($data['default_visit_duration_minutes'] ?? 30)));
        $buffer = max(0, min(180, (int)($data['default_buffer_minutes'] ?? 10)));
        $now = date('Y-m-d H:i:s');
        $codes = new CodeGenerator($this->pdo);
        Database::beginImmediate($this->pdo);
        try {
            $fullName = trim((string)$data['first_name']) . ' ' . trim((string)$data['last_name']);
            $stmt = $this->pdo->prepare(
                'INSERT INTO users (full_name, mobile, username, email, password, is_active, must_change_password, created_at, updated_at)
                 VALUES (?, ?, ?, ?, ?, 1, 1, ?, ?)'
            );
            $stmt->execute([
                $fullName, $mobile, $username !== '' ? $username : null,
                trim((string)($data['email'] ?? '')) ?: null,
                password_hash($password, PASSWORD_DEFAULT), $now, $now,
            ]);
            $userId = (int)$this->pdo->lastInsertId();
            $customers->assignRole($userId, 'doctor', $now);
            $stmt = $this->pdo->prepare(
                'INSERT INTO doctors (user_id, doctor_code, first_name, last_name, specialty, license_number, bio,
                   default_visit_duration_minutes, default_buffer_minutes, is_accepting_bookings, calendar_color, created_at, updated_at)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $userId, $codes->doctorCode(), trim((string)$data['first_name']), trim((string)$data['last_name']),
                trim((string)$data['specialty']), $this->nullIfEmpty($data['license_number'] ?? null),
                $this->nullIfEmpty($data['bio'] ?? null), $duration, $buffer,
                isset($data['is_accepting_bookings']) ? (int)(bool)$data['is_accepting_bookings'] : 1,
                trim((string)($data['calendar_color'] ?? '#0F766E')) ?: '#0F766E', $now, $now,
            ]);
            $doctorId = (int)$this->pdo->lastInsertId();
            Database::commit($this->pdo);
        } catch (\Throwable $e) {
            Database::rollBack($this->pdo);
            throw $e;
        }
        $row = $this->find($doctorId);
        if ($row === null) {
            throw new RuntimeException('ایجاد پزشک انجام نشد.');
        }
        return $row;
    }

    /** @param array<string,mixed> $data */
    public function update(int $doctorId, array $data, bool $self = false): void
    {
        $doctor = $this->find($doctorId);
        if ($doctor === null) {
            throw new RuntimeException('پزشک یافت نشد.');
        }
        $now = date('Y-m-d H:i:s');
        $duration = isset($data['default_visit_duration_minutes']) ? max(5, min(480, (int)$data['default_visit_duration_minutes'])) : (int)$doctor['default_visit_duration_minutes'];
        $buffer = isset($data['default_buffer_minutes']) ? max(0, min(180, (int)$data['default_buffer_minutes'])) : (int)$doctor['default_buffer_minutes'];
        $stmt = $this->pdo->prepare(
            'UPDATE doctors SET first_name = ?, last_name = ?, specialty = ?, license_number = ?, bio = ?,
             default_visit_duration_minutes = ?, default_buffer_minutes = ?, is_accepting_bookings = ?, calendar_color = ?, updated_at = ?
             WHERE id = ?'
        );
        $stmt->execute([
            trim((string)($data['first_name'] ?? $doctor['first_name'])),
            trim((string)($data['last_name'] ?? $doctor['last_name'])),
            trim((string)($data['specialty'] ?? $doctor['specialty'])),
            $this->nullIfEmpty($data['license_number'] ?? $doctor['license_number']),
            $this->nullIfEmpty($data['bio'] ?? $doctor['bio']),
            $duration, $buffer,
            isset($data['is_accepting_bookings']) ? (int)(bool)$data['is_accepting_bookings'] : (int)$doctor['is_accepting_bookings'],
            trim((string)($data['calendar_color'] ?? $doctor['calendar_color'])) ?: $doctor['calendar_color'],
            $now, $doctorId,
        ]);
        if (!$self && isset($data['mobile']) && trim((string)$data['mobile']) !== '') {
            $mobile = normalize_mobile((string)$data['mobile']);
            if ($mobile === null) {
                throw new RuntimeException('شماره موبایل معتبر نیست.');
            }
            $customers = new CustomerService($this->pdo, new \App\Modules\Core\AccessPolicy($this->pdo));
            $customers->assertUserIdentifierFree($mobile, null, (int)$doctor['user_id']);
            $this->pdo->prepare('UPDATE users SET mobile = ?, updated_at = ? WHERE id = ?')
                ->execute([$mobile, $now, (int)$doctor['user_id']]);
        }
        $fullName = trim((string)($data['first_name'] ?? $doctor['first_name'])) . ' ' . trim((string)$data['last_name'] ?? $doctor['last_name']);
        $this->pdo->prepare('UPDATE users SET full_name = ?, updated_at = ? WHERE id = ?')
            ->execute([$fullName, $now, (int)$doctor['user_id']]);
    }

    public function archive(int $doctorId): void
    {
        Database::beginImmediate($this->pdo);
        try {
            $stmt = $this->pdo->prepare(
                "SELECT COUNT(*) FROM appointments WHERE doctor_id = ? AND status IN ('pending','confirmed','in_progress') AND appointment_date >= ?"
            );
            $stmt->execute([$doctorId, date('Y-m-d')]);
            if ((int)$stmt->fetchColumn() > 0) {
                throw new RuntimeException('این پزشک نوبت فعال آینده دارد و قابل بایگانی نیست.');
            }
            $doctor = $this->find($doctorId);
            if ($doctor === null) {
                throw new RuntimeException('پزشک یافت نشد.');
            }
            $now = date('Y-m-d H:i:s');
            $this->pdo->prepare('UPDATE doctors SET deleted_at = ?, updated_at = ? WHERE id = ?')->execute([$now, $now, $doctorId]);
            $this->pdo->prepare('UPDATE users SET is_active = 0, updated_at = ? WHERE id = ?')->execute([$now, (int)$doctor['user_id']]);
            Database::commit($this->pdo);
        } catch (\Throwable $e) {
            Database::rollBack($this->pdo);
            throw $e;
        }
    }

    public function restore(int $doctorId): void
    {
        $stmt = $this->pdo->prepare('SELECT user_id FROM doctors WHERE id = ?');
        $stmt->execute([$doctorId]);
        $uid = $stmt->fetchColumn();
        if ($uid === false) {
            throw new RuntimeException('پزشک یافت نشد.');
        }
        $now = date('Y-m-d H:i:s');
        $this->pdo->prepare('UPDATE doctors SET deleted_at = NULL, updated_at = ? WHERE id = ?')->execute([$now, $doctorId]);
        $this->pdo->prepare('UPDATE users SET is_active = 1, updated_at = ? WHERE id = ?')->execute([$now, (int)$uid]);
    }

    /** @return array<string,mixed>|null */
    public function find(int $doctorId, bool $withDeleted = false): ?array
    {
        $sql = 'SELECT d.*, u.mobile, u.username, u.email, u.is_active AS user_is_active
                FROM doctors d JOIN users u ON u.id = d.user_id WHERE d.id = ?';
        if (!$withDeleted) {
            $sql .= ' AND d.deleted_at IS NULL';
        }
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$doctorId]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    /**
     * Doctors for pickers/lists. Customers only see accepting doctors (public fields selected by caller).
     * @return list<array<string,mixed>>
     */
    public function listFor(Auth $auth, bool $acceptingOnly = false): array
    {
        $sql = 'SELECT d.*, u.mobile, u.username, u.email FROM doctors d JOIN users u ON u.id = d.user_id WHERE d.deleted_at IS NULL';
        if ($acceptingOnly) {
            $sql .= ' AND d.is_accepting_bookings = 1';
        }
        if ($auth->hasRole('customer')) {
            $sql .= ' AND d.is_accepting_bookings = 1';
        }
        $sql .= ' ORDER BY d.first_name, d.last_name';
        return $this->pdo->query($sql)->fetchAll();
    }

    /** Assign (or reassign) the primary doctor of a customer. Append-only history. */
    public function assignCustomer(int $customerId, ?int $doctorId, int $actorId, ?string $reason = null): void
    {
        Database::beginImmediate($this->pdo);
        try {
            $now = date('Y-m-d H:i:s');
            $deactivate = $this->pdo->prepare(
                'UPDATE doctor_customer_assignments SET is_active = 0, unassigned_by = ?, unassigned_at = ? WHERE customer_id = ? AND is_active = 1'
            );
            $deactivate->execute([$actorId, $now, $customerId]);
            if ($doctorId !== null) {
                $ins = $this->pdo->prepare(
                    'INSERT INTO doctor_customer_assignments (customer_id, doctor_id, is_active, reason, assigned_by, assigned_at)
                     VALUES (?, ?, 1, ?, ?, ?)'
                );
                $ins->execute([$customerId, $doctorId, $reason, $actorId, $now]);
            }
            Database::commit($this->pdo);
        } catch (\Throwable $e) {
            Database::rollBack($this->pdo);
            throw $e;
        }
    }

    /** @return array<string,mixed>|null active assignment row */
    public function activeAssignment(int $customerId): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT a.*, d.first_name AS doctor_first_name, d.last_name AS doctor_last_name
             FROM doctor_customer_assignments a JOIN doctors d ON d.id = a.doctor_id
             WHERE a.customer_id = ? AND a.is_active = 1'
        );
        $stmt->execute([$customerId]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    /** @return list<array<string,mixed>> */
    public function assignmentHistory(int $customerId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT a.*, d.first_name AS doctor_first_name, d.last_name AS doctor_last_name
             FROM doctor_customer_assignments a JOIN doctors d ON d.id = a.doctor_id
             WHERE a.customer_id = ? ORDER BY a.id DESC'
        );
        $stmt->execute([$customerId]);
        return $stmt->fetchAll();
    }

    private function nullIfEmpty(mixed $v): ?string
    {
        $s = trim((string)($v ?? ''));
        return $s === '' ? null : $s;
    }
}
