<?php
namespace Tests\Feature\Auth;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\RolesPermissionsSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;
class UsersAndRbacTest extends TestCase
{
    use RefreshDatabase;
    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }
    private function makeUser(string $mobile): User
    {
        return User::create(['full_name' => 'کاربر تست', 'mobile' => $mobile, 'password' => Hash::make('password123'), 'is_active' => true]);
    }
    public function test_mobile_of_archived_user_can_be_registered_again(): void
    {
        $first = $this->makeUser('09129000001');
        $first->delete(); // archive (soft delete)
        $second = $this->makeUser('09129000001');
        $this->assertNotSame($first->id, $second->id);
        // But two ACTIVE users with same mobile are still rejected by the database.
        $this->expectException(QueryException::class);
        $this->makeUser('09129000001');
    }
    public function test_password_is_hidden_in_array_and_json(): void
    {
        $user = $this->makeUser('09129000002');
        $this->assertArrayNotHasKey('password', $user->toArray());
        $this->assertStringNotContainsString('password', $user->toJson());
    }
    public function test_foundation_migration_is_reversible(): void
    {
        $migration = require database_path('migrations/2026_01_01_000011_create_login_attempts_and_active_mobile.php');
        $migration->down();
        $this->assertFalse(Schema::hasTable('login_attempts'));
        // Plain unique(mobile) is restored: archived mobile reuse is rejected again.
        $u1 = $this->makeUser('09129000009');
        $u1->delete();
        try {
            $this->makeUser('09129000009');
            $this->fail('با unique معمولی موبایل بایگانی‌شده نباید قابل ثبت مجدد باشد.');
        } catch (QueryException $e) {
            $this->assertStringContainsString('UNIQUE', strtoupper($e->getMessage()));
        }
        $migration->up();
        $this->assertTrue(Schema::hasTable('login_attempts'));
        $this->makeUser('09129000009'); // now allowed again
    }
    public function test_roles_permissions_seeder_is_idempotent(): void
    {
        $counts = fn () => [Role::count(), Permission::count(), \Illuminate\Support\Facades\DB::table('role_permission')->count()];
        $before = $counts();
        $this->seed(RolesPermissionsSeeder::class);
        $this->seed(RolesPermissionsSeeder::class);
        $this->assertSame($before, $counts());
    }
    public function test_three_system_roles_are_flagged_and_role_permissions_exist(): void
    {
        foreach (['admin', 'doctor', 'customer'] as $slug) {
            $role = Role::where('slug', $slug)->first();
            $this->assertNotNull($role, $slug);
            $this->assertTrue((bool) $role->is_system, $slug);
        }
        foreach (['roles.view', 'roles.edit', 'roles.configure'] as $slug) {
            $this->assertTrue(Permission::where('slug', $slug)->exists(), $slug);
        }
    }
    public function test_role_with_users_cannot_be_deleted_at_database_level(): void
    {
        $role = Role::create(['slug' => 'temp-role', 'name_fa' => 'نقش موقت', 'is_system' => false]);
        $user = $this->makeUser('09129000003');
        $user->assignRole('temp-role');
        $this->expectException(QueryException::class);
        $role->delete();
    }
}
