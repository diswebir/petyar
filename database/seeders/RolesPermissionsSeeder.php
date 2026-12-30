<?php
namespace Database\Seeders;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;
class RolesPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            'admin' => 'مدیر سیستم',
            'doctor' => 'پزشک',
            'customer' => 'مشتری',
        ];
        $roleModels = [];
        foreach ($roles as $slug => $name) {
            $roleModels[$slug] = Role::updateOrCreate(['slug' => $slug], ['name_fa' => $name, 'is_system' => true]);
        }
        $permissions = [
            ['dashboard.view','core','view','مشاهده داشبورد'],
            ['customers.manage','customers','manage','مدیریت مشتریان'],
            ['customers.view','customers','view','مشاهده مشتریان'],
            ['pets.manage','pets','manage','مدیریت حیوانات'],
            ['pets.view','pets','view','مشاهده حیوانات'],
            ['doctors.manage','doctors','manage','مدیریت پزشکان'],
            ['pet_types.manage','pets','manage','مدیریت انواع حیوان'],
            ['appointments.manage','appointments','manage','مدیریت نوبت‌ها'],
            ['appointments.book','appointments','create','ثبت نوبت'],
            ['medical.create','medical','create','ثبت پرونده پزشکی'],
            ['medical.view','medical','view','مشاهده پرونده پزشکی'],
            ['settings.manage','settings','manage','مدیریت تنظیمات'],
            ['reports.view','reports','view','مشاهده گزارش‌ها'],
            ['roles.view','roles','view','مشاهده نقش‌ها و ماتریس مجوزها'],
            ['roles.edit','roles','edit','ویرایش نقش‌ها'],
            ['roles.configure','roles','configure','پیکربندی مجوزهای نقش‌ها و حذف نقش'],
        ];
        $permModels = [];
        foreach ($permissions as [$slug,$module,$action,$name]) {
            $permModels[$slug] = Permission::updateOrCreate(['slug' => $slug], ['module' => $module, 'action' => $action, 'name_fa' => $name]);
        }
        // Admin gets every permission (also short-circuited in User::hasPermission).
        $roleModels['admin']->permissions()->sync(array_map(fn ($p) => $p->id, $permModels));
        $doctorPerms = ['dashboard.view','customers.view','pets.view','appointments.manage','medical.create','medical.view'];
        $roleModels['doctor']->permissions()->sync(array_map(fn ($s) => $permModels[$s]->id, $doctorPerms));
        $customerPerms = ['dashboard.view','pets.view','appointments.book'];
        $roleModels['customer']->permissions()->sync(array_map(fn ($s) => $permModels[$s]->id, $customerPerms));
    }
}
