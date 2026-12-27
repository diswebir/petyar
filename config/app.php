<?php

declare(strict_types=1);

use App\Core\Env;

$version = '0.0.0';
$versionFile = dirname(__DIR__) . '/VERSION';
if (is_file($versionFile)) {
    $version = trim((string) file_get_contents($versionFile));
}

return [
    'app' => [
        'name' => Env::get('APP_NAME', 'پتیار'),
        'version' => $version,
        'env' => Env::get('APP_ENV', 'production'),
        'debug' => Env::bool('APP_DEBUG', false),
        'url' => rtrim((string) Env::get('APP_URL', ''), '/'),
        'timezone' => Env::get('APP_TIMEZONE', 'Asia/Tehran'),
        'key' => (string) Env::get('APP_KEY', ''),
    ],
    'db' => [
        'driver' => Env::get('DB_CONNECTION', 'mysql'),
        'host' => Env::get('DB_HOST', '127.0.0.1'),
        'port' => Env::get('DB_PORT', '3306'),
        'database' => Env::get('DB_DATABASE', ''),
        'username' => Env::get('DB_USERNAME', ''),
        'password' => Env::get('DB_PASSWORD', ''),
        'path' => Env::get('DB_PATH', dirname(__DIR__) . '/storage/app/petyar.sqlite'),
    ],
    'session' => [
        'cookie' => Env::get('SESSION_COOKIE', 'petyar_session'),
        'lifetime_minutes' => (int) Env::get('SESSION_LIFETIME', '120'),
        'secure' => Env::bool('SESSION_SECURE', false),
        'same_site' => 'Lax',
    ],
    'security' => [
        'max_login_attempts' => (int) Env::get('SECURITY_MAX_LOGIN_ATTEMPTS', '5'),
        'lockout_minutes' => (int) Env::get('SECURITY_LOCKOUT_MINUTES', '15'),
        'password_min_length' => (int) Env::get('SECURITY_PASSWORD_MIN_LENGTH', '8'),
        'hash_cost' => (int) Env::get('SECURITY_HASH_COST', '12'),
    ],
    'booking' => [
        'default_duration' => 30,
        'default_buffer' => 5,
        'min_notice_minutes' => 60,
        'max_advance_days' => 60,
        'auto_confirm_customer_bookings' => false,
        'pending_expiry_hours' => 24,
    ],
    'settings' => [
        'defaults' => [
            'clinic_name' => 'کلینیک دامپزشکی',
            'brand_name' => 'پتیار',
            'clinic_phone' => '',
            'clinic_address' => '',
            'primary_color' => '#0f766e',
            'slot_duration' => 30,
            'buffer_minutes' => 5,
            'max_unvisited_pets' => 3,
            'min_notice_minutes' => 60,
            'max_advance_days' => 60,
            'auto_confirm_customer_bookings' => 0,
            'pending_expiry_hours' => 24,
            'timezone' => 'Asia/Tehran',
            'walk_in_note' => '',
            'auto_backup_enabled' => 0,
            'backup_retention_days' => 14,
            'installer_completed_at' => '',
        ],
    ],
    'uploads' => [
        'max_size_kb' => 4096,
    ],
];
