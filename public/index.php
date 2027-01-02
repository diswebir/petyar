<?php
declare(strict_types=1);

/**
 * Petyar front controller.
 *
 * Production (cPanel) layout: this file lives in `public_html/` and the core
 * in the sibling `petyar_core/` directory (outside the web root).
 * Dev layout: this file lives in `public/` inside the core checkout.
 */

$GLOBALS['PETYAR_PUBLIC_DIR'] = __DIR__;

$bootstrapCandidates = [
    dirname(__DIR__) . DIRECTORY_SEPARATOR . 'petyar_core' . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'bootstrap.php',
    dirname(__DIR__) . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'bootstrap.php',
    __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'bootstrap.php',
];

$bootstrap = '';
foreach ($bootstrapCandidates as $candidate) {
    if (is_file($candidate)) {
        $bootstrap = $candidate;
        break;
    }
}
if ($bootstrap === '') {
    http_response_code(500);
    header('Content-Type: text/plain; charset=UTF-8');
    echo 'پتیار روی سرور به‌درستی نصب نشده است. (هسته یافت نشد)';
    exit(1);
}

$corePath = require $bootstrap;

$app = new \App\Core\Application((string)$corePath, __DIR__);
$app->handleWeb()->send();
