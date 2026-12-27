<?php
declare(strict_types=1);

/**
 * Petyar cron runner (CLI only). Register in cPanel Cron Jobs every 5 minutes:
 *   /usr/local/bin/ea-php83 /home/USER/petyar_core/scripts/cron.php
 *
 * Tasks: expire pending appointments, scheduled backup (if enabled & due),
 * prune old backups, prune expired logs, write heartbeat.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("CLI only.\n");
}

$corePath = require dirname(__DIR__) . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'bootstrap.php';
$corePath = (string)$corePath;
$GLOBALS['PETYAR_CORE_PATH'] = $corePath;

$out = static function (string $line): void {
    fwrite(STDOUT, '[' . date('Y-m-d H:i:s') . '] ' . $line . PHP_EOL);
};

try {
    $pdo = \App\Core\Application::pdoFromEnv($corePath);
    $settings = new \App\Core\SettingsService($pdo);
    // Logger without an authenticated user (auth=null is supported by ActivityLogger).
    $request = \App\Core\Request::fromGlobals();
    $logger = new \App\Core\ActivityLogger($pdo, null, $request);

    if (!\App\Core\Application::isInstalled($corePath)) {
        $out('not installed - skipping');
        exit(0);
    }

    // 1) Expire pending appointments past their expiry.
    $booking = new \App\Modules\Booking\BookingService(
        $pdo,
        $settings,
        new \App\Modules\Core\AccessPolicy($pdo),
        $logger
    );
    $expired = $booking->expirePending();
    $out("expired pending appointments: {$expired}");

    // 2) Scheduled backup (unencrypted: cron cannot know the recovery passphrase).
    $backupService = new \App\Modules\Backup\BackupService($pdo, $settings, $corePath, $logger);
    if ($settings->bool('backup.enabled', false)) {
        $schedule = $settings->string('backup.schedule', 'daily');
        $time = $settings->string('backup.time', '03:00');
        $due = false;
        if (date('H:i') >= $time) {
            $stmt = $pdo->query("SELECT MAX(started_at) FROM backup_records WHERE status = 'completed' AND deleted_at IS NULL AND trigger_type = 'scheduled'");
            $last = $stmt->fetchColumn();
            if ($last === false || $last === null) {
                $due = true;
            } else {
                $lastDate = date('Y-m-d', strtotime((string)$last));
                if ($schedule === 'weekly') {
                    $due = (time() - strtotime((string)$last)) >= 7 * 86400;
                } else {
                    $due = $lastDate < date('Y-m-d');
                }
            }
        }
        if ($due) {
            try {
                $record = $backupService->create(['trigger' => 'scheduled', 'encrypted' => false, 'include_files' => true], null);
                $out('scheduled backup created: ' . ($record['file_name'] ?? ''));
            } catch (Throwable $e) {
                $out('scheduled backup FAILED: ' . $e->getMessage());
                $logger->log('backup', 'backup', 'backup.failed', 'خطای بکاپ زمان‌بندی‌شده: ' . $e->getMessage(), 'failed', 'error');
            }
        } else {
            $out('scheduled backup not due');
        }
    }

    // 3) Prune old backups.
    $pruned = $backupService->pruneOld();
    $out("pruned backups: {$pruned}");

    // 4) Prune old logs (activity 90d, audit 365d).
    $monitoring = new \App\Modules\Monitoring\MonitoringService($pdo);
    $prunedLogs = $monitoring->pruneLogs();
    $out('pruned logs: activity=' . ($prunedLogs['activity'] ?? 0) . ' audit=' . ($prunedLogs['audit'] ?? 0));

    // 5) Heartbeat for health monitoring.
    $logger->log('system', 'system', 'cron.heartbeat', 'ضربان Cron ثبت شد.');
    $out('done');
} catch (Throwable $e) {
    fwrite(STDERR, 'cron error: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}
