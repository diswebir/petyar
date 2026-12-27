<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\App;
use App\Core\HttpException;
use Throwable;

/**
 * Customer (CRM) operations, including optional login accounts and doctor assignment.
 */
final class CustomerService
{
    public function __construct(private App $app)
    {
    }

    /**
     * @return array{items:array<int,array<string,mixed>>,total:int,page:int,pages:int,per_page:int}
     */
    public function paginate(string $search = '', int $page = 1, int $perPage = 15, ?int $doctorId = null): array
    {
        $db = $this->app->db();
        $page = max(1, $page);
        $perPage = max(5, min(100, $perPage));
        $where = ['c.deleted_at IS NULL'];
        $bindings = [];

        if ($search !== '') {
            $where[] = '(c.full_name LIKE ? OR c.mobile LIKE ? OR c.national_code LIKE ?)';
            $like = '%' . $search . '%';
            $bindings = array_merge($bindings, [$like, $like, $like]);
        }

        if ($doctorId !== null) {
            $where[] = 'EXISTS (SELECT 1 FROM doctor_customer_assignments dca WHERE dca.customer_id = c.id AND dca.doctor_id = ? AND dca.is_current = 1)';
            $bindings[] = $doctorId;
        }

        $whereSql = 'WHERE ' . implode(' AND ', $where);
        $total = (int) $db->scalar('SELECT COUNT(*) FROM customers c ' . $whereSql, $bindings);
        $offset = ($page - 1) * $perPage;

        $items = $db->select(
            'SELECT c.*,
                    (SELECT COUNT(*) FROM pets p WHERE p.customer_id = c.id AND p.deleted_at IS NULL AND p.is_active = 1) AS pets_count,
                    (SELECT d.full_name FROM doctor_customer_assignments dca
                        INNER JOIN doctors d ON d.id = dca.doctor_id
                        WHERE dca.customer_id = c.id AND dca.is_current = 1 LIMIT 1) AS doctor_name
             FROM customers c ' . $whereSql . '
             ORDER BY c.created_at DESC, c.id DESC
             LIMIT ' . $perPage . ' OFFSET ' . $offset,
            $bindings
        );

        return [
            'items' => $items,
            'total' => $total,
            'page' => $page,
            'pages' => max(1, (int) ceil($total / $perPage)),
            'per_page' => $perPage,
        ];
    }

    /** @return array<string,mixed>|null */
    public function find(int $id): ?array
    {
        return $this->app->db()->first(
            'SELECT c.*, u.username AS user_username, u.is_active AS user_is_active
             FROM customers c
             LEFT JOIN users u ON u.id = c.user_id
             WHERE c.id = ? AND c.deleted_at IS NULL',
            [$id]
        );
    }

    /** @return array<string,mixed>|null */
    public function findByUserId(int $userId): ?array
    {
        return $this->app->db()->first(
            'SELECT * FROM customers WHERE user_id = ? AND deleted_at IS NULL',
            [$userId]
        );
    }

    /** @param array<string,mixed> $data */
    public function create(array $data, int $actorId, ?int $doctorId = null): array
    {
        $db = $this->app->db();
        $mobile = \App\Core\Auth::normalizeMobile((string) ($data['mobile'] ?? ''));

        if ($mobile === null) {
            throw HttpException::unprocessable('شماره موبایل معتبر نیست.');
        }

        $exists = (int) $db->scalar(
            'SELECT COUNT(*) FROM customers WHERE mobile = ? AND deleted_at IS NULL',
            [$mobile]
        );

        if ($exists > 0) {
            throw HttpException::unprocessable('مشتری با این شماره موبایل قبلاً ثبت شده است.');
        }

        return $db->transaction(function ($db) use ($data, $actorId, $mobile, $doctorId): array {
            $now = gmdate('Y-m-d H:i:s');
            $customerId = $db->insert('customers', [
                'user_id' => null,
                'full_name' => (string) $data['full_name'],
                'mobile' => $mobile,
                'national_code' => $data['national_code'] ?? null,
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? null,
                'notes' => $data['notes'] ?? null,
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            if (!empty($data['password'])) {
                $this->createLoginAccount($customerId, (string) $data['password'], $mobile, (string) $data['full_name']);
            }

            if ($doctorId !== null && $doctorId > 0) {
                $this->assignDoctor($customerId, $doctorId, $actorId);
            }

            $this->log($actorId, 'customer.created', $customerId, 'ثبت مشتری ' . $data['full_name']);

            /** @var array<string,mixed> $customer */
            $customer = $db->first('SELECT * FROM customers WHERE id = ?', [$customerId]);

            return $customer;
        });
    }

    /** @param array<string,mixed> $data */
    public function update(int $id, array $data, int $actorId): array
    {
        $db = $this->app->db();
        $customer = $this->find($id);

        if ($customer === null) {
            throw HttpException::notFound('مشتری یافت نشد.');
        }

        $mobile = \App\Core\Auth::normalizeMobile((string) ($data['mobile'] ?? $customer['mobile']));
        if ($mobile === null) {
            throw HttpException::unprocessable('شماره موبایل معتبر نیست.');
        }

        $duplicate = (int) $db->scalar(
            'SELECT COUNT(*) FROM customers WHERE mobile = ? AND id <> ? AND deleted_at IS NULL',
            [$mobile, $id]
        );

        if ($duplicate > 0) {
            throw HttpException::unprocessable('شماره موبایل برای مشتری دیگری ثبت شده است.');
        }

        $db->update('customers', [
            'full_name' => (string) ($data['full_name'] ?? $customer['full_name']),
            'mobile' => $mobile,
            'national_code' => $data['national_code'] ?? null,
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
            'notes' => $data['notes'] ?? null,
            'updated_at' => gmdate('Y-m-d H:i:s'),
        ], ['id' => $id]);

        if (!empty($data['password'])) {
            if ($customer['user_id'] === null) {
                $this->createLoginAccount($id, (string) $data['password'], $mobile, (string) ($data['full_name'] ?? $customer['full_name']));
            } else {
                $this->resetPassword((int) $customer['user_id'], (string) $data['password']);
            }
        }

        if (array_key_exists('doctor_id', $data)) {
            $doctorId = $data['doctor_id'] === null || $data['doctor_id'] === '' ? null : (int) $data['doctor_id'];
            $this->assignDoctor($id, $doctorId, $actorId);
        }

        $this->log($actorId, 'customer.updated', $id, 'ویرایش مشتری ' . ($data['full_name'] ?? $customer['full_name']));

        /** @var array<string,mixed> $updated */
        $updated = $db->first('SELECT * FROM customers WHERE id = ?', [$id]);

        return $updated;
    }

    public function archive(int $id, int $actorId): void
    {
        $db = $this->app->db();
        $customer = $this->find($id);

        if ($customer === null) {
            throw HttpException::notFound('مشتری یافت نشد.');
        }

        $activeAppointments = (int) $db->scalar(
            "SELECT COUNT(*) FROM appointments WHERE customer_id = ? AND status IN ('pending', 'confirmed', 'in_progress')",
            [$id]
        );

        if ($activeAppointments > 0) {
            throw HttpException::unprocessable('این مشتری نوبت فعال دارد و قابل بایگانی نیست.');
        }

        $now = gmdate('Y-m-d H:i:s');
        $db->update('customers', ['deleted_at' => $now, 'is_active' => 0, 'updated_at' => $now], ['id' => $id]);

        if ($customer['user_id'] !== null) {
            $db->update('users', ['is_active' => 0, 'deleted_at' => $now, 'updated_at' => $now], ['id' => (int) $customer['user_id']]);
        }

        $this->log($actorId, 'customer.archived', $id, 'بایگانی مشتری ' . $customer['full_name']);
    }

    public function assignDoctor(int $customerId, ?int $doctorId, int $actorId): void
    {
        $db = $this->app->db();
        $now = gmdate('Y-m-d H:i:s');

        if ($doctorId !== null) {
            $doctor = $db->first('SELECT id FROM doctors WHERE id = ? AND is_active = 1 AND deleted_at IS NULL', [$doctorId]);
            if ($doctor === null) {
                throw HttpException::unprocessable('پزشک انتخابی معتبر نیست.');
            }
        }

        $db->transaction(function ($db) use ($customerId, $doctorId, $actorId, $now): void {
            $db->execute(
                'UPDATE doctor_customer_assignments SET is_current = 0 WHERE customer_id = ? AND is_current = 1',
                [$customerId]
            );

            if ($doctorId !== null) {
                $db->insert('doctor_customer_assignments', [
                    'doctor_id' => $doctorId,
                    'customer_id' => $customerId,
                    'assigned_by' => $actorId,
                    'is_current' => 1,
                    'assigned_at' => $now,
                ]);
            }
        });

        $this->log($actorId, 'customer.doctor_assigned', $customerId, 'تغییر پزشک مشتری');
    }

    /** @return array<string,mixed>|null */
    public function currentDoctor(int $customerId): ?array
    {
        return $this->app->db()->first(
            'SELECT d.* FROM doctor_customer_assignments dca
             INNER JOIN doctors d ON d.id = dca.doctor_id
             WHERE dca.customer_id = ? AND dca.is_current = 1
             LIMIT 1',
            [$customerId]
        );
    }

    /** @return array<int,array<string,mixed>> */
    public function pets(int $customerId): array
    {
        return $this->app->db()->select(
            'SELECT p.*, pt.name_fa AS pet_type_name, pb.name_fa AS breed_name
             FROM pets p
             INNER JOIN pet_types pt ON pt.id = p.pet_type_id
             LEFT JOIN pet_breeds pb ON pb.id = p.breed_id
             WHERE p.customer_id = ? AND p.deleted_at IS NULL AND p.is_active = 1
             ORDER BY p.created_at DESC',
            [$customerId]
        );
    }

    /** @return array<int,array<string,mixed>> */
    public function appointments(int $customerId, bool $upcomingOnly = false): array
    {
        $sql = 'SELECT a.*, p.name AS pet_name, d.full_name AS doctor_name, vt.name_fa AS visit_type_name
                FROM appointments a
                INNER JOIN pets p ON p.id = a.pet_id
                INNER JOIN doctors d ON d.id = a.doctor_id
                INNER JOIN visit_types vt ON vt.id = a.visit_type_id
                WHERE a.customer_id = ?';

        $bindings = [$customerId];

        if ($upcomingOnly) {
            $sql .= " AND a.status IN ('pending', 'confirmed', 'in_progress') AND a.appointment_date >= ?";
            $bindings[] = local_today();
        }

        $sql .= ' ORDER BY a.appointment_date DESC, a.start_time DESC';

        return $this->app->db()->select($sql, $bindings);
    }

    /** @return array<int,array<string,mixed>> */
    public function allDoctors(): array
    {
        return $this->app->db()->select(
            'SELECT id, full_name, specialty, color FROM doctors
             WHERE is_active = 1 AND deleted_at IS NULL
             ORDER BY full_name ASC'
        );
    }

    private function createLoginAccount(int $customerId, string $password, string $mobile, string $fullName): void
    {
        $db = $this->app->db();
        $now = gmdate('Y-m-d H:i:s');
        $userId = $db->insert('users', [
            'full_name' => $fullName,
            'mobile' => $mobile,
            'username' => $mobile,
            'password' => $this->app->auth()->hashPassword($password),
            'is_active' => 1,
            'must_change_password' => 0,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $roleId = (int) $db->scalar("SELECT id FROM roles WHERE slug = 'customer'");
        if ($roleId > 0) {
            $db->insert('user_role', ['user_id' => $userId, 'role_id' => $roleId, 'assigned_at' => $now]);
        }

        $db->update('customers', ['user_id' => $userId, 'updated_at' => $now], ['id' => $customerId]);
    }

    private function resetPassword(int $userId, string $password): void
    {
        $this->app->db()->update('users', [
            'password' => $this->app->auth()->hashPassword($password),
            'must_change_password' => 1,
            'updated_at' => gmdate('Y-m-d H:i:s'),
        ], ['id' => $userId]);
    }

    private function log(int $actorId, string $action, int $entityId, string $description): void
    {
        try {
            (new ActivityLogger($this->app->db()))->log(
                $actorId,
                'crm',
                $action,
                'customer',
                $entityId,
                $description,
                $this->app->currentRequest()?->ip()
            );
        } catch (Throwable) {
            // Activity logging is best-effort.
        }
    }
}
