<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
return new class extends Migration
{
    private array $perms = [
        ['roles.view', 'roles', 'view', 'مشاهده نقش‌ها و ماتریس مجوزها'],
        ['roles.edit', 'roles', 'edit', 'ویرایش نقش‌ها'],
        ['roles.configure', 'roles', 'configure', 'پیکربندی مجوزهای نقش‌ها و حذف نقش'],
    ];
    public function up(): void
    {
        foreach ($this->perms as [$slug, $module, $action, $name]) {
            DB::table('permissions')->updateOrInsert(
                ['slug' => $slug],
                ['module' => $module, 'action' => $action, 'name_fa' => $name]
            );
        }
        $adminRoleId = DB::table('roles')->where('slug', 'admin')->value('id');
        if ($adminRoleId) {
            foreach ($this->perms as [$slug]) {
                $pid = DB::table('permissions')->where('slug', $slug)->value('id');
                if ($pid) {
                    DB::table('role_permission')->updateOrInsert(
                        ['role_id' => $adminRoleId, 'permission_id' => $pid],
                        ['created_at' => now(), 'updated_at' => now()]
                    );
                }
            }
        }
    }
    public function down(): void
    {
        $ids = DB::table('permissions')->whereIn('slug', array_column($this->perms, 0))->pluck('id');
        DB::table('role_permission')->whereIn('permission_id', $ids)->delete();
        DB::table('permissions')->whereIn('id', $ids)->delete();
    }
};
