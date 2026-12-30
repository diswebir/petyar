<?php
/**
 * cPanel front controller (public_html/index.php in the package).
 * The Laravel core lives OUTSIDE public_html in ../petyar_core.
 * If the app is not installed yet, send the visitor to the installer.
 */
$core = __DIR__ . '/../petyar_core';
$envFile = $core . '/.env';
$installed = false;
if (is_file($envFile)) {
    $env = (string) @file_get_contents($envFile);
    $installed = (bool) preg_match('/^PETYAR_INSTALLED=(true|1)$/m', $env);
}
if (!$installed) {
    header('Location: install.php');
    exit;
}
require $core . '/vendor/autoload.php';
$app = require_once $core . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle($request = Illuminate\Http\Request::capture());
$response->send();
$kernel->terminate($request, $response);
