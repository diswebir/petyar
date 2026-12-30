<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\App;
use Throwable;

/**
 * Scheduled maintenance executed by a cPanel cron job (no permanent worker).
 *
 * Every task is idempotent: running the command twice in a day is harmless.
 */
final class CronService
{
    public function __construct(private readonly App $app)
    {
    }

    /**
     * @return array{expired:int,no_show:int,backup:?string,pruned:int,sessions:int}
     */
    public function run(): array
    {
        $result = [
            'expired' => $this->expirePendingAppointments(),
            'no_show' => $this->markMissedAppointments(),
            'backup' => $this->createDailyBackupIfDue(),
            'pruned' => $this->pruneOldBackups(),
            'sessions' => $this->pruneSessions(),
            'reminders' => (new NotificationService($this->app->db()))->sendReminders(),
        ];

        $this->app->logger()->info('cron:run', $result);

        return $result;
    }

    /**
     * Pending requests that were never approved expire after the configured
     * window, which frees the reserved slot for other customers.
     */
    public function expirePendingAppointments(): int
    {
        $db = $this->app->db();
        $rows = $db->select(
            "SELECT id FROM appointments
             WHERE status = 'pending' AND expires_at IS NOT NULL AND expires_at < ?
             LIMIT 500",
            [gmdate('Y-m-d H:i:s')]
        );

        $count = 0;
        foreach ($rows as $row) {
            try {
                (new BookingService($db, $this->app->settings()))->transition(
                    (int) $row['id'],
                    'expired',
                    ['user_id' => null, 'roles' => ['system'], 'customer_id' => null],
                    'انقضای خودکار درخواست تأیید‌نشده'
                );
                $count++;
            } catch (Throwable $e) {
                $this->app->logger()->warning('cron: expire failed for #' . $row['id'] . ' — ' . $e->getMessage());
            }
        }

        return $count;
    }

    /**
     * Confirmed appointments from previous days without a visit are marked as
     * no-show so the reports do not stay artificially optimistic.
     */
    public function markMissedAppointments(): int
    {
        $db = $this->app->db();
        $rows = $db->select(
            "SELECT a.id FROM appointments a
             LEFT JOIN visits v ON v.appointment_id = a.id
             WHERE a.status = 'confirmed' AND a.appointment_date < ? AND v.id IS NULL
             LIMIT 500",
            [local_today()]
        );

        $count = 0;
        foreach ($rows as $row) {
            try {
                (new BookingService($db, $this->app->settings()))->transition(
                    (int) $row['id'],
                    'no_show',
                    ['user_id' => null, 'roles' => ['system'], 'customer_id' => null],
                    'عدم حضور — ثبت خودکار پایان روز'
                );
                $count++;
            } catch (Throwable $e) {
                $this->app->logger()->warning('cron: no_show failed for #' . $row['id'] . ' — ' . $e->getMessage());
            }
        }

        return $count;
    }

    /**
     * Creates at most one automatic backup per calendar day when enabled.
     */
    public function createDailyBackupIfDue(): ?string
    {
        if (!$this->app->settings()->bool('auto_backup_enabled', false)) {
            return null;
        }

        $today = local_today();
        $last = $this->app->db()->first(
            "SELECT id, created_at FROM backup_records WHERE mode = 'auto' ORDER BY id DESC LIMIT 1"
        );

        if ($last !== null) {
            $timezone = new \DateTimeZone((string) $this->app->settings()->get('timezone', 'Asia/Tehran'));
            $created = \DateTimeImmutable::createFromFormat('!Y-m-d H:i:s', (string) $last['created_at'], new \DateTimeZone('UTC'));

            if ($created !== false && $created->setTimezone($timezone)->format('Y-m-d') === $today) {
                return null;
            }
        }

        $record = (new BackupService($this->app))->create('auto');

        return (string) ($record['filename'] ?? '');
    }

    /**
     * Deletes automatic backups older than the retention window. Manual
     * backups are never pruned automatically.
     */
    public function pruneOldBackups(): int
    {
        $days = max(1, $this->app->settings()->int('backup_retention_days', 14));
        $cutoff = local_now()
            ->modify('-' . $days . ' days')
            ->setTimezone(new \DateTimeZone('UTC'))
            ->format('Y-m-d H:i:s');

        $rows = $this->app->db()->select(
            "SELECT * FROM backup_records WHERE mode = 'auto' AND created_at < ? LIMIT 200",
            [$cutoff]
        );

        $service = new BackupService($this->app);
        $count = 0;

        foreach ($rows as $row) {
            $path = $service->filePath($row);
            if (is_file($path)) {
                @unlink($path);
            }
            $this->app->db()->delete('backup_records', ['id' => (int) $row['id']]);
            $count++;
        }

        return $count;
    }

    public function pruneSessions(): int
    {
        $lifetime = (int) $this->app->config('session.lifetime_minutes', 120) * 60;

        return $this->app->db()->execute(
            'DELETE FROM sessions WHERE last_activity < ?',
            [time() - $lifetime]
        );
    }
}
