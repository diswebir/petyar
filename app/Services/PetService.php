<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\App;
use App\Core\HttpException;
use Throwable;

/**
 * Pet management with the unvisited-pets cap (BR: max unvisited pets per customer).
 */
final class PetService
{
    public function __construct(private App $app)
    {
    }

    /** @return array<int,array<string,mixed>> */
    public function types(): array
    {
        return $this->app->db()->select('SELECT * FROM pet_types WHERE is_active = 1 ORDER BY sort_order ASC, id ASC');
    }

    /** @return array<int,array<string,mixed>> */
    public function breeds(?int $typeId = null): array
    {
        if ($typeId === null) {
            return $this->app->db()->select('SELECT * FROM pet_breeds WHERE is_active = 1 ORDER BY name_fa ASC');
        }

        return $this->app->db()->select(
            'SELECT * FROM pet_breeds WHERE pet_type_id = ? AND is_active = 1 ORDER BY name_fa ASC',
            [$typeId]
        );
    }

    /** @return array<int,array<string,mixed>> */
    public function forCustomer(int $customerId): array
    {
        return $this->app->db()->select(
            'SELECT p.*, pt.name_fa AS pet_type_name, pb.name_fa AS breed_name,
                    (SELECT COUNT(*) FROM visits v WHERE v.pet_id = p.id) AS visits_count
             FROM pets p
             INNER JOIN pet_types pt ON pt.id = p.pet_type_id
             LEFT JOIN pet_breeds pb ON pb.id = p.breed_id
             WHERE p.customer_id = ? AND p.deleted_at IS NULL AND p.is_active = 1
             ORDER BY p.created_at DESC',
            [$customerId]
        );
    }

    /**
     * @return array{items:array<int,array<string,mixed>>,total:int,page:int,pages:int}
     */
    public function paginate(string $search = '', int $page = 1, int $perPage = 15, ?int $doctorId = null): array
    {
        $db = $this->app->db();
        $page = max(1, $page);
        $perPage = max(5, min(100, $perPage));
        $where = ['p.deleted_at IS NULL', 'p.is_active = 1'];
        $bindings = [];

        if ($search !== '') {
            $where[] = '(p.name LIKE ? OR c.full_name LIKE ? OR c.mobile LIKE ?)';
            $like = '%' . $search . '%';
            $bindings = array_merge($bindings, [$like, $like, $like]);
        }

        if ($doctorId !== null) {
            $where[] = 'EXISTS (SELECT 1 FROM doctor_customer_assignments dca WHERE dca.customer_id = p.customer_id AND dca.doctor_id = ? AND dca.is_current = 1)';
            $bindings[] = $doctorId;
        }

        $whereSql = 'WHERE ' . implode(' AND ', $where);
        $total = (int) $db->scalar(
            'SELECT COUNT(*) FROM pets p INNER JOIN customers c ON c.id = p.customer_id ' . $whereSql,
            $bindings
        );
        $offset = ($page - 1) * $perPage;

        return [
            'items' => $db->select(
                'SELECT p.*, pt.name_fa AS pet_type_name, pb.name_fa AS breed_name,
                        c.full_name AS customer_name, c.mobile AS customer_mobile
                 FROM pets p
                 INNER JOIN customers c ON c.id = p.customer_id
                 INNER JOIN pet_types pt ON pt.id = p.pet_type_id
                 LEFT JOIN pet_breeds pb ON pb.id = p.breed_id
                 ' . $whereSql . '
                 ORDER BY p.created_at DESC
                 LIMIT ' . $perPage . ' OFFSET ' . $offset,
                $bindings
            ),
            'total' => $total,
            'page' => $page,
            'pages' => max(1, (int) ceil($total / $perPage)),
        ];
    }

    /** @return array<string,mixed>|null */
    public function find(int $id): ?array
    {
        return $this->app->db()->first(
            'SELECT p.*, pt.name_fa AS pet_type_name, pb.name_fa AS breed_name,
                    c.full_name AS customer_name, c.mobile AS customer_mobile, c.id AS customer_id
             FROM pets p
             INNER JOIN pet_types pt ON pt.id = p.pet_type_id
             LEFT JOIN pet_breeds pb ON pb.id = p.breed_id
             INNER JOIN customers c ON c.id = p.customer_id
             WHERE p.id = ? AND p.deleted_at IS NULL',
            [$id]
        );
    }

    public function unvisitedCount(int $customerId): int
    {
        return (int) $this->app->db()->scalar(
            "SELECT COUNT(*) FROM pets
             WHERE customer_id = ? AND visit_status = 'unvisited' AND deleted_at IS NULL AND is_active = 1",
            [$customerId]
        );
    }

    public function unvisitedLimit(): int
    {
        return max(1, $this->app->settings()->int('max_unvisited_pets', 3));
    }

    /** @param array<string,mixed> $data */
    public function create(array $data, int $actorId, bool $overrideLimit = false): array
    {
        $db = $this->app->db();
        $customerId = (int) ($data['customer_id'] ?? 0);

        $customer = $db->first('SELECT * FROM customers WHERE id = ? AND deleted_at IS NULL', [$customerId]);
        if ($customer === null) {
            throw HttpException::unprocessable('مشتری انتخابی معتبر نیست.');
        }

        $type = $db->first('SELECT * FROM pet_types WHERE id = ? AND is_active = 1', [(int) ($data['pet_type_id'] ?? 0)]);
        if ($type === null) {
            throw HttpException::unprocessable('نوع حیوان معتبر نیست.');
        }

        if (!empty($data['breed_id'])) {
            $breed = $db->first(
                'SELECT * FROM pet_breeds WHERE id = ? AND pet_type_id = ?',
                [(int) $data['breed_id'], (int) $type['id']]
            );
            if ($breed === null) {
                throw HttpException::unprocessable('نژاد انتخابی با نوع حیوان هم‌خوانی ندارد.');
            }
        }

        $limit = $this->unvisitedLimit();
        $unvisited = $this->unvisitedCount($customerId);

        if (!$overrideLimit && $unvisited >= $limit) {
            throw HttpException::unprocessable(
                sprintf(
                    'سقف حیوانات ویزیت‌نشده (%s مورد) تکمیل شده است. برای ثبت حیوان جدید ابتدا یکی از حیوانات را ویزیت کنید.',
                    fa_num($limit)
                )
            );
        }

        $now = gmdate('Y-m-d H:i:s');
        $petId = $db->insert('pets', [
            'customer_id' => $customerId,
            'name' => (string) $data['name'],
            'pet_type_id' => (int) $type['id'],
            'breed_id' => empty($data['breed_id']) ? null : (int) $data['breed_id'],
            'gender' => in_array($data['gender'] ?? 'unknown', ['male', 'female', 'unknown'], true) ? $data['gender'] : 'unknown',
            'birth_date' => parse_date_input($data['birth_date'] ?? null),
            'weight' => isset($data['weight']) && $data['weight'] !== '' ? (float) $data['weight'] : null,
            'color' => $data['color'] ?? null,
            'microchip_code' => $data['microchip_code'] ?? null,
            'visit_status' => 'unvisited',
            'notes' => $data['notes'] ?? null,
            'is_active' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $this->log($actorId, 'pet.created', $petId, 'ثبت حیوان ' . $data['name'], $overrideLimit && $unvisited >= $limit);

        /** @var array<string,mixed> $pet */
        $pet = $db->first('SELECT * FROM pets WHERE id = ?', [$petId]);

        return $pet;
    }

    /** @param array<string,mixed> $data */
    public function update(int $petId, array $data, int $actorId): array
    {
        $db = $this->app->db();
        $pet = $this->find($petId);

        if ($pet === null) {
            throw HttpException::notFound('حیوان یافت نشد.');
        }

        $typeId = (int) ($data['pet_type_id'] ?? $pet['pet_type_id']);
        $type = $db->first('SELECT * FROM pet_types WHERE id = ? AND is_active = 1', [$typeId]);

        if ($type === null) {
            throw HttpException::unprocessable('نوع حیوان معتبر نیست.');
        }

        $breedId = empty($data['breed_id']) ? null : (int) $data['breed_id'];
        if ($breedId !== null) {
            $breed = $db->first('SELECT id FROM pet_breeds WHERE id = ? AND pet_type_id = ?', [$breedId, $typeId]);
            if ($breed === null) {
                $breedId = null;
            }
        }

        $update = [
            'name' => (string) ($data['name'] ?? $pet['name']),
            'pet_type_id' => $typeId,
            'breed_id' => $breedId,
            'gender' => in_array($data['gender'] ?? $pet['gender'], ['male', 'female', 'unknown'], true) ? ($data['gender'] ?? $pet['gender']) : 'unknown',
            'birth_date' => parse_date_input($data['birth_date'] ?? null),
            'weight' => isset($data['weight']) && $data['weight'] !== '' ? (float) $data['weight'] : null,
            'color' => $data['color'] ?? null,
            'microchip_code' => $data['microchip_code'] ?? null,
            'notes' => $data['notes'] ?? null,
            'updated_at' => gmdate('Y-m-d H:i:s'),
        ];

        $db->update('pets', $update, ['id' => $petId]);
        $this->log($actorId, 'pet.updated', $petId, 'ویرایش حیوان ' . $update['name']);

        /** @var array<string,mixed> $updated */
        $updated = $db->first('SELECT * FROM pets WHERE id = ?', [$petId]);

        return $updated;
    }

    public function archive(int $petId, int $actorId): void
    {
        $db = $this->app->db();
        $pet = $this->find($petId);

        if ($pet === null) {
            throw HttpException::notFound('حیوان یافت نشد.');
        }

        $activeAppointments = (int) $db->scalar(
            "SELECT COUNT(*) FROM appointments WHERE pet_id = ? AND status IN ('pending', 'confirmed', 'in_progress')",
            [$petId]
        );

        if ($activeAppointments > 0) {
            throw HttpException::unprocessable('این حیوان نوبت فعال دارد و قابل بایگانی نیست.');
        }

        $now = gmdate('Y-m-d H:i:s');
        $db->update('pets', ['deleted_at' => $now, 'is_active' => 0, 'updated_at' => $now], ['id' => $petId]);
        $this->log($actorId, 'pet.archived', $petId, 'بایگانی حیوان ' . $pet['name']);
    }

    /** @return array<int,array<string,mixed>> */
    public function visits(int $petId): array
    {
        return $this->app->db()->select(
            'SELECT v.*, d.full_name AS doctor_name
             FROM visits v
             INNER JOIN doctors d ON d.id = v.doctor_id
             WHERE v.pet_id = ?
             ORDER BY v.visit_date DESC, v.id DESC',
            [$petId]
        );
    }

    /** @return array<int,array<string,mixed>> */
    public function appointments(int $petId): array
    {
        return $this->app->db()->select(
            'SELECT a.*, d.full_name AS doctor_name, vt.name_fa AS visit_type_name
             FROM appointments a
             INNER JOIN doctors d ON d.id = a.doctor_id
             INNER JOIN visit_types vt ON vt.id = a.visit_type_id
             WHERE a.pet_id = ?
             ORDER BY a.appointment_date DESC, a.start_time DESC',
            [$petId]
        );
    }

    /** @return array<string,mixed>|null */
    public function passport(int $petId): ?array
    {
        return $this->app->db()->first('SELECT * FROM pet_passports WHERE pet_id = ?', [$petId]);
    }

    /** @return array<string,mixed>|null */
    public function insurance(int $petId): ?array
    {
        return $this->app->db()->first(
            'SELECT * FROM insurance_records WHERE pet_id = ? ORDER BY id DESC LIMIT 1',
            [$petId]
        );
    }

    private function log(int $actorId, string $action, int $petId, string $description, bool $override = false): void
    {
        try {
            (new ActivityLogger($this->app->db()))->log(
                $actorId,
                'pets',
                $action,
                'pet',
                $petId,
                $override ? $description . ' (عبور از سقف ویزیت‌نشده)' : $description,
                $this->app->currentRequest()?->ip()
            );
        } catch (Throwable) {
            // best-effort
        }
    }
}
