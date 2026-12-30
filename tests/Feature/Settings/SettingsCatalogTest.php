<?php
namespace Tests\Feature\Settings;
use App\Models\Setting;
use App\Modules\Settings\Services\SettingsRepository;
use App\Modules\Settings\Services\SettingsSchema;
use App\Services\SettingsService;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DefaultSettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class SettingsCatalogTest extends TestCase
{
    use RefreshDatabase;
    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }
    public function test_default_seeder_never_overwrites_customized_values(): void
    {
        $repo = app(SettingsRepository::class);
        $repo->set('pet.max_unvisited_per_customer', 9, null, audit: false);
        $repo->set('clinic.name', 'کلینیک سفارشی من', null, audit: false);
        $this->seed(DefaultSettingsSeeder::class);
        $this->assertSame(9, $repo->get('pet.max_unvisited_per_customer'));
        $this->assertSame('کلینیک سفارشی من', $repo->get('clinic.name'));
    }
    public function test_catalog_covers_all_19_groups_and_public_only_branding(): void
    {
        $specGroups = ['general','clinic','user','doctor','customer','pet','booking','calendar','working_hours','holidays','security','logging','backup','integration','appearance','white_label','report','file_upload','notification'];
        $this->assertCount(19, $specGroups);
        foreach ($specGroups as $g) {
            $this->assertArrayHasKey($g, SettingsSchema::GROUPS, $g);
        }
        $catalog = SettingsSchema::catalog();
        $this->assertGreaterThanOrEqual(60, count($catalog));
        foreach ($catalog as $key => $entry) {
            if (!empty($entry['public'])) {
                $this->assertSame('white_label', $entry['group'], "is_public روی {$key} فقط برای برندینگ مجاز است");
            }
        }
        // Seeded rows exist for catalog keys
        $this->assertTrue(Setting::where('key', 'clinic.name')->exists());
        $this->assertTrue(Setting::where('key', 'white_label.primary_color')->exists());
        $this->assertSame(1, (int) Setting::where('key', 'white_label.primary_color')->value('is_public'));
    }
    public function test_typed_casts_roundtrip(): void
    {
        $repo = app(SettingsRepository::class);
        $repo->set('booking.max_daily_per_customer', 4, null, audit: false);
        $this->assertSame(4, $repo->get('booking.max_daily_per_customer'));
        $repo->set('booking.auto_confirm_customer_bookings', true, null, audit: false);
        $this->assertTrue($repo->get('booking.auto_confirm_customer_bookings'));
        $repo->set('security.admin_ip_whitelist', ['10.0.0.0/8', '203.0.113.5'], null, audit: false);
        $this->assertSame(['10.0.0.0/8', '203.0.113.5'], $repo->get('security.admin_ip_whitelist'));
        $repo->set('white_label.primary_color', '#123ABC', null, audit: false);
        $this->assertSame('#123ABC', $repo->get('white_label.primary_color'));
        // Defaults when never set
        $this->assertSame(15, $repo->get('general.pagination_size'));
    }
    public function test_encrypted_values_are_stored_encrypted_not_plaintext(): void
    {
        $repo = app(SettingsRepository::class);
        $repo->set('integration.telegram_bot_token', '123456:ABC-DEF-super-secret-token', null, audit: false);
        $row = Setting::where('key', 'integration.telegram_bot_token')->first();
        $this->assertNotNull($row);
        $this->assertStringNotContainsString('123456:ABC-DEF-super-secret-token', (string) $row->value);
        $this->assertTrue((bool) $row->is_encrypted);
        $this->assertSame('123456:ABC-DEF-super-secret-token', $repo->get('integration.telegram_bot_token'));
    }
    public function test_cache_invalidated_by_repository_and_legacy_writes(): void
    {
        $repo = app(SettingsRepository::class);
        $legacy = app(SettingsService::class);
        $this->assertSame('کلینیک دامپزشکی پتیار', $legacy->get('clinic_name'));
        $repo->set('clinic.name', 'نام جدید کلینیک', null, audit: false);
        // Legacy read sees the repository write immediately (cache busted + row synced).
        $this->assertSame('نام جدید کلینیک', $legacy->get('clinic_name'));
        // Legacy write is visible through the repository immediately.
        $legacy->set('admin_ip_whitelist', '10.0.0.0/8, 192.168.0.0/16');
        $this->assertSame(['10.0.0.0/8', '192.168.0.0/16'], $repo->get('security.admin_ip_whitelist'));
        $legacy->set('admin_ip_whitelist_enabled', '1');
        $this->assertTrue($repo->get('security.admin_ip_whitelist_enabled'));
    }
}
