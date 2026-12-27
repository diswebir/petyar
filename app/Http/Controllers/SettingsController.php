<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Core\Validator;
use Throwable;

final class SettingsController extends Controller
{
    private const TEXT_KEYS = [
        'clinic_name', 'brand_name', 'clinic_phone', 'clinic_address', 'primary_color',
        'timezone', 'walk_in_note',
    ];

    private const INT_KEYS = [
        'slot_duration', 'buffer_minutes', 'max_unvisited_pets',
        'min_notice_minutes', 'max_advance_days', 'pending_expiry_hours',
        'backup_retention_days',
    ];

    public function edit(Request $request): Response
    {
        return $this->view('admin/settings', [
            'settings' => $this->app->settings()->all(),
            'system' => [
                'version' => $this->app->version(),
                'php' => PHP_VERSION,
                'driver' => $this->app->tryDb()?->driver() ?? 'n/a',
                'installed_at' => (string) setting('installer_completed_at', ''),
                'timezone' => (string) setting('timezone', 'Asia/Tehran'),
            ],
        ]);
    }

    public function update(Request $request): Response
    {
        $rules = [
            'clinic_name' => 'required|string|max:150',
            'brand_name' => 'required|string|max:100',
            'clinic_phone' => 'nullable|string|max:30',
            'clinic_address' => 'nullable|string|max:500',
            'primary_color' => 'required|string|max:20',
            'slot_duration' => 'required|integer|min:5|max:180',
            'buffer_minutes' => 'required|integer|min:0|max:60',
            'max_unvisited_pets' => 'required|integer|min:1|max:20',
            'min_notice_minutes' => 'required|integer|min:0|max:1440',
            'max_advance_days' => 'required|integer|min:1|max:365',
            'pending_expiry_hours' => 'required|integer|min:1|max:168',
            'backup_retention_days' => 'required|integer|min:1|max:365',
        ];

        $validator = Validator::make($request->only(array_keys($rules)), $rules);

        if ($validator->fails()) {
            $this->app->session()->flashErrors($validator->errors());

            return $this->redirect('/admin/settings');
        }

        $settings = $this->app->settings();

        try {
            foreach (self::TEXT_KEYS as $key) {
                $settings->set($key, $request->string($key), 'branding');
            }

            foreach (self::INT_KEYS as $key) {
                $settings->set($key, (string) $request->int($key), 'operations');
            }

            $settings->set('auto_confirm_customer_bookings', $request->input('auto_confirm_customer_bookings') ? '1' : '0', 'booking');
            $settings->set('auto_backup_enabled', $request->input('auto_backup_enabled') ? '1' : '0', 'backups');

            (new \App\Services\ActivityLogger($this->app->db()))->log(
                (int) $this->app->auth()->id(),
                'settings',
                'settings.updated',
                'settings',
                null,
                'به‌روزرسانی تنظیمات کلینیک',
                $request->ip()
            );
        } catch (Throwable $e) {
            $this->app->logger()->error($e);

            return $this->redirectWithErrors('/admin/settings', [], 'ذخیره تنظیمات انجام نشد.');
        }

        return $this->redirectWithSuccess('/admin/settings', 'تنظیمات با موفقیت ذخیره شد.');
    }
}
