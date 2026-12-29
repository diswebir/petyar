<?php
// Petyar bootstrap: autoloader + session + helpers.
if (!defined('PETYAR_CORE')) {
    define('PETYAR_CORE', dirname(__DIR__, 2));
}

spl_autoload_register(function (string $class): void {
    // App\Controllers\Foo -> app/Controllers/Foo.php (etc.)
    if (str_starts_with($class, 'App\\')) {
        $rel = str_replace('\\', '/', substr($class, 4));
        $parts = explode('/', $rel);
        $parts[0] = strtolower($parts[0]); // Controllers->controllers? keep case below
        // Map first segment to actual folder names (capitalised in repo).
        $map = ['controllers' => 'Controllers', 'models' => 'Models', 'services' => 'Services', 'core' => 'Core'];
        $parts[0] = $map[$parts[0]] ?? $parts[0];
        $file = PETYAR_CORE . '/app/' . implode('/', $parts) . '.php';
        if (is_file($file)) require_once $file;
        return;
    }
    // Global core classes: Jalali, Database, Config, Csrf, Auth, View, App
    $file = PETYAR_CORE . '/app/Core/' . $class . '.php';
    if (is_file($file)) require_once $file;
});

require_once PETYAR_CORE . '/app/Core/helpers.php';

if (php_sapi_name() !== 'cli') {
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Lax');
    // Mark the session cookie Secure whenever the browser-facing scheme is
    // HTTPS (direct, TLS-terminating proxy, or forced). Detect all three so
    // logins keep working behind cPanel/Cloudflare style proxies.
    $isHttps = (!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off')
        || (($_SERVER['SERVER_PORT'] ?? '') === '443')
        || (strtolower((string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https')
        || (getenv('PETYAR_FORCE_HTTPS') === '1');
    if ($isHttps) {
        ini_set('session.cookie_secure', '1');
    }
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}
