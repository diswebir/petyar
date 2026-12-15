# Database Rules — قواعد یکپارچگی، بایگانی و Audit

## 1. یکپارچگی داده

| شناسه | قاعده | پیاده‌سازی |
|---|---|---|
| DR-01 | `appointments` باید `starts_at < ends_at` و `ends_at = starts_at + visit_duration_minutes` داشته باشد | اعتبارسنجی Service + CHECK در صورت پشتیبانی |
| DR-02 | `appointment_slots` حداکثر یک ردیف برای `(doctor_id, slot_start)` | UNIQUE constraint |
| DR-03 | `pets.visit_status` فقط از `unvisited` به `visited` تغییر می‌کند (بازگشت مجاز نیست) | ServiceGuard |
| DR-04 | `insurance_records.end_date ≥ start_date` | Validation |
| DR-05 | `clinic_hours.start_time < end_time` و عدم هم‌پوشانی بازه‌های یک روز | Validation |
| DR-06 | `doctor_schedules` سازگار با `clinic_hours` (بازه مؤثر = اشتراک) | AvailabilityEngine |
| DR-07 | رکوردهای `medical_*` حذف فیزیکی نمی‌شوند | حذف FK به‌صورت RESTRICT/منطقی |
| DR-08 | `customers.mobile` یکتا در ردیف‌های غیرحذف‌شده | Index یکتای کارکردی + Validation |
| DR-09 | `pets.microchip_number` در صورت وجود یکتا | UNIQUE + Validation |
| DR-10 | `doctor_assignments`: حداکثر یک ردیف `is_primary=1 AND ended_at IS NULL` per customer | Service + قید کارکردی |
| DR-11 | نوبت فقط برای حیوان متعلق به مشتری همان نوبت | Validation/Service |
| DR-12 | تنظیمات با کلید یکتا ذخیره و تایپ‌شده خوانده شوند | SettingsRepository |

## 2. استراتژی حذف و بایگانی (Soft Delete / Archive)

| موجودیت | حذف | بایگانی | بازیابی |
|---|---|---|---|
| customers | Soft Delete | `is_active=0, archived_at` | با مجوز admin |
| pets | Soft Delete | `is_active=0` | با مجوز admin |
| doctors | Soft Delete | `is_active=0` | با مجوز admin |
| appointments | Soft Delete برای حذف منطقی؛ لغو جایگزین اصلی است | — | — |
| medical_* | نداریم؛ فقط ابطال/اصلاح با تاریخچه | — | — |
| backups | حذف فیزیکی طبق سیاست نگهداری | — | — |
| logs | پاکسازی زمان‌بندی‌شده طبق `logging.retention_days` | — | — |

قاعده `active` در یکتایی‌ها: برای `customers.mobile`، یکتایی روی ردیف‌های `deleted_at IS NULL` اعمال می‌شود (در MariaDB/MySQL با ستون تولیدشده یا ایندکس کارکردی/ترکیبی با `deleted_at` مدیریت می‌شود؛ جزئیات در P02-T005).

## 3. قواعد تراکنش

- ایجاد/تغییر/لغو نوبت، رزرو دوره‌ای، تکمیل ویزیت، تغییر وضعیت حیوان و رزرو بکاپ همگی در `DB::transaction`.
- هر عملیات چندجدولی (مثل نوبت + Historical status + Activity Log) اتمیک است.

## 4. Audit و تاریخچه

- `change_histories`: تغییرات موجودیت‌های اصلی (مشتری، حیوان، پزشک، تنظیمات) با `changed_fields` و `previous_values`.
- `activity_logs`: رویدادهای عملیاتی/امنیتی با `actor`, `event`, `subject`.
- `appointment_status_histories`: کامل بودن مسیر وضعیت نوبت.
- `medical_record_revisions`: نسخه‌های اصلاحی پرونده.

## 5. محرمانگی

- `settings.value` برای `secret` رمزنگاری‌شده (Laravel Crypt) و در UI ماسک.
- متن کامل پرونده پزشکی هرگز در `activity_logs` ذخیره نمی‌شود؛ فقط شناسه و نوع.
- رمزها با Hash قوی؛ هیچ مقدار Hashی در لاگ‌ها ثبت نمی‌شود.

## 6. کارایی و ایندکس

جزئیات در `INDEX_STRATEGY.md`. قواعد مهم:
- همه FKها ایندکس دارند.
- کوئری‌های تقویم روی `(doctor_id, starts_at)` و `(status, starts_at)`.
- گزارش‌ها از ایندکس‌های `created_at`/`starts_at`/`status` استفاده می‌کنند.

## 7. سازگاری داده هنگام Migration

- هر Migration باید برگشت‌پذیر یا با طرح بازگشت مستند باشد.
- Migrationهای داده‌ای (Data Migration) از Migrationهای ساختاری جدا می‌شوند.
- پیش از Migrationهای مخرب، بکاپ یا نسخه‌پشتیبان دیتابیس الزامی است.
