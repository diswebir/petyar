<?php
return [
    'version' => env('PETYAR_VERSION', trim((string) @file_get_contents(base_path('VERSION'))) ?: '0.1.0'),
    'installed' => env('PETYAR_INSTALLED', false),
    'clinic_timezone' => env('APP_TIMEZONE', 'Asia/Tehran'),
    'private_upload_max_kb' => (int) env('PETYAR_UPLOAD_MAX_KB', 10240),
    'modules' => [
        'core' => ['name' => 'Core', 'status' => 'active', 'description' => 'Foundation services: storage, notifications, sequences, middleware'],
    ],
];
