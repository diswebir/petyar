# اهداف فاز `P18` — پشتیبان‌گیری خودکار، رمزنگاری و پیام‌رسان‌ها (Backup & Integrations)

**شناسه فاز:** `P18` | **وضعیت:** `NOT_STARTED`

## ۱. هدف کلان فاز

پیاده‌سازی بکاپ Pure-PHP PDO (بدون `mysqldump`/`exec`)، آرشیو ZIP با `manifest.json`، رمزنگاری `AES-256-GCM`، زمان‌بندی cPanel Cron، نگهداری نسخه‌ها، بازیابی ایمن و اتصال Telegram/Bale.

## ۲. اهداف قابل اندازه‌گیری به تفکیک تسک

1. **P18-T001 — ایجاد Migrationها و مدل‌های `backup_records` و `backup_deliveries`:** ساخت `TBL-39` و `TBL-40` با `checksum_sha256`، `trigger_type`، `is_encrypted` و `destination_masked`.
2. **P18-T002 — پیاده‌سازی موتور بکاپ دیتابیس Pure-PHP (`PurePhpSqlDumper`):** تولید فایل `database.sql` کاملاً با PDO و بدون `exec()` یا `mysqldump`، به صورت Chunked (`500` ردیف) با حذف داده‌های موقت `sessions`/`cache`/`cache_locks` (حفظ ساختارشان).
3. **P18-T003 — پیاده‌سازی `BackupArchiveBuilder` (ZIP + `manifest.json` + انتخاب اجزا):** تجمیع انتخابی دیتابیس، فایل‌های آپلودشده/تصاویر/مدارک (`storage/app/private/`)، برندینگ و تنظیمات در آرشیو ZIP با `ZipArchive` و `manifest.json` و `SHA-256`.
4. **P18-T004 — پیاده‌سازی رمزنگاری و رمزگشایی قطعه‌ای `AES-256-GCM` (`AesGcmFileEncryptor`):** رمزنگاری/رمزگشایی فایل‌های حجیم به صورت Chunked (`1MB`) با هدر `PTYRENC1`، `salt` تصادفی ۳۲ بایتی، `PBKDF2-HMAC-SHA256` (`100k`) و کلید بازیابی.
5. **P18-T005 — پیاده‌سازی `BackupService` (دستی/خودکار) و سیاست نگهداری (`BackupRetentionService`):** ارکستراسیون کامل اجرای بکاپ (ایجاد رکورد `running` → Dump → ZIP → رمزنگاری اختیاری → `SHA-256` → `completed` → پاک‌سازی قدیمی‌ها → لاگ `backup`).
6. **P18-T006 — پیاده‌سازی دستور زمان‌بندی بکاپ خودکار (`petyar:backup-scheduled`):** بررسی دوره (`disabled`/`daily`/`weekly`/`monthly`) و ساعت اجرا (`Asia/Tehran`) با قفل `withoutOverlapping()` و اجرا فقط یک بار در هر موعد.
7. **P18-T007 — پیاده‌سازی کلاینت Telegram Bot و Bale Bot و تست اتصال:** ساخت `MessengerDeliveryService` با پشتیبانی `api.telegram.org` و `tapi.bale.ai`، تست اتصال (`getMe` + پیام تست)، رمزنگاری اجباری، چک سقف `50MB` و حفظ نسخه محلی در خطا.
8. **P18-T008 — پیاده‌سازی سرویس بازیابی ایمن (`RestoreService`) با Pre-Restore Snapshot:** پیاده‌سازی بازیابی کامل دیتابیس و فایل‌ها با `SHA-256` check، رمزگشایی (در صورت `.enc`)، فعال‌سازی Maintenance Mode، گرفتن بکاپ ایمنی `pre_restore` و بازگشت خودکار در خطا.
9. **P18-T009 — پیاده‌سازی کنترلر و صفحه مدیریت پشتیبان‌گیری (`ADM-19`):** ساخت `Admin\BackupController` و `ADM-19` با ۳ تب (نسخه‌ها، زمان‌بندی/نگهداری/دستور Cron، تلگرام و بله)، دکمه‌های ساخت/بررسی/دانلود/ارسال مجدد/بازیابی و Modal تأیید رمز مجدد.
10. **P18-T010 — پیاده‌سازی آپلود و بازیابی فایل بکاپ خارجی (آرشیو دانلودشده قبلی):** امکان آپلود فایل `.zip` یا `.enc` دانلودشده قبلی (مثلاً از تلگرام/بله) در `ADM-19` برای بررسی و بازیابی ایمن.
11. **P18-T011 — ممیزی امنیتی کامل ماژول بکاپ و پیام‌رسان‌ها:** بررسی مستقل عدم دسترسی مستقیم وب به `storage/app/backups/`، عدم وجود کلید در لاگ‌ها و اطمینان از کارکرد با `exec()` غیرفعال.

## ۳. شاخص کلیدی موفقیت (KPI خروج از فاز)

- تکمیل و عبور از DoD برای تمام `11` تسک اتمیک (`100%`).
- عبور موفق تمام `33` تست طراحی‌شده (`0` شکست، `0` رگرسیون).
- انطباق کامل با محدودیت‌های cPanel، سیاست `Default-Deny`، تاریخ شمسی/میلادی و قوانین `AGENTS.md`.
- ثبت شواهد واقعی اجرا و به‌روزرسانی `PROJECT_STATE.md`، `HANDOFF.md` و `REQUIREMENTS_TRACEABILITY.md`.
