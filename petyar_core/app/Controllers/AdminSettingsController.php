<?php
namespace App\Controllers;

use App\Models\SettingModel;
use App\Services\BackupService;
use App\Services\InstallerService;
use App\Services\NotificationService;

class AdminSettingsController
{
    public function index(): void
    {
        require_role(['admin']); require_perm('settings.edit');
        view('settings/index', ['title' => 'تنظیمات کلینیک', 'current' => (new SettingModel(db()))->all()]);
    }

    public function update(): void
    {
        require_role(['admin']); require_perm('settings.edit');
        $clinic = post('clinic_name');
        if ($clinic === '') fail_with('نام کلینیک الزامی است.', '/admin/settings');
        $color = post('primary_color', '#0f766e');
        if (!preg_match('/^#[0-9a-fA-F]{6}$/', $color)) $color = '#0f766e';
        $tz = post('timezone', 'Asia/Tehran');
        if ($tz !== 'UTC' && $tz !== 'Asia/Tehran') $tz = 'Asia/Tehran';
        $open = post('clinic_open_time', '09:00'); $close = post('clinic_close_time', '21:00');
        if (!preg_match('/^\d{2}:\d{2}$/', $open)) $open = '09:00';
        if (!preg_match('/^\d{2}:\d{2}$/', $close)) $close = '21:00';
        $max = (int)post('max_unvisited_pets', '3');
        if ($max < 0 || $max > 20) $max = 3;
        (new SettingModel(db()))->setMany([
            'clinic_name' => $clinic,
            'brand_name' => post('brand_name') ?: 'پتیار',
            'clinic_phone' => post('clinic_phone'),
            'clinic_address' => post('clinic_address'),
            'timezone' => $tz,
            'primary_color' => $color,
            'max_unvisited_pets' => (string)$max,
            'clinic_open_time' => $open,
            'clinic_close_time' => $close,
        ]);
        audit_log('settings_updated', 'settings', null, 'به‌روزرسانی تنظیمات کلینیک');
        success_with('تنظیمات ذخیره شد.', '/admin/settings');
    }

    public function audit(): void
    {
        require_role(['admin']); require_perm('audit.view');
        $rows = db()->query(
            "SELECT a.*, u.full_name user_name FROM audit_logs a LEFT JOIN users u ON u.id=a.user_id ORDER BY a.id DESC LIMIT 100"
        )->fetchAll();
        view('settings/audit', ['title' => 'لاگ ممیزی', 'rows' => $rows]);
    }

    public function backupIndex(): void
    {
        require_role(['admin']); require_perm('backup.create');
        view('settings/backup', ['title' => 'پشتیبان‌گیری', 'runs' => (new BackupService(db()))->listRuns()]);
    }

    public function backupCreate(): void
    {
        require_role(['admin']); require_perm('backup.create');
        try {
            $b = (new BackupService(db()))->createBackup(current_user_id());
        } catch (\Throwable $e) {
            fail_with('خطا در ایجاد بکاپ: ' . $e->getMessage(), '/admin/backup');
        }
        audit_log('backup_created', 'backup', $b['id'], 'ایجاد نسخه پشتیبان: ' . $b['filename']);
        success_with('نسخه پشتیبان ساخته شد: ' . $b['filename'], '/admin/backup');
    }

    public function backupDownload(string $id): void
    {
        require_role(['admin']); require_perm('backup.download');
        $run = (new BackupService(db()))->findRun((int)$id);
        if (!$run) throw new \HttpNotFound('بکاپ یافت نشد.');
        $file = PETYAR_CORE . '/' . $run['file_path'];
        if (!is_file($file)) throw new \HttpNotFound('فایل بکاپ یافت نشد.');
        audit_log('backup_downloaded', 'backup', (int)$id, 'دانلود نسخه پشتیبان');
        header('Content-Type: application/sql');
        header('Content-Disposition: attachment; filename="' . basename($file) . '"');
        header('Content-Length: ' . filesize($file));
        header('Cache-Control: private, no-store');
        readfile($file);
        exit;
    }

    /** Apply additive DB migrations for installs created by older versions (idempotent). */
    public function runMigrations(): void
    {
        require_role(['admin']); require_perm('settings.edit');
        try {
            InstallerService::runSchema(db(), false);
            InstallerService::seedBase(db());
            (new SettingModel(db()))->setMany(['schema_version' => \Config::version()]);
        } catch (\Throwable $e) {
            fail_with('خطا در به‌روزرسانی دیتابیس: ' . $e->getMessage(), '/admin');
        }
        audit_log('system_migrated', 'system', null, 'اجرای مایگریشن دیتابیس تا نسخه ' . \Config::version());
        success_with('دیتابیس به نسخه ' . \Config::version() . ' به‌روزرسانی شد.', '/admin');
    }

    /** Save Telegram/Bale notification settings (tokens stay server-side only). */
    public function updateNotifications(): void
    {
        require_role(['admin']); require_perm('settings.edit');
        $events = [];
        foreach (NotificationService::EVENTS as $e) {
            if (post('event_' . $e) === '1') $events[] = $e;
        }
        $chatIds = static function (string $key): string {
            $parts = array_filter(array_map('trim', explode(',', post($key))));
            return implode(',', $parts);
        };
        (new SettingModel(db()))->setMany([
            'notify_telegram_enabled' => post('notify_telegram_enabled') === '1' ? '1' : '0',
            'notify_telegram_bot_token' => trim(post('notify_telegram_bot_token')),
            'notify_telegram_chat_ids' => $chatIds('notify_telegram_chat_ids'),
            'notify_bale_enabled' => post('notify_bale_enabled') === '1' ? '1' : '0',
            'notify_bale_bot_token' => trim(post('notify_bale_bot_token')),
            'notify_bale_chat_ids' => $chatIds('notify_bale_chat_ids'),
            'notify_events' => implode(',', $events),
        ]);
        audit_log('notification_settings_updated', 'settings', null, 'به‌روزرسانی تنظیمات اعلان پیام‌رسان');
        success_with('تنظیمات اعلان ذخیره شد.', '/admin/settings');
    }

    public function testNotification(): void
    {
        require_role(['admin']); require_perm('settings.edit');
        $channel = post('channel');
        if (!in_array($channel, ['telegram', 'bale'], true)) {
            fail_with('کانال معتبر نیست.', '/admin/settings');
        }
        $svc = new NotificationService(db(), setting_all());
        $results = $svc->sendTest($channel);
        if (!$results) {
            fail_with('این کانال فعال نیست یا توکن/شناسه چت تنظیم نشده است.', '/admin/settings');
        }
        $okCount = 0;
        foreach ($results as $r) if ($r['ok']) $okCount++;
        audit_log('notification_test_sent', 'notification', null, "ارسال پیام تست {$channel}: {$okCount} موفق از " . count($results));
        if ($okCount === count($results)) {
            success_with('پیام تست با موفقیت ارسال شد.', '/admin/settings');
        } elseif ($okCount > 0) {
            fail_with("پیام تست فقط به {$okCount} مقصد رسید؛ جزئیات در لاگ اعلان‌ها.", '/admin/settings');
        } else {
            fail_with('ارسال پیام تست ناموفق بود؛ جزئیات خطا در لاگ اعلان‌ها.', '/admin/settings');
        }
    }

    public function notificationLogs(): void
    {
        require_role(['admin']); require_perm('notifications.view');
        $svc = new NotificationService(db(), setting_all());
        view('settings/notifications', [
            'title' => 'لاگ اعلان‌ها',
            'rows' => $svc->recentLogs(150),
            'eventLabels' => NotificationService::EVENT_LABELS,
        ]);
    }
}
