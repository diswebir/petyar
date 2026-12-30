<?php
namespace Tests\Feature\Settings;
use App\Models\ActivityLog;
use App\Models\User;
use App\Modules\Monitoring\Enums\LogChannel;
use App\Modules\Monitoring\Models\AuditLog;
use App\Modules\Monitoring\Services\ActivityLogger;
use App\Modules\Monitoring\Services\AuditLogger;
use App\Modules\Settings\Services\SettingsRepository;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schedule;
use Tests\TestCase;
class MonitoringTest extends TestCase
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
    public function test_migrations_run_and_roll_back_cleanly(): void
    {
        $this->artisan('migrate:rollback', ['--step' => 2])->assertExitCode(0);
        $this->assertDatabaseMissing('migrations', ['migration' => '2026_01_01_000014_create_audit_logs_and_align_activity']);
        $this->artisan('migrate')->assertExitCode(0);
        $this->assertDatabaseHas('migrations', ['migration' => '2026_01_01_000014_create_audit_logs_and_align_activity']);
    }
    public function test_sanitizer_redacts_passwords_tokens_clinical_text_and_national_codes(): void
    {
        $logger = app(ActivityLogger::class);
        $logger->log(LogChannel::Activity, 'test.sanitizer', 'ثبت یادداشت', null, [
            'password' => 'hunter2-secret',
            'confirm_password' => 'hunter2-secret',
            'note' => ['diagnosis' => 'تشخیص محرمانه', 'free' => 'متن آزاد'],
            'owner_national_code' => '0499370899',
            'owner_mobile' => '09123456789',
            'nested' => ['api_key' => 'ABC123'],
        ]);
        $row = ActivityLog::where('action', 'test.sanitizer')->first();
        $this->assertNotNull($row);
        $dump = json_encode($row->context, JSON_UNESCAPED_UNICODE) . ' ' . $row->message . ' ' . $row->description;
        $this->assertStringNotContainsString('hunter2-secret', $dump);
        $this->assertStringNotContainsString('تشخیص محرمانه', $dump);
        $this->assertStringNotContainsString('0499370899', $dump);
        $this->assertStringNotContainsString('ABC123', $dump);
        $this->assertStringContainsString('[REDACTED]', json_encode($row->context, JSON_UNESCAPED_UNICODE));
        $this->assertSame('متن آزاد', $row->context['note']['free'] ?? null);
        $this->assertArrayHasKey('channel', $row->getAttributes());
        $this->assertSame('activity', $row->channel);
    }
    public function test_encrypted_setting_changes_audited_without_values(): void
    {
        $repo = app(SettingsRepository::class);
        $this->actingAs($this->admin);
        $repo->set('integration.telegram_bot_token', 'tok-value-never-logged');
        $row = AuditLog::where('auditable_type', 'Setting')->where('event', 'setting_changed')->latest('id')->first();
        $this->assertNotNull($row);
        $this->assertStringNotContainsString('tok-value-never-logged', json_encode($row->new_values));
        $this->assertSame('[REDACTED]', $row->new_values['integration.telegram_bot_token'] ?? null);
        $this->assertSame($this->admin->id, $row->actor_user_id);
        $this->assertSame('admin', $row->actor_role);
    }
    public function test_activity_logger_falls_back_without_throwing_when_db_row_fails(): void
    {
        // Force AuditLogger failure path by dropping audit_logs: must return null, not throw.
        \\Illuminate\\Support\\Facades\\Schema::drop('audit_logs');
        $result = app(AuditLogger::class)->log('updated', 'Pet', 1, ['a' => 1], ['a' => 2]);
        $this->assertNull($result);
    }
    public function test_login_logout_and_denied_access_are_recorded(): void
    {
        $this->post('/login', ['identifier' => 'admin1', 'password' => 'password123']);
        $loginRow = ActivityLog::where('action', 'auth.login')->first();
        $this->assertNotNull($loginRow, 'ورود موفق باید در کانال auth ثبت شود');
        $this->assertSame('auth', $loginRow->channel);
        $this->post('/logout');
        $this->assertNotNull(ActivityLog::where('action', 'auth.logout')->first());
        $this->actingAs($this->doctorUser);
        $this->get('/admin/settings')->assertForbidden();
        $denied = ActivityLog::where('action', 'access.denied')->first();
        $this->assertNotNull($denied);
        $this->assertSame('denied', $denied->status);
        $this->assertSame('auth', $denied->channel);
        $badId = $this->post('/login', ['identifier' => 'admin1', 'password' => 'wrong-password']);
        $this->assertNotNull(ActivityLog::where('action', 'auth.login_failed')->first());
    }
    public function test_cron_heartbeat_command_records_beat_and_is_scheduled(): void
    {
        $this->artisan('petyar:cron-heartbeat')->assertExitCode(0);
        $repo = app(SettingsRepository::class);
        $beat = $repo->get('system.cron_last_beat_at');
        $this->assertNotEmpty($beat);
        $found = false;
        foreach (Schedule::events() as $event) {
            if (str_contains((string) $event->command, 'petyar:cron-heartbeat')) { $found = true; break; }
        }
        $this->assertTrue($found, 'جدول زمانی scheduler باید heartbeat را داشته باشد');
        $health = app(\\App\\Modules\\Core\\Services\\CronHealthService::class);
        $this->assertTrue($health->isHealthy());
        $this->assertNotNull($health->lastBeatAt());
    }
}
