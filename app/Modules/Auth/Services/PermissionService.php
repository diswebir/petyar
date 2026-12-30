<?php
namespace App\Modules\Auth\Services;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
/**
 * Centralized RBAC with Default-Deny:
 * - A permission slug that is NOT defined in `permissions` is denied for everyone, admin included.
 * - The `admin` role bypasses only DEFINED permissions.
 * - Role permission lists are cached in the database cache under `rbac:role:{id}`
 *   and must be forgotten immediately after any role/permission mutation.
 */
class PermissionService
{
    public function permissionExists(string $slug): bool
    {
        return in_array($slug, $this->allPermissionSlugs(), true);
    }

    public function allPermissionSlugs(): array
    {
        return Cache::rememberForever('rbac:permissions:slugs', fn () => Permission::pluck('slug')->all());
    }

    /** Permission slugs granted to a role (cached per role id). */
    public function rolePermissionSlugs(int $roleId): array
    {
        return Cache::rememberForever("rbac:role:{$roleId}", function () use ($roleId) {
            $role = Role::with('permissions')->find($roleId);
            return $role ? $role->permissions->pluck('slug')->all() : [];
        });
    }

    public function userHasPermission(User $user, string $slug): bool
    {
        if (!$this->permissionExists($slug)) {
            return false; // Default-Deny: undefined permission, even for admin.
        }
        if ($user->hasRole('admin')) {
            return true;
        }
        foreach ($user->roles as $role) {
            if (in_array($slug, $this->rolePermissionSlugs($role->id), true)) {
                return true;
            }
        }
        return false;
    }

    public function forgetRole(int $roleId): void
    {
        Cache::forget("rbac:role:{$roleId}");
    }

    public function flush(): void
    {
        Cache::forget('rbac:permissions:slugs');
        foreach (Role::pluck('id') as $id) {
            Cache::forget("rbac:role:{$id}");
        }
    }
}
