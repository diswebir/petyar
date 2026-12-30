<?php
namespace Tests\Feature\Auth;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Modules\Auth\Services\PermissionService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;
class PermissionMatrixTest extends TestCase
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
    }
    private function makeUser(string $name, string $mobile, string $username, string $role): User
    {
        $u = User::create(['full_name' => $name, 'mobile' => $mobile, 'username' => $username, 'password' => Hash::make('password123'), 'is_active' => true]);
        $u->assignRole($role);
        return $u;
    }
    public function test_undefined_permission_is_denied_even_for_admin(): void
    {
        $svc = app(PermissionService::class);
        $this->assertFalse($svc->permissionExists('does.not.exist'));
        $this->assertFalse($svc->userHasPermission($this->admin, 'does.not.exist'));
        $this->assertTrue($svc->userHasPermission($this->admin, 'roles.view'));
        Route::middleware(['web', 'auth', 'permission:does.not.exist'])->get('/__perm-test', fn () => 'ok');
        $this->actingAs($this->admin)->get('/__perm-test')->assertForbidden();
    }
    public function test_three_roles_have_separated_permissions(): void
    {
        $svc = app(PermissionService::class);
        // doctor
        $this->assertTrue($svc->userHasPermission($this->doctorUser, 'medical.create'));
        $this->assertTrue($svc->userHasPermission($this->doctorUser, 'appointments.manage'));
        $this->assertFalse($svc->userHasPermission($this->doctorUser, 'appointments.book'));
        $this->assertFalse($svc->userHasPermission($this->doctorUser, 'settings.manage'));
        // customer
        $this->assertTrue($svc->userHasPermission($this->customerUser, 'appointments.book'));
        $this->assertFalse($svc->userHasPermission($this->customerUser, 'medical.create'));
        $this->assertFalse($svc->userHasPermission($this->customerUser, 'customers.view'));
        // admin: every DEFINED permission
        $this->assertTrue($svc->userHasPermission($this->admin, 'settings.manage'));
        $this->assertTrue($svc->userHasPermission($this->admin, 'medical.create'));
    }
    public function test_permission_change_applies_immediately_after_cache_forget(): void
    {
        $svc = app(PermissionService::class);
        $doctorRole = Role::where('slug', 'doctor')->first();
        $this->assertFalse($svc->userHasPermission($this->doctorUser, 'settings.manage'));
        $perm = Permission::where('slug', 'settings.manage')->first();
        $doctorRole->permissions()->syncWithoutDetaching([$perm->id]);
        $svc->forgetRole($doctorRole->id);
        $this->assertTrue($svc->userHasPermission($this->doctorUser, 'settings.manage'));
    }
    public function test_admin_roles_page_and_custom_role_lifecycle_with_guards(): void
    {
        $this->actingAs($this->doctorUser)->get('/admin/roles')->assertForbidden();
        $this->actingAs($this->admin)->get('/admin/roles')->assertOk()->assertSee('ماتریس مجوزها');
        // Create custom role.
        $this->actingAs($this->admin)->post('/admin/roles', [
            'name_fa' => 'پذیرش', 'slug' => 'receptionist', 'description' => 'کارکنان پذیرش',
        ])->assertRedirect(route('admin.roles.index'));
        $role = Role::where('slug', 'receptionist')->firstOrFail();
        $this->assertFalse((bool) $role->is_system);
        // Duplicate name is rejected.
        $this->actingAs($this->admin)->post('/admin/roles', [
            'name_fa' => 'پذیرش', 'slug' => 'receptionist2',
        ])->assertSessionHasErrors('name_fa');
        // System role cannot be deleted.
        $doctorRole = Role::where('slug', 'doctor')->first();
        $this->actingAs($this->admin)->delete('/admin/roles/' . $doctorRole->id)->assertSessionHasErrors('role');
        $this->assertTrue(Role::where('slug', 'doctor')->exists());
        // Role with users cannot be deleted.
        $this->doctorUser->assignRole('receptionist');
        $this->actingAs($this->admin)->delete('/admin/roles/' . $role->id)->assertSessionHasErrors('role');
        $this->assertTrue(Role::where('slug', 'receptionist')->exists());
        // Detach user, then deletion works.
        $this->doctorUser->roles()->detach($role->id);
        $this->actingAs($this->admin)->delete('/admin/roles/' . $role->id)->assertRedirect(route('admin.roles.index'));
        $this->assertFalse(Role::where('slug', 'receptionist')->exists());
    }
    public function test_admin_role_cannot_lose_roles_configure_permission(): void
    {
        $adminRole = Role::where('slug', 'admin')->first();
        $this->actingAs($this->admin)->put('/admin/roles/' . $adminRole->id, [
            'name_fa' => 'مدیر سیستم', 'permissions' => [],
        ])->assertRedirect();
        $slugs = $adminRole->fresh()->permissions->pluck('slug')->all();
        $this->assertContains('roles.configure', $slugs);
        $this->assertContains('roles.view', $slugs);
        $this->assertContains('roles.edit', $slugs);
    }
    public function test_admin_password_reset_requires_12_chars_and_forces_change(): void
    {
        $this->actingAs($this->admin)->post('/admin/users/' . $this->customerUser->id . '/reset-password', [
            'password' => 'short-123', 'password_confirmation' => 'short-123',
        ])->assertSessionHasErrors('password');
        $this->actingAs($this->admin)->post('/admin/users/' . $this->customerUser->id . '/reset-password', [
            'password' => 'temporary-1234', 'password_confirmation' => 'temporary-1234',
        ])->assertRedirect();
        $fresh = $this->customerUser->fresh();
        $this->assertTrue((bool) $fresh->must_change_password);
        $this->assertTrue(Hash::check('temporary-1234', $fresh->password));
    }
}
