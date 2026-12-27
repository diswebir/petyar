# چک‌لیست اجرای فاز `P06` — تنظیمات مرکزی، White Label و زیرساخت لاگ (Core Settings & White Label)

**شناسه فاز:** `P06` | **آخرین به‌روزرسانی:** `2026-12-15` (`1405/09/24`)

## ۱. چک‌لیست ورود به فاز (Entry Gate)

- [ ] وضعیت فازهای پیش‌نیاز تأیید شده است (`P05`).
- [ ] پروتکل شروع کار `AGENTS.md` مطالعه و با وضعیت واقعی مخزن تطبیق داده شده است.
- [ ] ابهامات مسدودکننده مرتبط در `OPEN_QUESTIONS.md` تعیین تکلیف شده‌اند.
- [ ] محیط اجرایی مناسب آماده است (PHP 8.2+ / Composer / Node.js 22 / MySQL 8.0+ InnoDB).

## ۲. چک‌لیست تسک‌های اتمیک (`0 / 9` تکمیل‌شده)

- [ ] `P06-T001` — ایجاد Migration و مدل `settings` و `DefaultSettingsSeeder` (وضعیت فعلی: `NOT_STARTED`)
- [ ] `P06-T002` — پیاده‌سازی `SettingsRepository` با کش، Cast تایپ و رمزنگاری (وضعیت فعلی: `NOT_STARTED`)
- [ ] `P06-T003` — پیاده‌سازی White Label و تزریق سراسری CSS Variables (وضعیت فعلی: `NOT_STARTED`)
- [ ] `P06-T004` — پیاده‌سازی آپلود امن فایل‌های برندینگ (لوگو/Favicon/ورود) (وضعیت فعلی: `NOT_STARTED`)
- [ ] `P06-T005` — پیاده‌سازی کنترلر و صفحه تنظیمات ۱۹دسته‌ای (`ADM-18`) (وضعیت فعلی: `NOT_STARTED`)
- [ ] `P06-T006` — ایجاد Migrationها و مدل‌های `activity_logs` و `audit_logs` (وضعیت فعلی: `NOT_STARTED`)
- [ ] `P06-T007` — پیاده‌سازی `SensitiveDataSanitizer`، `ActivityLogger` و `AuditLogger` (وضعیت فعلی: `NOT_STARTED`)
- [ ] `P06-T008` — اتصال رویدادهای Auth و RBAC به لاگ‌ها (وضعیت فعلی: `NOT_STARTED`)
- [ ] `P06-T009` — پیاده‌سازی `petyar:cron-heartbeat` و نمایشگر سلامت Cron (وضعیت فعلی: `NOT_STARTED`)

## ۳. چک‌لیست خروج از فاز (Exit Gate)

- [ ] تمام `9` تسک در وضعیت `COMPLETED` هستند.
- [ ] تمام `27` تست فاز در وضعیت `PASSED` قرار دارند.
- [ ] تست‌های بازگشتی مرتبط بدون شکست عبور کرده‌اند.
- [ ] `PHASE_REVIEW.md` و `PHASE_COMPLETION_REPORT.md` تکمیل شده‌اند.
- [ ] `REQUIREMENTS_TRACEABILITY.md`، `TEST_RESULTS.md`، `PROJECT_STATE.md`، `CHANGELOG.md` و `HANDOFF.md` به‌روزرسانی شده‌اند.
