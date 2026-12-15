# چک‌لیست اجرای فاز `P18` — پشتیبان‌گیری خودکار، رمزنگاری و پیام‌رسان‌ها (Backup & Integrations)

**شناسه فاز:** `P18` | **آخرین به‌روزرسانی:** `2026-12-15` (`1405/09/24`)

## ۱. چک‌لیست ورود به فاز (Entry Gate)

- [ ] وضعیت فازهای پیش‌نیاز تأیید شده است (`P06`, `P16`).
- [ ] پروتکل شروع کار `AGENTS.md` مطالعه و با وضعیت واقعی مخزن تطبیق داده شده است.
- [ ] ابهامات مسدودکننده مرتبط در `OPEN_QUESTIONS.md` تعیین تکلیف شده‌اند.
- [ ] محیط اجرایی مناسب آماده است (PHP 8.2+ / Composer / Node.js 22 / MySQL 8.0+ InnoDB).

## ۲. چک‌لیست تسک‌های اتمیک (`0 / 11` تکمیل‌شده)

- [ ] `P18-T001` — ایجاد Migrationها و مدل‌های `backup_records` و `backup_deliveries` (وضعیت فعلی: `NOT_STARTED`)
- [ ] `P18-T002` — پیاده‌سازی موتور بکاپ دیتابیس Pure-PHP (`PurePhpSqlDumper`) (وضعیت فعلی: `NOT_STARTED`)
- [ ] `P18-T003` — پیاده‌سازی `BackupArchiveBuilder` (ZIP + `manifest.json` + انتخاب اجزا) (وضعیت فعلی: `NOT_STARTED`)
- [ ] `P18-T004` — پیاده‌سازی رمزنگاری و رمزگشایی قطعه‌ای `AES-256-GCM` (`AesGcmFileEncryptor`) (وضعیت فعلی: `NOT_STARTED`)
- [ ] `P18-T005` — پیاده‌سازی `BackupService` (دستی/خودکار) و سیاست نگهداری (`BackupRetentionService`) (وضعیت فعلی: `NOT_STARTED`)
- [ ] `P18-T006` — پیاده‌سازی دستور زمان‌بندی بکاپ خودکار (`petyar:backup-scheduled`) (وضعیت فعلی: `NOT_STARTED`)
- [ ] `P18-T007` — پیاده‌سازی کلاینت Telegram Bot و Bale Bot و تست اتصال (وضعیت فعلی: `NOT_STARTED`)
- [ ] `P18-T008` — پیاده‌سازی سرویس بازیابی ایمن (`RestoreService`) با Pre-Restore Snapshot (وضعیت فعلی: `NOT_STARTED`)
- [ ] `P18-T009` — پیاده‌سازی کنترلر و صفحه مدیریت پشتیبان‌گیری (`ADM-19`) (وضعیت فعلی: `NOT_STARTED`)
- [ ] `P18-T010` — پیاده‌سازی آپلود و بازیابی فایل بکاپ خارجی (آرشیو دانلودشده قبلی) (وضعیت فعلی: `NOT_STARTED`)
- [ ] `P18-T011` — ممیزی امنیتی کامل ماژول بکاپ و پیام‌رسان‌ها (وضعیت فعلی: `NOT_STARTED`)

## ۳. چک‌لیست خروج از فاز (Exit Gate)

- [ ] تمام `11` تسک در وضعیت `COMPLETED` هستند.
- [ ] تمام `33` تست فاز در وضعیت `PASSED` قرار دارند.
- [ ] تست‌های بازگشتی مرتبط بدون شکست عبور کرده‌اند.
- [ ] `PHASE_REVIEW.md` و `PHASE_COMPLETION_REPORT.md` تکمیل شده‌اند.
- [ ] `REQUIREMENTS_TRACEABILITY.md`، `TEST_RESULTS.md`، `PROJECT_STATE.md`، `CHANGELOG.md` و `HANDOFF.md` به‌روزرسانی شده‌اند.
