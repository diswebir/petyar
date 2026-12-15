# CHANGELOG

تمام تغییرات مهم پروژه در این فایل ثبت می‌شود. قالب بر پایه Keep a Changelog و نسخه‌بندی معنایی (SemVer) برای نسخه محصول است؛ نسخه‌های مستندات با پیشوند `plan-`/`docs-` مشخص می‌شوند.

## [0.1.0-plan] — 2026-12-15

### Added

- فایل‌های کنترل پروژه در ریشه: `MASTER_PROMPT.md` (متن کامل پرامپت کارفرما به‌عنوان Single Source of Truth)، `AGENTS.md`، `PROJECT_STATE.md`، `HANDOFF.md`، `CHANGELOG.md`، `README.md`.
- `docs/00-overview/` — نمای کلی محصول، دامنه، اهداف، فرضیات (A-01 تا A-18)، سؤالات باز (Q-01 تا Q-15)، ثبت ریسک‌ها (R-01 تا R-18).
- `docs/01-requirements/` — PRD، نیازمندی‌های عملکردی FR-001 تا FR-027 و FR-028/FR-029 تکمیلی، NFR-001 تا NFR-018، قوانین تجاری BR-01 تا BR-45، داستان‌های کاربری سه نقش، معیارهای پذیرش، ماتریس ردیابی.
- `docs/02-architecture/` (۸ سند) — معماری سیستم، پشته فناوری، معماری ۱۲ ماژول، ساختار پروژه، سیاست دسترسی‌ها (`USER_ACCESS_AND_POLICIES.md` — سند افزوده)، Permission Matrix، مدیریت خطا، ADR-001 تا ADR-012.
- `docs/03-database/` — ERD، Database Schema (۲۹ جدول اصلی + جداول کمکی)، Data Dictionary، قواعد یکپارچگی و ضدتداخل، استراتژی ایندکس، استراتژی Migration.
- `docs/04-ui-ux/` (۱۳ سند) — Design System، کتابخانه ۳۰ کامپوننت، رنگ، تایپوگرافی، Sitemap (۸۶ شناسه صفحه)، User Flows، قواعد Responsive، مستندات صفحات پنل‌های مدیریت (۴۴ صفحه)/پزشک (۱۵)/مشتری (۱۱).
- `docs/05-modules/` — ۱۲ مستند ماژول: AUTHENTICATION، CUSTOMER، PET، DOCTOR، MEDICAL، BOOKING_ENGINE، CALENDAR_ENGINE، REPORTING_ENGINE، MONITORING، SETTINGS، BACKUP، DASHBOARD_METRICS.
- `docs/06-testing/` — استراتژی تست، برنامه تست اصلی، داده تست، محیط تست، تست‌های Regression، پوشش، نتایج (همه NOT_RUN).
- `docs/07-phases/` — ROADMAP (۲۱ فاز)، DEPENDENCY_MAP، MASTER_TASK_LIST (۱۰۷ تسک اتمیک)، و برای هر فاز: ۱۰ سند فاز + سند هر تسک (۱۰۷) + سند تست هر تسک (۱۰۷).
- `docs/08-deployment/` (۷ سند) — پیش‌نیازهای سرور، راهنمای نصب cPanel، Web Installer، Cron، Backup/Restore، Update، Troubleshooting.
- `docs/09-release/` (۵ سند) — Release Checklist، Final QA Report (PENDING)، Known Limitations، Release Notes (برنامه)، Security Review (طراحی).

### Changed (پس از بازبینی درون‌سندی PLAN)

- یکسان‌سازی مدل زمان: لحظه‌ها UTC؛ `DATE`ها روز محلی Asia/Tehran؛ `TIME`ها محلی (A-16، BR-44، `DATABASE_RULES.md`).
- اصلاح جمع تست‌های `PROJECT_STATE.md` (اکنون ۲۴۰ منطبق با `MASTER_TEST_PLAN.md`) و به‌روزرسانی جدول تصمیم‌ها به Q-01..Q-15.
- اصلاح اعداد Sitemap (۸۶ شناسه صفحه) و همگام‌سازی ارجاع‌های Q در اسناد ماژول.
- تکمیل `README.md` (در نسخه قبلی فایل خالی مانده بود) و همگام‌سازی ادعاهای HANDOFF/CHANGELOG با فایل‌های واقعی.
- افزودن سند `USER_ACCESS_AND_POLICIES.md` به `docs/02-architecture/` (۸ سند به‌جای ۷ سند برنامه اولیه).

### Notices

- در این نسخه هیچ کد محصول، تست اجرایی یا فایل انتشار تولید نشده است (MODE = PLAN).
- هیچ تستی اجرا نشده و وضعیت همه تست‌ها `NOT_RUN` است.
- سازگاری با هاست واقعی cPanel تست نشده و ادعای `VERIFIED` برای آن وجود ندارد.
