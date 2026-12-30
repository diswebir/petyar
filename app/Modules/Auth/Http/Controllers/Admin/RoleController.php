<?php
namespace App\Modules\Auth\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Modules\Auth\Http\Requests\RoleRequest;
use App\Modules\Auth\Services\AuthService;
use App\Modules\Auth\Services\PermissionService;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password as PasswordRule;
/** ADM-20: roles & permission matrix administration with hard guards on system roles. */
class RoleController extends Controller
{
    /** Permissions that must always stay granted to the built-in admin role. */
    private const ADMIN_LOCKED = ['roles.view', 'roles.edit', 'roles.configure'];

    public function index()
    {
        $roles = Role::with(['permissions', 'users'])->withCount('users')->orderBy('is_system', 'desc')->orderBy('id')->get();
        $permissions = Permission::orderBy('module')->orderBy('slug')->get()->groupBy('module');
        return view('admin.roles.index', compact('roles', 'permissions'));
    }

    public function store(RoleRequest $request, PermissionService $permissions)
    {
        $data = $request->validated();
        $role = Role::create([
            'slug' => $data['slug'],
            'name_fa' => $data['name_fa'],
            'description' => $data['description'] ?? null,
            'is_system' => false,
        ]);
        $role->permissions()->sync($data['permissions'] ?? []);
        try { app(\App\Modules\Monitoring\Services\AuditLogger::class)->log('permission_changed', 'Role', $role->id, ['permissions' => []], ['permissions' => $role->fresh()->permissions->pluck('slug')->all()]); } catch (\Throwable $ignored) {}
        $permissions->forgetRole($role->id);
        AuditService::log('role.created', $role, $role->slug);
        return redirect()->route('admin.roles.index')->with('success', 'نقش جدید ساخته شد.');
    }

    public function update(RoleRequest $request, Role $role, PermissionService $permissions)
    {
        $data = $request->validated();
        $role->update([
            'name_fa' => $data['name_fa'],
            'description' => $data['description'] ?? null,
        ]);
        $ids = array_map('intval', $data['permissions'] ?? []);
        if ($role->slug === 'admin') {
            // The admin role can never lock itself out of role administration.
            $lockedIds = Permission::whereIn('slug', self::ADMIN_LOCKED)->pluck('id')->all();
            $ids = array_values(array_unique(array_merge($ids, $lockedIds)));
        }
        $oldSlugs = $role->permissions->pluck('slug')->all();
        $role->permissions()->sync($ids);
        $newSlugs = $role->fresh()->permissions->pluck('slug')->all();
        try { app(\App\Modules\Monitoring\Services\AuditLogger::class)->log('permission_changed', 'Role', $role->id, ['permissions' => $oldSlugs], ['permissions' => $newSlugs]); } catch (\Throwable $ignored) {}
        $permissions->forgetRole($role->id);
        AuditService::log('role.permissions_updated', $role, $role->slug);
        return back()->with('success', 'نقش «' . $role->name_fa . '» به‌روزرسانی شد.');
    }

    public function destroy(Role $role, PermissionService $permissions)
    {
        if ($role->is_system) {
            return back()->withErrors(['role' => 'حذف نقش‌های سیستمی مجاز نیست.']);
        }
        if ($role->users()->exists()) {
            return back()->withErrors(['role' => 'این نقش کاربر دارد و قابل حذف نیست. ابتدا کاربران را به نقش دیگری منتقل کنید.']);
        }
        AuditService::log('role.deleted', null, $role->slug);
        $id = $role->id;
        $role->delete();
        $permissions->forgetRole($id);
        return redirect()->route('admin.roles.index')->with('success', 'نقش حذف شد.');
    }

    /** Admin-initiated password reset: 12+ chars, forces change on next login, kills all sessions. */
    public function resetPassword(Request $request, User $user, AuthService $auth)
    {
        $data = $request->validate([
            'password' => ['required', 'confirmed', PasswordRule::min(12)->letters()->numbers()],
        ], [
            'password.min' => 'رمز موقت مدیر باید حداقل ۱۲ حرف و شامل حرف و عدد باشد.',
            'password.confirmed' => 'تکرار رمز عبور مطابق نیست.',
        ]);
        $user->forceFill(['password' => $data['password'], 'must_change_password' => true])->save();
        $auth->invalidateUserSessions($user);
        AuditService::log('auth.password_reset_by_admin', $user);
        return back()->with('success', 'رمز عبور کاربر بازنشانی شد؛ در ورود بعدی مجبور به تغییر آن است.');
    }
}
