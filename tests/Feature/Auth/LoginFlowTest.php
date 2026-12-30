<?php
namespace Tests\Feature\Auth;
use App\Models\User;
use App\Modules\Auth\Services\LoginThrottleService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;
class LoginFlowTest extends TestCase
{
    use RefreshDatabase;
    private User $admin; private User $doctorUser; private User $customerUser;
    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->admin = $this->makeUser('مدیر', '09121111111', 'admin1', 'admin');
        $this->doctorUser = $this->makeUser('پزشک', '09122222222', 'doctor1', 'doctor');
        $this->customerUser = $this->makeUser('مشتری', '09123333333', 'cust1', 'customer');
        \App\Models\Doctor::create(['user_id' => $this->doctorUser->id, 'specialty_fa' => 'عمومی', 'is_active' => true]);
        \App\Models\Customer::create(['user_id' => $this->customerUser->id, 'customer_code' => 'CUS-2026-00001', 'first_name' => 'مشتری', 'last_name' => 'تست']);
    }
    private function makeUser(string $name, string $mobile, string $username, string $role): User
    {
        $u = User::create(['full_name' => $name, 'mobile' => $mobile, 'username' => $username, 'password' => Hash::make('password123'), 'is_active' => true]);
        $u->assignRole($role);
        return $u;
    }
    public function test_guest_sees_only_login_and_root_redirects_there(): void
    {
        $this->get('/')->assertRedirect('/login');
        $this->get('/login')->assertOk()->assertSee('ورود');
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->get('/doctor/dashboard')->assertRedirect('/login');
        $this->get('/customer/dashboard')->assertRedirect('/login');
    }
    public function test_each_role_login_redirects_to_own_dashboard_and_rotates_session(): void
    {
        $this->get('/login')->assertOk();
        $guestSessionId = session()->getId();
        $this->post('/login', ['identifier' => '09123333333', 'password' => 'password123'])->assertRedirect('/customer/dashboard');
        $this->assertNotEmpty($guestSessionId);
        $this->assertNotSame($guestSessionId, session()->getId());
        $this->get('/customer/dashboard')->assertOk();
        \Illuminate\Support\Facades\Auth::logout();
        $this->post('/login', ['identifier' => '09122222222', 'password' => 'password123'])->assertRedirect('/doctor/dashboard');
        \Illuminate\Support\Facades\Auth::logout();
        $this->post('/login', ['identifier' => 'admin1', 'password' => 'password123'])->assertRedirect('/admin/dashboard');
    }
    public function test_login_failure_message_is_identical_for_all_causes(): void
    {
        $inactive = $this->makeUser('غیرفعال', '09124444444', 'inactive1', 'customer');
        $inactive->update(['is_active' => false]);
        $messages = [];
        foreach ([
            ['identifier' => '09120000000', 'password' => 'whatever123'],        // unknown user
            ['identifier' => '09121111111', 'password' => 'wrong-password'],    // wrong password
            ['identifier' => '09124444444', 'password' => 'password123'],       // inactive user
        ] as $payload) {
            $res = $this->post('/login', $payload);
            $res->assertSessionHasErrors('identifier');
            $messages[] = session('errors')->first('identifier');
        }
        $this->assertSame($messages[0], $messages[1]);
        $this->assertSame($messages[1], $messages[2]);
    }
    public function test_sixth_attempt_is_locked_even_with_correct_password_until_window_passes(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['identifier' => '09123333333', 'password' => 'bad-password'])->assertSessionHasErrors('identifier');
        }
        // 6th attempt: correct password, still rejected.
        $this->post('/login', ['identifier' => '09123333333', 'password' => 'password123'])->assertSessionHasErrors('identifier');
        $this->assertGuest();
        // JSON clients get a real 429 with retry hint.
        $this->postJson('/login', ['identifier' => '09123333333', 'password' => 'password123'])
            ->assertStatus(429)->assertJsonStructure(['message', 'retry_after_seconds']);
        // After the lock window passes, login works again.
        $this->travel(16)->minutes();
        $this->post('/login', ['identifier' => '09123333333', 'password' => 'password123'])->assertRedirect('/customer/dashboard');
    }
    public function test_throttle_lock_is_scoped_to_identifier_and_ip(): void
    {
        $svc = app(LoginThrottleService::class);
        for ($i = 0; $i < 5; $i++) {
            $svc->record('09123333333', '203.0.113.5', false);
        }
        $this->assertTrue($svc->tooManyAttempts('09123333333', '203.0.113.5'));
        $this->assertFalse($svc->tooManyAttempts('09123333333', '198.51.100.9'));
        $this->assertFalse($svc->tooManyAttempts('09129999999', '203.0.113.5'));
    }
    public function test_successful_login_resets_throttle_counter(): void
    {
        $svc = app(LoginThrottleService::class);
        for ($i = 0; $i < 4; $i++) {
            $this->post('/login', ['identifier' => '09123333333', 'password' => 'bad-password'])->assertSessionHasErrors('identifier');
        }
        $this->post('/login', ['identifier' => '09123333333', 'password' => 'password123'])->assertRedirect('/customer/dashboard');
        \Illuminate\Support\Facades\Auth::logout();
        // Counter reset by the success: 4 more failures must not lock yet.
        for ($i = 0; $i < 4; $i++) {
            $this->post('/login', ['identifier' => '09123333333', 'password' => 'bad-password'])->assertSessionHasErrors('identifier');
        }
        $this->assertFalse($svc->tooManyAttempts('09123333333', '127.0.0.1'));
    }
}
