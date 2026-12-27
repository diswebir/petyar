<?php
return [
    'version' => env('PETYAR_VERSION', trim((string) @file_get_contents(base_path('VERSION'))) ?: '0.1.0'),
    'installed' => env('PETYAR_INSTALLED', false),
    'clinic_timezone' => env('APP_TIMEZONE', 'Asia/Tehran'),
];
