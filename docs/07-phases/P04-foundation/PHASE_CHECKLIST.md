# چک‌لیست اجرای فاز `P04` — زیرساخت پروژه و اثبات نصب cPanel (Foundation & Installation Proof)

**شناسه فاز:** `P04` | **آخرین به‌روزرسانی:** `2026-12-15` (`1405/09/24`)

## ۱. چک‌لیست ورود به فاز (Entry Gate)

- [ ] وضعیت فازهای پیش‌نیاز تأیید شده است (`P00`, `P01`, `P02`, `P03`).
- [ ] پروتکل شروع کار `AGENTS.md` مطالعه و با وضعیت واقعی مخزن تطبیق داده شده است.
- [ ] ابهامات مسدودکننده مرتبط در `OPEN_QUESTIONS.md` تعیین تکلیف شده‌اند.
- [ ] محیط اجرایی مناسب آماده است (PHP 8.2+ / Composer / Node.js 22 / MySQL 8.0+ InnoDB).

## ۲. چک‌لیست تسک‌های اتمیک (`0 / 10` تکمیل‌شده)

- [ ] `P04-T001` — راه‌اندازی اسکلت Laravel 12 و ثبت ماژول‌های `app/Modules/` (وضعیت فعلی: `NOT_STARTED`)
- [ ] `P04-T002` — پیکربندی محیط، `database` session/cache و منطقه زمانی پایه (وضعیت فعلی: `NOT_STARTED`)
- [ ] `P04-T003` — راه‌اندازی Vite، Tailwind CSS (RTL)، Alpine.js و Assetهای Self-Hosted (وضعیت فعلی: `NOT_STARTED`)
- [ ] `P04-T004` — پیاده‌سازی ۴ Layout پایه و ۲۳ کامپوننت Blade (وضعیت فعلی: `NOT_STARTED`)
- [ ] `P04-T005` — پیاده‌سازی مدیریت خطای متمرکز، `correlation_id` و صفحات خطا (`SHD-02`) (وضعیت فعلی: `NOT_STARTED`)
- [ ] `P04-T006` — پیاده‌سازی هدرهای امنیتی و `.htaccess` / `robots.txt` (وضعیت فعلی: `NOT_STARTED`)
- [ ] `P04-T007` — پیاده‌سازی جداول فایل/اعلان و `PrivateStorageService` (وضعیت فعلی: `NOT_STARTED`)
- [ ] `P04-T008` — پیاده‌سازی `SequenceCodeGenerator` و `NotificationService` (وضعیت فعلی: `NOT_STARTED`)
- [ ] `P04-T009` — اثبات اولیه نصب دوپوشه‌ای cPanel (Proof of Concept) (وضعیت فعلی: `NOT_STARTED`)
- [ ] `P04-T010` — پیکربندی محیط تست خودکار (Pest + Playwright + Pint) (وضعیت فعلی: `NOT_STARTED`)

## ۳. چک‌لیست خروج از فاز (Exit Gate)

- [ ] تمام `10` تسک در وضعیت `COMPLETED` هستند.
- [ ] تمام `30` تست فاز در وضعیت `PASSED` قرار دارند.
- [ ] تست‌های بازگشتی مرتبط بدون شکست عبور کرده‌اند.
- [ ] `PHASE_REVIEW.md` و `PHASE_COMPLETION_REPORT.md` تکمیل شده‌اند.
- [ ] `REQUIREMENTS_TRACEABILITY.md`، `TEST_RESULTS.md`، `PROJECT_STATE.md`، `CHANGELOG.md` و `HANDOFF.md` به‌روزرسانی شده‌اند.
