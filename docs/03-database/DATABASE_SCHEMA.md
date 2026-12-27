# اسکیمای کامل پایگاه داده (Database Schema) — پتیار (Petyar)

**شناسه سند:** `DOC-DB-002` | **نسخه:** `1.0` | **تاریخ:** `2026-12-15` (`1405/09/24`)  
**تعداد کل جداول:** `42` (`TBL-01` تا `TBL-42` شامل `41` جدول برنامه + `migrations`)  
**موتور:** `InnoDB` | **Charset:** `utf8mb4` | **Collation:** `utf8mb4_unicode_ci`

---

## TBL-01: `users`
- **ماژول مالک:** `MOD-01`
- **هدف:** حساب‌های کاربری احراز هویت برای هر سه نقش (مدیر، پزشک، مشتری)
- **کلید اصلی (PK):** `id`
- **کلیدهای خارجی (FK):** ندارد
- **ایندکس‌ها:** `uq_users_mobile_active (mobile, active_flag) UNIQUE`; `uq_users_username_active (username, active_flag) UNIQUE`; `idx_users_active (is_active, deleted_at)`
- **قیدها (Constraints):** CHECK (mobile IS NOT NULL OR username IS NOT NULL)
- **روابط:** 1:N با user_role، sessions، login_attempts، notifications، activity_logs، audit_logs؛ 1:0..1 با customers و doctors
- **قوانین حذف و به‌روزرسانی:** Soft Delete (deleted_at)؛ ON UPDATE CASCADE؛ حذف فیزیکی ممنوع

| ستون | نوع داده | Nullable | پیش‌فرض | توضیح |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | `—` | شناسه یکتای کاربر |
| `full_name` | `VARCHAR(150)` | NO | `—` | نام و نام خانوادگی نمایشی |
| `mobile` | `VARCHAR(20)` | YES | `NULL` | شماره موبایل نرمال‌سازی‌شده (09XXXXXXXXX) |
| `username` | `VARCHAR(80)` | YES | `NULL` | نام کاربری (اختیاری) |
| `email` | `VARCHAR(190)` | YES | `NULL` | نشانی ایمیل (اختیاری) |
| `password` | `VARCHAR(255)` | NO | `—` | هش رمز عبور (Argon2id یا bcrypt) |
| `is_active` | `TINYINT(1)` | NO | `1` | وضعیت فعال بودن حساب |
| `must_change_password` | `TINYINT(1)` | NO | `0` | الزام تغییر رمز در ورود بعدی |
| `last_login_at` | `DATETIME` | YES | `NULL` | زمان آخرین ورود موفق |
| `last_login_ip` | `VARCHAR(45)` | YES | `NULL` | IP آخرین ورود |
| `remember_token` | `VARCHAR(100)` | YES | `NULL` | توکن به‌خاطرسپاری Laravel |
| `active_flag` | `TINYINT AS (IF(deleted_at IS NULL, 1, NULL)) STORED` | YES | `GENERATED` | پرچم کمکی یکتایی با Soft Delete |
| `created_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان ایجاد |
| `updated_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان آخرین ویرایش |
| `deleted_at` | `DATETIME` | YES | `NULL` | زمان بایگانی منطقی |

## TBL-02: `roles`
- **ماژول مالک:** `MOD-01`
- **هدف:** نقش‌های کاربری سیستم (admin، doctor، customer و نقش‌های سفارشی آتی)
- **کلید اصلی (PK):** `id`
- **کلیدهای خارجی (FK):** ندارد
- **ایندکس‌ها:** `uq_roles_slug (slug) UNIQUE`
- **قیدها (Constraints):** is_system=1 قابل حذف نیست
- **روابط:** N:M با users (از طریق user_role) و permissions (از طریق role_permission)
- **قوانین حذف و به‌روزرسانی:** نقش سیستمی ON DELETE RESTRICT؛ نقش سفارشی فقط در صورت نداشتن کاربر قابل حذف است

| ستون | نوع داده | Nullable | پیش‌فرض | توضیح |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | `—` | شناسه نقش |
| `slug` | `VARCHAR(60)` | NO | `—` | نام کلیدی نقش (admin/doctor/customer) |
| `name_fa` | `VARCHAR(100)` | NO | `—` | عنوان فارسی نقش |
| `description` | `VARCHAR(255)` | YES | `NULL` | توضیح کوتاه نقش |
| `is_system` | `TINYINT(1)` | NO | `0` | نشانگر نقش سیستمی غیرقابل حذف |
| `created_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان ایجاد |
| `updated_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان ویرایش |

## TBL-03: `permissions`
- **ماژول مالک:** `MOD-01`
- **هدف:** مجوزهای ریزدانه مبتنی بر منبع و عملیات (RBAC Default-Deny)
- **کلید اصلی (PK):** `id`
- **کلیدهای خارجی (FK):** ندارد
- **ایندکس‌ها:** `uq_permissions_slug (slug) UNIQUE`; `idx_permissions_module (module)`
- **قیدها (Constraints):** —
- **روابط:** N:M با roles از طریق role_permission
- **قوانین حذف و به‌روزرسانی:** مدیریت‌شده توسط Seeder؛ ON DELETE RESTRICT

| ستون | نوع داده | Nullable | پیش‌فرض | توضیح |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | `—` | شناسه مجوز |
| `slug` | `VARCHAR(100)` | NO | `—` | کلید یکتای مجوز (مثلاً appointments.approve) |
| `module` | `VARCHAR(60)` | NO | `—` | نام ماژول مرتبط |
| `action` | `VARCHAR(40)` | NO | `—` | نوع عملیات (view/create/edit/delete/archive/approve/cancel/export/configure) |
| `name_fa` | `VARCHAR(120)` | NO | `—` | عنوان فارسی مجوز |
| `description` | `VARCHAR(255)` | YES | `NULL` | شرح اثر مجوز |

## TBL-04: `role_permission`
- **ماژول مالک:** `MOD-01`
- **هدف:** جدول رابط تخصیص مجوزها به نقش‌ها
- **کلید اصلی (PK):** `(role_id, permission_id)`
- **کلیدهای خارجی (FK):** `role_id -> roles.id (ON DELETE CASCADE ON UPDATE CASCADE)`; `permission_id -> permissions.id (ON DELETE CASCADE ON UPDATE CASCADE)`
- **ایندکس‌ها:** `PRIMARY (role_id, permission_id)`
- **قیدها (Constraints):** —
- **روابط:** متصل‌کننده roles و permissions
- **قوانین حذف و به‌روزرسانی:** ON DELETE CASCADE (جدول رابط خالص)

| ستون | نوع داده | Nullable | پیش‌فرض | توضیح |
|---|---|---|---|---|
| `role_id` | `BIGINT UNSIGNED` | NO | `—` | شناسه نقش |
| `permission_id` | `BIGINT UNSIGNED` | NO | `—` | شناسه مجوز |

## TBL-05: `user_role`
- **ماژول مالک:** `MOD-01`
- **هدف:** جدول رابط تخصیص نقش به کاربران
- **کلید اصلی (PK):** `(user_id, role_id)`
- **کلیدهای خارجی (FK):** `user_id -> users.id (ON DELETE CASCADE ON UPDATE CASCADE)`; `role_id -> roles.id (ON DELETE RESTRICT ON UPDATE CASCADE)`
- **ایندکس‌ها:** `PRIMARY (user_id, role_id)`; `idx_user_role_role (role_id)`
- **قیدها (Constraints):** —
- **روابط:** متصل‌کننده users و roles
- **قوانین حذف و به‌روزرسانی:** حذف نقش دارای کاربر مسدود است (RESTRICT)

| ستون | نوع داده | Nullable | پیش‌فرض | توضیح |
|---|---|---|---|---|
| `user_id` | `BIGINT UNSIGNED` | NO | `—` | شناسه کاربر |
| `role_id` | `BIGINT UNSIGNED` | NO | `—` | شناسه نقش |
| `assigned_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان تخصیص |

## TBL-06: `sessions`
- **ماژول مالک:** `MOD-01`
- **هدف:** نشست‌های فعال کاربران (Laravel database session driver)
- **کلید اصلی (PK):** `id`
- **کلیدهای خارجی (FK):** ندارد
- **ایندکس‌ها:** `idx_sessions_user (user_id)`; `idx_sessions_activity (last_activity)`
- **قیدها (Constraints):** —
- **روابط:** اختیاری به users
- **قوانین حذف و به‌روزرسانی:** پاک‌سازی خودکار نشست‌های منقضی؛ در بکاپ فقط ساختار ذخیره می‌شود

| ستون | نوع داده | Nullable | پیش‌فرض | توضیح |
|---|---|---|---|---|
| `id` | `VARCHAR(255)` | NO | `—` | شناسه نشست |
| `user_id` | `BIGINT UNSIGNED` | YES | `NULL` | شناسه کاربر مالک نشست |
| `ip_address` | `VARCHAR(45)` | YES | `NULL` | IP کلاینت |
| `user_agent` | `TEXT` | YES | `NULL` | اطلاعات مرورگر |
| `payload` | `LONGTEXT` | NO | `—` | داده سریال‌شده نشست |
| `last_activity` | `INT UNSIGNED` | NO | `—` | Unix timestamp آخرین فعالیت |

## TBL-07: `login_attempts`
- **ماژول مالک:** `MOD-01`
- **هدف:** ثبت تلاش‌های ورود برای محدودیت نرخ و قفل موقت
- **کلید اصلی (PK):** `id`
- **کلیدهای خارجی (FK):** `user_id -> users.id (ON DELETE SET NULL ON UPDATE CASCADE)`
- **ایندکس‌ها:** `idx_login_attempts_lookup (identifier, ip_address, attempted_at)`; `idx_login_attempts_time (attempted_at)`
- **قیدها (Constraints):** —
- **روابط:** اختیاری به users
- **قوانین حذف و به‌روزرسانی:** پاک‌سازی دوره‌ای رکوردهای قدیمی‌تر از ۳۰ روز

| ستون | نوع داده | Nullable | پیش‌فرض | توضیح |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | `—` | شناسه ردیف |
| `user_id` | `BIGINT UNSIGNED` | YES | `NULL` | کاربر متناظر در صورت یافت شدن |
| `identifier` | `VARCHAR(120)` | NO | `—` | موبایل یا نام کاربری واردشده |
| `ip_address` | `VARCHAR(45)` | NO | `—` | IP درخواست‌دهنده |
| `was_successful` | `TINYINT(1)` | NO | `0` | موفقیت یا شکست |
| `failure_reason` | `VARCHAR(60)` | YES | `NULL` | علت شکست (bad_password/inactive/locked/ip_blocked) |
| `attempted_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان تلاش |

## TBL-08: `cache`
- **ماژول مالک:** `MOD-12`
- **هدف:** کش دیتابیسی Laravel (جایگزین Redis روی cPanel)
- **کلید اصلی (PK):** `key`
- **کلیدهای خارجی (FK):** ندارد
- **ایندکس‌ها:** `PRIMARY (key)`; `idx_cache_expiration (expiration)`
- **قیدها (Constraints):** —
- **روابط:** مستقل
- **قوانین حذف و به‌روزرسانی:** در بکاپ فقط ساختار ذخیره می‌شود

| ستون | نوع داده | Nullable | پیش‌فرض | توضیح |
|---|---|---|---|---|
| `key` | `VARCHAR(255)` | NO | `—` | کلید کش |
| `value` | `MEDIUMTEXT` | NO | `—` | مقدار سریال‌شده |
| `expiration` | `INT UNSIGNED` | NO | `—` | Unix timestamp انقضا |

## TBL-09: `cache_locks`
- **ماژول مالک:** `MOD-12`
- **هدف:** قفل‌های نرم‌افزاری کش (برای Cron/Scheduler)
- **کلید اصلی (PK):** `key`
- **کلیدهای خارجی (FK):** ندارد
- **ایندکس‌ها:** `PRIMARY (key)`; `idx_cache_locks_expiration (expiration)`
- **قیدها (Constraints):** —
- **روابط:** مستقل
- **قوانین حذف و به‌روزرسانی:** در بکاپ فقط ساختار ذخیره می‌شود

| ستون | نوع داده | Nullable | پیش‌فرض | توضیح |
|---|---|---|---|---|
| `key` | `VARCHAR(255)` | NO | `—` | کلید قفل |
| `owner` | `VARCHAR(255)` | NO | `—` | شناسه مالک قفل |
| `expiration` | `INT UNSIGNED` | NO | `—` | Unix timestamp انقضا |

## TBL-10: `customers`
- **ماژول مالک:** `MOD-02`
- **هدف:** پروفایل CRM مشتریان (صاحبان حیوانات)
- **کلید اصلی (PK):** `id`
- **کلیدهای خارجی (FK):** `user_id -> users.id (ON DELETE RESTRICT ON UPDATE CASCADE)`; `created_by -> users.id (ON DELETE SET NULL ON UPDATE CASCADE)`
- **ایندکس‌ها:** `uq_customers_user (user_id) UNIQUE`; `uq_customers_code (customer_code) UNIQUE`; `idx_customers_name (last_name, first_name)`; `idx_customers_archived (deleted_at)`
- **قیدها (Constraints):** —
- **روابط:** 1:1 با users؛ 1:N با pets، appointments، customer_notes، doctor_customer_assignments
- **قوانین حذف و به‌روزرسانی:** Soft Delete (مشروط به نداشتن نوبت فعال یا لغو آن‌ها)

| ستون | نوع داده | Nullable | پیش‌فرض | توضیح |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | `—` | شناسه مشتری |
| `user_id` | `BIGINT UNSIGNED` | NO | `—` | حساب کاربری متناظر |
| `customer_code` | `VARCHAR(30)` | NO | `—` | شناسه یکتای داخلی (CUS-1405-00001) |
| `first_name` | `VARCHAR(80)` | NO | `—` | نام |
| `last_name` | `VARCHAR(80)` | NO | `—` | نام خانوادگی |
| `national_code` | `VARCHAR(15)` | YES | `NULL` | کد ملی (اختیاری) |
| `phone_secondary` | `VARCHAR(20)` | YES | `NULL` | تلفن ثابت یا شماره اضطراری |
| `address` | `TEXT` | YES | `NULL` | نشانی پستی |
| `emergency_contact_name` | `VARCHAR(120)` | YES | `NULL` | نام فرد تماس اضطراری |
| `emergency_contact_phone` | `VARCHAR(20)` | YES | `NULL` | شماره تماس اضطراری |
| `source` | `VARCHAR(60)` | YES | `NULL` | نحوه آشنایی با کلینیک |
| `created_by` | `BIGINT UNSIGNED` | YES | `NULL` | کاربر ثبت‌کننده |
| `created_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان ایجاد |
| `updated_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان ویرایش |
| `deleted_at` | `DATETIME` | YES | `NULL` | زمان بایگانی |

## TBL-11: `customer_notes`
- **ماژول مالک:** `MOD-02`
- **هدف:** توضیحات و یادداشت‌های مدیریتی مشتری (محرمانه از مشتری)
- **کلید اصلی (PK):** `id`
- **کلیدهای خارجی (FK):** `customer_id -> customers.id (ON DELETE RESTRICT ON UPDATE CASCADE)`; `author_user_id -> users.id (ON DELETE RESTRICT ON UPDATE CASCADE)`
- **ایندکس‌ها:** `idx_cn_customer (customer_id, created_at)`
- **قیدها (Constraints):** —
- **روابط:** N:1 به customers و users
- **قوانین حذف و به‌روزرسانی:** Soft Delete؛ هرگز در پاسخ‌های پنل مشتری ارسال نشود

| ستون | نوع داده | Nullable | پیش‌فرض | توضیح |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | `—` | شناسه یادداشت |
| `customer_id` | `BIGINT UNSIGNED` | NO | `—` | مشتری مرتبط |
| `author_user_id` | `BIGINT UNSIGNED` | NO | `—` | نویسنده یادداشت |
| `body` | `TEXT` | NO | `—` | متن یادداشت مدیریتی |
| `visible_to_doctor` | `TINYINT(1)` | NO | `0` | آیا برای پزشک اختصاصی قابل مشاهده باشد؟ |
| `created_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان ثبت |
| `updated_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان ویرایش |
| `deleted_at` | `DATETIME` | YES | `NULL` | زمان حذف منطقی |

## TBL-12: `doctors`
- **ماژول مالک:** `MOD-04`
- **هدف:** پروفایل حرفه‌ای و تنظیمات پایه پزشکان
- **کلید اصلی (PK):** `id`
- **کلیدهای خارجی (FK):** `user_id -> users.id (ON DELETE RESTRICT ON UPDATE CASCADE)`; `avatar_file_id -> uploaded_files.id (ON DELETE SET NULL ON UPDATE CASCADE)`
- **ایندکس‌ها:** `uq_doctors_user (user_id) UNIQUE`; `uq_doctors_code (doctor_code) UNIQUE`; `idx_doctors_active (is_accepting_bookings, deleted_at)`
- **قیدها (Constraints):** CHECK (default_visit_duration_minutes BETWEEN 5 AND 480); CHECK (default_buffer_minutes BETWEEN 0 AND 180)
- **روابط:** 1:1 با users؛ 1:N با doctor_schedules، doctor_leaves_and_exceptions، appointments، visits، doctor_customer_assignments
- **قوانین حذف و به‌روزرسانی:** Soft Delete (مشروط به نداشتن نوبت فعال)

| ستون | نوع داده | Nullable | پیش‌فرض | توضیح |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | `—` | شناسه پزشک |
| `user_id` | `BIGINT UNSIGNED` | NO | `—` | حساب کاربری پزشک |
| `doctor_code` | `VARCHAR(30)` | NO | `—` | کد داخلی پزشک (DOC-0001) |
| `first_name` | `VARCHAR(80)` | NO | `—` | نام |
| `last_name` | `VARCHAR(80)` | NO | `—` | نام خانوادگی |
| `specialty` | `VARCHAR(120)` | NO | `—` | تخصص |
| `license_number` | `VARCHAR(60)` | YES | `NULL` | شماره نظام دامپزشکی |
| `bio` | `TEXT` | YES | `NULL` | معرفی کوتاه و سوابق حرفه‌ای |
| `avatar_file_id` | `BIGINT UNSIGNED` | YES | `NULL` | تصویر پروفایل پزشک |
| `default_visit_duration_minutes` | `SMALLINT UNSIGNED` | NO | `30` | مدت استاندارد هر ویزیت (دقیقه) |
| `default_buffer_minutes` | `SMALLINT UNSIGNED` | NO | `10` | فاصله استراحت بین ویزیت‌ها (دقیقه) |
| `is_accepting_bookings` | `TINYINT(1)` | NO | `1` | پذیرش نوبت جدید فعال است؟ |
| `calendar_color` | `VARCHAR(7)` | NO | `#0F766E` | رنگ نمایشی در تقویم تجمیعی |
| `created_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان ایجاد |
| `updated_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان ویرایش |
| `deleted_at` | `DATETIME` | YES | `NULL` | زمان بایگانی |

## TBL-13: `doctor_customer_assignments`
- **ماژول مالک:** `MOD-04`
- **هدف:** اختصاص پزشک اصلی به مشتری همراه با تاریخچه کامل (Append-Only)
- **کلید اصلی (PK):** `id`
- **کلیدهای خارجی (FK):** `customer_id -> customers.id (ON DELETE RESTRICT ON UPDATE CASCADE)`; `doctor_id -> doctors.id (ON DELETE RESTRICT ON UPDATE CASCADE)`; `assigned_by -> users.id (ON DELETE RESTRICT ON UPDATE CASCADE)`; `unassigned_by -> users.id (ON DELETE SET NULL ON UPDATE CASCADE)`
- **ایندکس‌ها:** `uq_active_assignment_per_customer (customer_id, active_marker) UNIQUE`; `idx_dca_doctor_active (doctor_id, is_active)`; `idx_dca_customer_hist (customer_id, assigned_at)`
- **قیدها (Constraints):** حداکثر ۱ رکورد با is_active=1 برای هر مشتری
- **روابط:** N:1 به customers و doctors
- **قوانین حذف و به‌روزرسانی:** حذف ممنوع (Append-Only history)

| ستون | نوع داده | Nullable | پیش‌فرض | توضیح |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | `—` | شناسه رکورد اختصاص |
| `customer_id` | `BIGINT UNSIGNED` | NO | `—` | مشتری |
| `doctor_id` | `BIGINT UNSIGNED` | NO | `—` | پزشک اصلی |
| `is_active` | `TINYINT(1)` | NO | `1` | آیا این اختصاص هم‌اکنون فعال است؟ |
| `active_marker` | `TINYINT AS (IF(is_active = 1, 1, NULL)) STORED` | YES | `GENERATED` | تضمین تک پزشک فعال |
| `reason` | `VARCHAR(255)` | YES | `NULL` | دلیل اختصاص یا تغییر پزشک |
| `assigned_by` | `BIGINT UNSIGNED` | NO | `—` | مدیر اختصاص‌دهنده |
| `assigned_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان شروع اختصاص |
| `unassigned_by` | `BIGINT UNSIGNED` | YES | `NULL` | مدیر لغوکننده اختصاص |
| `unassigned_at` | `DATETIME` | YES | `NULL` | زمان پایان اختصاص |

## TBL-14: `pet_types`
- **ماژول مالک:** `MOD-03`
- **هدف:** فهرست قابل تنظیم انواع حیوانات (سگ، گربه، پرنده، ...)
- **کلید اصلی (PK):** `id`
- **کلیدهای خارجی (FK):** ندارد
- **ایندکس‌ها:** `uq_pet_types_name (name_fa, active_flag) UNIQUE`; `idx_pet_types_active (is_active, sort_order)`
- **قیدها (Constraints):** —
- **روابط:** 1:N با pet_breeds و pets
- **قوانین حذف و به‌روزرسانی:** Soft Delete؛ حذف در صورت داشتن حیوان فعال مسدود است

| ستون | نوع داده | Nullable | پیش‌فرض | توضیح |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | `—` | شناسه نوع حیوان |
| `name_fa` | `VARCHAR(80)` | NO | `—` | نام فارسی نوع |
| `name_en` | `VARCHAR(80)` | YES | `NULL` | نام انگلیسی (اختیاری) |
| `icon` | `VARCHAR(40)` | YES | `NULL` | نام آیکون Lucide |
| `is_active` | `TINYINT(1)` | NO | `1` | قابل انتخاب در فرم جدید؟ |
| `sort_order` | `SMALLINT UNSIGNED` | NO | `0` | ترتیب نمایش |
| `active_flag` | `TINYINT AS (IF(deleted_at IS NULL, 1, NULL)) STORED` | YES | `GENERATED` | کمکی یکتایی |
| `created_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان ایجاد |
| `updated_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان ویرایش |
| `deleted_at` | `DATETIME` | YES | `NULL` | زمان حذف منطقی |

## TBL-15: `pet_breeds`
- **ماژول مالک:** `MOD-03`
- **هدف:** فهرست قابل تنظیم نژادهای وابسته به نوع حیوان
- **کلید اصلی (PK):** `id`
- **کلیدهای خارجی (FK):** `pet_type_id -> pet_types.id (ON DELETE RESTRICT ON UPDATE CASCADE)`
- **ایندکس‌ها:** `uq_pet_breeds_type_name (pet_type_id, name_fa, active_flag) UNIQUE`; `idx_pet_breeds_type_active (pet_type_id, is_active)`
- **قیدها (Constraints):** —
- **روابط:** N:1 به pet_types؛ 1:N به pets
- **قوانین حذف و به‌روزرسانی:** Soft Delete

| ستون | نوع داده | Nullable | پیش‌فرض | توضیح |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | `—` | شناسه نژاد |
| `pet_type_id` | `BIGINT UNSIGNED` | NO | `—` | نوع حیوان والد |
| `name_fa` | `VARCHAR(100)` | NO | `—` | نام فارسی نژاد |
| `name_en` | `VARCHAR(100)` | YES | `NULL` | نام انگلیسی (اختیاری) |
| `is_active` | `TINYINT(1)` | NO | `1` | فعال؟ |
| `sort_order` | `SMALLINT UNSIGNED` | NO | `0` | ترتیب نمایش |
| `active_flag` | `TINYINT AS (IF(deleted_at IS NULL, 1, NULL)) STORED` | YES | `GENERATED` | کمکی یکتایی |
| `created_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان ایجاد |
| `updated_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان ویرایش |
| `deleted_at` | `DATETIME` | YES | `NULL` | زمان حذف منطقی |

## TBL-16: `pets`
- **ماژول مالک:** `MOD-03`
- **هدف:** پرونده هویتی حیوانات خانگی (بدون ذخیره سن ثابت)
- **کلید اصلی (PK):** `id`
- **کلیدهای خارجی (FK):** `customer_id -> customers.id (ON DELETE RESTRICT ON UPDATE CASCADE)`; `pet_type_id -> pet_types.id (ON DELETE RESTRICT ON UPDATE CASCADE)`; `pet_breed_id -> pet_breeds.id (ON DELETE RESTRICT ON UPDATE CASCADE)`; `avatar_file_id -> uploaded_files.id (ON DELETE SET NULL ON UPDATE CASCADE)`; `created_by -> users.id (ON DELETE SET NULL ON UPDATE CASCADE)`
- **ایندکس‌ها:** `uq_pets_code (pet_code) UNIQUE`; `uq_pets_microchip (microchip_number, active_flag) UNIQUE`; `idx_pets_customer_visit_status (customer_id, visit_status, deleted_at)`; `idx_pets_type_breed (pet_type_id, pet_breed_id)`
- **قیدها (Constraints):** visit_status IN ('unvisited','visited'); CHECK (weight_kg IS NULL OR weight_kg > 0)
- **روابط:** N:1 به customers/pet_types/pet_breeds؛ 1:1 با medical_records؛ 1:0..1 با pet_passports؛ 1:N با insurance_records/pet_documents/appointments/visits
- **قوانین حذف و به‌روزرسانی:** Soft Delete (مشروط به BR-020)

| ستون | نوع داده | Nullable | پیش‌فرض | توضیح |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | `—` | شناسه حیوان |
| `customer_id` | `BIGINT UNSIGNED` | NO | `—` | مالک حیوان |
| `pet_code` | `VARCHAR(30)` | NO | `—` | شناسه یکتای حیوان (PET-1405-00001) |
| `name` | `VARCHAR(100)` | NO | `—` | نام حیوان |
| `avatar_file_id` | `BIGINT UNSIGNED` | YES | `NULL` | تصویر حیوان (خصوصی) |
| `pet_type_id` | `BIGINT UNSIGNED` | NO | `—` | نوع حیوان |
| `species` | `VARCHAR(100)` | YES | `NULL` | گونه (اختیاری) |
| `pet_breed_id` | `BIGINT UNSIGNED` | YES | `NULL` | نژاد حیوان (وابسته به نوع) |
| `gender` | `ENUM('male','female','unknown')` | NO | `'unknown'` | جنسیت |
| `is_neutered` | `TINYINT(1)` | YES | `NULL` | وضعیت عقیم‌سازی |
| `birth_date` | `DATE` | YES | `NULL` | تاریخ تولد (میلادی؛ سن پویا محاسبه می‌شود) |
| `weight_kg` | `DECIMAL(6,2)` | YES | `NULL` | آخرین وزن ثبت‌شده (کیلوگرم) |
| `color` | `VARCHAR(80)` | YES | `NULL` | رنگ / پوشش |
| `microchip_number` | `VARCHAR(64)` | YES | `NULL` | شماره میکروچیپ |
| `initial_allergies_summary` | `TEXT` | YES | `NULL` | خلاصه حساسیت‌های اعلامی هنگام ثبت |
| `notes` | `TEXT` | YES | `NULL` | توضیحات عمومی حیوان |
| `visit_status` | `ENUM('unvisited','visited')` | NO | `'unvisited'` | وضعیت ویزیت واقعی (BR-018) |
| `first_visited_at` | `DATETIME` | YES | `NULL` | زمان اولین ویزیت تکمیل‌شده |
| `created_by` | `BIGINT UNSIGNED` | YES | `NULL` | ثبت‌کننده |
| `active_flag` | `TINYINT AS (IF(deleted_at IS NULL, 1, NULL)) STORED` | YES | `GENERATED` | کمکی یکتایی |
| `created_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان ایجاد |
| `updated_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان ویرایش |
| `deleted_at` | `DATETIME` | YES | `NULL` | زمان بایگانی |

## TBL-17: `uploaded_files`
- **ماژول مالک:** `MOD-12`
- **هدف:** فهرست متمرکز فایل‌های آپلودشده (ذخیره‌شده خارج از وب)
- **کلید اصلی (PK):** `id`
- **کلیدهای خارجی (FK):** `uploaded_by -> users.id (ON DELETE SET NULL ON UPDATE CASCADE)`
- **ایندکس‌ها:** `uq_files_uuid (uuid) UNIQUE`; `idx_files_owner (owner_type, owner_id)`; `idx_files_category (category)`
- **قیدها (Constraints):** CHECK (size_bytes > 0)
- **روابط:** مورد ارجاع pets، doctors، pet_documents، pet_passports، insurance_records، medical_record_entries
- **قوانین حذف و به‌روزرسانی:** Soft Delete + پاک‌سازی فیزیکی پس از دوره نگهداری

| ستون | نوع داده | Nullable | پیش‌فرض | توضیح |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | `—` | شناسه فایل |
| `uuid` | `CHAR(36)` | NO | `—` | شناسه یکتای URL دانلود |
| `disk` | `VARCHAR(30)` | NO | `'private'` | دیسک ذخیره‌سازی (private / public_branding) |
| `relative_path` | `VARCHAR(500)` | NO | `—` | مسیر نسبی امن با نام UUID |
| `original_name` | `VARCHAR(255)` | NO | `—` | نام اصلی فایل پاک‌سازی‌شده |
| `mime_type` | `VARCHAR(100)` | NO | `—` | MIME واقعی تشخیص‌داده‌شده با fileinfo |
| `extension` | `VARCHAR(16)` | NO | `—` | پسوند مجاز |
| `size_bytes` | `BIGINT UNSIGNED` | NO | `—` | حجم فایل به بایت |
| `checksum_sha256` | `CHAR(64)` | NO | `—` | هش SHA-256 فایل |
| `category` | `VARCHAR(40)` | NO | `—` | دسته (pet_avatar/passport/insurance/medical/branding/other) |
| `owner_type` | `VARCHAR(80)` | NO | `—` | نوع موجودیت مالک (Polymorphic) |
| `owner_id` | `BIGINT UNSIGNED` | NO | `—` | شناسه موجودیت مالک |
| `uploaded_by` | `BIGINT UNSIGNED` | YES | `NULL` | کاربر آپلودکننده |
| `created_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان آپلود |
| `deleted_at` | `DATETIME` | YES | `NULL` | زمان حذف منطقی |

## TBL-18: `pet_documents`
- **ماژول مالک:** `MOD-03`
- **هدف:** مدارک و مستندات پیوست پرونده حیوان (غیرپزشکی و پزشکی)
- **کلید اصلی (PK):** `id`
- **کلیدهای خارجی (FK):** `pet_id -> pets.id (ON DELETE RESTRICT ON UPDATE CASCADE)`; `file_id -> uploaded_files.id (ON DELETE RESTRICT ON UPDATE CASCADE)`; `visit_id -> visits.id (ON DELETE SET NULL ON UPDATE CASCADE)`; `uploaded_by -> users.id (ON DELETE SET NULL ON UPDATE CASCADE)`
- **ایندکس‌ها:** `idx_pet_docs_pet (pet_id, document_type)`; `idx_pet_docs_visit (visit_id)`
- **قیدها (Constraints):** —
- **روابط:** N:1 به pets، uploaded_files و اختیاری visits
- **قوانین حذف و به‌روزرسانی:** Soft Delete

| ستون | نوع داده | Nullable | پیش‌فرض | توضیح |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | `—` | شناسه مدرک |
| `pet_id` | `BIGINT UNSIGNED` | NO | `—` | حیوان |
| `visit_id` | `BIGINT UNSIGNED` | YES | `NULL` | ویزیت مرتبط (در صورت وجود) |
| `file_id` | `BIGINT UNSIGNED` | NO | `—` | فایل آپلودشده |
| `document_type` | `ENUM('passport','insurance','lab_result','imaging','prescription','vaccination_card','other')` | NO | `'other'` | نوع مدرک |
| `title` | `VARCHAR(150)` | NO | `—` | عنوان مدرک |
| `description` | `TEXT` | YES | `NULL` | توضیح |
| `is_visible_to_customer` | `TINYINT(1)` | NO | `1` | قابل مشاهده توسط مشتری؟ |
| `uploaded_by` | `BIGINT UNSIGNED` | YES | `NULL` | آپلودکننده |
| `created_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان ثبت |
| `deleted_at` | `DATETIME` | YES | `NULL` | زمان حذف منطقی |

## TBL-19: `pet_passports`
- **ماژول مالک:** `MOD-03`
- **هدف:** اطلاعات شناسنامه رسمی حیوان
- **کلید اصلی (PK):** `id`
- **کلیدهای خارجی (FK):** `pet_id -> pets.id (ON DELETE RESTRICT ON UPDATE CASCADE)`; `document_file_id -> uploaded_files.id (ON DELETE SET NULL ON UPDATE CASCADE)`
- **ایندکس‌ها:** `uq_pet_passport_pet (pet_id, active_flag) UNIQUE`; `uq_pet_passport_number (passport_number, active_flag) UNIQUE`
- **قیدها (Constraints):** —
- **روابط:** 1:0..1 با pets
- **قوانین حذف و به‌روزرسانی:** Soft Delete

| ستون | نوع داده | Nullable | پیش‌فرض | توضیح |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | `—` | شناسه رکورد شناسنامه |
| `pet_id` | `BIGINT UNSIGNED` | NO | `—` | حیوان |
| `passport_number` | `VARCHAR(64)` | NO | `—` | شماره شناسنامه |
| `issued_date` | `DATE` | YES | `NULL` | تاریخ صدور (میلادی) |
| `issuing_authority` | `VARCHAR(150)` | YES | `NULL` | مرجع صادرکننده |
| `document_file_id` | `BIGINT UNSIGNED` | YES | `NULL` | تصویر/فایل شناسنامه |
| `notes` | `TEXT` | YES | `NULL` | توضیحات |
| `active_flag` | `TINYINT AS (IF(deleted_at IS NULL, 1, NULL)) STORED` | YES | `GENERATED` | کمکی یکتایی |
| `created_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان ایجاد |
| `updated_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان ویرایش |
| `deleted_at` | `DATETIME` | YES | `NULL` | زمان حذف منطقی |

## TBL-20: `insurance_records`
- **ماژول مالک:** `MOD-03`
- **هدف:** سوابق بیمه‌نامه حیوانات (وضعیت اعتبار پویا محاسبه می‌شود)
- **کلید اصلی (PK):** `id`
- **کلیدهای خارجی (FK):** `pet_id -> pets.id (ON DELETE RESTRICT ON UPDATE CASCADE)`; `document_file_id -> uploaded_files.id (ON DELETE SET NULL ON UPDATE CASCADE)`
- **ایندکس‌ها:** `idx_insurance_pet (pet_id, end_date)`; `idx_insurance_end_date (end_date, deleted_at)`
- **قیدها (Constraints):** CHECK (start_date <= end_date)
- **روابط:** N:1 به pets
- **قوانین حذف و به‌روزرسانی:** Soft Delete

| ستون | نوع داده | Nullable | پیش‌فرض | توضیح |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | `—` | شناسه بیمه |
| `pet_id` | `BIGINT UNSIGNED` | NO | `—` | حیوان |
| `policy_number` | `VARCHAR(80)` | NO | `—` | شماره بیمه‌نامه |
| `provider_name` | `VARCHAR(150)` | NO | `—` | نام شرکت بیمه |
| `coverage_type` | `VARCHAR(100)` | NO | `—` | نوع بیمه / پوشش |
| `start_date` | `DATE` | NO | `—` | تاریخ شروع اعتبار (میلادی) |
| `end_date` | `DATE` | NO | `—` | تاریخ پایان اعتبار (میلادی) |
| `document_file_id` | `BIGINT UNSIGNED` | YES | `NULL` | فایل بیمه‌نامه |
| `notes` | `TEXT` | YES | `NULL` | توضیحات |
| `created_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان ایجاد |
| `updated_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان ویرایش |
| `deleted_at` | `DATETIME` | YES | `NULL` | زمان حذف منطقی |

## TBL-21: `clinic_schedules`
- **ماژول مالک:** `MOD-07`
- **هدف:** ساعات و شیفت‌های کاری هفتگی کلینیک (چند بازه در هر روز)
- **کلید اصلی (PK):** `id`
- **کلیدهای خارجی (FK):** ندارد
- **ایندکس‌ها:** `idx_clinic_sched_day (day_of_week, is_active)`
- **قیدها (Constraints):** CHECK (day_of_week BETWEEN 0 AND 6); CHECK (start_time < end_time)
- **روابط:** مستقل (مرجع Availability Engine)
- **قوانین حذف و به‌روزرسانی:** حذف/ویرایش آزاد توسط مدیر (نوبت‌های قبلی تغییر نمی‌کنند)

| ستون | نوع داده | Nullable | پیش‌فرض | توضیح |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | `—` | شناسه شیفت کلینیک |
| `day_of_week` | `TINYINT UNSIGNED` | NO | `—` | روز هفته (0=شنبه، 1=یکشنبه، ...، 6=جمعه) |
| `shift_label` | `VARCHAR(60)` | YES | `NULL` | عنوان شیفت (صبح/عصر) |
| `start_time` | `TIME` | NO | `—` | ساعت شروع |
| `end_time` | `TIME` | NO | `—` | ساعت پایان |
| `is_active` | `TINYINT(1)` | NO | `1` | فعال؟ |
| `created_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان ایجاد |
| `updated_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان ویرایش |

## TBL-22: `holidays_and_exceptions`
- **ماژول مالک:** `MOD-07`
- **هدف:** تعطیلات رسمی، اختصاصی، اضطراری و ساعات ویژه تقویمی کلینیک
- **کلید اصلی (PK):** `id`
- **کلیدهای خارجی (FK):** `created_by -> users.id (ON DELETE SET NULL ON UPDATE CASCADE)`
- **ایندکس‌ها:** `uq_holiday_date_type (exception_date, exception_type, start_time)`; `idx_holiday_date (exception_date)`
- **قیدها (Constraints):** CHECK (exception_type = 'special_hours' AND start_time IS NOT NULL AND end_time IS NOT NULL AND start_time < end_time OR exception_type <> 'special_hours')
- **روابط:** مستقل (مرجع Availability Engine)
- **قوانین حذف و به‌روزرسانی:** حذف/ویرایش توسط مدیر (با هشدار اگر نوبت فعال در آن روز وجود دارد)

| ستون | نوع داده | Nullable | پیش‌فرض | توضیح |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | `—` | شناسه استثنا/تعطیلی |
| `exception_date` | `DATE` | NO | `—` | تاریخ میلادی استثنا |
| `exception_type` | `ENUM('official_holiday','custom_holiday','emergency_closure','special_hours')` | NO | `—` | نوع تعطیلی یا ساعت ویژه |
| `title` | `VARCHAR(150)` | NO | `—` | عنوان/مناسبت |
| `start_time` | `TIME` | YES | `NULL` | شروع (فقط برای special_hours یا تعطیلی بخشی از روز) |
| `end_time` | `TIME` | YES | `NULL` | پایان (فقط برای special_hours) |
| `notes` | `VARCHAR(255)` | YES | `NULL` | توضیحات |
| `created_by` | `BIGINT UNSIGNED` | YES | `NULL` | ثبت‌کننده |
| `created_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان ثبت |

## TBL-23: `doctor_schedules`
- **ماژول مالک:** `MOD-07`
- **هدف:** ساعات کاری و شیفت‌های هفتگی اختصاصی هر پزشک
- **کلید اصلی (PK):** `id`
- **کلیدهای خارجی (FK):** `doctor_id -> doctors.id (ON DELETE RESTRICT ON UPDATE CASCADE)`
- **ایندکس‌ها:** `idx_doc_sched_day (doctor_id, day_of_week, is_active)`
- **قیدها (Constraints):** CHECK (day_of_week BETWEEN 0 AND 6); CHECK (start_time < end_time)
- **روابط:** N:1 به doctors
- **قوانین حذف و به‌روزرسانی:** ویرایش/حذف توسط پزشک یا مدیر (با اعتبارسنجی زیرمجموعه کلینیک)

| ستون | نوع داده | Nullable | پیش‌فرض | توضیح |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | `—` | شناسه شیفت پزشک |
| `doctor_id` | `BIGINT UNSIGNED` | NO | `—` | پزشک |
| `day_of_week` | `TINYINT UNSIGNED` | NO | `—` | روز هفته (0=شنبه تا 6=جمعه) |
| `shift_label` | `VARCHAR(60)` | YES | `NULL` | عنوان شیفت |
| `start_time` | `TIME` | NO | `—` | ساعت شروع |
| `end_time` | `TIME` | NO | `—` | ساعت پایان |
| `break_start_time` | `TIME` | YES | `NULL` | شروع استراحت میان‌روز (اختیاری) |
| `break_end_time` | `TIME` | YES | `NULL` | پایان استراحت میان‌روز (اختیاری) |
| `is_active` | `TINYINT(1)` | NO | `1` | فعال؟ |
| `approval_status` | `ENUM('approved','pending','rejected')` | NO | `'approved'` | وضعیت تأیید (در صورت فعال بودن تنظیم نیاز به تأیید) |
| `created_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان ایجاد |
| `updated_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان ویرایش |

## TBL-24: `doctor_leaves_and_exceptions`
- **ماژول مالک:** `MOD-07`
- **هدف:** مرخصی‌ها، روزهای عدم فعالیت و استثناهای کاری پزشک
- **کلید اصلی (PK):** `id`
- **کلیدهای خارجی (FK):** `doctor_id -> doctors.id (ON DELETE RESTRICT ON UPDATE CASCADE)`; `approved_by -> users.id (ON DELETE SET NULL ON UPDATE CASCADE)`
- **ایندکس‌ها:** `idx_doc_leave_range (doctor_id, start_date, end_date)`
- **قیدها (Constraints):** CHECK (start_date <= end_date)
- **روابط:** N:1 به doctors
- **قوانین حذف و به‌روزرسانی:** حذف/ویرایش با هشدار وجود نوبت فعال

| ستون | نوع داده | Nullable | پیش‌فرض | توضیح |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | `—` | شناسه مرخصی/استثنا |
| `doctor_id` | `BIGINT UNSIGNED` | NO | `—` | پزشک |
| `exception_type` | `ENUM('full_day_leave','partial_leave','custom_shift')` | NO | `—` | نوع استثنا |
| `start_date` | `DATE` | NO | `—` | تاریخ شروع (میلادی) |
| `end_date` | `DATE` | NO | `—` | تاریخ پایان (میلادی) |
| `start_time` | `TIME` | YES | `NULL` | ساعت شروع (برای مرخصی ساعتی یا شیفت سفارشی) |
| `end_time` | `TIME` | YES | `NULL` | ساعت پایان |
| `reason` | `VARCHAR(255)` | YES | `NULL` | توضیح/دلیل |
| `approval_status` | `ENUM('approved','pending','rejected')` | NO | `'approved'` | وضعیت تأیید |
| `approved_by` | `BIGINT UNSIGNED` | YES | `NULL` | تأییدکننده |
| `created_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان ثبت |

## TBL-25: `doctor_booking_locks`
- **ماژول مالک:** `MOD-06`
- **هدف:** جدول قفل قطعی (پزشک + تاریخ) برای SELECT ... FOR UPDATE و جلوگیری از Double Booking
- **کلید اصلی (PK):** `id`
- **کلیدهای خارجی (FK):** `doctor_id -> doctors.id (ON DELETE CASCADE ON UPDATE CASCADE)`
- **ایندکس‌ها:** `uq_doc_lock_day (doctor_id, lock_date) UNIQUE`
- **قیدها (Constraints):** —
- **روابط:** N:1 به doctors
- **قوانین حذف و به‌روزرسانی:** پاک‌سازی اختیاری ردیف‌های قدیمی‌تر از ۶۰ روز گذشته

| ستون | نوع داده | Nullable | پیش‌فرض | توضیح |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | `—` | شناسه قفل |
| `doctor_id` | `BIGINT UNSIGNED` | NO | `—` | پزشک |
| `lock_date` | `DATE` | NO | `—` | تاریخ میلادی روز نوبت |
| `created_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان ایجاد |

## TBL-26: `visit_types`
- **ماژول مالک:** `MOD-06`
- **هدف:** انواع مراجعه قابل تنظیم (معاینه، واکسن، چکاپ، اصلاح، ...)
- **کلید اصلی (PK):** `id`
- **کلیدهای خارجی (FK):** ندارد
- **ایندکس‌ها:** `uq_visit_types_name (name_fa, active_flag) UNIQUE`
- **قیدها (Constraints):** —
- **روابط:** 1:N با appointments و recurring_appointment_series
- **قوانین حذف و به‌روزرسانی:** Soft Delete

| ستون | نوع داده | Nullable | پیش‌فرض | توضیح |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | `—` | شناسه نوع مراجعه |
| `name_fa` | `VARCHAR(100)` | NO | `—` | عنوان فارسی نوع مراجعه |
| `duration_override_minutes` | `SMALLINT UNSIGNED` | YES | `NULL` | مدت پیش‌فرض اختصاصی (در صورت NULL از تنظیم پزشک) |
| `buffer_override_minutes` | `SMALLINT UNSIGNED` | YES | `NULL` | Buffer اختصاصی (اختیاری) |
| `is_clinical` | `TINYINT(1)` | NO | `1` | آیا مراجعه پزشکی است؟ (اثر بر تغییر وضعیت به Visited) |
| `allow_customer_booking` | `TINYINT(1)` | NO | `1` | قابل انتخاب توسط مشتری؟ |
| `is_active` | `TINYINT(1)` | NO | `1` | فعال؟ |
| `color` | `VARCHAR(7)` | NO | `#0284C7` | رنگ برچسب |
| `sort_order` | `SMALLINT UNSIGNED` | NO | `0` | ترتیب نمایش |
| `active_flag` | `TINYINT AS (IF(deleted_at IS NULL, 1, NULL)) STORED` | YES | `GENERATED` | کمکی یکتایی |
| `created_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان ایجاد |
| `deleted_at` | `DATETIME` | YES | `NULL` | زمان حذف منطقی |

## TBL-27: `recurring_appointment_series`
- **ماژول مالک:** `MOD-06`
- **هدف:** الگوی سری رزروهای دوره‌ای و یادآوری‌های تکرارشونده
- **کلید اصلی (PK):** `id`
- **کلیدهای خارجی (FK):** `customer_id -> customers.id (ON DELETE RESTRICT ON UPDATE CASCADE)`; `pet_id -> pets.id (ON DELETE RESTRICT ON UPDATE CASCADE)`; `doctor_id -> doctors.id (ON DELETE RESTRICT ON UPDATE CASCADE)`; `visit_type_id -> visit_types.id (ON DELETE RESTRICT ON UPDATE CASCADE)`; `created_by -> users.id (ON DELETE RESTRICT ON UPDATE CASCADE)`
- **ایندکس‌ها:** `idx_rec_customer (customer_id, status)`; `idx_rec_doctor (doctor_id, status)`
- **قیدها (Constraints):** CHECK (interval_value >= 1)
- **روابط:** 1:N با appointments
- **قوانین حذف و به‌روزرسانی:** Soft Delete؛ لغو سری فقط رخدادهای آینده را لغو می‌کند

| ستون | نوع داده | Nullable | پیش‌فرض | توضیح |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | `—` | شناسه سری دوره‌ای |
| `customer_id` | `BIGINT UNSIGNED` | NO | `—` | مشتری |
| `pet_id` | `BIGINT UNSIGNED` | NO | `—` | حیوان |
| `doctor_id` | `BIGINT UNSIGNED` | NO | `—` | پزشک |
| `visit_type_id` | `BIGINT UNSIGNED` | NO | `—` | نوع مراجعه |
| `series_mode` | `ENUM('confirmed_booking','reminder_only')` | NO | `'confirmed_booking'` | تفاوت رزرو قطعی با یادآوری بدون اشغال اسلات |
| `recurrence_type` | `ENUM('weekly','every_n_weeks','monthly_jalali','every_n_months_jalali','yearly_jalali','custom_days')` | NO | `—` | الگوی تکرار (ماهانه/سالانه شمسی) |
| `interval_value` | `SMALLINT UNSIGNED` | NO | `1` | ضریب تکرار (مثلاً هر ۲ ماه یا هر ۴۵ روز) |
| `anchor_jalali_day` | `TINYINT UNSIGNED` | YES | `NULL` | روز مبنای شمسی (1..31) |
| `start_date` | `DATE` | NO | `—` | تاریخ شروع سری (میلادی) |
| `end_date` | `DATE` | YES | `NULL` | تاریخ پایان سری (اختیاری) |
| `max_occurrences` | `SMALLINT UNSIGNED` | YES | `NULL` | حداکثر تعداد تکرار (اختیاری؛ سقف ۵۲) |
| `preferred_start_time` | `TIME` | NO | `—` | ساعت شروع ترجیحی |
| `conflict_policy` | `ENUM('skip','shift_next_available','fail_series')` | NO | `'skip'` | سیاست برخورد با تعطیلی/تداخل |
| `max_shift_days` | `TINYINT UNSIGNED` | NO | `7` | حداکثر روز جابه‌جایی در حالت shift |
| `status` | `ENUM('active','paused','completed','cancelled')` | NO | `'active'` | وضعیت سری |
| `notes` | `TEXT` | YES | `NULL` | توضیحات سری |
| `created_by` | `BIGINT UNSIGNED` | NO | `—` | ایجادکننده |
| `created_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان ایجاد |
| `updated_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان ویرایش |
| `deleted_at` | `DATETIME` | YES | `NULL` | زمان حذف منطقی |

## TBL-28: `appointments`
- **ماژول مالک:** `MOD-06`
- **هدف:** نوبت‌ها و رزروها با اسنپ‌شات مدت و Buffer برای مصونیت از تغییرات آینده
- **کلید اصلی (PK):** `id`
- **کلیدهای خارجی (FK):** `customer_id -> customers.id (ON DELETE RESTRICT ON UPDATE CASCADE)`; `pet_id -> pets.id (ON DELETE RESTRICT ON UPDATE CASCADE)`; `doctor_id -> doctors.id (ON DELETE RESTRICT ON UPDATE CASCADE)`; `visit_type_id -> visit_types.id (ON DELETE RESTRICT ON UPDATE CASCADE)`; `recurring_series_id -> recurring_appointment_series.id (ON DELETE SET NULL ON UPDATE CASCADE)`; `created_by -> users.id (ON DELETE RESTRICT ON UPDATE CASCADE)`; `cancelled_by -> users.id (ON DELETE SET NULL ON UPDATE CASCADE)`
- **ایندکس‌ها:** `uq_appointments_code (appointment_code) UNIQUE`; `idx_apt_doctor_date_status (doctor_id, appointment_date, status, start_time, blocked_until)`; `idx_apt_customer_date_status (customer_id, appointment_date, status)`; `idx_apt_pet_date_status (pet_id, appointment_date, status)`; `idx_apt_pending_expiry (status, expires_at)`; `idx_apt_date_status (appointment_date, status)`
- **قیدها (Constraints):** CHECK (start_time < end_time); CHECK (end_time <= blocked_until); CHECK (duration_minutes > 0); CHECK (buffer_minutes >= 0)
- **روابط:** N:1 به customers/pets/doctors/visit_types/recurring_series؛ 1:N با appointment_status_history؛ 1:0..1 با visits
- **قوانین حذف و به‌روزرسانی:** حذف فیزیکی ممنوع (تغییر وضعیت از طریق State Machine)

| ستون | نوع داده | Nullable | پیش‌فرض | توضیح |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | `—` | شناسه نوبت |
| `appointment_code` | `VARCHAR(30)` | NO | `—` | کد یکتای نوبت (APT-1405-000001) |
| `customer_id` | `BIGINT UNSIGNED` | NO | `—` | مشتری |
| `pet_id` | `BIGINT UNSIGNED` | NO | `—` | حیوان |
| `doctor_id` | `BIGINT UNSIGNED` | NO | `—` | پزشک |
| `visit_type_id` | `BIGINT UNSIGNED` | NO | `—` | نوع مراجعه |
| `recurring_series_id` | `BIGINT UNSIGNED` | YES | `NULL` | سری دوره‌ای والد (در صورت وجود) |
| `is_reminder_only` | `TINYINT(1)` | NO | `0` | فقط یادآوری است و اسلات اشغال نمی‌کند؟ |
| `appointment_date` | `DATE` | NO | `—` | تاریخ نوبت (میلادی بدون ساعت) |
| `start_time` | `TIME` | NO | `—` | ساعت شروع |
| `end_time` | `TIME` | NO | `—` | ساعت پایان ویزیت (اسنپ‌شات) |
| `duration_minutes` | `SMALLINT UNSIGNED` | NO | `—` | مدت مؤثر ویزیت هنگام ثبت (دقیقه) |
| `buffer_minutes` | `SMALLINT UNSIGNED` | NO | `—` | Buffer مؤثر هنگام ثبت (دقیقه) |
| `blocked_until` | `TIME` | NO | `—` | پایان بازه قفل‌شده (end_time + buffer) |
| `status` | `ENUM('pending','confirmed','in_progress','completed','cancelled','rejected','no_show','expired')` | NO | `'pending'` | وضعیت فعلی نوبت (۸ حالت) |
| `source` | `ENUM('customer_panel','doctor_panel','admin_panel','recurring')` | NO | `—` | منبع ایجاد نوبت |
| `customer_notes` | `TEXT` | YES | `NULL` | توضیحات مشتری هنگام رزرو |
| `internal_notes` | `TEXT` | YES | `NULL` | یادداشت داخلی کلینیک (مخفی از مشتری) |
| `cancellation_reason` | `VARCHAR(500)` | YES | `NULL` | دلیل لغو یا رد |
| `cancelled_by` | `BIGINT UNSIGNED` | YES | `NULL` | کاربر لغو/ردکننده |
| `cancelled_by_role` | `VARCHAR(30)` | YES | `NULL` | نقش لغوکننده (برای سقف لغو مشتری) |
| `expires_at` | `DATETIME` | YES | `NULL` | زمان انقضای خودکار وضعیت pending |
| `created_by` | `BIGINT UNSIGNED` | NO | `—` | کاربر ثبت‌کننده |
| `created_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان ایجاد |
| `updated_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان آخرین تغییر |

## TBL-29: `appointment_status_history`
- **ماژول مالک:** `MOD-06`
- **هدف:** تاریخچه کامل و غیرقابل تغییر گذارهای وضعیت نوبت
- **کلید اصلی (PK):** `id`
- **کلیدهای خارجی (FK):** `appointment_id -> appointments.id (ON DELETE RESTRICT ON UPDATE CASCADE)`; `changed_by -> users.id (ON DELETE SET NULL ON UPDATE CASCADE)`
- **ایندکس‌ها:** `idx_ash_apt (appointment_id, changed_at)`
- **قیدها (Constraints):** —
- **روابط:** N:1 به appointments
- **قوانین حذف و به‌روزرسانی:** Append-Only؛ حذف و ویرایش ممنوع

| ستون | نوع داده | Nullable | پیش‌فرض | توضیح |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | `—` | شناسه تاریخچه |
| `appointment_id` | `BIGINT UNSIGNED` | NO | `—` | نوبت |
| `from_status` | `VARCHAR(30)` | YES | `NULL` | وضعیت مبدأ (NULL در ایجاد اولیه) |
| `to_status` | `VARCHAR(30)` | NO | `—` | وضعیت مقصد |
| `changed_by` | `BIGINT UNSIGNED` | YES | `NULL` | کاربر تغییر‌دهنده (NULL در Cron سیستم) |
| `changed_by_role` | `VARCHAR(30)` | NO | `'system'` | نقش تغییر‌دهنده |
| `reason` | `VARCHAR(500)` | YES | `NULL` | توضیح/دلیل تغییر |
| `changed_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان تغییر |

## TBL-30: `visits`
- **ماژول مالک:** `MOD-05`
- **هدف:** رکورد مراجعات و ویزیت‌های واقعی انجام‌شده (مرجع تغییر وضعیت به Visited)
- **کلید اصلی (PK):** `id`
- **کلیدهای خارجی (FK):** `appointment_id -> appointments.id (ON DELETE RESTRICT ON UPDATE CASCADE)`; `pet_id -> pets.id (ON DELETE RESTRICT ON UPDATE CASCADE)`; `customer_id -> customers.id (ON DELETE RESTRICT ON UPDATE CASCADE)`; `doctor_id -> doctors.id (ON DELETE RESTRICT ON UPDATE CASCADE)`; `recorded_by -> users.id (ON DELETE RESTRICT ON UPDATE CASCADE)`
- **ایندکس‌ها:** `uq_visits_appointment (appointment_id) UNIQUE`; `idx_visits_pet_date (pet_id, visited_at)`; `idx_visits_doctor_date (doctor_id, visited_at)`
- **قیدها (Constraints):** —
- **روابط:** 1:1 با appointments (در حالت completed)؛ 1:N با medical_record_entries
- **قوانین حذف و به‌روزرسانی:** Append-Only؛ حذف فیزیکی ممنوع؛ اصلاح فقط با amended_at/reason و Audit

| ستون | نوع داده | Nullable | پیش‌فرض | توضیح |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | `—` | شناسه ویزیت |
| `appointment_id` | `BIGINT UNSIGNED` | YES | `NULL` | نوبت مرتبط |
| `pet_id` | `BIGINT UNSIGNED` | NO | `—` | حیوان |
| `customer_id` | `BIGINT UNSIGNED` | NO | `—` | مشتری |
| `doctor_id` | `BIGINT UNSIGNED` | NO | `—` | پزشک معالج |
| `visited_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان انجام/تکمیل ویزیت |
| `weight_kg` | `DECIMAL(6,2)` | YES | `NULL` | وزن اندازه‌گیری‌شده در ویزیت |
| `temperature_c` | `DECIMAL(4,1)` | YES | `NULL` | دمای بدن (سانتی‌گراد) |
| `chief_complaint` | `TEXT` | NO | `—` | شکایت اصلی / علت مراجعه |
| `examination_summary` | `TEXT` | YES | `NULL` | خلاصه معاینه (قابل نمایش به مشتری) |
| `actions_taken` | `TEXT` | NO | `—` | اقدامات انجام‌شده |
| `recommendations` | `TEXT` | YES | `NULL` | توصیه‌ها و مراقبت‌های خانگی |
| `internal_doctor_note` | `TEXT` | YES | `NULL` | یادداشت داخلی پزشک (مخفی از مشتری و لاگ) |
| `next_visit_date` | `DATE` | YES | `NULL` | تاریخ پیشنهادی مراجعه بعدی (میلادی) |
| `recorded_by` | `BIGINT UNSIGNED` | NO | `—` | کاربر ثبت‌کننده |
| `amended_at` | `DATETIME` | YES | `NULL` | زمان آخرین اصلاح ثبت‌شده |
| `amendment_reason` | `VARCHAR(500)` | YES | `NULL` | دلیل اصلاح |
| `created_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان ثبت |
| `updated_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان بروزرسانی |

## TBL-31: `medical_records`
- **ماژول مالک:** `MOD-05`
- **هدف:** سرپرونده پزشکی اختصاصی هر حیوان (1:1 با pets)
- **کلید اصلی (PK):** `id`
- **کلیدهای خارجی (FK):** `pet_id -> pets.id (ON DELETE RESTRICT ON UPDATE CASCADE)`
- **ایندکس‌ها:** `uq_med_rec_pet (pet_id) UNIQUE`
- **قیدها (Constraints):** —
- **روابط:** 1:1 با pets؛ 1:N با medical_record_entries
- **قوانین حذف و به‌روزرسانی:** حذف ممنوع (هم‌زمان با ساخت حیوان یا اولین ویزیت ایجاد می‌شود)

| ستون | نوع داده | Nullable | پیش‌فرض | توضیح |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | `—` | شناسه سرپرونده |
| `pet_id` | `BIGINT UNSIGNED` | NO | `—` | حیوان |
| `blood_type` | `VARCHAR(30)` | YES | `NULL` | گروه خونی (در صورت دانستن) |
| `chronic_summary` | `TEXT` | YES | `NULL` | خلاصه شرایط مزمن/هشدار بالینی |
| `created_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان ایجاد |
| `updated_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان ویرایش |

## TBL-32: `medical_record_entries`
- **ماژول مالک:** `MOD-05`
- **هدف:** ورودی‌های زمان‌مند و غیرقابل بازنویسی پرونده پزشکی
- **کلید اصلی (PK):** `id`
- **کلیدهای خارجی (FK):** `medical_record_id -> medical_records.id (ON DELETE RESTRICT ON UPDATE CASCADE)`; `visit_id -> visits.id (ON DELETE RESTRICT ON UPDATE CASCADE)`; `doctor_id -> doctors.id (ON DELETE RESTRICT ON UPDATE CASCADE)`; `recorded_by -> users.id (ON DELETE RESTRICT ON UPDATE CASCADE)`
- **ایندکس‌ها:** `idx_mre_record_created (medical_record_id, created_at)`; `idx_mre_visit (visit_id)`
- **قیدها (Constraints):** —
- **روابط:** N:1 به medical_records، visits، doctors
- **قوانین حذف و به‌روزرسانی:** Append-Only؛ بدون حذف فیزیکی

| ستون | نوع داده | Nullable | پیش‌فرض | توضیح |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | `—` | شناسه ورودی |
| `medical_record_id` | `BIGINT UNSIGNED` | NO | `—` | سرپرونده پزشکی |
| `visit_id` | `BIGINT UNSIGNED` | YES | `NULL` | ویزیت مرتبط |
| `doctor_id` | `BIGINT UNSIGNED` | NO | `—` | پزشک مسئول |
| `entry_type` | `ENUM('clinical_note','procedure','follow_up','prescription_summary','lab_note','amendment')` | NO | `'clinical_note'` | نوع ورودی |
| `title` | `VARCHAR(200)` | NO | `—` | عنوان ورودی |
| `content` | `TEXT` | NO | `—` | شرح ورودی |
| `is_internal_note` | `TINYINT(1)` | NO | `0` | یادداشت داخلی (مخفی از مشتری)؟ |
| `recorded_by` | `BIGINT UNSIGNED` | NO | `—` | ثبت‌کننده |
| `created_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان ثبت |
| `updated_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان ویرایش |

## TBL-33: `pet_diseases`
- **ماژول مالک:** `MOD-05`
- **هدف:** سوابق بیماری‌های تشخیص‌داده‌شده هر حیوان (برای گزارش بیماری‌ها)
- **کلید اصلی (PK):** `id`
- **کلیدهای خارجی (FK):** `pet_id -> pets.id (ON DELETE RESTRICT ON UPDATE CASCADE)`; `visit_id -> visits.id (ON DELETE RESTRICT ON UPDATE CASCADE)`; `doctor_id -> doctors.id (ON DELETE RESTRICT ON UPDATE CASCADE)`; `recorded_by -> users.id (ON DELETE RESTRICT ON UPDATE CASCADE)`
- **ایندکس‌ها:** `idx_diseases_pet (pet_id, status)`; `idx_diseases_name (disease_name, diagnosed_date)`
- **قیدها (Constraints):** —
- **روابط:** N:1 به pets، visits، doctors
- **قوانین حذف و به‌روزرسانی:** Append-Only؛ تغییر وضعیت (active/chronic/resolved) با Audit

| ستون | نوع داده | Nullable | پیش‌فرض | توضیح |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | `—` | شناسه بیماری |
| `pet_id` | `BIGINT UNSIGNED` | NO | `—` | حیوان |
| `visit_id` | `BIGINT UNSIGNED` | YES | `NULL` | ویزیت مرتبط |
| `doctor_id` | `BIGINT UNSIGNED` | NO | `—` | پزشک تشخیص‌دهنده |
| `disease_name` | `VARCHAR(180)` | NO | `—` | نام بیماری / تشخیص |
| `severity` | `ENUM('mild','moderate','severe')` | NO | `'moderate'` | شدت |
| `status` | `ENUM('active','chronic','resolved')` | NO | `'active'` | وضعیت فعلی |
| `diagnosed_date` | `DATE` | NO | `—` | تاریخ تشخیص (میلادی) |
| `resolved_date` | `DATE` | YES | `NULL` | تاریخ بهبود (میلادی) |
| `notes` | `TEXT` | YES | `NULL` | توضیحات |
| `is_visible_to_customer` | `TINYINT(1)` | NO | `1` | قابل مشاهده برای مشتری؟ |
| `recorded_by` | `BIGINT UNSIGNED` | NO | `—` | ثبت‌کننده |
| `created_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان ثبت |
| `updated_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان ویرایش |

## TBL-34: `pet_allergies`
- **ماژول مالک:** `MOD-05`
- **هدف:** سوابق حساسیت‌های دارویی، غذایی و محیطی حیوان
- **کلید اصلی (PK):** `id`
- **کلیدهای خارجی (FK):** `pet_id -> pets.id (ON DELETE RESTRICT ON UPDATE CASCADE)`; `visit_id -> visits.id (ON DELETE SET NULL ON UPDATE CASCADE)`; `doctor_id -> doctors.id (ON DELETE SET NULL ON UPDATE CASCADE)`; `recorded_by -> users.id (ON DELETE RESTRICT ON UPDATE CASCADE)`
- **ایندکس‌ها:** `idx_allergies_pet (pet_id, is_active)`
- **قیدها (Constraints):** —
- **روابط:** N:1 به pets، اختیاری به visits/doctors
- **قوانین حذف و به‌روزرسانی:** بدون حذف فیزیکی (غیرفعال‌سازی با is_active=0)

| ستون | نوع داده | Nullable | پیش‌فرض | توضیح |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | `—` | شناسه حساسیت |
| `pet_id` | `BIGINT UNSIGNED` | NO | `—` | حیوان |
| `visit_id` | `BIGINT UNSIGNED` | YES | `NULL` | ویزیت مرتبط |
| `doctor_id` | `BIGINT UNSIGNED` | YES | `NULL` | پزشک تأییدکننده |
| `allergen` | `VARCHAR(150)` | NO | `—` | عامل حساسیت‌زا |
| `allergy_type` | `ENUM('drug','food','environmental','other')` | NO | `'other'` | دسته حساسیت |
| `severity` | `ENUM('mild','moderate','severe','life_threatening')` | NO | `'moderate'` | شدت واکنش |
| `reaction` | `VARCHAR(255)` | YES | `NULL` | علائم/واکنش |
| `is_active` | `TINYINT(1)` | NO | `1` | فعال؟ |
| `recorded_by` | `BIGINT UNSIGNED` | NO | `—` | ثبت‌کننده |
| `created_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان ثبت |
| `updated_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان ویرایش |

## TBL-35: `vaccination_records`
- **ماژول مالک:** `MOD-05`
- **هدف:** سوابق واکسیناسیون حیوانات و موعد دوز بعدی
- **کلید اصلی (PK):** `id`
- **کلیدهای خارجی (FK):** `pet_id -> pets.id (ON DELETE RESTRICT ON UPDATE CASCADE)`; `visit_id -> visits.id (ON DELETE SET NULL ON UPDATE CASCADE)`; `doctor_id -> doctors.id (ON DELETE RESTRICT ON UPDATE CASCADE)`; `recorded_by -> users.id (ON DELETE RESTRICT ON UPDATE CASCADE)`
- **ایندکس‌ها:** `idx_vacc_pet (pet_id, administered_date)`; `idx_vacc_next_due (next_due_date)`
- **قیدها (Constraints):** —
- **روابط:** N:1 به pets، visits، doctors
- **قوانین حذف و به‌روزرسانی:** Append-Only؛ حذف ممنوع

| ستون | نوع داده | Nullable | پیش‌فرض | توضیح |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | `—` | شناسه واکسن |
| `pet_id` | `BIGINT UNSIGNED` | NO | `—` | حیوان |
| `visit_id` | `BIGINT UNSIGNED` | YES | `NULL` | ویزیت مرتبط |
| `doctor_id` | `BIGINT UNSIGNED` | NO | `—` | پزشک تزریق‌کننده |
| `vaccine_name` | `VARCHAR(150)` | NO | `—` | نام واکسن |
| `batch_number` | `VARCHAR(80)` | YES | `NULL` | شماره سری ساخت (Batch/Lot) |
| `manufacturer` | `VARCHAR(120)` | YES | `NULL` | شرکت سازنده |
| `administered_date` | `DATE` | NO | `—` | تاریخ تزریق (میلادی) |
| `next_due_date` | `DATE` | YES | `NULL` | تاریخ دوز یادآور بعدی (میلادی) |
| `notes` | `TEXT` | YES | `NULL` | توضیحات |
| `recorded_by` | `BIGINT UNSIGNED` | NO | `—` | ثبت‌کننده |
| `created_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان ثبت |

## TBL-36: `settings`
- **ماژول مالک:** `MOD-10`
- **هدف:** تنظیمات جامع ۱۹دسته‌ای سامانه و White Label (تایپ‌دار و قابل رمزنگاری)
- **کلید اصلی (PK):** `id`
- **کلیدهای خارجی (FK):** `updated_by -> users.id (ON DELETE SET NULL ON UPDATE CASCADE)`
- **ایندکس‌ها:** `uq_settings_key (setting_key) UNIQUE`; `idx_settings_group (setting_group)`
- **قیدها (Constraints):** —
- **روابط:** مستقل (مرجع SettingsRepository)
- **قوانین حذف و به‌روزرسانی:** بدون حذف؛ هر تغییر در audit_logs ثبت می‌شود (مقادیر encrypted بدون نمایش متن)

| ستون | نوع داده | Nullable | پیش‌فرض | توضیح |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | `—` | شناسه تنظیم |
| `setting_group` | `VARCHAR(50)` | NO | `—` | دسته تنظیمات (یکی از ۱۹ دسته) |
| `setting_key` | `VARCHAR(100)` | NO | `—` | کلید یکتا (مثلاً pet.max_unvisited_per_customer) |
| `setting_value` | `LONGTEXT` | YES | `NULL` | مقدار (رشته/JSON یا رمزنگاری‌شده) |
| `value_type` | `ENUM('string','integer','boolean','json','color','file','encrypted')` | NO | `'string'` | نوع داده برای تبدیل و اعتبارسنجی |
| `is_public` | `TINYINT(1)` | NO | `0` | قابل بارگذاری در صفحه ورود (مثل لوگو/رنگ برند)؟ |
| `is_encrypted` | `TINYINT(1)` | NO | `0` | آیا مقدار با APP_KEY رمزنگاری شده است؟ |
| `description_fa` | `VARCHAR(255)` | YES | `NULL` | توضیح فارسی تنظیم |
| `updated_by` | `BIGINT UNSIGNED` | YES | `NULL` | آخرین ویرایش‌کننده |
| `updated_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان آخرین تغییر |

## TBL-37: `activity_logs`
- **ماژول مالک:** `MOD-09`
- **هدف:** لاگ یکپارچه ۶ کانال عملیاتی (system, activity, auth, error, booking, backup)
- **کلید اصلی (PK):** `id`
- **کلیدهای خارجی (FK):** `actor_user_id -> users.id (ON DELETE SET NULL ON UPDATE CASCADE)`
- **ایندکس‌ها:** `idx_act_channel_created (channel, created_at)`; `idx_act_actor_created (actor_user_id, created_at)`; `idx_act_module_action (module, action, created_at)`; `idx_act_subject (subject_type, subject_id)`; `idx_act_status (status, created_at)`
- **قیدها (Constraints):** —
- **روابط:** اختیاری به users
- **قوانین حذف و به‌روزرسانی:** حذف دوره‌ای رکوردهای قدیمی‌تر از logging.retention_days توسط Cron

| ستون | نوع داده | Nullable | پیش‌فرض | توضیح |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | `—` | شناسه لاگ |
| `channel` | `ENUM('system','activity','auth','error','booking','backup')` | NO | `—` | کانال لاگ (۶ نوع از ۷ نوع) |
| `level` | `ENUM('info','warning','error','critical')` | NO | `'info'` | سطح اهمیت |
| `module` | `VARCHAR(60)` | NO | `—` | نام ماژول |
| `action` | `VARCHAR(80)` | NO | `—` | نوع عملیات/رویداد (مثلاً appointment.confirmed) |
| `status` | `ENUM('success','failed','denied')` | NO | `'success'` | وضعیت عملیات |
| `actor_user_id` | `BIGINT UNSIGNED` | YES | `NULL` | کاربر انجام‌دهنده (NULL برای سیستم) |
| `actor_role` | `VARCHAR(30)` | NO | `'system'` | نقش انجام‌دهنده در لحظه رویداد |
| `subject_type` | `VARCHAR(80)` | YES | `NULL` | نوع رکورد مرتبط |
| `subject_id` | `BIGINT UNSIGNED` | YES | `NULL` | شناسه رکورد مرتبط |
| `message` | `VARCHAR(500)` | NO | `—` | شرح فارسی خلاصه و عاری از داده حساس |
| `context` | `JSON` | YES | `NULL` | متادیتای پاک‌سازی‌شده توسط Sanitizer |
| `ip_address` | `VARCHAR(45)` | YES | `NULL` | IP درخواست |
| `user_agent` | `VARCHAR(255)` | YES | `NULL` | مرورگر خلاصه‌شده |
| `correlation_id` | `VARCHAR(36)` | YES | `NULL` | شناسه ردیابی درخواست/خطا |
| `created_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان ثبت |

## TBL-38: `audit_logs`
- **ماژول مالک:** `MOD-09`
- **هدف:** لاگ ممیزی تغییرات فیلدبه‌فیلد (قبل/بعد) — کانال هفتم
- **کلید اصلی (PK):** `id`
- **کلیدهای خارجی (FK):** `actor_user_id -> users.id (ON DELETE SET NULL ON UPDATE CASCADE)`
- **ایندکس‌ها:** `idx_audit_subject (auditable_type, auditable_id, created_at)`; `idx_audit_actor (actor_user_id, created_at)`
- **قیدها (Constraints):** —
- **روابط:** اختیاری به users
- **قوانین حذف و به‌روزرسانی:** Append-Only؛ نگهداری طولانی‌تر طبق logging.audit_retention_days

| ستون | نوع داده | Nullable | پیش‌فرض | توضیح |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | `—` | شناسه ممیزی |
| `auditable_type` | `VARCHAR(80)` | NO | `—` | نوع موجودیت تغییریافته |
| `auditable_id` | `BIGINT UNSIGNED` | NO | `—` | شناسه موجودیت |
| `event` | `ENUM('created','updated','amended','archived','restored','permission_changed','setting_changed')` | NO | `—` | نوع رویداد ممیزی |
| `actor_user_id` | `BIGINT UNSIGNED` | YES | `NULL` | کاربر تغییر‌دهنده |
| `actor_role` | `VARCHAR(30)` | NO | `'system'` | نقش تغییر‌دهنده |
| `old_values` | `JSON` | YES | `NULL` | مقادیر قبلی (پاک‌سازی‌شده) |
| `new_values` | `JSON` | YES | `NULL` | مقادیر جدید (پاک‌سازی‌شده) |
| `reason` | `VARCHAR(500)` | YES | `NULL` | دلیل تغییر (در صورت الزام) |
| `ip_address` | `VARCHAR(45)` | YES | `NULL` | IP درخواست |
| `correlation_id` | `VARCHAR(36)` | YES | `NULL` | شناسه ردیابی |
| `created_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان ثبت |

## TBL-39: `backup_records`
- **ماژول مالک:** `MOD-11`
- **هدف:** تاریخچه، وضعیت، اجزا و چک‌سام نسخه‌های پشتیبان
- **کلید اصلی (PK):** `id`
- **کلیدهای خارجی (FK):** `triggered_by -> users.id (ON DELETE SET NULL ON UPDATE CASCADE)`
- **ایندکس‌ها:** `idx_backup_status_created (status, created_at)`
- **قیدها (Constraints):** —
- **روابط:** 1:N با backup_deliveries
- **قوانین حذف و به‌روزرسانی:** Soft Delete + حذف فایل فیزیکی قدیمی طبق سیاست نگهداری (max_retained_backups)

| ستون | نوع داده | Nullable | پیش‌فرض | توضیح |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | `—` | شناسه بکاپ |
| `file_name` | `VARCHAR(255)` | NO | `—` | نام فایل بکاپ (.zip یا .enc) |
| `relative_path` | `VARCHAR(500)` | NO | `—` | مسیر نسبی در storage/app/backups |
| `trigger_type` | `ENUM('manual','scheduled','pre_restore')` | NO | `—` | نحوه اجرا |
| `includes_database` | `TINYINT(1)` | NO | `1` | شامل دیتابیس؟ |
| `includes_files` | `TINYINT(1)` | NO | `1` | شامل فایل‌های آپلودشده/تصاویر/مدارک؟ |
| `includes_settings` | `TINYINT(1)` | NO | `1` | شامل تنظیمات کلیدی؟ |
| `is_encrypted` | `TINYINT(1)` | NO | `0` | آیا فایل با AES-256-GCM رمزنگاری شده؟ |
| `size_bytes` | `BIGINT UNSIGNED` | YES | `NULL` | حجم فایل به بایت |
| `checksum_sha256` | `CHAR(64)` | YES | `NULL` | هش SHA-256 فایل |
| `status` | `ENUM('running','completed','failed','pruned')` | NO | `'running'` | وضعیت اجرا |
| `error_message` | `TEXT` | YES | `NULL` | شرح خطا در صورت شکست |
| `triggered_by` | `BIGINT UNSIGNED` | YES | `NULL` | مدیر اجراکننده (NULL برای Cron) |
| `started_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان شروع |
| `completed_at` | `DATETIME` | YES | `NULL` | زمان پایان |
| `deleted_at` | `DATETIME` | YES | `NULL` | زمان حذف منطقی |

## TBL-40: `backup_deliveries`
- **ماژول مالک:** `MOD-11`
- **هدف:** تاریخچه ارسال نسخه‌های بکاپ رمزنگاری‌شده به تلگرام و بله
- **کلید اصلی (PK):** `id`
- **کلیدهای خارجی (FK):** `backup_record_id -> backup_records.id (ON DELETE CASCADE ON UPDATE CASCADE)`
- **ایندکس‌ها:** `idx_bdel_backup (backup_record_id, channel)`; `idx_bdel_status (status, created_at)`
- **قیدها (Constraints):** —
- **روابط:** N:1 به backup_records
- **قوانین حذف و به‌روزرسانی:** ON DELETE CASCADE با حذف بکاپ

| ستون | نوع داده | Nullable | پیش‌فرض | توضیح |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | `—` | شناسه ارسال |
| `backup_record_id` | `BIGINT UNSIGNED` | NO | `—` | رکورد بکاپ |
| `channel` | `ENUM('telegram','bale')` | NO | `—` | پیام‌رسان مقصد |
| `destination_masked` | `VARCHAR(80)` | NO | `—` | شناسه مقصد ماسک‌شده (مثلاً -100***89) |
| `status` | `ENUM('pending','sent','failed','skipped_size_limit')` | NO | `'pending'` | وضعیت ارسال |
| `encrypted_size_bytes` | `BIGINT UNSIGNED` | YES | `NULL` | حجم فایل رمزنگاری‌شده ارسالی |
| `remote_message_id` | `VARCHAR(80)` | YES | `NULL` | شناسه پیام برگشتی از پیام‌رسان |
| `error_message` | `VARCHAR(500)` | YES | `NULL` | خطای خلاصه در صورت شکست |
| `attempted_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان تلاش ارسال |
| `created_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان ایجاد |

## TBL-41: `notifications`
- **ماژول مالک:** `MOD-12`
- **هدف:** اعلان‌های درون‌سامانه‌ای برای هر سه نقش
- **کلید اصلی (PK):** `id`
- **کلیدهای خارجی (FK):** `user_id -> users.id (ON DELETE CASCADE ON UPDATE CASCADE)`
- **ایندکس‌ها:** `idx_notif_user_read (user_id, read_at, created_at)`
- **قیدها (Constraints):** —
- **روابط:** N:1 به users
- **قوانین حذف و به‌روزرسانی:** پاک‌سازی دوره‌ای اعلان‌های خوانده‌شده قدیمی‌تر از ۹۰ روز

| ستون | نوع داده | Nullable | پیش‌فرض | توضیح |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | `—` | شناسه اعلان |
| `user_id` | `BIGINT UNSIGNED` | NO | `—` | کاربر گیرنده |
| `type` | `VARCHAR(60)` | NO | `—` | نوع رویداد (appointment_confirmed/backup_failed/...) |
| `title` | `VARCHAR(150)` | NO | `—` | عنوان فارسی اعلان |
| `body` | `VARCHAR(500)` | NO | `—` | متن خلاصه اعلان |
| `action_url` | `VARCHAR(255)` | YES | `NULL` | مسیر نسبی هدایت با کلیک |
| `severity` | `ENUM('info','success','warning','danger')` | NO | `'info'` | سطح ظاهری |
| `read_at` | `DATETIME` | YES | `NULL` | زمان خوانده شدن |
| `created_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | زمان ایجاد |

## TBL-42: `migrations`
- **ماژول مالک:** `MOD-12`
- **هدف:** جدول سیستمی استاندارد Laravel برای ثبت Migrationهای اجراشده
- **کلید اصلی (PK):** `id`
- **کلیدهای خارجی (FK):** ندارد
- **ایندکس‌ها:** `PRIMARY (id)`
- **قیدها (Constraints):** —
- **روابط:** مستقل (فریم‌ورک)
- **قوانین حذف و به‌روزرسانی:** مدیریت‌شده توسط Laravel Migrator

| ستون | نوع داده | Nullable | پیش‌فرض | توضیح |
|---|---|---|---|---|
| `id` | `INT UNSIGNED AUTO_INCREMENT` | NO | `—` | شناسه |
| `migration` | `VARCHAR(255)` | NO | `—` | نام فایل Migration |
| `batch` | `INT` | NO | `—` | شماره دسته اجرا |
