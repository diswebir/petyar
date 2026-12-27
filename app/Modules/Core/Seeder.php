<?php
declare(strict_types=1);

namespace App\Modules\Core;

use PDO;

/** Essential seeder: roles, permissions, settings, taxonomy, visit types, default clinic hours. Idempotent. */
final class Seeder
{
    /** @return list<array{0:string,1:string,2:string,3:string}> slug, module, action, name_fa */
    public static function permissions(): array
    {
        return [
            ['dashboard.view', 'dashboard', 'view', 'مشاهده داشبورد'],
            ['customers.view', 'customers', 'view', 'مشاهده مشتریان'],
            ['customers.create', 'customers', 'create', 'ایجاد مشتری'],
            ['customers.edit', 'customers', 'edit', 'ویرایش مشتری'],
            ['customers.archive', 'customers', 'archive', 'بایگانی مشتری'],
            ['customers.export', 'customers', 'export', 'خروجی مشتریان'],
            ['customer_notes.view', 'customer_notes', 'view', 'مشاهده یادداشت مدیریتی'],
            ['customer_notes.create', 'customer_notes', 'create', 'ایجاد یادداشت مدیریتی'],
            ['customer_notes.edit', 'customer_notes', 'edit', 'ویرایش یادداشت مدیریتی'],
            ['customer_notes.delete', 'customer_notes', 'delete', 'حذف یادداشت مدیریتی'],
            ['doctors.view', 'doctors', 'view', 'مشاهده پزشکان'],
            ['doctors.create', 'doctors', 'create', 'ایجاد پزشک'],
            ['doctors.edit', 'doctors', 'edit', 'ویرایش پزشک'],
            ['doctors.archive', 'doctors', 'archive', 'بایگانی پزشک'],
            ['doctors.export', 'doctors', 'export', 'خروجی پزشکان'],
            ['doctor_assignments.view', 'doctor_assignments', 'view', 'مشاهده اختصاص پزشک'],
            ['doctor_assignments.create', 'doctor_assignments', 'create', 'اختصاص پزشک'],
            ['doctor_assignments.edit', 'doctor_assignments', 'edit', 'تغییر پزشک اختصاصی'],
            ['doctor_assignments.cancel', 'doctor_assignments', 'cancel', 'لغو اختصاص پزشک'],
            ['pets.view', 'pets', 'view', 'مشاهده حیوانات'],
            ['pets.create', 'pets', 'create', 'ایجاد حیوان'],
            ['pets.edit', 'pets', 'edit', 'ویرایش حیوان'],
            ['pets.archive', 'pets', 'archive', 'بایگانی حیوان'],
            ['pets.export', 'pets', 'export', 'خروجی حیوانات'],
            ['pets.override_unvisited_limit', 'pets', 'configure', 'عبور از سقف حیوان ویزیت‌نشده'],
            ['pet_taxonomy.view', 'pet_taxonomy', 'view', 'مشاهده انواع و نژادها'],
            ['pet_taxonomy.create', 'pet_taxonomy', 'create', 'ایجاد نوع/نژاد'],
            ['pet_taxonomy.edit', 'pet_taxonomy', 'edit', 'ویرایش نوع/نژاد'],
            ['pet_taxonomy.delete', 'pet_taxonomy', 'delete', 'حذف نوع/نژاد'],
            ['pet_taxonomy.configure', 'pet_taxonomy', 'configure', 'پیکربندی انواع و نژادها'],
            ['pet_documents.view', 'pet_documents', 'view', 'مشاهده مدارک حیوان'],
            ['pet_documents.create', 'pet_documents', 'create', 'بارگذاری مدرک'],
            ['pet_documents.edit', 'pet_documents', 'edit', 'ویرایش مدرک'],
            ['pet_documents.delete', 'pet_documents', 'delete', 'حذف مدرک'],
            ['medical_records.view', 'medical_records', 'view', 'مشاهده پرونده پزشکی'],
            ['medical_records.create', 'medical_records', 'create', 'ثبت ویزیت و پرونده پزشکی'],
            ['medical_records.amend', 'medical_records', 'edit', 'اصلاحیه پرونده پزشکی'],
            ['medical_records.export', 'medical_records', 'export', 'خروجی پرونده پزشکی'],
            ['clinic_schedules.view', 'clinic_schedules', 'view', 'مشاهده ساعات کلینیک'],
            ['clinic_schedules.create', 'clinic_schedules', 'create', 'ایجاد ساعت کلینیک'],
            ['clinic_schedules.edit', 'clinic_schedules', 'edit', 'ویرایش ساعت کلینیک'],
            ['clinic_schedules.delete', 'clinic_schedules', 'delete', 'حذف ساعت کلینیک'],
            ['clinic_schedules.configure', 'clinic_schedules', 'configure', 'پیکربندی ساعات کلینیک'],
            ['doctor_schedules.view', 'doctor_schedules', 'view', 'مشاهده ساعات پزشک'],
            ['doctor_schedules.create', 'doctor_schedules', 'create', 'ایجاد ساعت پزشک'],
            ['doctor_schedules.edit', 'doctor_schedules', 'edit', 'ویرایش ساعت پزشک'],
            ['doctor_schedules.delete', 'doctor_schedules', 'delete', 'حذف ساعت پزشک'],
            ['doctor_schedules.approve', 'doctor_schedules', 'approve', 'تأیید ساعت پزشک'],
            ['doctor_schedules.configure', 'doctor_schedules', 'configure', 'پیکربندی ساعات پزشک'],
            ['appointments.view', 'appointments', 'view', 'مشاهده نوبت‌ها'],
            ['appointments.create', 'appointments', 'create', 'ایجاد نوبت'],
            ['appointments.edit', 'appointments', 'edit', 'ویرایش نوبت'],
            ['appointments.approve', 'appointments', 'approve', 'تأیید/رد نوبت'],
            ['appointments.cancel', 'appointments', 'cancel', 'لغو نوبت'],
            ['appointments.export', 'appointments', 'export', 'خروجی نوبت‌ها'],
            ['appointments.complete', 'appointments', 'approve', 'تکمیل ویزیت'],
            ['appointments.mark_no_show', 'appointments', 'approve', 'ثبت عدم حضور'],
            ['appointments.override_notice_window', 'appointments', 'configure', 'رزرو فوری بدون مهلت حداقل'],
            ['recurring_bookings.view', 'recurring_bookings', 'view', 'مشاهده رزروهای دوره‌ای'],
            ['recurring_bookings.create', 'recurring_bookings', 'create', 'ایجاد رزرو دوره‌ای'],
            ['recurring_bookings.edit', 'recurring_bookings', 'edit', 'ویرایش رزرو دوره‌ای'],
            ['recurring_bookings.cancel', 'recurring_bookings', 'cancel', 'لغو رزرو دوره‌ای'],
            ['reports.view', 'reports', 'view', 'مشاهده گزارش‌ها'],
            ['reports.export', 'reports', 'export', 'خروجی گزارش‌ها'],
            ['monitoring.view', 'monitoring', 'view', 'مشاهده لاگ‌ها و مانیتورینگ'],
            ['monitoring.export', 'monitoring', 'export', 'خروجی لاگ‌ها'],
            ['monitoring.configure', 'monitoring', 'configure', 'پیکربندی مانیتورینگ'],
            ['settings.view', 'settings', 'view', 'مشاهده تنظیمات'],
            ['settings.edit', 'settings', 'edit', 'ویرایش تنظیمات'],
            ['settings.configure', 'settings', 'configure', 'پیکربندی سامانه'],
            ['roles.view', 'roles', 'view', 'مشاهده نقش‌ها و مجوزها'],
            ['roles.edit', 'roles', 'edit', 'ویرایش نقش‌ها و مجوزها'],
            ['roles.configure', 'roles', 'configure', 'پیکربندی دسترسی‌ها'],
            ['users.view', 'users', 'view', 'مشاهده کاربران'],
            ['users.reset_password', 'users', 'edit', 'بازنشانی رمز عبور'],
            ['users.toggle_active', 'users', 'edit', 'فعال/غیرفعال کاربر'],
            ['backups.view', 'backups', 'view', 'مشاهده پشتیبان‌ها'],
            ['backups.create', 'backups', 'create', 'ایجاد پشتیبان'],
            ['backups.restore', 'backups', 'approve', 'بازیابی پشتیبان'],
            ['backups.download', 'backups', 'export', 'دانلود پشتیبان'],
            ['backups.configure', 'backups', 'configure', 'پیکربندی پشتیبان'],
            ['backups.configure_messengers', 'backups', 'configure', 'پیکربندی پیام‌رسان بکاپ'],
            ['notifications.view', 'notifications', 'view', 'مشاهده اعلان‌ها'],
        ];
    }

    /** @return list<string> permission slugs for doctor role */
    public static function doctorPermissions(): array
    {
        return [
            'dashboard.view', 'customers.view', 'customer_notes.view', 'doctors.view', 'doctors.edit',
            'doctor_assignments.view', 'pets.view', 'pets.edit', 'pet_taxonomy.view',
            'pet_documents.view', 'pet_documents.create', 'pet_documents.edit',
            'medical_records.view', 'medical_records.create', 'medical_records.amend', 'medical_records.export',
            'clinic_schedules.view', 'doctor_schedules.view', 'doctor_schedules.create', 'doctor_schedules.edit',
            'doctor_schedules.delete', 'doctor_schedules.configure',
            'appointments.view', 'appointments.create', 'appointments.edit', 'appointments.approve',
            'appointments.cancel', 'appointments.export', 'appointments.complete', 'appointments.mark_no_show',
            'appointments.override_notice_window',
            'recurring_bookings.view', 'recurring_bookings.create', 'recurring_bookings.edit', 'recurring_bookings.cancel',
            'reports.view', 'reports.export', 'notifications.view',
        ];
    }

    /** @return list<string> permission slugs for customer role */
    public static function customerPermissions(): array
    {
        return [
            'dashboard.view', 'customers.view', 'customers.edit', 'doctors.view', 'doctor_assignments.view',
            'pets.view', 'pets.create', 'pets.edit', 'pets.archive', 'pet_taxonomy.view',
            'pet_documents.view', 'pet_documents.create', 'pet_documents.edit',
            'medical_records.view', 'medical_records.export',
            'appointments.view', 'appointments.create', 'appointments.cancel',
            'recurring_bookings.view', 'recurring_bookings.create', 'recurring_bookings.cancel',
            'notifications.view',
        ];
    }

    /** @return list<array{0:string,1:string,2:string,3:string,4:int,5:string}> group,key,value,type,isPublic,description */
    public static function defaultSettings(): array
    {
        return [
            ['clinic', 'clinic.name', 'کلینیک دامپزشکی پتیار', 'string', 1, 'نام مجموعه'],
            ['clinic', 'clinic.phone', '', 'string', 1, 'تلفن کلینیک'],
            ['clinic', 'clinic.address', '', 'string', 1, 'نشانی کلینیک'],
            ['clinic', 'clinic.email', '', 'string', 1, 'ایمیل کلینیک'],
            ['brand', 'brand.name', 'پتیار', 'string', 1, 'نام برند نمایشی'],
            ['brand', 'brand.primary_color', '#0F766E', 'color', 1, 'رنگ اصلی برند'],
            ['brand', 'brand.logo_path', '', 'file', 1, 'مسیر لوگو در public/branding'],
            ['app', 'app.timezone', 'Asia/Tehran', 'string', 0, 'منطقه زمانی'],
            ['pet', 'pet.max_unvisited_per_customer', '3', 'integer', 0, 'سقف حیوان ویزیت‌نشده هر مشتری'],
            ['booking', 'booking.pending_expiry_hours', '24', 'integer', 0, 'اعتبار ساعت نوبت pending'],
            ['booking', 'booking.min_notice_minutes', '60', 'integer', 0, 'حداقل مهلت ثبت نوبت (دقیقه)'],
            ['booking', 'booking.customer_cancel_lead_hours', '6', 'integer', 0, 'مهلت لغو توسط مشتری (ساعت قبل)'],
            ['booking', 'booking.max_daily_per_customer', '3', 'integer', 0, 'حداکثر رزرو روزانه هر مشتری'],
            ['booking', 'booking.max_weekly_per_customer', '7', 'integer', 0, 'حداکثر رزرو هفتگی هر مشتری'],
            ['booking', 'booking.max_active_per_customer', '5', 'integer', 0, 'حداکثر رزرو فعال هر مشتری'],
            ['booking', 'booking.allow_non_assigned_doctor', 'true', 'boolean', 0, 'امکان رزرو با پزشک غیراختصاصی'],
            ['calendar', 'calendar.use_persian_digits', 'true', 'boolean', 0, 'ارقام فارسی در رابط کاربری'],
            ['security', 'security.admin_ip_whitelist_enabled', 'false', 'boolean', 0, 'فعال بودن لیست سفید IP مدیر'],
            ['security', 'security.admin_ip_whitelist', '[]', 'json', 0, 'لیست سفید IP مدیر (JSON)'],
            ['backup', 'backup.enabled', 'false', 'boolean', 0, 'بکاپ زمان‌بندی‌شده فعال؟'],
            ['backup', 'backup.schedule', 'daily', 'string', 0, 'برنامه: daily|weekly'],
            ['backup', 'backup.time', '03:00', 'string', 0, 'ساعت اجرای بکاپ زمان‌بندی‌شده'],
            ['backup', 'backup.retention_days', '30', 'integer', 0, 'نگهداری بکاپ (روز)'],
            ['backup', 'backup.max_retained', '10', 'integer', 0, 'حداکثر تعداد بکاپ نگه‌داری‌شده'],
            ['backup', 'backup.passphrase_salt', '', 'string', 0, 'نمک PBKDF2 رمز بکاپ'],
            ['backup', 'backup.telegram_enabled', 'false', 'boolean', 0, 'ارسال بکاپ به تلگرام'],
            ['backup', 'backup.telegram_bot_token', '', 'string', 0, 'توکن ربات تلگرام'],
            ['backup', 'backup.telegram_chat_id', '', 'string', 0, 'شناسه چت تلگرام'],
            ['backup', 'backup.bale_enabled', 'false', 'boolean', 0, 'ارسال بکاپ به بله'],
            ['backup', 'backup.bale_bot_token', '', 'string', 0, 'توکن ربات بله'],
            ['backup', 'backup.bale_chat_id', '', 'string', 0, 'شناسه چت بله'],
            ['backup', 'backup.messenger_max_mb', '45', 'integer', 0, 'سقف حجم ارسال بکاپ به پیام‌رسان (مگابایت)'],
            ['backup', 'backup.passphrase_verifier', '', 'string', 0, 'تأییدیه رمز بکاپ (بدون ذخیره رمز)'],
        ];
    }

    public static function run(PDO $pdo): void
    {
        $now = date('Y-m-d H:i:s');
        // Roles
        $roleIds = [];
        foreach ([['admin', 'مدیر سیستم', 1], ['doctor', 'پزشک', 1], ['customer', 'مشتری', 1]] as [$slug, $name, $isSystem]) {
            $stmt = $pdo->prepare('SELECT id FROM roles WHERE slug = ?');
            $stmt->execute([$slug]);
            $id = $stmt->fetchColumn();
            if ($id === false) {
                $ins = $pdo->prepare('INSERT INTO roles (slug, name_fa, description, is_system, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?)');
                $ins->execute([$slug, $name, $name, $isSystem, $now, $now]);
                $id = (int)$pdo->lastInsertId();
            }
            $roleIds[$slug] = (int)$id;
        }
        // Permissions
        $permIds = [];
        $sel = $pdo->prepare('SELECT id FROM permissions WHERE slug = ?');
        $ins = $pdo->prepare('INSERT INTO permissions (slug, module, action, name_fa) VALUES (?, ?, ?, ?)');
        foreach (self::permissions() as [$slug, $module, $action, $nameFa]) {
            $sel->execute([$slug]);
            $id = $sel->fetchColumn();
            if ($id === false) {
                $ins->execute([$slug, $module, $action, $nameFa]);
                $id = (int)$pdo->lastInsertId();
            }
            $permIds[$slug] = (int)$id;
        }
        // Role permissions
        $check = $pdo->prepare('SELECT COUNT(*) FROM role_permission WHERE role_id = ? AND permission_id = ?');
        $insRp = $pdo->prepare('INSERT INTO role_permission (role_id, permission_id) VALUES (?, ?)');
        $grant = static function (int $roleId, string $slug) use ($check, $insRp, $permIds): void {
            if (!isset($permIds[$slug])) {
                return;
            }
            $check->execute([$roleId, $permIds[$slug]]);
            if ((int)$check->fetchColumn() === 0) {
                $insRp->execute([$roleId, $permIds[$slug]]);
            }
        };
        foreach (array_keys($permIds) as $slug) {
            $grant($roleIds['admin'], $slug);
        }
        foreach (self::doctorPermissions() as $s) {
            $grant($roleIds['doctor'], $s);
        }
        foreach (self::customerPermissions() as $s) {
            $grant($roleIds['customer'], $s);
        }
        // Settings (insert missing only)
        $selS = $pdo->prepare('SELECT COUNT(*) FROM settings WHERE setting_key = ?');
        $insS = $pdo->prepare('INSERT INTO settings (setting_group, setting_key, setting_value, value_type, is_public, description_fa, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?)');
        foreach (self::defaultSettings() as [$g, $k, $v, $t, $pub, $desc]) {
            $selS->execute([$k]);
            if ((int)$selS->fetchColumn() === 0) {
                $insS->execute([$g, $k, $v, $t, $pub, $desc, $now]);
            }
        }
        // Pet taxonomy
        $types = [
            'سگ' => ['ژرمن شپرد', 'لابرادور رتریور', 'هاسکی سیبرین', 'پودل', 'شیتزو', 'گلدن رتریور', 'نژاد مخلوط'],
            'گربه' => ['پرشین', 'سیامی', 'بریتیش شورت‌هیر', 'اسکاتیش فولد', 'نژاد مخلوط'],
            'پرنده' => ['مرغ عشق', 'عروس هلندی', 'طوطی برزیلی', 'قناری', 'سایر پرندگان'],
            'ماهی' => ['گلدفیش', 'گپی', 'فرشته‌ماهی', 'سایر ماهی‌ها'],
            'خرگوش' => [],
            'همستر' => [],
            'لاک‌پشت' => [],
            'اسب' => [],
        ];
        $selT = $pdo->prepare('SELECT id FROM pet_types WHERE name_fa = ? AND deleted_at IS NULL');
        $insT = $pdo->prepare('INSERT INTO pet_types (name_fa, is_active, sort_order, created_at, updated_at) VALUES (?, 1, ?, ?, ?)');
        $selB = $pdo->prepare('SELECT COUNT(*) FROM pet_breeds WHERE pet_type_id = ? AND name_fa = ? AND deleted_at IS NULL');
        $insB = $pdo->prepare('INSERT INTO pet_breeds (pet_type_id, name_fa, is_active, sort_order, created_at, updated_at) VALUES (?, ?, 1, ?, ?, ?)');
        $order = 0;
        foreach ($types as $typeName => $breeds) {
            $order++;
            $selT->execute([$typeName]);
            $tid = $selT->fetchColumn();
            if ($tid === false) {
                $insT->execute([$typeName, $order, $now, $now]);
                $tid = (int)$pdo->lastInsertId();
            }
            $bOrder = 0;
            foreach ($breeds as $breed) {
                $bOrder++;
                $selB->execute([(int)$tid, $breed]);
                if ((int)$selB->fetchColumn() === 0) {
                    $insB->execute([(int)$tid, $breed, $bOrder, $now, $now]);
                }
            }
        }
        // Visit types
        $selV = $pdo->prepare('SELECT COUNT(*) FROM visit_types WHERE name_fa = ? AND deleted_at IS NULL');
        $insV = $pdo->prepare('INSERT INTO visit_types (name_fa, duration_override_minutes, buffer_override_minutes, is_clinical, allow_customer_booking, is_active, color, sort_order, created_at) VALUES (?, ?, ?, ?, ?, 1, ?, ?, ?)');
        $visitTypes = [
            ['معاینه عمومی', null, null, 1, 1, '#0F766E'],
            ['واکسیناسیون', 15, 5, 1, 1, '#0284C7'],
            ['چکاپ کامل', null, null, 1, 1, '#7C3AED'],
            ['پیگیری درمان', null, null, 1, 1, '#B45309'],
            ['اصلاح و آرایش', 45, 10, 0, 1, '#DB2777'],
            ['شست‌وشو', 30, 5, 0, 1, '#0891B2'],
            ['مشاوره', 20, 5, 1, 1, '#475569'],
        ];
        $vo = 0;
        foreach ($visitTypes as [$name, $dur, $buf, $clinical, $allow, $color]) {
            $vo++;
            $selV->execute([$name]);
            if ((int)$selV->fetchColumn() === 0) {
                $insV->execute([$name, $dur, $buf, $clinical, $allow, $color, $vo, $now]);
            }
        }
        // Default clinic schedule: Saturday(0)..Thursday(5) 09:00-17:00 (only if empty)
        $count = (int)$pdo->query('SELECT COUNT(*) FROM clinic_schedules')->fetchColumn();
        if ($count === 0) {
            $insC = $pdo->prepare('INSERT INTO clinic_schedules (day_of_week, shift_label, start_time, end_time, is_active, created_at, updated_at) VALUES (?, ?, ?, ?, 1, ?, ?)');
            for ($d = 0; $d <= 5; $d++) {
                $insC->execute([$d, 'شیفت اصلی', '09:00:00', '17:00:00', $now, $now]);
            }
        }
    }
}
