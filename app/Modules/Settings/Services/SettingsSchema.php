<?php
namespace App\Modules\Settings\Services;
/**
 * Catalog of the 19-category typed settings (SETTINGS_MODULE / MOD-10).
 * Single source of truth for defaults, types, constraints, public/encrypted flags.
 * Generated catalog data — keep schema.sql seeds in sync (verify script guards counts).
 */
class SettingsSchema
{
    /** UI tabs: the 19 spec categories (working_hours/holidays are shortcut panels, ADM-11). */
    public const GROUPS = [
        'general' => 'عمومی',
        'clinic' => 'کلینیک',
        'user' => 'کاربران',
        'doctor' => 'پزشکان',
        'customer' => 'مشتریان',
        'pet' => 'حیوانات',
        'booking' => 'نوبت‌دهی',
        'calendar' => 'تقویم',
        'working_hours' => 'ساعات کاری',
        'holidays' => 'تعطیلات',
        'security' => 'امنیت',
        'logging' => 'ثبت لاگ',
        'backup' => 'پشتیبان‌گیری',
        'integration' => 'اتصال‌ها و ربات‌ها',
        'appearance' => 'ظاهر',
        'white_label' => 'برندینگ (White Label)',
        'report' => 'گزارش‌ها',
        'file_upload' => 'بارگذاری فایل',
        'notification' => 'اعلان‌ها',
    ];

    /** Flat legacy keys (MVP) mapped to canonical dotted catalog keys. */
    public const ALIASES = [
        'clinic_name' => 'clinic.name',
        'clinic_phone' => 'clinic.phone',
        'clinic_address' => 'clinic.address',
        'brand_color' => 'white_label.primary_color',
        'appointment_duration_minutes' => 'doctor.default_visit_duration',
        'booking_notice' => 'general.booking_notice',
        'admin_ip_whitelist_enabled' => 'security.admin_ip_whitelist_enabled',
        'admin_ip_whitelist' => 'security.admin_ip_whitelist',
    ];

    /** @return array<string,array> dotted key => definition */
    public static function catalog(): array
    {
        return [
            'general.app_name' => ['group' => 'general', 'type' => 'string', 'default' => 'پتیار', 'label' => 'نام سامانه', 'minlen' => 2, 'maxlen' => 100],
            'general.locale' => ['group' => 'general', 'type' => 'string', 'default' => 'fa', 'label' => 'زبان رابط کاربری', 'in' => ['fa']],
            'general.timezone' => ['group' => 'general', 'type' => 'string', 'default' => 'Asia/Tehran', 'label' => 'منطقه زمانی', 'format' => 'timezone'],
            'general.pagination_size' => ['group' => 'general', 'type' => 'integer', 'default' => 15, 'label' => 'تعداد ردیف در هر صفحه', 'min' => 10, 'max' => 100],
            'general.booking_notice' => ['group' => 'general', 'type' => 'string', 'default' => '', 'label' => 'پیام راهنمای رزرو', 'minlen' => 0, 'maxlen' => 500],
            'clinic.name' => ['group' => 'clinic', 'type' => 'string', 'default' => 'کلینیک دامپزشکی پتیار', 'label' => 'نام کلینیک', 'minlen' => 2, 'maxlen' => 150],
            'clinic.phone' => ['group' => 'clinic', 'type' => 'string', 'default' => '', 'label' => 'تلفن کلینیک', 'maxlen' => 20],
            'clinic.address' => ['group' => 'clinic', 'type' => 'string', 'default' => '', 'label' => 'نشانی کلینیک', 'maxlen' => 500],
            'clinic.email' => ['group' => 'clinic', 'type' => 'string', 'default' => '', 'label' => 'ایمیل کلینیک', 'format' => 'email', 'nullable' => true],
            'clinic.website' => ['group' => 'clinic', 'type' => 'string', 'default' => '', 'label' => 'وب‌سایت کلینیک', 'maxlen' => 190, 'nullable' => true],
            'user.login_identifier_mode' => ['group' => 'user', 'type' => 'string', 'default' => 'both', 'label' => 'حالت شناسه ورود', 'in' => ['mobile', 'username', 'both']],
            'user.password_min_length' => ['group' => 'user', 'type' => 'integer', 'default' => 8, 'label' => 'حداقل طول رمز عبور', 'min' => 8, 'max' => 64],
            'doctor.default_visit_duration' => ['group' => 'doctor', 'type' => 'integer', 'default' => 30, 'label' => 'مدت پیش‌فرض ویزیت (دقیقه)', 'min' => 5, 'max' => 480],
            'doctor.default_buffer_minutes' => ['group' => 'doctor', 'type' => 'integer', 'default' => 10, 'label' => 'زمان آماده‌سازی پیش‌فرض (دقیقه)', 'min' => 0, 'max' => 180],
            'doctor.schedule_requires_approval' => ['group' => 'doctor', 'type' => 'boolean', 'default' => false, 'label' => 'نیاز به تأیید مدیر برای تغییر شیفت'],
            'doctor.visit_amend_window_hours' => ['group' => 'doctor', 'type' => 'integer', 'default' => 48, 'label' => 'مهلت اصلاح ویزیت (ساعت)', 'min' => 0, 'max' => 720],
            'customer.code_prefix' => ['group' => 'customer', 'type' => 'string', 'default' => 'CUS', 'label' => 'پیشوند کد مشتری', 'format' => 'latin_code'],
            'customer.allow_self_edit_address' => ['group' => 'customer', 'type' => 'boolean', 'default' => true, 'label' => 'اجازه ویرایش نشانی توسط مشتری'],
            'pet.max_unvisited_per_customer' => ['group' => 'pet', 'type' => 'integer', 'default' => 3, 'label' => 'سقف حیوان ویزیت‌نشده هر مشتری', 'min' => 0, 'max' => 50],
            'pet.code_prefix' => ['group' => 'pet', 'type' => 'string', 'default' => 'PET', 'label' => 'پیشوند کد حیوان', 'format' => 'latin_code'],
            'pet.insurance_expiry_alert_days' => ['group' => 'pet', 'type' => 'integer', 'default' => 30, 'label' => 'هشدار انقضای بیمه (روز)', 'min' => 1, 'max' => 180],
            'booking.max_daily_per_customer' => ['group' => 'booking', 'type' => 'integer', 'default' => 2, 'label' => 'حداکثر رزرو روزانه هر مشتری', 'min' => 1, 'max' => 20],
            'booking.max_weekly_per_customer' => ['group' => 'booking', 'type' => 'integer', 'default' => 5, 'label' => 'حداکثر رزرو هفتگی هر مشتری', 'min' => 1, 'max' => 50],
            'booking.max_active_per_customer' => ['group' => 'booking', 'type' => 'integer', 'default' => 5, 'label' => 'حداکثر رزرو فعال هر مشتری', 'min' => 1, 'max' => 50],
            'booking.min_notice_minutes' => ['group' => 'booking', 'type' => 'integer', 'default' => 60, 'label' => 'حداقل فاصله تا نوبت (دقیقه)', 'min' => 0, 'max' => 10080],
            'booking.max_advance_days' => ['group' => 'booking', 'type' => 'integer', 'default' => 90, 'label' => 'حداکثر افق رزرو آینده (روز)', 'min' => 1, 'max' => 365],
            'booking.cancellation_deadline_hours' => ['group' => 'booking', 'type' => 'integer', 'default' => 6, 'label' => 'مهلت لغو توسط مشتری (ساعت)', 'min' => 0, 'max' => 168],
            'booking.max_cancellations_per_month' => ['group' => 'booking', 'type' => 'integer', 'default' => 3, 'label' => 'حداکثر لغو ماهانه هر مشتری', 'min' => 0, 'max' => 50],
            'booking.pending_expiry_hours' => ['group' => 'booking', 'type' => 'integer', 'default' => 24, 'label' => 'اعتبار نوبت در انتظار (ساعت)', 'min' => 1, 'max' => 168],
            'booking.auto_confirm_customer_bookings' => ['group' => 'booking', 'type' => 'boolean', 'default' => false, 'label' => 'تأیید خودکار رزرو مشتری'],
            'booking.allow_non_assigned_doctor' => ['group' => 'booking', 'type' => 'boolean', 'default' => true, 'label' => 'اجازه رزرو با پزشک دیگر'],
            'booking.code_prefix' => ['group' => 'booking', 'type' => 'string', 'default' => 'APT', 'label' => 'پیشوند کد نوبت', 'format' => 'latin_code'],
            'calendar.week_start' => ['group' => 'calendar', 'type' => 'string', 'default' => 'saturday', 'label' => 'شروع هفته', 'in' => ['saturday']],
            'calendar.use_persian_digits' => ['group' => 'calendar', 'type' => 'boolean', 'default' => true, 'label' => 'نمایش ارقام فارسی'],
            'calendar.default_view' => ['group' => 'calendar', 'type' => 'string', 'default' => 'week', 'label' => 'نمای پیش‌فرض تقویم', 'in' => ['day', 'week', 'month']],
            'security.session_lifetime_minutes' => ['group' => 'security', 'type' => 'integer', 'default' => 120, 'label' => 'عمر نشست (دقیقه)', 'min' => 15, 'max' => 1440],
            'security.max_login_attempts' => ['group' => 'security', 'type' => 'integer', 'default' => 5, 'label' => 'سقف تلاش ورود ناموفق', 'min' => 3, 'max' => 20],
            'security.lockout_minutes' => ['group' => 'security', 'type' => 'integer', 'default' => 15, 'label' => 'مدت قفل موقت (دقیقه)', 'min' => 1, 'max' => 1440],
            'security.admin_ip_whitelist_enabled' => ['group' => 'security', 'type' => 'boolean', 'default' => false, 'label' => 'فعال‌سازی لیست سفید IP مدیر'],
            'security.admin_ip_whitelist' => ['group' => 'security', 'type' => 'json', 'default' => [], 'label' => 'لیست IP مجاز مدیر', 'csv_list' => true],
            'logging.retention_days' => ['group' => 'logging', 'type' => 'integer', 'default' => 180, 'label' => 'نگهداری لاگ فعالیت (روز)', 'min' => 7, 'max' => 3650],
            'logging.audit_retention_days' => ['group' => 'logging', 'type' => 'integer', 'default' => 365, 'label' => 'نگهداری لاگ ممیزی (روز؛ ۰=دائمی)', 'min' => 0, 'max' => 3650],
            'logging.archive_before_prune' => ['group' => 'logging', 'type' => 'boolean', 'default' => true, 'label' => 'آرشیو پیش از حذف لاگ'],
            'backup.schedule_frequency' => ['group' => 'backup', 'type' => 'string', 'default' => 'daily', 'label' => 'تناوب پشتیبان‌گیری خودکار', 'in' => ['disabled', 'daily', 'weekly', 'monthly']],
            'backup.schedule_time' => ['group' => 'backup', 'type' => 'string', 'default' => '02:30', 'label' => 'ساعت پشتیبان‌گیری', 'format' => 'time'],
            'backup.retention_count' => ['group' => 'backup', 'type' => 'integer', 'default' => 14, 'label' => 'تعداد نسخه پشتیبان نگهداری‌شده', 'min' => 1, 'max' => 100],
            'backup.encrypt_local' => ['group' => 'backup', 'type' => 'boolean', 'default' => false, 'label' => 'رمزنگاری نسخه محلی'],
            'backup.recovery_key' => ['group' => 'backup', 'type' => 'encrypted', 'default' => null, 'label' => 'کلید بازیابی رمزنگاری پشتیبان', 'minlen' => 16, 'nullable' => true, 'encrypted' => true],
            'integration.telegram_enabled' => ['group' => 'integration', 'type' => 'boolean', 'default' => false, 'label' => 'فعال‌سازی ارسال تلگرام'],
            'integration.bale_enabled' => ['group' => 'integration', 'type' => 'boolean', 'default' => false, 'label' => 'فعال‌سازی ارسال بله'],
            'integration.telegram_bot_token' => ['group' => 'integration', 'type' => 'encrypted', 'default' => null, 'label' => 'توکن ربات تلگرام', 'nullable' => true, 'encrypted' => true],
            'integration.bale_bot_token' => ['group' => 'integration', 'type' => 'encrypted', 'default' => null, 'label' => 'توکن ربات بله', 'nullable' => true, 'encrypted' => true],
            'integration.telegram_chat_id' => ['group' => 'integration', 'type' => 'string', 'default' => null, 'label' => 'شناسه مقصد تلگرام', 'maxlen' => 60, 'nullable' => true],
            'integration.bale_chat_id' => ['group' => 'integration', 'type' => 'string', 'default' => null, 'label' => 'شناسه مقصد بله', 'maxlen' => 60, 'nullable' => true],
            'appearance.sidebar_collapsed_default' => ['group' => 'appearance', 'type' => 'boolean', 'default' => false, 'label' => 'سایدبار بسته در شروع'],
            'appearance.density' => ['group' => 'appearance', 'type' => 'string', 'default' => 'comfortable', 'label' => 'تراکم نمایش', 'in' => ['compact', 'comfortable']],
            'white_label.logo_path' => ['group' => 'white_label', 'type' => 'file', 'default' => null, 'label' => 'لوگوی سامانه', 'nullable' => true, 'public' => true],
            'white_label.favicon_path' => ['group' => 'white_label', 'type' => 'file', 'default' => null, 'label' => 'آیکون صفحه (Favicon)', 'nullable' => true, 'public' => true],
            'white_label.login_background_path' => ['group' => 'white_label', 'type' => 'file', 'default' => null, 'label' => 'تصویر پس‌زمینه ورود', 'nullable' => true, 'public' => true],
            'white_label.page_title_template' => ['group' => 'white_label', 'type' => 'string', 'default' => '{page} | {brand}', 'label' => 'قالب عنوان صفحات', 'maxlen' => 120, 'public' => true],
            'white_label.primary_color' => ['group' => 'white_label', 'type' => 'color', 'default' => '#0F766E', 'label' => 'رنگ اصلی برند', 'format' => 'color', 'public' => true],
            'white_label.secondary_color' => ['group' => 'white_label', 'type' => 'color', 'default' => '#1E293B', 'label' => 'رنگ ثانویه برند', 'format' => 'color', 'public' => true],
            'white_label.brand_name' => ['group' => 'white_label', 'type' => 'string', 'default' => 'پتیار', 'label' => 'نام برند', 'minlen' => 1, 'maxlen' => 100, 'public' => true],
            'white_label.clinic_tagline' => ['group' => 'white_label', 'type' => 'string', 'default' => '', 'label' => 'شعار کلینیک', 'maxlen' => 190, 'public' => true],
            'white_label.footer_text' => ['group' => 'white_label', 'type' => 'string', 'default' => '', 'label' => 'متن پاصفحه', 'maxlen' => 250, 'public' => true],
            'white_label.report_accent_color' => ['group' => 'white_label', 'type' => 'color', 'default' => '#0F766E', 'label' => 'رنگ لهجه گزارش‌ها', 'format' => 'color', 'public' => true],
            'report.pdf_max_rows' => ['group' => 'report', 'type' => 'integer', 'default' => 2000, 'label' => 'حداکثر ردیف PDF', 'min' => 100, 'max' => 5000],
            'report.include_logo_in_pdf' => ['group' => 'report', 'type' => 'boolean', 'default' => true, 'label' => 'درج لوگو در PDF'],
            'report.footer_text' => ['group' => 'report', 'type' => 'string', 'default' => '', 'label' => 'پاصفحه گزارش چاپی', 'minlen' => 0, 'maxlen' => 250],
            'file_upload.max_pet_image_kb' => ['group' => 'file_upload', 'type' => 'integer', 'default' => 3072, 'label' => 'سقف تصویر حیوان (کیلوبایت)', 'min' => 256, 'max' => 10240],
            'file_upload.max_document_kb' => ['group' => 'file_upload', 'type' => 'integer', 'default' => 5120, 'label' => 'سقف مدارک (کیلوبایت)', 'min' => 256, 'max' => 20480],
            'file_upload.allowed_document_mimes' => ['group' => 'file_upload', 'type' => 'json', 'default' => ['image/jpeg', 'image/png', 'image/webp', 'application/pdf'], 'label' => 'MIMEهای مجاز مدارک'],
            'notification.in_app_enabled' => ['group' => 'notification', 'type' => 'boolean', 'default' => true, 'label' => 'اعلان درون‌سامانه‌ای'],
            'notification.notify_on_booking_created' => ['group' => 'notification', 'type' => 'boolean', 'default' => true, 'label' => 'اعلان ثبت نوبت جدید'],
            'system.cron_last_beat_at' => ['group' => 'system', 'type' => 'string', 'default' => null, 'label' => 'آخرین نبض Cron (داخلی)', 'nullable' => true],
        ];
    }

    public static function entry(string $key): ?array
    {
        $key = self::ALIASES[$key] ?? $key;
        return self::catalog()[$key] ?? null;
    }

    public static function canonical(string $key): string
    {
        return self::ALIASES[$key] ?? $key;
    }

    /** Reverse map: canonical dotted key => legacy flat key (if any). */
    public static function legacyFor(string $canonical): ?string
    {
        $rev = array_flip(self::ALIASES);
        return $rev[$canonical] ?? null;
    }

    public static function groupKeys(string $group): array
    {
        return array_keys(array_filter(self::catalog(), fn ($e) => $e['group'] === $group));
    }
}
