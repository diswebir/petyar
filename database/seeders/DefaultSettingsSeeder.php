<?php
namespace Database\Seeders;
use App\Models\Setting;
use App\Modules\Settings\Services\SettingsRepository;
use App\Modules\Settings\Services\SettingsSchema;
use Illuminate\Database\Seeder;
/** Seeds catalog defaults only where missing — re-running never overwrites custom values. */
class DefaultSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $repo = app(SettingsRepository::class);
        foreach (SettingsSchema::catalog() as $key => $entry) {
            if (Setting::where('key', $key)->exists()) continue;
            $legacy = SettingsSchema::legacyFor($key);
            if ($legacy !== null && Setting::where('key', $legacy)->exists()) {
                // Materialize the canonical row from the existing legacy value (keeps installs consistent).
                $repo->set($key, $repo->get($key), null, audit: false);
                continue;
            }
            $repo->set($key, $entry['default'] ?? null, null, audit: false);
        }
    }
}
