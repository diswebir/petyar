<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\App;

/**
 * Dashboard statistics with straightforward, documented queries.
 */
final class DashboardService
{
    public function __construct(private App $app)
    {
    }

    /** @return array<string,mixed> */
    public function admin(): array
    {
        $db = $this->app->db();
        $today = local_today();

        $todayRows = $db->select(
            'SELECT status, COUNT(*) AS total FROM appointments WHERE appointment_date = ? GROUP BY status',
            [$today]
        );

        $todayByStatus = [];
        foreach ($todayRows as $row) {
            $todayByStatus[(string) $row['status']] = (int) $row['total'];
        }

        $week = [];
        for ($i = 0; $i < 7; $i++) {
            $date = local_now()->modify('-' . (6 - $i) . ' days')->format('Y-m-d');
            $week[] = [
                'date' => $date,
                'label' => jdate($date, 'm/d'),
                'total' => (int) $db->scalar(
                    "SELECT COUNT(*) FROM appointments WHERE appointment_date = ? AND status <> 'cancelled'",
                    [$date]
                ),
            ];
        }

        return [
            'customers' => (int) $db->scalar('SELECT COUNT(*) FROM customers WHERE deleted_at IS NULL'),
            'pets' => (int) $db->scalar('SELECT COUNT(*) FROM pets WHERE deleted_at IS NULL AND is_active = 1'),
            'unvisited_pets' => (int) $db->scalar("SELECT COUNT(*) FROM pets WHERE visit_status = 'unvisited' AND deleted_at IS NULL AND is_active = 1"),
            'doctors' => (int) $db->scalar('SELECT COUNT(*) FROM doctors WHERE deleted_at IS NULL AND is_active = 1'),
            'today_total' => array_sum($todayByStatus),
            'today_by_status' => $todayByStatus,
            'pending' => (int) $db->scalar("SELECT COUNT(*) FROM appointments WHERE status = 'pending'"),
            'completed_today' => $todayByStatus['completed'] ?? 0,
            'month_visits' => (int) $db->scalar(
                'SELECT COUNT(*) FROM visits WHERE visit_date >= ?',
                [local_now()->modify('first day of this month')->format('Y-m-d')]
            ),
            'week' => $week,
            'today_appointments' => (new BookingService($db, $this->app->settings()))->appointmentsForDate($today),
            'upcoming' => $db->select(
                "SELECT a.*, c.full_name AS customer_name, p.name AS pet_name, d.full_name AS doctor_name
                 FROM appointments a
                 INNER JOIN customers c ON c.id = a.customer_id
                 INNER JOIN pets p ON p.id = a.pet_id
                 INNER JOIN doctors d ON d.id = a.doctor_id
                 WHERE a.appointment_date >= ? AND a.status IN ('pending', 'confirmed')
                 ORDER BY a.appointment_date ASC, a.start_time ASC
                 LIMIT 8",
                [$today]
            ),
        ];
    }

    /** @return array<string,mixed> */
    public function doctor(int $doctorId): array
    {
        $db = $this->app->db();
        $today = local_today();

        return [
            'today_appointments' => $db->select(
                'SELECT a.*, c.full_name AS customer_name, c.mobile AS customer_mobile,
                        p.name AS pet_name, pt.name_fa AS pet_type_name, vt.name_fa AS visit_type_name
                 FROM appointments a
                 INNER JOIN customers c ON c.id = a.customer_id
                 INNER JOIN pets p ON p.id = a.pet_id
                 INNER JOIN pet_types pt ON pt.id = p.pet_type_id
                 INNER JOIN visit_types vt ON vt.id = a.visit_type_id
                 WHERE a.doctor_id = ? AND a.appointment_date = ?
                 ORDER BY a.start_time ASC',
                [$doctorId, $today]
            ),
            'pending_count' => (int) $db->scalar(
                "SELECT COUNT(*) FROM appointments WHERE doctor_id = ? AND status = 'pending'",
                [$doctorId]
            ),
            'today_count' => (int) $db->scalar(
                "SELECT COUNT(*) FROM appointments WHERE doctor_id = ? AND appointment_date = ? AND status <> 'cancelled'",
                [$doctorId, $today]
            ),
            'completed_today' => (int) $db->scalar(
                "SELECT COUNT(*) FROM appointments WHERE doctor_id = ? AND appointment_date = ? AND status = 'completed'",
                [$doctorId, $today]
            ),
            'assigned_customers' => (int) $db->scalar(
                'SELECT COUNT(*) FROM doctor_customer_assignments WHERE doctor_id = ? AND is_current = 1',
                [$doctorId]
            ),
            'month_visits' => (int) $db->scalar(
                'SELECT COUNT(*) FROM visits WHERE doctor_id = ? AND visit_date >= ?',
                [$doctorId, local_now()->modify('first day of this month')->format('Y-m-d')]
            ),
            'recent_visits' => (new MedicalService($this->app))->visitsForDoctor($doctorId, 5),
        ];
    }

    /** @return array<string,mixed> */
    public function customer(int $customerId): array
    {
        $db = $this->app->db();
        $petService = new PetService($this->app);

        $upcoming = $db->select(
            "SELECT a.*, p.name AS pet_name, d.full_name AS doctor_name, vt.name_fa AS visit_type_name
             FROM appointments a
             INNER JOIN pets p ON p.id = a.pet_id
             INNER JOIN doctors d ON d.id = a.doctor_id
             INNER JOIN visit_types vt ON vt.id = a.visit_type_id
             WHERE a.customer_id = ? AND a.appointment_date >= ?
               AND a.status IN ('pending', 'confirmed', 'in_progress')
             ORDER BY a.appointment_date ASC, a.start_time ASC
             LIMIT 5",
            [$customerId, local_today()]
        );

        $recentVisits = $db->select(
            'SELECT v.*, p.name AS pet_name, d.full_name AS doctor_name
             FROM visits v
             INNER JOIN pets p ON p.id = v.pet_id
             INNER JOIN doctors d ON d.id = v.doctor_id
             WHERE v.customer_id = ?
             ORDER BY v.visit_date DESC, v.id DESC
             LIMIT 5',
            [$customerId]
        );

        return [
            'pets' => $petService->forCustomer($customerId),
            'upcoming' => $upcoming,
            'recent_visits' => $recentVisits,
            'unvisited' => $petService->unvisitedCount($customerId),
            'limit' => $petService->unvisitedLimit(),
            'past_visits_count' => (int) $db->scalar('SELECT COUNT(*) FROM visits WHERE customer_id = ?', [$customerId]),
        ];
    }
}
