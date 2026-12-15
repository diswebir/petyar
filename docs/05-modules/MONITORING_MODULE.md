# Monitoring Module — ماژول مانیتورینگ و Audit (FR-005)

## 1. انواع لاگ
`activity`, `authentication`, `audit`, `system`, `error`, `booking`, `backup` (ستون `category` در `activity_logs` + جدول `error_logs`).

## 2. ActivityLogger
- API: `ActivityLogger::log(category, event, module, subject?, old?, new?, description?)`.
- ماسک داده حساس: کلیدهای `password`, `token`, `secret`, `bot_token`, و متن پرونده پزشکی حذف/redact می‌شوند.
- Active actor از Auth، IP و User-Agent از Request.
- ثبت رویدادها از طریق Eventهای دامنه و/یا فراخوانی مستقیم در Serviceها.

## 3. فیلترها و UI
- فیلتر: دسته، رویداد، ماژول، کاربر/نقش، بازه، وضعیت، شناسه رکورد (`subject_type`,`subject_id`)، جست‌وجوی متنی در description.
- نماها: روند فعالیت پزشکان/مشتریان به‌صورت جداگانه (گزارش‌های مبتنی بر actor_role).
- خروجی CSV (در صورت مجوز).

## 4. سیاست نگهداری
- `logging.retention_days` (پیش‌فرض ۱۸۰).
- `LogRetentionService::prune()` در زمان‌بندی روزانه: حذف رکوردهای قدیمی‌تر (به‌صورت batch).
- امکان بایگانی اختیاری (خروجی قبل از حذف) در نسخه بعد.

## 5. Error Logging
- Handler سراسری خطاهای غیرمنتظره: ثبت در `error_logs` با context ماسک‌شده + نمایش پیام عمومی.
- خطاهای دامنه‌ای (تداخل/محدودیت) به‌عنوان `booking`/`activity` با سطح info.

## 6. تست‌ها
TEST-LOG-001..006 (ثبت رویدادها، عدم ثبت داده حساس، فیلترها، پاکسازی طبق سیاست، خروجی، دسترسی فقط مدیر).
