<?php

declare(strict_types=1);

/**
 * cPanel cron entry point.
 *
 * Recommended cron line (cPanel → Cron Jobs):
 *   15 2 * * * /usr/local/bin/php -q /home/USER/petyar_core/cron/daily.php >> /home/USER/petyar_core/storage/logs/cron.log 2>&1
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("Forbidden.\n");
}

/** @var \App\Core\App $app */
$app = require dirname(__DIR__) . '/bootstrap/app.php';

try {
    $result = (new \App\Services\CronService($app))->run();
    fwrite(STDOUT, '[' . gmdate('Y-m-d H:i:s') . ' UTC] ' . json_encode($result, JSON_UNESCAPED_UNICODE) . PHP_EOL);
    exit(0);
} catch (Throwable $e) {
    fwrite(STDERR, '[' . gmdate('Y-m-d H:i:s') . ' UTC] FAILED: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}
