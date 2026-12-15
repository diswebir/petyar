# استراتژی Migration و Seed (Migration Strategy)

**شناسه سند:** `DOC-DB-006` | **نسخه:** `1.0` | **تاریخ:** `2026-12-15` (`1405/09/24`)

## ۱. ترتیب اجرای Migrationها (رعایت دقیق وابستگی FK)
1. `0001_01_01_000001_create_users_and_auth_tables.php` (`users`, `sessions`, `login_attempts`)
2. `0001_01_01_000002_create_cache_tables.php` (`cache`, `cache_locks`)
3. `0001_01_01_000003_create_rbac_tables.php` (`roles`, `permissions`, `role_permission`, `user_role`)
4. `0001_01_01_000004_create_settings_table.php` (`settings`)
5. `0001_01_01_000005_create_uploaded_files_and_notifications_tables.php` (`uploaded_files`, `notifications`)
6. `0001_01_01_000006_create_monitoring_tables.php` (`activity_logs`, `audit_logs`)
7. `0001_01_01_000007_create_customers_tables.php` (`customers`, `customer_notes`)
8. `0001_01_01_000008_create_doctors_tables.php` (`doctors`, `doctor_customer_assignments`)
9. `0001_01_01_000009_create_pets_tables.php` (`pet_types`, `pet_breeds`, `pets`, `pet_documents`, `pet_passports`, `insurance_records`)
10. `0001_01_01_000010_create_scheduling_tables.php` (`clinic_schedules`, `holidays_and_exceptions`, `doctor_schedules`, `doctor_leaves_and_exceptions`)
11. `0001_01_01_000011_create_booking_tables.php` (`doctor_booking_locks`, `visit_types`, `recurring_appointment_series`, `appointments`, `appointment_status_history`)
12. `0001_01_01_000012_create_medical_tables.php` (`visits`, `medical_records`, `medical_record_entries`, `pet_diseases`, `pet_allergies`, `vaccination_records`)
13. `0001_01_01_000013_create_backup_tables.php` (`backup_records`, `backup_deliveries`)

## ۲. قوانین سازگاری با cPanel (بدون SSH)
- تمام Migrationها باید **Idempotent-safe** و دارای متد `down()` کامل برای Rollback در محیط توسعه باشند.
- **اجرا در Web Installer (گام ۴):** به‌جای فراخوانی یکجای `migrate` که ممکن است روی هاست با `max_execution_time=30s` قطع شود، سرویس `ChunkedMigrationRunner` در هر درخواست AJAX یک فایل Migration (یا حداکثر ۳ فایل سبک) را با `Migrator` اجرا می‌کند و نوار پیشرفت واقعی را برمی‌گرداند.
- **محافظت از دیتابیس غیرخالی:** پیش از اجرا، تعداد جداول موجود (`SHOW TABLES`) بررسی می‌شود. اگر `count > 0` باشد، ادامه نصب متوقف شده و از کاربر خواسته می‌شود یا دیتابیس خالی معرفی کند یا با وارد کردن عبارت تأیید صریح اجازه ادامه/پاک‌سازی دهد (بدون هرگز پاک کردن خودکار).
- **به‌روزرسانی نسخه‌های بعدی (`v1.x`):** صفحه `/admin/system/update` (مستند در `UPDATE_GUIDE.md`) فقط Migrationهای جدید را پس از گرفتن بکاپ خودکار اجرا می‌کند.

## ۳. Seederهای مجاز در Production (`EssentialSeeder`)
در بسته نهایی **هیچ داده آزمایشی (Fake/Demo)** به شکل اجباری درج **نمی‌شود** (`Rule 19`). تنها `EssentialSeeder` داده‌های پایه‌ای ضروری زیر را با `updateOrCreate` (Idempotent) درج می‌کند:
1. `RolesAndPermissionsSeeder`: سه نقش سیستمی (`admin`, `doctor`, `customer`) و کل مجوزهای ماتریس RBAC.
2. `DefaultSettingsSeeder`: تمام مقادیر پیش‌فرض ۱۹ دسته تنظیمات و White Label پایه (پتیار).
3. `DefaultTaxonomySeeder`: فهرست پایه و قابل ویرایش انواع حیوانات (سگ، گربه، پرنده، خرگوش، همستر، لاک‌پشت، سایر) و نژادهای رایج اولیه + «سایر/میکس».
4. `DefaultVisitTypesSeeder`: انواع مراجعه پایه (معاینه عمومی، واکسیناسیون، چکاپ دوره‌ای، پیگیری، جراحی/پانسمان، دندان‌پزشکی، خدمات اصلاح و شست‌وشو، سایر).
5. `DefaultClinicScheduleSeeder`: شیفت نمونه غیرفعال/پایه شنبه تا چهارشنبه `09:00-13:00` و `16:00-20:00`، پنج‌شنبه `09:00-13:00`، جمعه تعطیل (قابل ویرایش کامل توسط مدیر پس از نصب).
