<?php
return [
    'version' => env('PETYAR_VERSION', trim((string) @file_get_contents(base_path('VERSION'))) ?: '0.1.0'),
    'installed' => env('PETYAR_INSTALLED', false),
    'clinic_timezone' => env('APP_TIMEZONE', 'Asia/Tehran'),
    'private_upload_max_kb' => (int) env('PETYAR_UPLOAD_MAX_KB', 10240),
    'login_max_attempts' => (int) env('PETYAR_LOGIN_MAX_ATTEMPTS', 5),
    'login_lock_minutes' => (int) env('PETYAR_LOGIN_LOCK_MINUTES', 15),
    'admin_ip_whitelist_enabled' => (bool) env('PETYAR_ADMIN_IP_WHITELIST_ENABLED', false),
    'admin_ip_whitelist' => array_values(array_filter(array_map('trim', explode(',', (string) env('PETYAR_ADMIN_IP_WHITELIST', ''))))),
    'modules' => [
        'core' => ['name' => 'Core', 'status' => 'active', 'description' => 'Foundation services: storage, notifications, sequences, middleware'],
    ],
];
