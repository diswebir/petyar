# چک‌لیست اجرای فاز `P20` — نصب‌کننده تحت وب و انتشار نهایی (Installer & Production Release)

**شناسه فاز:** `P20` | **آخرین به‌روزرسانی:** `2026-12-15` (`1405/09/24`)

## ۱. چک‌لیست ورود به فاز (Entry Gate)

- [ ] وضعیت فازهای پیش‌نیاز تأیید شده است (`P19`).
- [ ] پروتکل شروع کار `AGENTS.md` مطالعه و با وضعیت واقعی مخزن تطبیق داده شده است.
- [ ] ابهامات مسدودکننده مرتبط در `OPEN_QUESTIONS.md` تعیین تکلیف شده‌اند.
- [ ] محیط اجرایی مناسب آماده است (PHP 8.2+ / Composer / Node.js 22 / MySQL 8.0+ InnoDB).

## ۲. چک‌لیست تسک‌های اتمیک (`0 / 10` تکمیل‌شده)

- [ ] `P20-T001` — پیاده‌سازی گام ۱ و ۲ Web Installer (خوشامد + توکن نصب + بررسی محیط) (وضعیت فعلی: `NOT_STARTED`)
- [ ] `P20-T002` — پیاده‌سازی گام ۳ Web Installer (تنظیم دیتابیس، تست اتصال و نوشتن `.env`) (وضعیت فعلی: `NOT_STARTED`)
- [ ] `P20-T003` — پیاده‌سازی گام ۴ Web Installer (Migration دسته‌ای AJAX و محافظت DB غیرخالی) (وضعیت فعلی: `NOT_STARTED`)
- [ ] `P20-T004` — پیاده‌سازی گام ۵ و ۶ Web Installer (حساب مدیر بدون رمز ثابت + تنظیمات اولیه) (وضعیت فعلی: `NOT_STARTED`)
- [ ] `P20-T005` — پیاده‌سازی گام ۷ و ۸ Web Installer (بررسی نهایی، قفل `installed.lock` و حذف توکن) (وضعیت فعلی: `NOT_STARTED`)
- [ ] `P20-T006` — تکمیل اسکریپت بیلد و تولید `dist/Veterinary-Management-v1.0.0-cPanel.zip` (وضعیت فعلی: `NOT_STARTED`)
- [ ] `P20-T007` — تست نصب روی محیط پاک شبیه‌سازی‌شده cPanel (بدون SSH و `exec`) (وضعیت فعلی: `NOT_STARTED`)
- [ ] `P20-T008` — تست بکاپ و بازیابی روی محیط تازه‌نصب‌شده (وضعیت فعلی: `NOT_STARTED`)
- [ ] `P20-T009` — نهایی‌سازی مستندات انتشار، `RELEASE_NOTES.md` و `RELEASE_CHECKLIST.md` (وضعیت فعلی: `NOT_STARTED`)
- [ ] `P20-T010` — به‌روزرسانی نهایی `PROJECT_STATE.md`، `HANDOFF.md` و تحویل نسخه `v1.0.0` (وضعیت فعلی: `NOT_STARTED`)

## ۳. چک‌لیست خروج از فاز (Exit Gate)

- [ ] تمام `10` تسک در وضعیت `COMPLETED` هستند.
- [ ] تمام `30` تست فاز در وضعیت `PASSED` قرار دارند.
- [ ] تست‌های بازگشتی مرتبط بدون شکست عبور کرده‌اند.
- [ ] `PHASE_REVIEW.md` و `PHASE_COMPLETION_REPORT.md` تکمیل شده‌اند.
- [ ] `REQUIREMENTS_TRACEABILITY.md`، `TEST_RESULTS.md`، `PROJECT_STATE.md`، `CHANGELOG.md` و `HANDOFF.md` به‌روزرسانی شده‌اند.
