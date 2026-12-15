# Migration Strategy — استراتژی Migration

## 1. اهداف

- ساخت و به‌روزرسانی ساختار دیتابیس **بدون SSH و بدون دستور دستی** از طریق Migrationهای داخلی و Web Installer.
- قابلیت نصب تازه (Install) و به‌روزرسانی نسخه (Upgrade) به‌صورت کنترل‌شده و قابل ردیابی.

## 2. ابزار

- **نصب تازه**: Web Installer در مرحله «Database Installation» ساختار و Migrationهای پایه را از طریق `InstallationManager` اجرا می‌کند.
- **به‌روزرسانی**: صفحه/دستور مدیریتی «به‌روزرسانی دیتابیس» (فقط admin) که Migrationهای جدید را اجرا می‌کند (نسخه‌های اجراشده در جدول `schema_migrations`/`migrations` Laravel ثبت می‌شوند).
- **Cron (اختیاری)**: می‌تواند `migrate --force` را در صورت نبود Migration دستی اجرا نکند؛ Migration فقط با تأیید مدیر.

## 3. اصول Migration

1. هر Migration فقط یک تغییر ساختاری/داده‌ای منطقی.
2. نام‌گذاری با تاریخ و توضیح: `2026_01_05_000001_create_customers_table.php`.
3. برگشت‌پذیری: هر `up()` با `down()` معنادار یا مستند «غیرقابل برگشت».
4. Migrationهای مخرب (Drop/تغییر نوع) فقط پس از بکاپ خودکار.
5. هیچ Migrationی داده حساس یا Secret ندارد.
6. Migrationهای داده (Seed/Backfill) از ساختاری جدا و idempotent هستند.
7. در صورت وجود داده قبلی هنگام نصب، بدون تأیید صریح کارفرما/مدیر، Migration مخرب اجرا نمی‌شود (BR-36).

## 4. ترتیب Migrationهای پایه (برنامه‌ریزی‌شده)

| مرحله | Migrationها |
|---|---|
| M01 | roles, permissions, role_permissions |
| M02 | users, sessions, login_attempts, password_reset_tokens |
| M03 | pet_types, pet_breeds |
| M04 | customers, doctors, doctor_assignments |
| M05 | pets, pet_documents, insurance_records, uploaded_files |
| M06 | clinic_hours, doctor_schedules, doctor_leaves, holidays, schedule_exceptions |
| M07 | appointment_types, recurring_schedules, appointments, appointment_slots, appointment_status_histories |
| M08 | visits, medical_record_entries, diseases, allergies, vaccinations, medical_record_revisions |
| M09 | settings, change_histories, notifications |
| M10 | activity_logs, error_logs, backup_records, schedule_runs, jobs |

## 5. Seederهای پایه (بدون داده نمایشی اجباری در نهایی)

- نقش‌ها و مجوزهای پایه + نقش‌های سیستمی.
- تنظیمات پیش‌فرض (از `SettingsRegistry`).
- انواع مراجعه پیش‌فرض (اختیاری).
- **داده نمایشی/آزمایشی فقط در محیط توسعه و با Seeder اختیاری** ساخته می‌شود و در بسته نهایی اجباری نیست (قاعده ۱۹ Master Prompt).

## 6. مدیریت خطا در Migration

- هر Migration در تراکنش (در صورت پشتیبانی موتور) و با ثبت در `schedule_runs`/لاگ اجرا ثبت می‌شود.
- خطا با پیام قابل‌فهم به مدیر گزارش و ادامه Migration متوقف می‌شود.
- در نصب، در صورت شکست مرحله دیتابیس، نصب‌کننده امکان «تلاش مجدد» یا «بازگشت به مرحله قبل» را فراهم می‌کند.

## 7. سازگاری نسخه‌ها

- نسخه اسکیما در `settings` یا فایل نسخه (`app_version`) ثبت و Web Installer نسخه را بررسی می‌کند.
- به‌روزرسانی نسخه بزرگ بدون Migration سازگار باید در `RELEASE_NOTES.md` و `UPDATE_GUIDE.md` مستند شود.
