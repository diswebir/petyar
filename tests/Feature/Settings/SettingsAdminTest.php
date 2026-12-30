<?php
namespace Tests\Feature\Settings;
use App\Models\Setting;
use App\Models\User;
use App\Modules\Settings\Services\SettingsRepository;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;
class SettingsAdminTest extends TestCase
{
    use RefreshDatabase;
    private User $admin; private User $doctorUser;
    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->admin = $this->makeUser('مدیر', '09121111111', 'admin1', 'admin');
        $this->doctorUser = $this->makeUser('پزشک', '09122222222', 'doctor1', 'doctor');
    }
    private function makeUser(string $name, string $mobile, string $username, string $role): User
    {
        $u = User::create(['full_name' => $name, 'mobile' => $mobile, 'username' => $username, 'password' => Hash::make('password123'), 'is_active' => true]);
        $u->assignRole($role);
        return $u;
    }
    public function test_admin_can_open_settings_page_with_all_tabs(): void
    {
        $this->actingAs($this->admin)->get('/admin/settings')->assertOk()
            ->assertSee('تنظیمات سامانه')
            ->assertSee('برندینگ (White Label)')
            ->assertSee('ساعات کاری')
            ->assertSee('تعطیلات')
            ->assertSee('سلامت Cron');
    }
    public function test_doctor_cannot_open_settings_page(): void
    {
        $this->actingAs($this->doctorUser)->get('/admin/settings')->assertForbidden();
    }
    public function test_category_saves_independently(): void
    {
        $this->actingAs($this->admin)->put('/admin/settings', ['settings' => [
            'pet.max_unvisited_per_customer' => '7',
            'pet.block_booking_if_unvisited_exists' => '1',
        ]])->assertRedirect();
        $repo = app(SettingsRepository::class);
        $this->assertSame(7, $repo->get('pet.max_unvisited_per_customer'));
        // untouched category keeps its previous value
        $this->assertSame('کلینیک دامپزشکی پتیار', $repo->get('clinic.name'));
    }
    public function test_out_of_range_value_rejected_with_validation_error(): void
    {
        $this->actingAs($this->admin)->put('/admin/settings', ['settings' => ['general.pagination_size' => '999']])
            ->assertSessionHasErrors('settings.general.pagination_size');
    }
    public function test_empty_encrypted_field_preserves_stored_secret(): void
    {
        $repo = app(SettingsRepository::class);
        $repo->set('integration.telegram_bot_token', 'secret-token-1', null, audit: false);
        $this->actingAs($this->admin)->put('/admin/settings', ['settings' => [
            'integration.telegram_bot_token' => '',
            'integration.whatsapp_enabled' => '1',
        ]])->assertRedirect();
        $this->assertSame('secret-token-1', $repo->get('integration.telegram_bot_token'));
        $row = Setting::where('key', 'integration.telegram_bot_token')->first();
        $this->assertStringNotContainsString('secret-token-1', (string) $row->value);
    }
    public function test_admin_ip_whitelist_self_lockout_is_prevented(): void
    {
        // Enabling with a list that excludes the test client IP (127.0.0.1) must be rejected.
        $this->actingAs($this->admin)->put('/admin/settings', ['settings' => [
            'security.admin_ip_whitelist_enabled' => '1',
            'security.admin_ip_whitelist' => '203.0.113.9',
        ]])->assertSessionHasErrors('settings.security.admin_ip_whitelist');
        $this->assertFalse((bool) app(SettingsRepository::class)->get('security.admin_ip_whitelist_enabled'));
    }
    public function test_legacy_flat_payload_still_works(): void
    {
        $this->actingAs($this->admin)->put('/admin/settings', [
            'clinic_name' => 'کلینیک لگاسی',
            'brand_color' => '#445566',
            'appointment_duration_minutes' => '45',
        ])->assertRedirect();
        $repo = app(SettingsRepository::class);
        $this->assertSame('کلینیک لگاسی', $repo->get('clinic.name'));
        $this->assertSame('#445566', $repo->get('white_label.primary_color'));
        $this->assertSame(45, $repo->get('doctor.default_visit_duration'));
    }
    public function test_invalid_color_rejected(): void
    {
        $this->actingAs($this->admin)->put('/admin/settings', ['settings' => ['white_label.primary_color' => 'red']])
            ->assertSessionHasErrors('settings.white_label.primary_color');
    }
}
