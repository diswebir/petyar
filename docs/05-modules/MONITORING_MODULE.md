# طراحی ماژول مانیتورینگ و ممیزی (`MOD-09` — Monitoring & Audit)

**شناسه سند:** `DOC-MOD-009` | **نیازمندی‌ها:** `FR-005` | **فاز:** `P06` (زیرساخت), `P16` (UI و نگهداری) | **جداول مالک:** `activity_logs`, `audit_logs`

## ۱. پوشش ۷ نوع لاگ
| نوع لاگ در Master Prompt | محل ذخیره | رویدادهای نمونه |
|---|---|---|
| System Logs | `activity_logs` (`channel='system'`) | نصب، اجرای Cron، پاک‌سازی لاگ، تغییر حالت نگهداری |
| Activity Logs | `activity_logs` (`channel='activity'`) | ایجاد/ویرایش/بایگانی مشتری، حیوان، پزشک، مدرک، پرونده |
| Authentication Logs | `activity_logs` (`channel='auth'`) | ورود موفق/ناموفق، خروج، قفل موقت، تغییر رمز، خطای `403`، بلاک IP |
| Audit Logs | `audit_logs` | Diff قبل/بعد (JSON) تغییرات رکوردهای حساس، مجوزها و تنظیمات |
| Error Logs | `activity_logs` (`channel='error'`) | خطاهای `500`، استثناهای DB/فایل با `correlation_id` (بدون Stack Trace حساس) |
| Booking Logs | `activity_logs` (`channel='booking'`) | ثبت نوبت، تداخل `409`، تأیید/رد/لغو/تکمیل/عدم حضور/انقضا، سری دوره‌ای |
| Backup Logs | `activity_logs` (`channel='backup'`) | شروع/پایان/شکست بکاپ، بازیابی، ارسال به تلگرام/بله، حذف نسخه قدیمی |

## ۲. پاک‌سازی اطلاعات حساس (`SensitiveDataSanitizer`)
فیلتر بازگشتی (Recursive) روی `context`، `old_values` و `new_values`:
- کلیدهای ممنوعه (Case-Insensitive / Substring match): `password`, `passwd`, `secret`, `token`, `bot_token`, `api_key`, `recovery_key`, `cookie`, `authorization`, `internal_doctor_note`, `content`, `chief_complaint`, `examination_summary`, `diagnosis`, `national_code` (ماسک به `***1234`).
- برای فیلدهای `settings` با `is_encrypted = 1`، مقدار در `audit_logs` صرفاً `"[ENCRYPTED_VALUE_CHANGED]"` ثبت می‌شود.

## ۳. فیلترهای ۱۱گانه و نمای تفکیکی
صفحه `ADM-17` از تمام ۱۱ فیلتر پشتیبانی می‌کند: مشتری، پزشک، مدیر، نوع نقش، نوع عملیات، نوع رویداد/کانال، بازه زمانی شمسی، وضعیت (`success`/`failed`/`denied`)، ماژول، شناسه رکورد مرتبط و جست‌وجوی متنی.
همچنین دو تب اختصاصی برای **روند فعالیت پزشکان** (تایم‌لاین و شمارش عملیات هر پزشک) و **روند فعالیت مشتریان** (ورودها، افزودن حیوان، رزرو و لغو) فراهم است.

## ۴. سیاست نگهداری و پاک‌سازی
- دستور `php artisan petyar:prune-logs` (اجرای روزانه در Cron ساعت `03:30`):
  - حذف رکوردهای `activity_logs` قدیمی‌تر از `logging.retention_days` (پیش‌فرض `180` روز؛ قبل از حذف در صورت `logging.archive_before_prune = true` خروجی JSONL فشرده `.gz` در `storage/app/backups/log-archives/` ذخیره می‌شود).
  - حذف `audit_logs` قدیمی‌تر از `logging.audit_retention_days` (پیش‌فرض `365` روز؛ `0` = نگهداری دائمی).
