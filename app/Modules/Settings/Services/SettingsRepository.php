<?php
namespace App\Modules\Settings\Services;
use App\Models\Setting;
use App\Models\User;
use App\Modules\Monitoring\Services\AuditLogger;
use App\Modules\Monitoring\Services\SensitiveDataSanitizer;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
/**
 * Typed, cached, optionally-encrypted settings repository over the legacy
 * `settings` table (key/value/type/group) extended with catalog columns.
 * Canonical keys are dotted (clinic.name); flat MVP keys keep working via
 * SettingsSchema aliases and are kept in sync on writes.
 */
class SettingsRepository
{
    private const CACHE_KEY = 'petyar:settings:rows';

    public function __construct(
        private AuditLogger $audit,
        private SensitiveDataSanitizer $sanitizer,
    ) {}

    private function rows(): array
    {
        if (!\Illuminate\Support\Facades\Schema::hasTable('settings')) return [];
        return Cache::rememberForever(self::CACHE_KEY, function () {
            return Setting::query()->get()->keyBy('key')->toArray();
        });
    }

    private function bust(): void
    {
        Cache::forget(self::CACHE_KEY);
        Cache::forget('petyar_settings'); // legacy SettingsService cache
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $entry = SettingsSchema::entry($key);
        $canonical = SettingsSchema::canonical($key);
        $rows = $this->rows();
        $row = $rows[$canonical] ?? $rows[$key] ?? null;
        if ($row === null || ($row['value'] ?? null) === null) {
            return $default ?? ($entry['default'] ?? null);
        }
        $type = $entry['type'] ?? ($row['value_type'] ?? $row['type'] ?? 'string');
        return $this->decode($type, (string) $row['value'], $entry);
    }

    /** All catalog values (typed), falling back to schema defaults. */
    public function all(?string $group = null): array
    {
        $out = [];
        foreach (SettingsSchema::catalog() as $key => $entry) {
            if ($group !== null && $entry['group'] !== $group) continue;
            $out[$key] = $this->get($key);
        }
        return $out;
    }

    public function set(string $key, mixed $value, ?User $actor = null, bool $audit = true): void
    {
        $canonical = SettingsSchema::canonical($key);
        $entry = SettingsSchema::entry($canonical);
        $type = $entry['type'] ?? 'string';
        $oldDecoded = $this->get($canonical);
        $encoded = $this->encode($type, $value, $entry);
        $base = [
            'value' => $encoded,
            'type' => $type === 'encrypted' ? 'string' : $type,
            'group' => $entry['group'] ?? 'general',
            'value_type' => $type,
            'is_public' => (bool) ($entry['public'] ?? false),
            'is_encrypted' => $type === 'encrypted',
            'description_fa' => $entry['label'] ?? null,
            'updated_by' => $actor?->id ?? auth()->id(),
        ];
        Setting::updateOrCreate(['key' => $canonical], $base);
        // Keep the flat legacy row in sync for pre-P06 consumers.
        $legacy = SettingsSchema::legacyFor($canonical);
        if ($legacy !== null && $legacy !== $canonical) {
            $legacyEncoded = ($type === 'json' && ($entry['csv_list'] ?? false))
                ? implode(',', (array) $value)
                : $encoded;
            Setting::updateOrCreate(['key' => $legacy], array_merge($base, ['value' => $legacyEncoded]));
        }
        $this->bust();
        if ($audit && $oldDecoded !== $value) {
            $mask = fn ($v) => $type === 'encrypted' || $this->sanitizer->isSensitiveKey($canonical) ? '[REDACTED]' : $v;
            $this->audit->log('setting_changed', 'Setting', $canonical, [$canonical => $mask($oldDecoded)], [$canonical => $mask($value)]);
        }
    }

    /** Validate a value against its catalog definition; throws ValidationException. */
    public function validate(string $key, mixed $value): void
    {
        $entry = SettingsSchema::entry($key);
        if ($entry === null) {
            throw ValidationException::withMessages([$key => 'کلید تنظیمات ناشناخته است.']);
        }
        $rules = [];
        $nullable = ($entry['nullable'] ?? false) || $value === null || $value === '';
        if ($nullable && ($value === null || $value === '')) {
            // empty is allowed for nullable/catalog-optional keys except explicitly ranged ones handled by caller
            if (!isset($entry['min']) && !isset($entry['in'])) return;
            if ($value === '') return;
        }
        switch ($entry['type']) {
            case 'integer':
                $rules[] = 'numeric';
                if (isset($entry['min'])) $rules[] = 'min:' . $entry['min'];
                if (isset($entry['max'])) $rules[] = 'max:' . $entry['max'];
                break;
            case 'boolean':
                $rules[] = 'boolean';
                break;
            case 'color':
                $rules[] = 'regex:/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/';
                break;
            case 'json':
                $rules[] = 'array';
                break;
            default:
                $rules[] = 'string';
                if (isset($entry['minlen']) && $entry['minlen'] > 0) $rules[] = 'min:' . $entry['minlen'];
                if (isset($entry['maxlen'])) $rules[] = 'max:' . $entry['maxlen'];
                if (isset($entry['in'])) $rules[] = 'in:' . implode(',', $entry['in']);
                if (($entry['format'] ?? null) === 'email') $rules[] = 'email';
                if (($entry['format'] ?? null) === 'time') $rules[] = 'date_format:H:i';
                if (($entry['format'] ?? null) === 'timezone') $rules[] = 'timezone';
                if (($entry['format'] ?? null) === 'latin_code') $rules[] = 'regex:/^[A-Za-z]{2,6}$/';
        }
        // NOTE: dotted setting keys (white_label.primary_color) cannot be used as
        // validator attribute names — Laravel reads dots as nesting. Use a flat
        // placeholder attribute and remap the error key back afterwards.
        $v = Validator::make(['__value' => $value], ['__value' => $rules], [
            '__value.regex' => 'مقدار واردشده معتبر نیست.',
            '__value.in' => 'مقدار انتخاب‌شده مجاز نیست.',
            '__value.min' => 'مقدار کمتر از حداقل مجاز است.',
            '__value.max' => 'مقدار بیشتر از حداکثر مجاز است.',
            '__value.numeric' => 'مقدار باید عدد باشد.',
            '__value.boolean' => 'مقدار باید صحیح/غلط باشد.',
            '__value.array' => 'مقدار باید آرایه باشد.',
            '__value.email' => 'ایمیل معتبر نیست.',
            '__value.date_format' => 'ساعت باید به قالب ۲۴ ساعته (HH:MM) باشد.',
            '__value.timezone' => 'منطقه زمانی معتبر نیست.',
        ]);
        if ($v->fails()) {
            $mapped = [];
            foreach ($v->errors()->toArray() as $attr => $msgs) {
                $mapped[$attr === '__value' ? $key : $attr] = $msgs;
            }
            throw ValidationException::withMessages($mapped);
        }
        if (($entry['csv_list'] ?? false)) {
            foreach ((array) $value as $rule) {
                if (trim((string) $rule) !== '' && filter_var(explode('/', (string) $rule)[0], FILTER_VALIDATE_IP) === false) {
                    throw ValidationException::withMessages([$key => 'یکی از IP/CIDRهای واردشده معتبر نیست: ' . $rule]);
                }
            }
        }
    }

    private function encode(string $type, mixed $value, ?array $entry): ?string
    {
        if ($value === null) return null;
        return match ($type) {
            'boolean' => $value ? '1' : '0',
            'integer' => (string) (int) $value,
            'json' => json_encode($value, JSON_UNESCAPED_UNICODE),
            'encrypted' => Crypt::encryptString((string) $value),
            default => (string) $value,
        };
    }

    private function decode(string $type, string $raw, ?array $entry): mixed
    {
        return match ($type) {
            'boolean' => in_array(mb_strtolower($raw), ['1', 'true', 'on', 'yes'], true),
            'integer' => (int) $raw,
            'json' => $this->decodeJson($raw, $entry),
            'encrypted' => $this->decrypt($raw),
            default => $raw,
        };
    }

    private function decodeJson(string $raw, ?array $entry): mixed
    {
        $decoded = json_decode($raw, true);
        if (is_array($decoded)) return $decoded;
        if (($entry['csv_list'] ?? false)) {
            return array_values(array_filter(array_map('trim', explode(',', $raw))));
        }
        return $entry['default'] ?? null;
    }

    private function decrypt(string $raw): ?string
    {
        try {
            return Crypt::decryptString($raw);
        } catch (\Throwable $e) {
            return null;
        }
    }
}
