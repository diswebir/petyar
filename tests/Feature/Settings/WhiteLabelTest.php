<?php
namespace Tests\Feature\Settings;
use App\Models\User;
use App\Modules\Settings\Services\ContrastCalculator;
use App\Modules\Settings\Services\SettingsRepository;
use App\Modules\Settings\Services\WhiteLabelService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;
class WhiteLabelTest extends TestCase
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
    protected function tearDown(): void
    {
        File::deleteDirectory(public_path('branding'));
        parent::tearDown();
    }
    private function pngFile(string $name = 'logo.png'): UploadedFile
    {
        $bytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8Xw8AAwMCAO+ip1sAAAAASUVORK5CYII=');
        $path = tempnam(sys_get_temp_dir(), 'petyar') . '_' . $name;
        file_put_contents($path, $bytes);
        return new UploadedFile($path, $name, 'image/png', null, true);
    }
    private function svgFile(): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'petyar') . '_evil.svg';
        file_put_contents($path, '<svg xmlns="http://www.w3.org/2000/svg" onload="alert(1)"></svg>');
        return new UploadedFile($path, 'evil.svg', 'image/svg+xml', null, true);
    }
    public function test_on_primary_contrast_selection(): void
    {
        $calc = app(ContrastCalculator::class);
        // Yellow bg -> dark text; teal (brand default) -> white text.
        $this->assertSame('#111827', $calc->onColor('#FACC15'));
        $this->assertSame('#FFFFFF', $calc->onColor('#0F766E'));
        $this->assertSame('#FFFFFF', $calc->onColor('#000000'));
        $this->assertSame('#111827', $calc->onColor('#FFFFFF'));
        $this->assertGreaterThan(4.5, $calc->ratio('#0F766E', '#FFFFFF'));
        $values = app(WhiteLabelService::class)->values();
        $this->assertArrayHasKey('on_primary', $values);
    }
    public function test_white_label_falls_back_to_defaults_before_settings_table_exists(): void
    {
        \\Illuminate\\Support\\Facades\\Cache::flush();
        Schema::rename('settings', 'settings_bak');
        try {
            $values = app(WhiteLabelService::class)->values();
            $this->assertSame('#0F766E', $values['primary_color']);
            $this->assertSame('پتیار', $values['brand_name']);
        } finally {
            Schema::rename('settings_bak', 'settings');
            \\Illuminate\\Support\\Facades\\Cache::flush();
        }
    }
    public function test_clinic_brand_name_appears_on_login_page(): void
    {
        app(SettingsRepository::class)->set('clinic.name', 'کلینیک برندآزما', null, audit: false);
        app(SettingsRepository::class)->set('white_label.primary_color', '#7C3AED', null, audit: false);
        $this->get('/login')->assertOk()->assertSee('کلینیک برندآزما')->assertSee('#7C3AED', false);
    }
    public function test_branding_asset_upload_replaces_old_file_without_symlink(): void
    {
        $this->actingAs($this->admin)->post('/admin/settings/branding/logo', ['file' => $this->pngFile('one.png')])->assertRedirect();
        $first = app(SettingsRepository::class)->get('white_label.logo_path');
        $this->assertIsString($first);
        $this->assertStringStartsWith('branding/', $first);
        $this->assertFileExists(public_path($first));
        $this->assertFalse(is_link(public_path('branding')));
        $this->actingAs($this->admin)->post('/admin/settings/branding/logo', ['file' => $this->pngFile('two.png')])->assertRedirect();
        $second = app(SettingsRepository::class)->get('white_label.logo_path');
        $this->assertNotSame($first, $second);
        $this->assertFileDoesNotExist(public_path($first));
        $this->assertFileExists(public_path($second));
    }
    public function test_svg_branding_upload_is_rejected(): void
    {
        $this->actingAs($this->admin)->post('/admin/settings/branding/logo', ['file' => $this->svgFile()])
            ->assertSessionHasErrors('file');
        $this->assertFalse(File::exists(public_path('branding/evil.svg')));
    }
    public function test_doctor_cannot_upload_branding_assets(): void
    {
        $this->actingAs($this->doctorUser)->post('/admin/settings/branding/logo', ['file' => $this->pngFile()])->assertForbidden();
    }
}
