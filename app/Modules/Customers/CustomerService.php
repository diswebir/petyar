<?php
declare(strict_types=1);

namespace App\Modules\Customers;

use App\Core\Auth;
use App\Core\Database;
use App\Modules\Core\AccessPolicy;
use App\Modules\Core\CodeGenerator;
use PDO;
use RuntimeException;

/** Customer (CRM) domain logic. */
final class CustomerService
{
    public function __construct(private PDO $pdo, private AccessPolicy $policy) {}

    /** @return array<string,mixed> customer row */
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
        $username = trim((string)($data['username'] ?? ''));
        if ($username !== '' && preg_match('/^[A-Za-z0-9_\.\-]{3,80}$/', $username) !== 1) {
            throw new RuntimeException('نام کاربری معتبر نیست.');
        }
        $this->assertUserIdentifierFree($mobile, $username !== '' ? $username : null);
        $now = date('Y-m-d H:i:s');
        $fullName = trim((string)$data['first_name']) . ' ' . trim((string)$data['last_name']);
        $codes = new CodeGenerator($this->pdo);
        Database::beginImmediate($this->pdo);
        try {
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
            $this->assignRole($userId, 'customer', $now);
            $code = $codes->customerCode();
            $stmt = $this->pdo->prepare(
                'INSERT INTO customers (user_id, customer_code, first_name, last_name, national_code, phone_secondary, address,
                   emergency_contact_name, emergency_contact_phone, source, created_by, created_at, updated_at)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $userId, $code, trim((string)$data['first_name']), trim((string)$data['last_name']),
                $this->nullIfEmpty($data['national_code'] ?? null), $this->nullIfEmpty($data['phone_secondary'] ?? null),
                $this->nullIfEmpty($data['address'] ?? null), $this->nullIfEmpty($data['emergency_contact_name'] ?? null),
                $this->nullIfEmpty($data['emergency_contact_phone'] ?? null), $this->nullIfEmpty($data['source'] ?? null),
                $actorId, $now, $now,
            ]);
            $customerId = (int)$this->pdo->lastInsertId();
            Database::commit($this->pdo);
        } catch (\Throwable $e) {
            Database::rollBack($this->pdo);
            throw $e;
        }
        $row = $this->find($customerId);
        if ($row === null) {
            throw new RuntimeException('ایجاد مشتری انجام نشد.');
        }
        return $row;
    }

    /** @param array<string,mixed> $data */
    public function update(int $customerId, array $data, bool $customerSelf = false): void
    {
        $customer = $this->find($customerId);
        if ($customer === null) {
            throw new RuntimeException('مشتری یافت نشد.');
        }
        $now = date('Y-m-d H:i:s');
        $mobile = null;
        if (!$customerSelf && isset($data['mobile']) && trim((string)$data['mobile']) !== '') {
            $mobile = normalize_mobile((string)$data['mobile']);
            if ($mobile === null) {
                throw new RuntimeException('شماره موبایل معتبر نیست.');
            }
            $this->assertUserIdentifierFree($mobile, null, (int)$customer['user_id']);
        }
        $stmt = $this->pdo->prepare(
            'UPDATE customers SET first_name = ?, last_name = ?, national_code = ?, phone_secondary = ?,
             address = ?, emergency_contact_name = ?, emergency_contact_phone = ?, updated_at = ? WHERE id = ?'
        );
        $stmt->execute([
            trim((string)($data['first_name'] ?? $customer['first_name'])),
            trim((string)($data['last_name'] ?? $customer['last_name'])),
            $this->nullIfEmpty($data['national_code'] ?? $customer['national_code']),
            $this->nullIfEmpty($data['phone_secondary'] ?? $customer['phone_secondary']),
            $this->nullIfEmpty($data['address'] ?? $customer['address']),
            $this->nullIfEmpty($data['emergency_contact_name'] ?? $customer['emergency_contact_name']),
            $this->nullIfEmpty($data['emergency_contact_phone'] ?? $customer['emergency_contact_phone']),
            $now, $customerId,
        ]);
        $fullName = trim((string)($data['first_name'] ?? $customer['first_name'])) . ' ' . trim((string)$data['last_name'] ?? $customer['last_name']);
        if ($mobile !== null) {
            $u = $this->pdo->prepare('UPDATE users SET mobile = ?, full_name = ?, updated_at = ? WHERE id = ?');
            $u->execute([$mobile, $fullName, $now, (int)$customer['user_id']]);
        } elseif (!$customerSelf) {
            // Admin edits name only (mobile unchanged to avoid accidental lockout); email handled below.
            $u = $this->pdo->prepare('UPDATE users SET full_name = ?, updated_at = ? WHERE id = ?');
            $u->execute([$fullName, $now, (int)$customer['user_id']]);
        }
        if (array_key_exists('email', $data) && !$customerSelf) {
            $u = $this->pdo->prepare('UPDATE users SET email = ?, updated_at = ? WHERE id = ?');
            $u->execute([$this->nullIfEmpty($data['email']), $now, (int)$customer['user_id']]);
        }
    }

    public function archive(int $customerId): void
    {
        Database::beginImmediate($this->pdo);
        try {
            $customer = $this->find($customerId);
            if ($customer === null) {
                throw new RuntimeException('مشتری یافت نشد.');
            }
            $stmt = $this->pdo->prepare(
                "SELECT COUNT(*) FROM appointments WHERE customer_id = ? AND status IN ('pending','confirmed','in_progress') AND appointment_date >= date('now')"
            );
            // SQLite date('now') works; MySQL also accepts DATE(NOW()) - use PHP date for portability.
            $stmt = $this->pdo->prepare(
                "SELECT COUNT(*) FROM appointments WHERE customer_id = ? AND status IN ('pending','confirmed','in_progress') AND appointment_date >= ?"
            );
            $stmt->execute([$customerId, date('Y-m-d')]);
            if ((int)$stmt->fetchColumn() > 0) {
                throw new RuntimeException('این مشتری نوبت فعال آینده دارد و قابل بایگانی نیست؛ ابتدا نوبت‌ها را تعیین تکلیف کنید.');
            }
            $now = date('Y-m-d H:i:s');
            $u = $this->pdo->prepare('UPDATE customers SET deleted_at = ?, updated_at = ? WHERE id = ?');
            $u->execute([$now, $now, $customerId]);
            $u2 = $this->pdo->prepare('UPDATE users SET is_active = 0, updated_at = ? WHERE id = ?');
            $u2->execute([$now, (int)$customer['user_id']]);
            Database::commit($this->pdo);
        } catch (\Throwable $e) {
            Database::rollBack($this->pdo);
            throw $e;
        }
    }

    public function restore(int $customerId): void
    {
        $now = date('Y-m-d H:i:s');
        $stmt = $this->pdo->prepare('SELECT user_id FROM customers WHERE id = ?');
        $stmt->execute([$customerId]);
        $uid = $stmt->fetchColumn();
        if ($uid === false) {
            throw new RuntimeException('مشتری یافت نشد.');
        }
        $this->pdo->prepare('UPDATE customers SET deleted_at = NULL, updated_at = ? WHERE id = ?')->execute([$now, $customerId]);
        $this->pdo->prepare('UPDATE users SET is_active = 1, updated_at = ? WHERE id = ?')->execute([$now, (int)$uid]);
    }

    /** @return array<string,mixed>|null */
    public function find(int $customerId, bool $withDeleted = false): ?array
    {
        $sql = 'SELECT c.*, u.mobile, u.username, u.email, u.is_active AS user_is_active
                FROM customers c JOIN users u ON u.id = c.user_id WHERE c.id = ?';
        if (!$withDeleted) {
            $sql .= ' AND c.deleted_at IS NULL';
        }
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$customerId]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    /**
     * Paginated list scoped by auth.
     * @return array{rows: list<array<string,mixed>>, total:int}
     */
    public function listFor(Auth $auth, string $search, int $offset, int $limit, bool $archived = false): array
    {
        $where = ['c.deleted_at IS ' . ($archived ? 'NOT NULL' : 'NULL')];
        $params = [];
        if ($search !== '') {
            $like = '%' . $search . '%';
            $where[] = '(c.first_name LIKE ? OR c.last_name LIKE ? OR c.customer_code LIKE ? OR u.mobile LIKE ? OR u.username LIKE ?)';
            array_push($params, $like, $like, $like, $like, $like);
        }
        if ($auth->hasRole('customer')) {
            $where[] = 'c.id = ?';
            $params[] = $auth->customerId();
        } elseif ($auth->hasRole('doctor')) {
            $doctorId = $auth->doctorId();
            $where[] = '(EXISTS (SELECT 1 FROM doctor_customer_assignments a WHERE a.customer_id = c.id AND a.doctor_id = ? AND a.is_active = 1)
                        OR EXISTS (SELECT 1 FROM appointments ap WHERE ap.customer_id = c.id AND ap.doctor_id = ?))';
            array_push($params, $doctorId, $doctorId);
        }
        $whereSql = implode(' AND ', $where);
        $countStmt = $this->pdo->prepare(
            'SELECT COUNT(*) FROM customers c JOIN users u ON u.id = c.user_id WHERE ' . $whereSql
        );
        $countStmt->execute($params);
        $total = (int)$countStmt->fetchColumn();
        $stmt = $this->pdo->prepare(
            'SELECT c.*, u.mobile, u.username, u.email, u.is_active AS user_is_active,
                    (SELECT COUNT(*) FROM pets p WHERE p.customer_id = c.id AND p.deleted_at IS NULL) AS pets_count
             FROM customers c JOIN users u ON u.id = c.user_id
             WHERE ' . $whereSql . ' ORDER BY c.id DESC LIMIT ' . (int)$limit . ' OFFSET ' . (int)$offset
        );
        $stmt->execute($params);
        return ['rows' => $stmt->fetchAll(), 'total' => $total];
    }

    public function assertUserIdentifierFree(string $mobile, ?string $username, ?int $excludeUserId = null): void
    {
        foreach ([['mobile', $mobile], ['username', $username]] as [$col, $val]) {
            if ($val === null || $val === '') {
                continue;
            }
            $sql = "SELECT COUNT(*) FROM users WHERE {$col} = ? AND deleted_at IS NULL";
            $params = [$val];
            if ($excludeUserId !== null) {
                $sql .= ' AND id <> ?';
                $params[] = $excludeUserId;
            }
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            if ((int)$stmt->fetchColumn() > 0) {
                throw new RuntimeException(($col === 'mobile' ? 'شماره موبایل' : 'نام کاربری') . ' قبلاً ثبت شده است.');
            }
        }
    }

    public function assignRole(int $userId, string $slug, string $now): void
    {
        $stmt = $this->pdo->prepare('SELECT id FROM roles WHERE slug = ?');
        $stmt->execute([$slug]);
        $roleId = $stmt->fetchColumn();
        if ($roleId === false) {
            throw new RuntimeException('نقش یافت نشد: ' . $slug);
        }
        $ins = $this->pdo->prepare('INSERT INTO user_role (user_id, role_id, assigned_at) VALUES (?, ?, ?)');
        $ins->execute([$userId, (int)$roleId, $now]);
    }

    private function nullIfEmpty(mixed $v): ?string
    {
        $s = trim((string)($v ?? ''));
        return $s === '' ? null : $s;
    }
}
