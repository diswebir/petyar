# MIGRATION STRATEGY — استراتژی مایگریشن، Seed و ارتقا

نسخه: 1.0 (PLAN) — تاریخ: 2026-12-15

## 1. اصول

1. مایگریشن‌ها **کد PHP** در `database/migrations/NNNN_verb_noun.php` هستند و با `Migrator` اجرا می‌شوند (بدون نیاز به SSH).
2. هر مایگریشن **idempotent** و قابل اجرای مجدد امن است؛ اجرای مکرر آن بی‌اثر است (ثبت در جدول `migrations`).
3. ترتیب عددی `NNNN` دقیقاً ترتیب وابستگی FK را رعایت می‌کند.
4. اجرای مایگریشن از **Web Installer** (P20) و **صفحه/Endpoint ارتقا** (Admin در صورت نیاز) انجام می‌شود.
5. **هیچ مایگریشن مخرب** بدون تأیید صریح روی دیتابیس دارای داده اجرا نمی‌شود.
6. در صورت شکست، مایگریشن در `transaction` (جایی که DDL اجازه دهد) یا با ثبت وضعیت `failed` گزارش می‌شود؛ جداول InnoDB در MySQL DDL را غیرتراکنشی اجرا می‌کنند، بنابراین مایگریشن‌ها **گام‌به‌گام و مقاوم به تکرار** طراحی می‌شوند (استفاده از `CREATE TABLE IF NOT EXISTS` / بررسی existence).

## 2. قفل و هم‌زمانی

- `Migrator` پیش از اجرا یک قفل فایل (`storage/migrations.lock` با `flock`) و/یا رکورد قفل در `settings`/جدول `migrations_lock` می‌گیرد؛ درخواست هم‌زمان دوم منتظر می‌ماند یا پیام «مایگریشن در حال اجراست» می‌گیرد.
- هر مایگریشن پس از موفقیت با `batch` در جدول `migrations` ثبت می‌شود.
- وضعیت گزارش: `ran`, `skipped (already ran)`, `failed (error)`.

## 3. ترتیب و دسته‌بندی مایگریشن‌ها

| ردیف | نام | جداول/تغییر | فاز مالک |
|---|---|---|---|
| 0001 | create_migrations_table | `migrations` | P04 |
| 0002 | create_roles_permissions_tables | `roles`, `permissions`, `role_permissions` | P04 |
| 0003 | create_users_table | `users` | P04 |
| 0004 | create_settings_table | `settings` | P04 |
| 0005 | create_activity_logs_table | `activity_logs` | P04 |
| 0006 | create_permissions_matrix_tables | تکمیل Seed/ایندکس | P05 |
| 0007 | create_settings_table_extensions | (در صورت نیاز به ستون‌های نوع/گروه) | P06 |
| 0008 | extend_activity_logs_columns | دسته/ماژول/entity/status | P06 |
| 0009 | create_customers_tables | `customers`, `customer_history` | P07 |
| 0010 | create_doctor_assignments_table | `doctor_assignments` | P07 |
| 0011 | create_pet_taxonomy_tables | `pet_types`, `species`, `breeds` | P08 |
| 0012 | create_pets_tables | `pets`, `pet_photos` (+ ایندکس وضعیت) | P08 |
| 0013 | create_pet_identity_insurance_tables | `pet_identities`, `pet_insurances`, `pet_allergies` | P08 |
| 0014 | create_doctor_profiles_table | `doctor_profiles` | P09 |
| 0015 | create_clinic_schedules_table | `clinic_schedules` | P10 |
| 0016 | create_doctor_schedules_and_leaves_tables | `doctor_schedules`, `doctor_leaves` | P10 |
| 0017 | create_holidays_table | `holidays` | P10 |
| 0018 | create_appointments_tables | `recurring_appointments`, `appointments`, `appointment_history`, `slot_locks` | P11 |
| 0019 | create_medical_tables | `medical_records`, `visits`, `medical_entries`, `diseases`, `vaccination_records`, `pet_documents` | P12 |
| 0020 | create_backup_tables | `backup_records`, `backup_logs` | P18 |
| 0021 | add_performance_indexes | ایندکس‌های بهینه‌سازی | P19 |
| 0022 | create_uploaded_files_and_notifications | `uploaded_files`, `notifications` | P04/P06 (زودتر در صورت نیاز؛ ترتیب نهایی در IMPLEMENT قفل می‌شود) |

> **نکته:** `uploaded_files` ممکن است زودتر (P06 برای لوگو/براند یا P08 برای تصاویر) لازم شود؛ در IMPLEMENT، شماره مایگریشن‌ها با حفظ ترتیب وابستگی قطعی می‌شود و **پس از ایجاد تغییر نمی‌کند**. این جدول در سند «برنامه اولیه» است؛ هر جابه‌جایی در `CHANGELOG.md` ثبت می‌شود.

## 4. Seedهای پایه (ترتیب)

| Seed | محتوا | فاز |
|---|---|---|
| `RoleSeeder` | admin, doctor, customer | P04/P05 |
| `PermissionSeeder` | همه مجوزهای اتمیک `PERMISSION_MATRIX` | P05 |
| `RolePermissionSeeder` | نگاشت دقیق ماتریس به نقش‌ها | P05 |
| `DefaultSettingsSeeder` | همه کلیدهای ۱۹ دسته با پیش‌فرض‌های امن | P06 |
| `PetTaxonomySeeder` | انواع رایج (سگ، گربه، پرنده، ماهی، خرابوش، جوندگان) + گونه/نژاد نمونه | P08 |
| `IranHolidaysSeeder` | تعطیلات رسمی ایران (قابل ویرایش) | P10 |
| `DiseasesSeeder` | بیماری‌های شایع دامپزشکی نمونه | P12 |

Seedها **idempotent** هستند (بررسی وجود قبل از درج)؛ نصب‌کننده آن‌ها را پس از مایگریشن اجرا می‌کند.

## 5. نصب و ارتقا

### نصب نخست (Web Installer)
1. بررسی محیط و اتصال دیتابیس.
2. تشخیص وجود جداول قبلی: اگر دیتابیس خالی نیست، هشدار + نیاز به تأیید صریح (بدون تأیید: توقف).
3. اجرای `Migrator::run()` و سپس Seedها.
4. ایجاد حساب مدیر از ورودی کاربر (بدون رمز پیش‌فرض).
5. ثبت `installed=true` و ساخت `storage/install.lock` و `config/config.php`.
6. قفل `/install` و هدایت به `/login`.

### ارتقا (نسخه‌های بعد)
- جایگزینی فایل‌ها + اجرای مایگریشن‌های جدید از صفحه ارتقا (فقط Admin) یا اسکریپت امن با تأیید.
- پیش از ارتقا: بکاپ ایمنی خودکار (اختیاری/توصیه‌شده).
- مایگریشن‌های افزودنی (Additive) ترجیح دارند؛ تغییر ستون/جدول با مراحل سازگار به‌جلو و در صورت نیاز انتقال داده انجام می‌شود.
- Rollback: هر مایگریشن می‌تواند `down()` منطقی داشته باشد؛ اما در نسخه ۱.۰ اولویت با **پشتیبان ایمنی + بازیابی** است (به‌جای rollback خودکار در هاست مشترک).

## 6. قواعد ساختار مایگریشن

```php
return new class {
    public function up(PDO $pdo): void { /* idempotent DDL */ }
    public function down(PDO $pdo): void { /* اختیاری/با احتیاط */ }
};
```
- مایگریشن‌ها از `Database`/`PDO` تزریق‌شده استفاده می‌کنند (تست‌پذیر).
- نام فایل با شماره و توضیح؛ **نام مایگریشن یکتا و تغییرناپذیر**.
- تست‌ها: اجرای مایگریشن روی دیتابیس خالی، اجرای مجدد (idempotency)، و بررسی وجود جداول/قیود (TEST-FOUND-007/008).

## 7. سیاست سازگاری با MySQL/MariaDB

- از DDL مشترک (InnoDB, utf8mb4, Generated Columns STORED, CHECK) استفاده می‌شود.
- در صورت تفاوت MySQL 8 / MariaDB در CHECK یا Generated Column index، نسخه سازگار با هر دو انتخاب یا تفاوت در `Migrator` با feature detection مدیریت می‌شود.
- `sql_mode` پیشنهادی `STRICT_TRANS_TABLES` در نصب‌کننده بررسی می‌شود.

## 8. ریسک‌ها و کنترل

| ریسک | کنترل |
|---|---|
| شکست در میانه مایگریشن (DDL غیرتراکنشی) | مایگریشن‌های idempotent + `IF NOT EXISTS`/بررسی existence + گزارش وضعیت |
| اجرای هم‌زمان | قفل فایل/DB |
| از دست رفتن داده در ارتقا | بکاپ ایمنی پیش از ارتقا + تأیید صریح |
| ناسازگاری نام فایل با ترتیب | شماره عددی + تست ترتیب در CI (P19) |
