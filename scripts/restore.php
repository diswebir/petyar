<?php
declare(strict_types=1);

/**
 * Petyar backup restore (CLI only).
 *
 * Usage:
 *   php scripts/restore.php --file=/path/to/petyar-backup-YYYYMMDD-HHMMSS.zip --confirm=RESTORE
 *   php scripts/restore.php --file=/path/to/backup.enc --passphrase='...' --confirm=RESTORE
 *   php scripts/restore.php --file=... --confirm=RESTORE --no-files
 *
 * Safety: refuses to run without --confirm=RESTORE; takes a fresh
 * pre-restore backup first (unless --skip-safety-backup is given).
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("CLI only.\n");
}

$corePath = require dirname(__DIR__) . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'bootstrap.php';
$corePath = (string)$corePath;

$opts = [];
foreach (array_slice($argv ?? [], 1) as $arg) {
    if (str_starts_with($arg, '--') && str_contains($arg, '=')) {
        [$k, $v] = explode('=', substr($arg, 2), 2);
        $opts[$k] = $v;
    } elseif (str_starts_with($arg, '--')) {
        $opts[substr($arg, 2)] = true;
    }
}
$file = (string)($opts['file'] ?? '');
$confirm = (string)($opts['confirm'] ?? '');
$passphrase = isset($opts['passphrase']) ? (string)$opts['passphrase'] : null;
$restoreFiles = !isset($opts['no-files']);

$fail = static function (string $msg): never {
    fwrite(STDERR, $msg . PHP_EOL);
    exit(1);
};
if ($file === '' || !is_file($file)) {
    $fail('Usage: php scripts/restore.php --file=<backup.zip|.enc|.sql> --confirm=RESTORE [--passphrase=...] [--no-files]');
}
if ($confirm !== 'RESTORE') {
    $fail('Refusing to restore: pass --confirm=RESTORE to acknowledge data overwrite.');
}

try {
    $pdo = \App\Core\Application::pdoFromEnv($corePath);
    $settings = new \App\Core\SettingsService($pdo);
    $request = \App\Core\Request::fromGlobals();
    $logger = new \App\Core\ActivityLogger($pdo, null, $request);
    $service = new \App\Modules\Backup\BackupService($pdo, $settings, $corePath, $logger);

    if (!isset($opts['skip-safety-backup'])) {
        try {
            $safety = $service->create(['trigger' => 'manual', 'encrypted' => false, 'include_files' => true], null);
            fwrite(STDOUT, 'Safety backup created: ' . ($safety['file_name'] ?? '') . PHP_EOL);
        } catch (Throwable $e) {
            $fail('Safety backup failed (' . $e->getMessage() . '). Use --skip-safety-backup only if you understand the risk.');
        }
    }

    $result = $service->restoreToPdo($pdo, $file, $passphrase, $restoreFiles);
    fwrite(STDOUT, 'Restore finished. Inserts: ' . $result['inserts'] . ', files: ' . $result['files'] . ', tables: ' . $result['tables'] . PHP_EOL);
    if ($result['errors'] !== []) {
        fwrite(STDERR, 'Restore errors (' . count($result['errors']) . '):' . PHP_EOL);
        foreach (array_slice($result['errors'], 0, 10) as $err) {
            fwrite(STDERR, ' - ' . $err . PHP_EOL);
        }
        exit(2);
    }
    fwrite(STDOUT, "OK\n");
} catch (Throwable $e) {
    $fail('Restore failed: ' . $e->getMessage());
}
