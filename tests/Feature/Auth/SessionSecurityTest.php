<?php
namespace Tests\Feature\Auth;
use App\Models\User;
use App\Modules\Auth\Services\AuthService;
use App\Modules\Auth\Services\IpWhitelistService;
use App\Services\SettingsService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;
class SessionSecurityTest extends TestCase
{
    use RefreshDatabase;
    private User $admin; private User $customerUser;
    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->admin = $this->makeUser('مدیر', '09121111111', 'admin1', 'admin');
        $this->customerUser = $this->makeUser('مشتری', '09123333333', 'cust1', 'customer');
        \App\Models\Customer::create(['user_id' => $this->customerUser->id, 'customer_code' => 'CUS-2026-00001', 'first_name' => 'مشتری', 'last_name' => 'تست']);
    }
    private function makeUser(string $name, string $mobile, string $username, string $role): User
    {
        $u = User::create(['full_name' => $name, 'mobile' => $mobile, 'username' => $username, 'password' => Hash::make('password123'), 'is_active' => true]);
        $u->assignRole($role);
        return $u;
    }
    public function test_deactivated_user_is_kicked_on_next_request(): void
    {
        $this->actingAs($this->customerUser)->get('/customer/dashboard')->assertOk();
        $this->customerUser->forceFill(['is_active' => false])->save();
        $this->actingAs($this->customerUser)->get('/customer/dashboard')->assertRedirect('/login');
        $this->assertGuest();
    }
    public function test_invalidate_user_sessions_deletes_rows_optionally_keeping_one(): void
    {
        foreach (['sess-a', 'sess-b', 'sess-keep'] as $id) {
            DB::table('sessions')->insert(['id' => $id, 'user_id' => $this->customerUser->id, 'payload' => 'x', 'last_activity' => time()]);
        }
        $deleted = app(AuthService::class)->invalidateUserSessions($this->customerUser, 'sess-keep');
        $this->assertSame(2, $deleted);
        $this->assertDatabaseHas('sessions', ['id' => 'sess-keep']);
        $this->assertDatabaseMissing('sessions', ['id' => 'sess-a']);
    }
    public function test_must_change_password_blocks_dashboard_until_changed_via_security_page(): void
    {
        $this->customerUser->forceFill(['must_change_password' => true])->save();
        $this->actingAs($this->customerUser)->get('/customer/dashboard')->assertRedirect('/change-password');
        $this->actingAs($this->customerUser)->get('/account/security')->assertOk();
        $this->actingAs($this->customerUser)->post('/account/security', [
            'current_password' => 'password123', 'password' => 'new-secret-456', 'password_confirmation' => 'new-secret-456',
        ])->assertRedirect('/customer/dashboard');
        $this->assertFalse($this->customerUser->fresh()->must_change_password);
        $this->assertTrue(Hash::check('new-secret-456', $this->customerUser->fresh()->password));
        $this->actingAs($this->customerUser)->get('/customer/dashboard')->assertOk();
    }
    public function test_password_change_rejects_same_password_and_kills_other_sessions(): void
    {
        DB::table('sessions')->insert(['id' => 'other-device', 'user_id' => $this->customerUser->id, 'payload' => 'x', 'last_activity' => time()]);
        $this->actingAs($this->customerUser)->post('/account/security', [
            'current_password' => 'password123', 'password' => 'password123', 'password_confirmation' => 'password123',
        ])->assertSessionHasErrors('password');
        $this->actingAs($this->customerUser)->post('/account/security', [
            'current_password' => 'password123', 'password' => 'brand-new-789', 'password_confirmation' => 'brand-new-789',
        ])->assertRedirect('/customer/dashboard');
        $this->assertDatabaseMissing('sessions', ['id' => 'other-device']);
    }
    public function test_ip_whitelist_matching_exact_cidr_ipv4_and_ipv6(): void
    {
        $svc = app(IpWhitelistService::class);
        $this->assertTrue($svc->matches('203.0.113.10', '203.0.113.10'));
        $this->assertTrue($svc->matches('198.51.100.77', '198.51.100.0/24'));
        $this->assertFalse($svc->matches('198.51.101.77', '198.51.100.0/24'));
        $this->assertTrue($svc->matches('2001:db8::5', '2001:db8::/32'));
        $this->assertFalse($svc->matches('2001:db9::5', '2001:db8::/32'));
        $this->assertTrue($svc->matches('10.9.8.7', '10.0.0.0/8'));
        $this->assertFalse($svc->matches('11.0.0.1', '10.0.0.0/8'));
    }
    public function test_ip_whitelist_is_disabled_by_default_and_blocks_admin_when_enabled(): void
    {
        $svc = app(IpWhitelistService::class);
        $this->assertFalse($svc->enabled());
        $this->assertTrue($svc->allows('1.2.3.4'));
        $settings = app(SettingsService::class);
        $settings->set('admin_ip_whitelist_enabled', '1');
        $settings->set('admin_ip_whitelist', '10.0.0.0/8');
        $this->assertTrue($svc->enabled());
        // Default test IP (127.0.0.1) is outside the whitelist -> 403 on admin panel.
        $this->actingAs($this->admin)->get('/admin/dashboard')->assertForbidden();
        // Inside the CIDR -> allowed.
        $this->actingAs($this->admin)->call('GET', '/admin/dashboard', [], [], [], ['REMOTE_ADDR' => '10.4.5.6'])->assertOk();
        // Doctor/customer panels are not affected.
        $this->actingAs($this->customerUser)->get('/customer/dashboard')->assertOk();
    }
}
