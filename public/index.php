<?php

declare(strict_types=1);

/*
 * Petyar front controller.
 *
 * Works both from the repository (public/) and from the cPanel package, where
 * core files live in ../petyar_core and this file sits inside public_html/.
 */

$coreCandidates = [
    __DIR__ . '/../bootstrap/app.php',
    __DIR__ . '/../petyar_core/bootstrap/app.php',
];

$bootstrap = null;
foreach ($coreCandidates as $candidate) {
    if (is_file($candidate)) {
        $bootstrap = $candidate;
        break;
    }
}

if ($bootstrap === null) {
    http_response_code(500);
    header('Content-Type: text/html; charset=UTF-8');
    echo '<!doctype html><html lang="fa" dir="rtl"><meta charset="utf-8"><body style="font-family:sans-serif;padding:2rem">';
    echo '<h1>پوشه هسته پیدا نشد</h1>';
    echo '<p>پوشه <code>petyar_core</code> باید کنار <code>public_html</code> قرار داشته باشد و فایل <code>bootstrap/app.php</code> در آن موجود باشد.</p>';
    echo '</body></html>';
    exit;
}

/** @var \App\Core\App $app */
$app = require $bootstrap;

$config = $app->config('app.debug', false) ? E_ALL : 0;
error_reporting($config);
ini_set('display_errors', $config ? '1' : '0');

$response = $app->handle(\App\Core\Request::capture());
$response->send();
