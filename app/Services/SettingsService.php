<?php
namespace App\Services;
use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
class SettingsService
{
    public const DEFAULTS = [
        'clinic_name' => 'کلینیک دامپزشکی پتیار',
        'clinic_phone' => '',
        'clinic_address' => '',
        'brand_color' => '#0f766e',
        'appointment_duration_minutes' => '30',
        'booking_notice' => 'نوبت خود را انتخاب کنید؛ پس از تأیید کلینیک پیامک اطلاع‌رسانی ارسال می‌شود.',
        'admin_ip_whitelist_enabled' => '0',
        'admin_ip_whitelist' => '',
    ];
    public function get(string $key, ?string $default = null): ?string
    {
        $all = $this->all();
        return $all[$key] ?? $default ?? (self::DEFAULTS[$key] ?? null);
    }
    public function all(): array
    {
        return Cache::remember('petyar_settings', 3600, function () {
            $rows = Setting::query()->pluck('value', 'key')->toArray();
            return array_merge(self::DEFAULTS, array_filter($rows, fn($v) => $v !== null));
        });
    }
    public function set(string $key, ?string $value, string $group = 'general', string $type = 'string'): void
    {
        // Catalog keys are written through the typed repository so canonical + legacy rows stay in sync.
        $entry = \App\Modules\Settings\Services\SettingsSchema::entry($key);
        if ($entry !== null) {
            $typed = match ($entry['type']) {
                'boolean' => $value !== null && in_array(mb_strtolower((string) $value), ['1', 'true', 'on', 'yes'], true),
                'integer' => $value === null ? null : (int) $value,
                'json' => ($entry['csv_list'] ?? false)
                    ? array_values(array_filter(array_map('trim', explode(',', (string) ($value ?? '')))))
                    : $value,
                default => $value,
            };
            app(\App\Modules\Settings\Services\SettingsRepository::class)->set($key, $typed, null, audit: false);
            return;
        }
        Setting::updateOrCreate(['key' => $key], ['value' => $value, 'group' => $group, 'type' => $type]);
        Cache::forget('petyar_settings');
        Cache::forget('petyar:settings:rows');
    }
    public function setMany(array $values, string $group = 'general'): void
    {
        foreach ($values as $k => $v) $this->set($k, $v === null ? null : (string) $v, $group);
        Cache::forget('petyar_settings');
    }
    public function durationMinutes(): int
    {
        $v = (int) ($this->get('appointment_duration_minutes') ?: 30);
        return in_array($v, [10,15,20,30,45,60], true) ? $v : 30;
    }
}
