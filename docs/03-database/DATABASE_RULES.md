# قوانین یکپارچگی، آرشیو، Soft Delete و ممیزی دیتابیس

**شناسه سند:** `DOC-DB-004` | **نسخه:** `1.0` | **تاریخ:** `2026-12-15` (`1405/09/24`)

## ۱. استانداردهای عمومی
- **موتور ذخیره‌سازی:** `InnoDB` برای ۱۰۰٪ جداول (پشتیبانی از ACID، Foreign Key و Row-Level Locking).
- **مجموعه کاراکتر:** `utf8mb4` با `utf8mb4_unicode_ci` (پشتیبانی کامل از حروف فارسی `ی` و `ک` و ایموجی/کاراکترهای خاص).
- **کلید اصلی:** `BIGINT UNSIGNED AUTO_INCREMENT` (به‌جز `sessions.id`, `cache.key`, `cache_locks.key` که استاندارد Laravel هستند).
- **نام‌گذاری:** نام جداول انگلیسی جمع و `snake_case`؛ نام ستون‌ها `snake_case`؛ کلید خارجی `<singular>_id`؛ زمان‌ها با پسوند `_at` (`TIMESTAMP`/`DATETIME` در UTC)؛ تاریخ‌های بدون ساعت با پسوند `_date` (`DATE` میلادی).
- **عدم ذخیره داده محاسبه‌شده غیرضروری:** سن حیوان (محاسبه از `birth_date`)، وضعیت اعتبار بیمه (محاسبه از `start_date`/`end_date`) و تعداد نوبت‌های هر مشتری در دیتابیس ذخیره نمی‌شوند. **استثنای مجاز:** اسنپ‌شات `duration_minutes`, `buffer_minutes`, `end_time`, `blocked_until` روی `appointments` (برای مصونیت از تغییرات آینده تنظیمات پزشک) و `visit_status` + `first_visited_at` روی `pets` (برای ایندکس سریع و کنترل اتمیک سقف ویزیت‌نشده).

## ۲. استراتژی تاریخ و منطقه زمانی (`ADR-007`)
- `birth_date`, `issued_date`, `start_date`, `end_date`, `appointment_date`, `lock_date`, `exception_date`, `next_visit_date`, `administered_date`, `next_due_date` → `DATE` (میلادی، بدون منطقه زمانی).
- `start_time`, `end_time`, `blocked_until`, `break_start_time`, `break_end_time` → `TIME` (زمان محلی کلینیک `Asia/Tehran`).
- `created_at`, `updated_at`, `deleted_at`, `logged_at`, `expires_at`, `assigned_at`, `unassigned_at`, `last_login_at`, `locked_until` → `DATETIME`/`TIMESTAMP` (همواره `UTC`).
- لایه نمایش (`JalaliDateService`) هنگام خروجی به کاربر، تاریخ را به شمسی و `UTC` را به `Asia/Tehran` تبدیل می‌کند و در ورودی، تاریخ شمسی را اعتبارسنجی و به میلادی تبدیل می‌نماید.

## ۳. استراتژی Soft Delete و آرشیو
| نوع داده | رفتار حذف | جداول |
|---|---|---|
| **ممنوعیت مطلق حذف فیزیکی (Append-Only / Legal)** | بدون `DELETE`؛ اصلاح فقط با Audit | `appointments`, `appointment_status_history`, `visits`, `medical_records`, `medical_record_entries`, `pet_diseases`, `pet_allergies`, `vaccination_records`, `doctor_customer_assignments`, `audit_logs` |
| **Soft Delete (`deleted_at`)** | بایگانی با حفظ تمام FKها و تاریخچه | `users`, `customers`, `doctors`, `pets`, `pet_documents`, `insurance_records`, `pet_passports`, `uploaded_files`, `customer_notes`, `pet_types`, `pet_breeds`, `visit_types`, `recurring_appointment_series`, `backup_records` |
| **حذف منطقی/فیزیکی کنترل‌شده** | پس از اتمام دوره نگهداری یا پیکربندی | `clinic_schedules`, `holidays_and_exceptions`, `doctor_schedules`, `doctor_leaves_and_exceptions`, `activity_logs` (بر اساس `logging.retention_days`), `login_attempts`, `notifications`, `sessions`, `cache`, `cache_locks`, `backup_deliveries` |

## ۴. قوانین کلید خارجی (`ON DELETE` / `ON UPDATE`)
- همه FKها دارای `ON UPDATE CASCADE`.
- برای داده‌های تاریخی/پزشکی/مشتریان: `ON DELETE RESTRICT` (برای جلوگیری از حذف تصادفی آبشاری).
- تنها جداول رابط pure-pivot (`user_role`, `role_permission`) و `backup_deliveries` دارای `ON DELETE CASCADE` هستند.

## ۵. مدیریت Uniqueness همراه با Soft Delete
در MySQL/MariaDB ستون‌های `UNIQUE` روی مقادیر `NULL` چند تکراری را مجاز می‌دانند؛ برای فیلدهایی مانند `users.mobile`, `users.username`, `pets.microchip_number` و «تک پزشک فعال هر مشتری» از یکی از دو روش سازگار با MySQL 8 و MariaDB 10.6 استفاده می‌شود:
1. ستون Generated ذخیره/مجازی `active_flag` (`TINYINT AS (IF(deleted_at IS NULL, 1, NULL)) STORED`) و ایندکس `UNIQUE(mobile, active_flag)`.
2. برای `doctor_customer_assignments`: ستون `active_marker TINYINT AS (IF(is_active = 1, 1, NULL)) STORED` و `UNIQUE(customer_id, active_marker)`.

## ۶. استراتژی ممیزی (Audit Strategy)
هر `create`, `update`, `amend`, `archive`, `restore`, `role_change`, `setting_change` روی موجودیت‌های حساس یک ردیف در `audit_logs` ایجاد می‌کند شامل `auditable_type`, `auditable_id`, `event`, `actor_user_id`, `actor_role`, `old_values` (JSON), `new_values` (JSON), `reason`, `ip_address`, `correlation_id`, `created_at`. تمام مقادیر قبل از درج از `SensitiveDataSanitizer` عبور می‌کنند.

## ۷. استراتژی بکاپ و بازیابی
- بکاپ پایگاه داده به‌صورت `Pure-PHP PDO`، با ترتیب امن `SET FOREIGN_KEY_CHECKS=0;`، `DROP TABLE IF EXISTS`، `CREATE TABLE`، و `INSERT INTO`های دسته‌ای (`500` ردیف).
- جدول `sessions`، `cache` و `cache_locks` فقط ساختارشان (بدون داده‌های موقت) در بکاپ ذخیره می‌شود تا حجم کاهش یابد و پس از Restore نشست‌های منقضی برنگردند.
- تمام فایل‌های بکاپ دارای `checksum_sha256` هستند و پیش از Restore، بررسی تمامیت و گرفتن `pre_restore` snapshot الزامی است.
