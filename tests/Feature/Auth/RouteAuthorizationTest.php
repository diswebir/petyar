<?php
namespace Tests\Feature\Auth;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;
class RouteAuthorizationTest extends TestCase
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
    public function test_every_route_except_public_whitelist_requires_auth(): void
    {
        $whitelist = ['', 'login', 'up']; // '' is the root '/' route
        $violations = [];
        foreach (Route::getRoutes() as $route) {
            $uri = trim($route->uri(), '/');
            if (in_array($uri, $whitelist, true)) continue;
            if (!in_array('auth', $route->middleware(), true)) {
                $violations[] = $route->getName() ?? $uri;
            }
        }
        $this->assertSame([], $violations, 'Routes without auth middleware: ' . implode(', ', $violations));
    }
    public function test_admin_panel_routes_carry_ip_whitelist_middleware(): void
    {
        $found = 0;
        foreach (Route::getRoutes() as $route) {
            if (str_starts_with(trim($route->uri(), '/'), 'admin/')) {
                $found++;
                $this->assertContains('admin-ip', $route->middleware(), $route->uri());
                $this->assertContains('role:admin', $route->middleware(), $route->uri());
            }
        }
        $this->assertGreaterThan(5, $found);
    }
    public function test_cross_panel_access_is_denied_for_all_roles(): void
    {
        $this->actingAs($this->customerUser)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($this->customerUser)->get('/doctor/dashboard')->assertForbidden();
        $this->actingAs($this->doctorUser)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($this->doctorUser)->get('/customer/dashboard')->assertForbidden();
        $this->actingAs($this->admin)->get('/doctor/dashboard')->assertForbidden();
        $this->actingAs($this->admin)->get('/customer/dashboard')->assertForbidden();
    }
    public function test_each_role_can_reach_own_dashboard(): void
    {
        $this->actingAs($this->admin)->get('/admin/dashboard')->assertOk();
        $this->actingAs($this->doctorUser)->get('/doctor/dashboard')->assertOk();
        $this->actingAs($this->customerUser)->get('/customer/dashboard')->assertOk();
    }
}
