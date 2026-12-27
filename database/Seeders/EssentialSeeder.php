<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Core\Database;

/**
 * Idempotent seed of roles, permissions, settings and base taxonomies.
 */
final class EssentialSeeder
{
    /** @var array<string,array{module:string,action:string,name:string}> */
    public const PERMISSIONS = [
        'dashboard.view' => ['module' => 'dashboard', 'action' => 'view', 'name' => 'مشاهده داشبورد'],
        'customers.view' => ['module' => 'customers', 'action' => 'view', 'name' => 'مشاهده مشتریان'],
        'customers.create' => ['module' => 'customers', 'action' => 'create', 'name' => 'افزودن مشتری'],
        'customers.edit' => ['module' => 'customers', 'action' => 'edit', 'name' => 'ویرایش مشتری'],
        'customers.archive' => ['module' => 'customers', 'action' => 'archive', 'name' => 'بایگانی مشتری'],
        'pets.view' => ['module' => 'pets', 'action' => 'view', 'name' => 'مشاهده حیوانات'],
        'pets.create' => ['module' => 'pets', 'action' => 'create', 'name' => 'افزودن حیوان'],
        'pets.edit' => ['module' => 'pets', 'action' => 'edit', 'name' => 'ویرایش حیوان'],
        'pets.archive' => ['module' => 'pets', 'action' => 'archive', 'name' => 'بایگانی حیوان'],
        'pets.override_unvisited_limit' => ['module' => 'pets', 'action' => 'override', 'name' => 'عبور از سقف حیوانات ویزیت‌نشده'],
        'doctors.view' => ['module' => 'doctors', 'action' => 'view', 'name' => 'مشاهده پزشکان'],
        'doctors.create' => ['module' => 'doctors', 'action' => 'create', 'name' => 'افزودن پزشک'],
        'doctors.edit' => ['module' => 'doctors', 'action' => 'edit', 'name' => 'ویرایش پزشک'],
        'doctor_schedules.view' => ['module' => 'doctor_schedules', 'action' => 'view', 'name' => 'مشاهده برنامه پزشکان'],
        'doctor_schedules.configure' => ['module' => 'doctor_schedules', 'action' => 'configure', 'name' => 'تنظیم برنامه پزشکان'],
        'appointments.view' => ['module' => 'appointments', 'action' => 'view', 'name' => 'مشاهده نوبت‌ها'],
        'appointments.create' => ['module' => 'appointments', 'action' => 'create', 'name' => 'ثبت نوبت'],
        'appointments.edit' => ['module' => 'appointments', 'action' => 'edit', 'name' => 'ویرایش نوبت'],
        'appointments.approve' => ['module' => 'appointments', 'action' => 'approve', 'name' => 'تأیید یا رد نوبت'],
        'appointments.cancel' => ['module' => 'appointments', 'action' => 'cancel', 'name' => 'لغو نوبت'],
        'appointments.complete' => ['module' => 'appointments', 'action' => 'complete', 'name' => 'ثبت انجام ویزیت'],
        'appointments.export' => ['module' => 'appointments', 'action' => 'export', 'name' => 'خروجی نوبت‌ها'],
        'medical_records.view' => ['module' => 'medical_records', 'action' => 'view', 'name' => 'مشاهده پرونده پزشکی'],
        'medical_records.create' => ['module' => 'medical_records', 'action' => 'create', 'name' => 'ثبت پرونده پزشکی'],
        'medical_records.export' => ['module' => 'medical_records', 'action' => 'export', 'name' => 'خروجی پرونده پزشکی'],
        'reports.view' => ['module' => 'reports', 'action' => 'view', 'name' => 'مشاهده گزارش‌ها'],
        'reports.export' => ['module' => 'reports', 'action' => 'export', 'name' => 'خروجی گزارش‌ها'],
        'monitoring.view' => ['module' => 'monitoring', 'action' => 'view', 'name' => 'مشاهده لاگ و ممیزی'],
        'settings.view' => ['module' => 'settings', 'action' => 'view', 'name' => 'مشاهده تنظیمات'],
        'settings.edit' => ['module' => 'settings', 'action' => 'edit', 'name' => 'ویرایش تنظیمات'],
        'backups.view' => ['module' => 'backups', 'action' => 'view', 'name' => 'مشاهده پشتیبان‌ها'],
        'backups.create' => ['module' => 'backups', 'action' => 'create', 'name' => 'ایجاد پشتیبان'],
        'users.view' => ['module' => 'users', 'action' => 'view', 'name' => 'مشاهده کاربران'],
        'users.manage' => ['module' => 'users', 'action' => 'manage', 'name' => 'مدیریت کاربران'],
    ];

    /** @var array<string,array<int,string>> */
    private const ROLE_PERMISSIONS = [
        'admin' => ['*'],
        'doctor' => [
            'dashboard.view',
            'customers.view',
            'pets.view',
            'pets.edit',
            'doctors.view',
            'doctor_schedules.view',
            'doctor_schedules.configure',
            'appointments.view',
            'appointments.create',
            'appointments.edit',
            'appointments.approve',
            'appointments.cancel',
            'appointments.complete',
            'medical_records.view',
            'medical_records.create',
            'medical_records.export',
            'reports.view',
        ],
        'customer' => [
            'dashboard.view',
            'customers.view',
            'customers.edit',
            'pets.view',
            'pets.create',
            'pets.edit',
            'pets.archive',
            'appointments.view',
            'appointments.create',
            'appointments.cancel',
            'medical_records.view',
        ],
    ];

    public static function run(Database $db): void
    {
        self::seedRoles($db);
        self::seedPermissions($db);
        self::seedRolePermissions($db);
        self::seedSettings($db);
        self::seedTaxonomies($db);
        self::seedVisitTypes($db);
        self::seedClinicSchedule($db);
    }

    private static function seedRoles(Database $db): void
    {
        $roles = [
            ['slug' => 'admin', 'name_fa' => 'مدیر کلینیک', 'description' => 'دسترسی کامل به تمام بخش‌ها', 'is_system' => 1],
            ['slug' => 'doctor', 'name_fa' => 'پزشک', 'description' => 'دسترسی به نوبت‌ها و پرونده حیوانات', 'is_system' => 1],
            ['slug' => 'customer', 'name_fa' => 'مشتری', 'description' => 'دسترسی به حیوانات و نوبت‌های خود', 'is_system' => 1],
        ];

        foreach ($roles as $role) {
            if ($db->scalar('SELECT COUNT(*) FROM roles WHERE slug = ?', [$role['slug']]) > 0) {
                continue;
            }

            $db->insert('roles', $role + [
                'created_at' => gmdate('Y-m-d H:i:s'),
                'updated_at' => gmdate('Y-m-d H:i:s'),
            ]);
        }
    }

    private static function seedPermissions(Database $db): void
    {
        foreach (self::PERMISSIONS as $slug => $meta) {
            if ($db->scalar('SELECT COUNT(*) FROM permissions WHERE slug = ?', [$slug]) > 0) {
                continue;
            }

            $db->insert('permissions', [
                'slug' => $slug,
                'module' => $meta['module'],
                'action' => $meta['action'],
                'name_fa' => $meta['name'],
                'description' => null,
            ]);
        }
    }

    private static function seedRolePermissions(Database $db): void
    {
        foreach (self::ROLE_PERMISSIONS as $roleSlug => $permissions) {
            $roleId = (int) $db->scalar('SELECT id FROM roles WHERE slug = ?', [$roleSlug]);
            if ($roleId === 0) {
                continue;
            }

            $slugs = $permissions === ['*'] ? array_keys(self::PERMISSIONS) : $permissions;

            foreach ($slugs as $slug) {
                $permissionId = (int) $db->scalar('SELECT id FROM permissions WHERE slug = ?', [$slug]);
                if ($permissionId === 0) {
                    continue;
                }

                $exists = (int) $db->scalar(
                    'SELECT COUNT(*) FROM role_permission WHERE role_id = ? AND permission_id = ?',
                    [$roleId, $permissionId]
                );

                if ($exists === 0) {
                    $db->insert('role_permission', ['role_id' => $roleId, 'permission_id' => $permissionId]);
                }
            }
        }
    }

    private static function seedSettings(Database $db): void
    {
        foreach (self::settingDefaults() as $key => $value) {
            $exists = (int) $db->scalar('SELECT COUNT(*) FROM settings WHERE setting_key = ?', [$key]);
            if ($exists > 0) {
                continue;
            }

            $db->insert('settings', [
                'setting_key' => $key,
                'setting_value' => (string) $value,
                'setting_group' => 'general',
                'created_at' => gmdate('Y-m-d H:i:s'),
                'updated_at' => gmdate('Y-m-d H:i:s'),
            ]);
        }
    }

    /** @return array<string,mixed> */
    public static function settingDefaults(): array
    {
        $config = require dirname(__DIR__, 2) . '/config/app.php';

        return (array) ($config['settings']['defaults'] ?? []);
    }

    private static function seedTaxonomies(Database $db): void
    {
        $types = [
            'سگ' => ['نژاد مخلوط', 'تریر', 'پودل', 'ژرمن شپرد', 'شیتزو', 'هاسکی', 'گلدن رتریور', 'سگ نگهبان'],
            'گربه' => ['نژاد مخلوط', 'پرشین', 'سیامی', 'اسکاتیش فولد', 'بریتیش شورت‌هیر', 'مین‌کان'],
            'پرنده' => ['طوطی', 'مرغ عشق', 'کبوتر', 'قناری'],
            'خرگوش' => ['خرگوش خانگی', 'خرگوش آنقوره'],
            'جوندگان' => ['همستر', 'خوکچه هندی', 'موش فانتزی'],
            'لاک‌پشت' => ['لاک‌پشت آبی', 'لاک‌پشت خشکی'],
            'ماهی' => ['ماهی زینتی'],
        ];

        $order = 0;
        foreach ($types as $typeName => $breeds) {
            $order++;
            $typeId = (int) $db->scalar('SELECT id FROM pet_types WHERE name_fa = ?', [$typeName]);

            if ($typeId === 0) {
                $typeId = $db->insert('pet_types', [
                    'name_fa' => $typeName,
                    'is_active' => 1,
                    'sort_order' => $order,
                ]);
            }

            foreach ($breeds as $breed) {
                $exists = (int) $db->scalar(
                    'SELECT COUNT(*) FROM pet_breeds WHERE pet_type_id = ? AND name_fa = ?',
                    [$typeId, $breed]
                );

                if ($exists === 0) {
                    $db->insert('pet_breeds', [
                        'pet_type_id' => $typeId,
                        'name_fa' => $breed,
                        'is_active' => 1,
                    ]);
                }
            }
        }
    }

    private static function seedVisitTypes(Database $db): void
    {
        $types = [
            ['name_fa' => 'ویزیت عمومی', 'duration_minutes' => 30, 'buffer_minutes' => 5, 'color' => '#0f766e'],
            ['name_fa' => 'واکسیناسیون', 'duration_minutes' => 15, 'buffer_minutes' => 5, 'color' => '#2563eb'],
            ['name_fa' => 'مشاوره', 'duration_minutes' => 20, 'buffer_minutes' => 0, 'color' => '#7c3aed'],
            ['name_fa' => 'پانسمان', 'duration_minutes' => 20, 'buffer_minutes' => 5, 'color' => '#db2777'],
            ['name_fa' => 'دندانپزشکی', 'duration_minutes' => 45, 'buffer_minutes' => 10, 'color' => '#ca8a04'],
            ['name_fa' => 'جراحی', 'duration_minutes' => 60, 'buffer_minutes' => 15, 'color' => '#dc2626'],
        ];

        $order = 0;
        foreach ($types as $type) {
            $order++;
            $exists = (int) $db->scalar('SELECT COUNT(*) FROM visit_types WHERE name_fa = ?', [$type['name_fa']]);
            if ($exists === 0) {
                $db->insert('visit_types', $type + ['is_active' => 1, 'sort_order' => $order]);
            }
        }
    }

    private static function seedClinicSchedule(Database $db): void
    {
        // Saturday (0) .. Friday (6); Iranian weekend: Thursday short day, Friday closed.
        $days = [
            0 => ['09:00:00', '19:00:00', 1],
            1 => ['09:00:00', '19:00:00', 1],
            2 => ['09:00:00', '19:00:00', 1],
            3 => ['09:00:00', '19:00:00', 1],
            4 => ['09:00:00', '19:00:00', 1],
            5 => ['09:00:00', '14:00:00', 1],
            6 => ['09:00:00', '19:00:00', 0],
        ];

        foreach ($days as $weekday => [$open, $close, $isOpen]) {
            $exists = (int) $db->scalar('SELECT COUNT(*) FROM clinic_schedules WHERE weekday = ?', [$weekday]);
            if ($exists === 0) {
                $db->insert('clinic_schedules', [
                    'weekday' => $weekday,
                    'is_open' => $isOpen,
                    'open_time' => $open,
                    'close_time' => $close,
                ]);
            }
        }
    }
}
