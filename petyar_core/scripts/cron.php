<?php
/**
 * Petyar daily cron entry point (cPanel Cron Jobs, no SSH needed).
 * cPanel example: 0 3 * * * /usr/local/bin/php /home/USERNAME/petyar_core/scripts/cron.php
 * In the dev repo: php scripts/cron.php
 */
if (php_sapi_name() !== 'cli') {
    http_response_code(403);
    exit("Petyar cron is CLI-only.\n");
}
define('PETYAR_CORE', dirname(__DIR__));
require PETYAR_CORE . '/app/Core/bootstrap.php';

if (!Config::isInstalled()) {
    fwrite(STDERR, "Petyar is not installed yet.\n");
    exit(1);
}
$pdo = db();
$isMysql = Database::isMysql($pdo);
// Clean up old login attempts (keep 90 days).
if ($isMysql) {
    $s = $pdo->prepare("DELETE FROM login_attempts WHERE created_at < DATE_SUB(NOW(), INTERVAL 90 DAY)");
} else {
    $s = $pdo->prepare("DELETE FROM login_attempts WHERE created_at < datetime('now','-90 days')");
}
$s->execute();
echo '[' . date('c') . "] Petyar cron OK: login_attempts pruned (" . $s->rowCount() . " rows)\n";
