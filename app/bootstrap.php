<?php
declare(strict_types=1);

/**
 * Core bootstrap. Returns the core path (directory containing app/, config/, storage/).
 * Resolution order: PETYAR_CORE_PATH env, sibling `petyar_core`, web-root parent (dev layout).
 */
$corePath = getenv('PETYAR_CORE_PATH') ?: ($GLOBALS['PETYAR_CORE_PATH'] ?? '');
if (!is_string($corePath) || $corePath === '') {
    $startDir = $GLOBALS['PETYAR_PUBLIC_DIR'] ?? dirname(__DIR__);
    $candidates = [
        dirname($startDir) . DIRECTORY_SEPARATOR . 'petyar_core',
        dirname($startDir),
        $startDir,
    ];
    foreach ($candidates as $candidate) {
        if (is_file($candidate . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'bootstrap.php')) {
            $corePath = $candidate;
            break;
        }
    }
}
if (!is_string($corePath) || $corePath === '' || !is_dir($corePath)) {
    throw new RuntimeException('Petyar core path not found (expected sibling petyar_core directory).');
}
$corePath = rtrim($corePath, DIRECTORY_SEPARATOR);

spl_autoload_register(static function (string $class) use ($corePath): void {
    if (!str_starts_with($class, 'App\\')) {
        return;
    }
    $relative = str_replace('\\', DIRECTORY_SEPARATOR, substr($class, 4)) . '.php';
    $file = $corePath . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . $relative;
    if (is_file($file)) {
        require_once $file;
    }
});

require_once $corePath . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'Core' . DIRECTORY_SEPARATOR . 'helpers.php';

\App\Core\Env::load($corePath . DIRECTORY_SEPARATOR . '.env');
$timezone = \App\Core\Env::get('APP_TIMEZONE', 'Asia/Tehran');
if ($timezone !== '' && in_array($timezone, timezone_identifiers_list(), true)) {
    date_default_timezone_set($timezone);
}

return $corePath;
