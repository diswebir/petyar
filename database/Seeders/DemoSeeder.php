<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Core\Database;
use App\Services\BookingService;
use Throwable;

/**
 * Optional demo dataset for staging/screenshots. Never runs during install.
 * Idempotent: exits early if any doctor already exists.
 */
final class DemoSeeder
{
    public static function run(Database $db): void
    {
        if ((int) $db->scalar('SELECT COUNT(*) FROM doctors') > 0) {
            return;
        }

        $now = gmdate('Y-m-d H:i:s');
        $doctorRoleId = (int) $db->scalar("SELECT id FROM roles WHERE slug = 'doctor'");
        $customerRoleId = (int) $db->scalar("SELECT id FROM roles WHERE slug = 'customer'");

        $doctors = [
            ['name' => 'دکتر سارا محمدی', 'mobile' => '09120001001', 'specialty' => 'جراحی و ارتوپدی', 'code' => 'D-1001', 'color' => '#0f766e'],
            ['name' => 'دکتر امیر رضایی', 'mobile' => '09120001002', 'specialty' => 'بیماری‌های داخلی', 'code' => 'D-1002', 'color' => '#2563eb'],
        ];

        $doctorIds = [];
        foreach ($doctors as $doctor) {
            $userId = $db->insert('users', [
                'full_name' => $doctor['name'],
                'mobile' => $doctor['mobile'],
                'username' => $doctor['mobile'],
                'password' => password_hash('Demo12345', PASSWORD_BCRYPT, ['cost' => 10]),
                'is_active' => 1,
                'must_change_password' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            if ($doctorRoleId > 0) {
                $db->insert('user_role', ['user_id' => $userId, 'role_id' => $doctorRoleId, 'assigned_at' => $now]);
            }

            $doctorId = $db->insert('doctors', [
                'user_id' => $userId,
                'full_name' => $doctor['name'],
                'specialty' => $doctor['specialty'],
                'medical_code' => $doctor['code'],
                'color' => $doctor['color'],
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            foreach (range(0, 6) as $weekday) {
                $db->insert('doctor_schedules', [
                    'doctor_id' => $doctorId,
                    'weekday' => $weekday,
                    'is_active' => $weekday <= 4 ? 1 : 0,
                    'start_time' => $weekday === 4 ? '09:00:00' : '10:00:00',
                    'end_time' => '18:00:00',
                    'slot_duration' => null,
                ]);
            }

            $doctorIds[] = $doctorId;
        }

        $petTypeId = static function (string $name) use ($db): int {
            return (int) $db->scalar('SELECT id FROM pet_types WHERE name_fa = ?', [$name]);
        };

        $catType = $petTypeId('گربه');
        $dogType = $petTypeId('سگ');
        $birdType = $petTypeId('پرنده');

        $customers = [
            ['name' => 'مریم احمدی', 'mobile' => '09350002001', 'pets' => [
                ['name' => 'میو', 'type' => $catType ?: 1, 'gender' => 'female', 'weight' => 3.8, 'color' => 'سه‌رنگ', 'birth' => '2022-04-10'],
                ['name' => 'پیشی', 'type' => $catType ?: 1, 'gender' => 'male', 'weight' => 4.4, 'color' => 'نارنجی', 'birth' => '2021-09-02'],
            ]],
            ['name' => 'علی کریمی', 'mobile' => '09350002002', 'pets' => [
                ['name' => 'راکی', 'type' => $dogType ?: 1, 'gender' => 'male', 'weight' => 22.5, 'color' => 'قهوه‌ای', 'birth' => '2020-01-15'],
            ]],
            ['name' => 'زهرا نوری', 'mobile' => '09350002003', 'pets' => [
                ['name' => 'کوکو', 'type' => $birdType ?: 1, 'gender' => 'unknown', 'weight' => 0.12, 'color' => 'زرد', 'birth' => '2023-06-01'],
            ]],
        ];

        /** @var array<int,array{customer:int,pet:int}> $createdPets */
        $createdPets = [];

        foreach ($customers as $index => $customer) {
            $userId = null;
            if ($index === 0 && $customerRoleId > 0) {
                $userId = $db->insert('users', [
                    'full_name' => $customer['name'],
                    'mobile' => $customer['mobile'],
                    'username' => $customer['mobile'],
                    'password' => password_hash('Demo12345', PASSWORD_BCRYPT, ['cost' => 10]),
                    'is_active' => 1,
                    'must_change_password' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
                $db->insert('user_role', ['user_id' => $userId, 'role_id' => $customerRoleId, 'assigned_at' => $now]);
            }

            $customerId = $db->insert('customers', [
                'user_id' => $userId,
                'full_name' => $customer['name'],
                'mobile' => $customer['mobile'],
                'address' => 'تهران، خیابان ولیعصر',
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $db->insert('doctor_customer_assignments', [
                'doctor_id' => $doctorIds[$index % count($doctorIds)],
                'customer_id' => $customerId,
                'assigned_by' => null,
                'is_current' => 1,
                'assigned_at' => $now,
            ]);

            foreach ($customer['pets'] as $pet) {
                $petId = $db->insert('pets', [
                    'customer_id' => $customerId,
                    'name' => $pet['name'],
                    'pet_type_id' => $pet['type'],
                    'gender' => $pet['gender'],
                    'birth_date' => $pet['birth'],
                    'weight' => $pet['weight'],
                    'color' => $pet['color'],
                    'visit_status' => 'unvisited',
                    'is_active' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                $createdPets[] = ['customer' => $customerId, 'pet' => $petId];
            }
        }

        $visitTypes = $db->select('SELECT id, duration_minutes, buffer_minutes FROM visit_types ORDER BY sort_order ASC, id ASC');
        if ($visitTypes === []) {
            return;
        }

        // Two completed visits in the past and two upcoming appointments.
        $plan = [
            ['offset' => -14, 'status' => 'completed', 'slot' => '10:00'],
            ['offset' => -7, 'status' => 'completed', 'slot' => '11:30'],
            ['offset' => 1, 'status' => 'confirmed', 'slot' => '10:30'],
            ['offset' => 2, 'status' => 'pending', 'slot' => '16:00'],
        ];

        foreach ($plan as $index => $item) {
            $entry = $createdPets[$index % count($createdPets)];
            $date = local_today();
            $date = (new \DateTimeImmutable($date))->modify(($item['offset'] >= 0 ? '+' : '') . $item['offset'] . ' days')->format('Y-m-d');
            if (BookingService::weekdayIndex($date) >= 5) {
                $date = (new \DateTimeImmutable($date))->modify('+2 days')->format('Y-m-d');
            }

            $type = $visitTypes[$index % count($visitTypes)];
            $start = $item['slot'] . ':00';
            $endMinutes = time_to_minutes($start) + (int) $type['duration_minutes'];

            try {
                $appointmentId = $db->insert('appointments', [
                    'appointment_code' => 'DEMO-' . str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT),
                    'customer_id' => $entry['customer'],
                    'pet_id' => $entry['pet'],
                    'doctor_id' => $doctorIds[$index % count($doctorIds)],
                    'visit_type_id' => (int) $type['id'],
                    'appointment_date' => $date,
                    'start_time' => $start,
                    'end_time' => minutes_to_time($endMinutes) . ':00',
                    'duration_minutes' => (int) $type['duration_minutes'],
                    'buffer_minutes' => (int) $type['buffer_minutes'],
                    'blocked_until' => minutes_to_time($endMinutes + (int) $type['buffer_minutes']) . ':00',
                    'status' => $item['status'],
                    'source' => 'admin_panel',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            } catch (Throwable) {
                continue;
            }

            $db->insert('appointment_status_history', [
                'appointment_id' => $appointmentId,
                'from_status' => null,
                'to_status' => $item['status'],
                'reason' => 'داده نمونه',
                'created_at' => $now,
            ]);

            if ($item['status'] === 'completed') {
                $db->insert('visits', [
                    'appointment_id' => $appointmentId,
                    'customer_id' => $entry['customer'],
                    'pet_id' => $entry['pet'],
                    'doctor_id' => $doctorIds[$index % count($doctorIds)],
                    'visit_date' => $date,
                    'chief_complaint' => 'بی‌اشتهایی و کم‌تحرکی',
                    'examination' => 'دمای بدن طبیعی، مخاط صورتی',
                    'diagnosis' => 'التهاب خفیف معده',
                    'treatment' => 'رژیم غذایی سبک و آنتی‌اسید',
                    'prescription' => 'شربت ضد اسید ۲ بار در روز',
                    'outcome' => 'treated',
                    'created_at' => $now,
                ]);
                $db->update('pets', ['visit_status' => 'visited'], ['id' => $entry['pet']]);
            }
        }
    }
}
