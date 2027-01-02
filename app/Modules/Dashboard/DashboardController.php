<?php
declare(strict_types=1);

namespace App\Modules\Dashboard;

use App\Core\Controller;
use App\Core\Response;
use App\Modules\Booking\BookingService;
use App\Modules\Core\AccessPolicy;

final class DashboardController extends Controller
{
    public function root(array $params): Response
    {
        $auth = $this->ctx->auth;
        if ($auth === null || !$auth->check()) {
            return $this->redirect('/login');
        }
        return $this->redirect($auth->homePath());
    }

    private function count(string $sql, array $params = []): int
    {
        $stmt = $this->ctx->pdo->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public function adminDashboard(array $params): Response
    {
        $today = date('Y-m-d');
        $booking = new BookingService($this->ctx->pdo, $this->ctx->settings, new AccessPolicy($this->ctx->pdo), $this->ctx->logger);
        $booking->expirePending();
        $todayAppointments = $booking->listFor($this->ctx->auth, ['date_from' => $today, 'date_to' => $today], 0, 50)['rows'];
        $expiringInsurances = $this->count(
            "SELECT COUNT(*) FROM insurance_records WHERE deleted_at IS NULL AND end_date >= ? AND end_date <= date(?, '+30 days')",
            [$today, $today]
        );
        // SQLite date() with modifier works; MySQL DATE_ADD differs - compute in PHP for portability.
        $in30 = date('Y-m-d', strtotime('+30 days'));
        $expiringInsurances = $this->count(
            'SELECT COUNT(*) FROM insurance_records WHERE deleted_at IS NULL AND end_date >= ? AND end_date <= ?',
            [$today, $in30]
        );
        return $this->view('admin/dashboard', [
            'stats' => [
                'customers' => $this->count('SELECT COUNT(*) FROM customers WHERE deleted_at IS NULL'),
                'pets' => $this->count('SELECT COUNT(*) FROM pets WHERE deleted_at IS NULL'),
                'unvisitedPets' => $this->count("SELECT COUNT(*) FROM pets WHERE deleted_at IS NULL AND visit_status = 'unvisited'"),
                'doctors' => $this->count('SELECT COUNT(*) FROM doctors WHERE deleted_at IS NULL'),
                'todayAppointments' => $this->count('SELECT COUNT(*) FROM appointments WHERE appointment_date = ?', [$today]),
                'pending' => $this->count("SELECT COUNT(*) FROM appointments WHERE status = 'pending'"),
                'upcoming' => $this->count("SELECT COUNT(*) FROM appointments WHERE status IN ('pending','confirmed','in_progress') AND appointment_date >= ?", [$today]),
                'expiringInsurances' => $expiringInsurances,
            ],
            'todayAppointments' => $todayAppointments,
            'statusLabels' => \App\Modules\Reporting\ReportingService::statusLabels(),
        ]);
    }

    public function doctorDashboard(array $params): Response
    {
        $doctorId = (int)$this->ctx->auth->doctorId();
        $today = date('Y-m-d');
        $booking = new BookingService($this->ctx->pdo, $this->ctx->settings, new AccessPolicy($this->ctx->pdo), $this->ctx->logger);
        $booking->expirePending($doctorId);
        $todayRows = $booking->listFor($this->ctx->auth, ['date_from' => $today, 'date_to' => $today], 0, 50)['rows'];
        $upcoming = $booking->listFor($this->ctx->auth, [
            'date_from' => $today,
            'status' => 'confirmed',
        ], 0, 5)['rows'];
        return $this->view('doctor/dashboard', [
            'stats' => [
                'today' => count($todayRows),
                'pending' => $this->count("SELECT COUNT(*) FROM appointments WHERE doctor_id = ? AND status = 'pending'", [$doctorId]),
                'assignedCustomers' => $this->count('SELECT COUNT(*) FROM doctor_customer_assignments WHERE doctor_id = ? AND is_active = 1', [$doctorId]),
                'completedMonth' => $this->count(
                    "SELECT COUNT(*) FROM appointments WHERE doctor_id = ? AND status = 'completed' AND appointment_date >= ?",
                    [$doctorId, date('Y-m-01')]
                ),
            ],
            'todayAppointments' => $todayRows,
            'upcoming' => $upcoming,
            'statusLabels' => \App\Modules\Reporting\ReportingService::statusLabels(),
        ]);
    }

    public function customerDashboard(array $params): Response
    {
        $customerId = (int)$this->ctx->auth->customerId();
        $today = date('Y-m-d');
        $booking = new BookingService($this->ctx->pdo, $this->ctx->settings, new AccessPolicy($this->ctx->pdo), $this->ctx->logger);
        $upcoming = $booking->listFor($this->ctx->auth, ['date_from' => $today], 0, 10)['rows'];
        $pets = $this->ctx->pdo->prepare('SELECT * FROM pets WHERE customer_id = ? AND deleted_at IS NULL ORDER BY id DESC');
        $pets->execute([$customerId]);
        $stmt = $this->ctx->pdo->prepare('SELECT * FROM doctors d JOIN doctor_customer_assignments a ON a.doctor_id = d.id WHERE a.customer_id = ? AND a.is_active = 1');
        $stmt->execute([$customerId]);
        $assigned = $stmt->fetch() ?: null;
        $in30 = date('Y-m-d', strtotime('+30 days'));
        return $this->view('customer/dashboard', [
            'pets' => $pets->fetchAll(),
            'upcoming' => $upcoming,
            'assignedDoctor' => $assigned,
            'expiringInsurances' => $this->count(
                'SELECT COUNT(*) FROM insurance_records i JOIN pets p ON p.id = i.pet_id WHERE p.customer_id = ? AND i.deleted_at IS NULL AND i.end_date >= ? AND i.end_date <= ?',
                [$customerId, $today, $in30]
            ),
            'maxUnvisited' => $this->ctx->settings->int('pet.max_unvisited_per_customer', 3),
            'statusLabels' => \App\Modules\Reporting\ReportingService::statusLabels(),
        ]);
    }

    // ---------- Notifications ----------
    public function notifications(array $params): Response
    {
        $stmt = $this->ctx->pdo->prepare('SELECT * FROM notifications WHERE user_id = ? ORDER BY id DESC LIMIT 100');
        $stmt->execute([(int)$this->ctx->auth->id()]);
        return $this->view('shared/notifications', ['notifications' => $stmt->fetchAll()]);
    }

    public function markNotificationRead(array $params): Response
    {
        $this->ctx->pdo->prepare('UPDATE notifications SET read_at = ? WHERE id = ? AND user_id = ? AND read_at IS NULL')
            ->execute([date('Y-m-d H:i:s'), (int)$params['id'], (int)$this->ctx->auth->id()]);
        $url = $this->str('url');
        return $this->redirect($url !== '' && str_starts_with($url, '/') ? $url : '/notifications');
    }

    public function markAllNotificationsRead(array $params): Response
    {
        $this->ctx->pdo->prepare('UPDATE notifications SET read_at = ? WHERE user_id = ? AND read_at IS NULL')
            ->execute([date('Y-m-d H:i:s'), (int)$this->ctx->auth->id()]);
        return $this->withSuccess($this->redirect('/notifications'), 'همه اعلان‌ها خوانده شد.');
    }
}
