<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;

/**
 * In-app notifications (the bell in the top bar).
 *
 * Notifications are always scoped to a single user. A dedupe key makes the
 * same event idempotent (e.g. a reminder that must not repeat on every cron
 * run), while still allowing several users to receive the same event.
 */
final class NotificationService
{
    public function __construct(private readonly Database $db)
    {
    }

    public function notifyUser(
        int $userId,
        string $type,
        string $title,
        ?string $body = null,
        ?string $link = null,
        ?string $dedupeKey = null
    ): bool {
        if ($userId <= 0) {
            return false;
        }

        try {
            if ($dedupeKey !== null && $dedupeKey !== '') {
                $exists = (int) $this->db->scalar(
                    'SELECT COUNT(*) FROM notifications WHERE user_id = ? AND dedupe_key = ?',
                    [$userId, $dedupeKey]
                );

                if ($exists > 0) {
                    return false;
                }
            }

            $this->db->insert('notifications', [
                'user_id' => $userId,
                'type' => mb_substr($type, 0, 40),
                'title' => mb_substr($title, 0, 150),
                'body' => $body === null ? null : mb_substr($body, 0, 1000),
                'link' => $link === null ? null : mb_substr($link, 0, 190),
                'dedupe_key' => $dedupeKey,
                'read_at' => null,
                'created_at' => gmdate('Y-m-d H:i:s'),
            ]);

            return true;
        } catch (\Throwable) {
            // Notifications must never break a booking or a cron run.
            return false;
        }
    }

    /**
     * Send the same notification to every active user that has one of the
     * given roles. Returns the number of notifications created.
     *
     * @param array<int,string> $roles
     */
    public function notifyRoles(
        array $roles,
        string $type,
        string $title,
        ?string $body = null,
        ?string $link = null,
        ?string $dedupeKey = null
    ): int {
        if ($roles === []) {
            return 0;
        }

        $placeholders = implode(', ', array_fill(0, count($roles), '?'));
        $rows = $this->db->select(
            'SELECT DISTINCT u.id
             FROM users u
             INNER JOIN user_role ur ON ur.user_id = u.id
             INNER JOIN roles r ON r.id = ur.role_id
             WHERE r.slug IN (' . $placeholders . ') AND u.is_active = 1',
            array_values($roles)
        );

        $created = 0;
        foreach ($rows as $row) {
            if ($this->notifyUser((int) $row['id'], $type, $title, $body, $link, $dedupeKey)) {
                $created++;
            }
        }

        return $created;
    }

    public function notifyCustomer(int $customerId, string $type, string $title, ?string $body = null, ?string $link = null, ?string $dedupeKey = null): bool
    {
        $userId = $this->db->scalar('SELECT user_id FROM customers WHERE id = ?', [$customerId]);

        return $this->notifyUser((int) ($userId ?? 0), $type, $title, $body, $link, $dedupeKey);
    }

    public function notifyDoctor(int $doctorId, string $type, string $title, ?string $body = null, ?string $link = null, ?string $dedupeKey = null): bool
    {
        $userId = $this->db->scalar('SELECT user_id FROM doctors WHERE id = ?', [$doctorId]);

        return $this->notifyUser((int) ($userId ?? 0), $type, $title, $body, $link, $dedupeKey);
    }

    public function unreadCount(int $userId): int
    {
        if ($userId <= 0) {
            return 0;
        }

        return (int) $this->db->scalar(
            'SELECT COUNT(*) FROM notifications WHERE user_id = ? AND read_at IS NULL',
            [$userId]
        );
    }

    /** @return array<int,array<string,mixed>> */
    public function recent(int $userId, int $limit = 50): array
    {
        $limit = max(1, min(200, $limit));

        return $this->db->select(
            'SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC, id DESC LIMIT ' . $limit,
            [$userId]
        );
    }

    public function markRead(int $notificationId, int $userId): bool
    {
        $row = $this->db->first(
            'SELECT id FROM notifications WHERE id = ? AND user_id = ?',
            [$notificationId, $userId]
        );

        if ($row === null) {
            return false;
        }

        $this->db->update(
            'notifications',
            ['read_at' => gmdate('Y-m-d H:i:s')],
            ['id' => $notificationId, 'user_id' => $userId]
        );

        return true;
    }

    public function markAllRead(int $userId): int
    {
        if ($userId <= 0) {
            return 0;
        }

        return $this->db->update(
            'notifications',
            ['read_at' => gmdate('Y-m-d H:i:s')],
            ['user_id' => $userId]
        );
    }

    /**
     * Reminds the customer and the doctor about tomorrow's appointments.
     * Runs from the daily cron job; the dedupe key keeps it to one reminder
     * per appointment even if cron runs more than once a day.
     */
    public function sendReminders(?string $isoDate = null): int
    {
        $date = $isoDate ?? local_now()->modify('+1 day')->format('Y-m-d');

        $rows = $this->db->select(
            "SELECT a.id, a.appointment_code, a.start_time, a.customer_id, a.doctor_id,
                    c.full_name AS customer_name, p.name AS pet_name, d.full_name AS doctor_name
             FROM appointments a
             INNER JOIN customers c ON c.id = a.customer_id
             INNER JOIN pets p ON p.id = a.pet_id
             INNER JOIN doctors d ON d.id = a.doctor_id
             WHERE a.appointment_date = ? AND a.status IN ('pending', 'confirmed')
             ORDER BY a.start_time ASC",
            [$date]
        );

        $created = 0;
        $jDate = jdate($date);
        foreach ($rows as $row) {
            $time = substr((string) $row['start_time'], 0, 5);
            $dedupe = 'reminder:' . (int) $row['id'];
            $body = $jDate . ' ساعت ' . $time . ' — ' . $row['pet_name'] . ' با ' . $row['doctor_name'];

            if ($this->notifyCustomer(
                (int) $row['customer_id'],
                'appointment.reminder',
                'یادآوری نوبت فردا',
                $body,
                '/customer/appointments/' . (int) $row['id'],
                $dedupe
            )) {
                $created++;
            }

            if ($this->notifyDoctor(
                (int) $row['doctor_id'],
                'appointment.reminder',
                'نوبت فردا: ' . $row['customer_name'],
                $body,
                '/doctor/appointments/' . (int) $row['id'],
                $dedupe
            )) {
                $created++;
            }
        }

        return $created;
    }

    public static function typeLabel(string $type): string
    {
        return match ($type) {
            'appointment.created' => 'نوبت جدید',
            'appointment.reminder' => 'یادآوری',
            'appointment.status' => 'تغییر وضعیت',
            'visit.recorded' => 'پرونده ویزیت',
            'document.uploaded' => 'مدرک جدید',
            default => 'اطلاعیه',
        };
    }
}
