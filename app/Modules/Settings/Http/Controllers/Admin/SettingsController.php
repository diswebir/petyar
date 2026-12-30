<?php
namespace App\Modules\Settings\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Modules\Auth\Services\IpWhitelistService;
use App\Modules\Core\Services\CronHealthService;
use App\Modules\Settings\Http\Requests\UpdateSettingsRequest;
use App\Modules\Settings\Services\BrandingAssetService;
use App\Modules\Settings\Services\SettingsRepository;
use App\Modules\Settings\Services\SettingsSchema;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
/** ADM-18: categorized settings administration (19 groups). */
class SettingsController extends Controller
{
    public function index(SettingsRepository $settings, CronHealthService $cron)
    {
        $values = $settings->all();
        foreach (SettingsSchema::catalog() as $key => $entry) {
            if (($entry['type'] ?? null) === 'encrypted') {
                $values[$key] = null; // never send secrets to the browser; empty field = keep stored value
            }
        }
        return view('admin.settings.index', [
            'values' => $values,
            'groups' => SettingsSchema::GROUPS,
            'catalog' => SettingsSchema::catalog(),
            'cronHealthy' => $cron->isHealthy(),
            'cronLastBeat' => $cron->lastBeatAt(),
        ]);
    }

    public function update(UpdateSettingsRequest $request, SettingsRepository $settings)
    {
        $actor = $request->user();
        $errors = [];
        $changes = [];

        // --- Typed catalog payload: settings[dotted.key] ---
        foreach ((array) $request->input('settings', []) as $key => $value) {
            $entry = SettingsSchema::entry($key);
            if ($entry === null) continue;
            // Encrypted fields: empty input means "keep the stored secret".
            if (($entry['type'] ?? null) === 'encrypted' && ($value === null || $value === '')) {
                continue;
            }
            // File-typed white-label assets are handled by the branding endpoint.
            if (($entry['type'] ?? null) === 'file') continue;
            $cast = $this->castValue($entry, $key, $value);
            try {
                $settings->validate($key, $cast);
            } catch (ValidationException $e) {
                foreach ($e->errors() as $ek => $msgs) {
                    $errors['settings.' . (str_starts_with($ek, 'settings.') ? substr($ek, 9) : $ek)] = $msgs;
                }
                continue;
            }
            $changes[SettingsSchema::canonical($key)] = $cast;
        }

        // --- Legacy flat payload (backwards compatibility) ---
        $legacyMap = [
            'clinic_name' => 'clinic.name',
            'clinic_phone' => 'clinic.phone',
            'clinic_address' => 'clinic.address',
            'brand_color' => 'white_label.primary_color',
            'appointment_duration_minutes' => 'doctor.default_visit_duration',
            'booking_notice' => 'general.booking_notice',
        ];
        foreach ($legacyMap as $flat => $dotted) {
            if ($request->has($flat)) {
                $changes[$dotted] = $request->input($flat);
            }
        }
        if ($request->has('admin_ip_whitelist_enabled')) {
            $changes['security.admin_ip_whitelist_enabled'] = (bool) $request->input('admin_ip_whitelist_enabled');
        }
        if ($request->has('admin_ip_whitelist')) {
            $v = $request->input('admin_ip_whitelist');
            $changes['security.admin_ip_whitelist'] = is_array($v) ? $v : array_values(array_filter(array_map('trim', explode(',', (string) $v))));
        }

        // --- Anti self-lock: enabling the IP whitelist must include the current IP ---
        $enabledAfter = $changes['security.admin_ip_whitelist_enabled'] ?? $settings->get('security.admin_ip_whitelist_enabled');
        $listAfter = $changes['security.admin_ip_whitelist'] ?? $settings->get('security.admin_ip_whitelist', []);
        if ($enabledAfter) {
            $ipService = app(IpWhitelistService::class);
            $currentIp = $request->ip();
            $allowed = false;
            foreach ((array) $listAfter as $rule) {
                if ($ipService->matches((string) $currentIp, trim((string) $rule))) { $allowed = true; break; }
            }
            if (!$allowed) {
                $errors['settings.security.admin_ip_whitelist'] = ['با تنظیمات جدید، IP فعلی شما (' . $currentIp . ') مجاز نخواهد بود؛ برای جلوگیری از قفل‌شدن خود، آن را به لیست اضافه کنید یا لیست سفید را غیرفعال نگه دارید.'];
            }
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }

        foreach ($changes as $key => $value) {
            $settings->set($key, $value, $actor);
        }
        AuditService::log('settings.updated', null, 'به‌روزرسانی تنظیمات توسط مدیر');
        return back()->with('success', 'تنظیمات ذخیره شد.');
    }

    public function uploadBranding(Request $request, string $kind, BrandingAssetService $branding)
    {
        $request->validate(['file' => ['required', 'file']], ['file.required' => 'فایل را انتخاب کنید.']);
        $branding->store($request->file('file'), $kind);
        AuditService::log('settings.branding_uploaded', null, 'گونه: ' . $kind);
        return back()->with('success', 'فایل برندینگ بارگذاری شد.');
    }

    private function castValue(array $entry, string $key, mixed $value): mixed
    {
        return match ($entry['type'] ?? 'string') {
            'boolean' => (bool) $value,
            'integer' => $value === '' ? 0 : (int) $value,
            'json' => $key === 'security.admin_ip_whitelist'
                ? (is_array($value) ? $value : array_values(array_filter(array_map('trim', explode(',', (string) $value)))))
                : (is_array($value) ? $value : []),
            'color' => strtoupper((string) $value),
            default => is_string($value) ? trim($value) : $value,
        };
    }
}
