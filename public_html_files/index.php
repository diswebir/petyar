<?php
// Petyar front controller.
// In the repository this file lives in public/ and the core is one level up.
// In the cPanel package this file is copied into the web root and the core
// (petyar_core/) sits OUTSIDE the web root. Supported layouts:
//   * Docroot = public_html/                -> core at ~/petyar_core          (../petyar_core)
//   * Docroot = public_html/<subdomain>/    -> core at ~/petyar_core          (../../petyar_core)
//   * Docroot = extracted public_html_files/-> core next to it                (../petyar_core)
//   * Repository checkout                   -> core is the parent directory  (dirname(__DIR__))
$core = getenv('PETYAR_CORE_PATH') ?: null;
if (!$core) {
    $candidates = [
        __DIR__ . '/../petyar_core',
        __DIR__ . '/../../petyar_core',
        dirname(__DIR__),
    ];
    foreach ($candidates as $cand) {
        if (is_file($cand . '/app/Core/bootstrap.php')) {
            $core = $cand;
            break;
        }
    }
    $core = $core ?: dirname(__DIR__);
}
define('PETYAR_CORE', $core);
require PETYAR_CORE . '/app/Core/bootstrap.php';
App::run();
