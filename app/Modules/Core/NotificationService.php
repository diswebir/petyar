<?php
declare(strict_types=1);

namespace App\Modules\Core;

use PDO;

final class NotificationService
{
    public function __construct(private PDO $pdo) {}

    public function notify(int $userId, string $type, string $title, string $body, ?string $url = null, string $severity = 'info'): void
    {
        try {
            $stmt = $this->pdo->prepare(
                'INSERT INTO notifications (user_id, type, title, body, action_url, severity, created_at) VALUES (?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([$userId, $type, mb_substr($title, 0, 150), mb_substr($body, 0, 500), $url, $severity, date('Y-m-d H:i:s')]);
        } catch (\Throwable) {
        }
    }

    public function notifyCustomer(int $customerId, string $type, string $title, string $body, ?string $url = null, string $severity = 'info'): void
    {
        $stmt = $this->pdo->prepare('SELECT user_id FROM customers WHERE id = ?');
        $stmt->execute([$customerId]);
        $uid = $stmt->fetchColumn();
        if ($uid !== false) {
            $this->notify((int)$uid, $type, $title, $body, $url, $severity);
        }
    }

    public function notifyDoctor(int $doctorId, string $type, string $title, string $body, ?string $url = null, string $severity = 'info'): void
    {
        $stmt = $this->pdo->prepare('SELECT user_id FROM doctors WHERE id = ?');
        $stmt->execute([$doctorId]);
        $uid = $stmt->fetchColumn();
        if ($uid !== false) {
            $this->notify((int)$uid, $type, $title, $body, $url, $severity);
        }
    }
}
