# Agent Handoff

## Last Completed Work

تکمیل کامل **MODE = PLAN** برای پروژه Petyar (سامانه مدیریت کلینیک دامپزشکی و پت‌شاپ) روی شاخه `arena/53a52f58-petyar` (بر پایه `1e458b3` از `main`).

مستندات واقعی زیر ساخته شده‌اند:

- فایل‌های ریشه: `MASTER_PROMPT.md` (متن کامل پرامپت کارفرما)، `AGENTS.md`، `PROJECT_STATE.md`، `HANDOFF.md`، `CHANGELOG.md`، `README.md`
- `docs/` با ۴۹۸ فایل (۴۲۷ فایل تولیدی در `07-phases` + ۱ فایل ماتریس ردیابی = ۴۲۸ فایل تولیدی، و ۷۰ سند دست‌نویس):
  - `00-overview/` — نمای کلی، دامنه، اهداف، فرضیات، سؤالات باز، ریسک‌ها
  - `01-requirements/` — PRD، FR، NFR، قوانین تجاری، داستان‌های کاربری، معیارهای پذیرش، ماتریس ردیابی (۷ فایل)
  - `02-architecture/` — معماری سیستم، پشته فناوری، معماری ماژول‌ها، ساختار پروژه، Permission Matrix، سیاست دسترسی‌ها (`USER_ACCESS_AND_POLICIES.md`)، مدیریت خطا، ADRها
  - `03-database/` — ERD، Schema، Data Dictionary، قوانین دیتابیس، ایندکس‌ها، مایگریشن
  - `04-ui-ux/` — Design System، کتابخانه کامپوننت، رنگ، تایپوگرافی، Sitemap، User Flows، Responsive و صفحات سه پنل
  - `05-modules/` — ۱۲ مستند ماژول (شامل `DASHBOARD_METRICS.md`)
  - `06-testing/` — استراتژی تست، برنامه تست، داده تست، محیط تست، Regression، پوشش، نتایج
  - `07-phases/` — ROADMAP، DEPENDENCY_MAP، MASTER_TASK_LIST و ۲۱ پوشه فاز با ۱۰ فایل فاز + `tasks/` (۱۰۷ سند) + `tests/` (۱۰۷ سند)
  - `08-deployment/` — پیش‌نیاز سرور، نصب cPanel، نصب‌کننده وب، Cron، بکاپ/بازیابی، به‌روزرسانی، عیب‌یابی
  - `09-release/` — چک‌لیست انتشار، گزارش QA نهایی، محدودیت‌های شناخته‌شده، یادداشت انتشار، بازبینی امنیتی

## Current Task

**هیچ تسک اجرایی در جریان نیست.** وضعیت پروژه `PLAN` است و همه ۱۰۷ تسک `NOT_STARTED` هستند (به‌جز `P00-T001` که به‌عنوان نخستین تسک در صف تأیید، در فایل خود `READY` علامت خورده است).

## Files Created

- `MASTER_PROMPT.md`, `AGENTS.md`, `PROJECT_STATE.md`, `HANDOFF.md`, `CHANGELOG.md`, `README.md`
- کل ساختار `docs/` طبق فهرست بالا (۴۹۸ فایل در `docs/`: ۴۲۸ تولیدی + ۷۰ دست‌نویس)

## Files Modified

- `README.md` (در ابتدا خالی بود؛ اکنون نوشته شده و کامل است)

## Database Changes

هیچ تغییری اجرا نشده است. طراحی پیشنهادی در `docs/03-database/` شامل ۲۹ جدول اصلی و جداول کمکی (migrationها، slot_locks، uploaded_files، auth_logs، error_logs، backup_logs، pet_allergies، vaccination_records، pet_documents، pet_photos) مستند شده است.

## Tests Written

- ۲۴۰ تست در مستندات طراحی شده‌اند (۲۰۲ رفتاری/اجرایی + ۳۸ CHECKLIST).
- **کد تستی هنوز نوشته نشده است** (طبیعی در PLAN؛ کد تست‌ها در فاز IMPLEMENT در پوشه `tests/` پروژه ایجاد می‌شود).

## Tests Executed

هیچ تستی اجرا نشده است. دلیل: PLAN فقط برنامه‌ریزی است و کد محصول/تست وجود ندارد؛ همچنین PHP/MySQL در محیط فعلی نصب نیست.

## Test Results

جمع‌بندی: Total=240, Passed=0, Failed=0, Not Run=240, Blocked=0. منبع: `docs/06-testing/TEST_RESULTS.md`.

## Unresolved Issues

- تصمیم‌های Q-01 تا Q-15 در `docs/00-overview/OPEN_QUESTIONS.md` نیازمند تأیید کارفرما هستند (با پیش‌فرض‌های ثبت‌شده).
- سازگاری با cPanel فقط طراحی/شبیه‌سازی شده و روی هاست واقعی تست نشده است.
- محیط sandbox فعلی PHP و MySQL ندارد؛ در IMPLEMENT باید فراهم شود.

## Important Decisions

- **ADR-001:** پشته: PHP 8.1+، MySQL/MariaDB InnoDB، Modular Monolith، بدون فریم‌ورک سنگین؛ Composer فقط برای dev و vendor بسته‌بندی‌شده در انتشار.
- **ADR-002:** معماری لایه‌ای: Controller → Service → Repository → PDO؛ ماژول‌های دامنه با Service API.
- **ADR-003:** احراز هویت Session-based + RBAC deny-by-default + Policy در Backend.
- **ADR-004:** تقویم شمسی با کتابخانه داخلی `JalaliDate` (بدون وابستگی خارجی runtime)، ذخیره میلادی.
- **ADR-005:** شناسه‌ها: `BIGINT UNSIGNED AUTO_INCREMENT` داخلی + کدهای نمایشی (`customer_code`, `pet_code`, `appointment.code`).
- **ADR-006:** ضدتداخل رزرو با دو لایه: قفل ردیف تراکنشی (`SELECT ... FOR UPDATE` روی `slot_locks`) + قید یکتایی نوبت فعال.
- **ADR-007:** رزرو دوره‌ای بر مبنای تقویم شمسی.
- **ADR-008:** PDF فارسی با موتور سازگار RTL (ارزیابی در P17؛ پیشنهاد mPDF/dompdf با فونت Vazirmatn) — نهایی‌شدن در تسک P17.
- **ADR-009:** دارایی‌ها با Tailwind CLI + esbuild در توسعه و خروجی کامپایل‌شده در بسته؛ بدون CDN.
- **ADR-010:** فهرست‌های دامنه (نوع/گونه/نژاد، بیماری، تنظیمات) در دیتابیس، نه ثابت‌های کد.

- **ADR-011:** آپلودها خارج از وب‌روت ذخیره و از طریق Endpoint احراز هویت‌شده/Policy‌دار ارائه می‌شوند.
- **ADR-012:** دسترسی پزشک بر پایه اختصاصی‌بودن مشتری/ویزیت‌کننده/ارجاع (Scope) و تاریخچه انتساب است؛ پزشک قبلی فقط خواندن سوابق تاریخی دارد (A-13).

جزئیات در `docs/02-architecture/ARCHITECTURE_DECISIONS.md`.

## PLAN Invariants (برای Agent بعدی)

- لحظه‌ها UTC؛ `DATE`ها روز محلی Asia/Tehran؛ `TIME`ها محلی (A-16/BR-44).
- ضدتداخل رزرو: `slot_locks` + بازخوانی هم‌پوشانی در تراکنش + `UNIQUE(doctor_id, start_at, active_flag)`؛ `appointment_date` محاسبه‌شده در سرویس.
- وضعیت نوبت: pending → confirmed → in_progress → completed؛ پایانی‌ها: cancelled/rejected/no_show/expired؛ فقط pending → expired (Cron).
- وضعیت حیوان فقط از `VisitService::complete` به Visited می‌رود؛ سقف unvisited پیش‌فرض ۳ (تنظیمات).
- فهرست ۱۷ گزارش و ۱۹ دسته تنظیمات در `REPORTING_ENGINE.md`/`SETTINGS_MODULE.md` (پیشنهادی، قابل تنظیم در بازبینی).
- Sitemap: ۸۶ شناسه صفحه (مدیر ۴۴، پزشک ۱۵، مشتری ۱۱، عمومی/نصب ۱۶).
- تست‌ها: ۲۴۰ (۲۰۲ اجرایی + ۳۸ CHECKLIST)؛ همه `NOT_RUN`.
- هرگز فایل‌های تولیدی `docs/07-phases/*` و `REQUIREMENTS_TRACEABILITY.md` را دستی ویرایش نکنید؛ منبع تولید در `/tmp/plan_gen` (ممکن است از بین برود — در آن صورت ترتیب شناسه‌ها در `MASTER_TASK_LIST.md` است).

## Remaining Work

- تأیید PLAN توسط کارفرما.
- اجرای فازهای P00 تا P20 به ترتیب وابستگی (`docs/07-phases/DEPENDENCY_MAP.md`).
- نقطه شروع پیشنهادی IMPLEMENT: `P04-T001` (اسکلت پروژه) پس از تأیید و بازبینی کوتاه خروجی PLAN.

## Next Exact Action

1. کارفرما `OPEN_QUESTIONS.md` را بررسی و تصمیم‌ها را تأیید کند.
2. با پیام `MODE = IMPLEMENT`، Agent فایل‌های `MASTER_PROMPT.md`, `AGENTS.md`, `PROJECT_STATE.md`, `HANDOFF.md`, `CHANGELOG.md`, `ROADMAP.md`, `REQUIREMENTS_TRACEABILITY.md` و سپس `docs/07-phases/P04-foundation/tasks/P04-T001.md` و `tests/P04-T001-TESTS.md` را بخواند.
3. محیط PHP 8.1+ و MySQL/MariaDB را فراهم کند و `TEST_ENVIRONMENT.md` را به‌روزرسانی کند.
4. چرخه RED → GREEN → REFACTOR → VERIFY را برای P04-T001 آغاز کند.

## Required Files to Read

`MASTER_PROMPT.md` → `AGENTS.md` → `PROJECT_STATE.md` → `HANDOFF.md` → `CHANGELOG.md` → `docs/07-phases/ROADMAP.md` → `docs/01-requirements/REQUIREMENTS_TRACEABILITY.md` → `docs/07-phases/P04-foundation/PHASE_OVERVIEW.md` → `docs/07-phases/P04-foundation/tasks/P04-T001.md` → `docs/07-phases/P04-foundation/tests/P04-T001-TESTS.md` → `docs/06-testing/TEST_ENVIRONMENT.md`

## Warnings and Limitations

- این PLAN بر پایه خواندن کامل `MASTER_PROMPT.md` و فرضیات ثبت‌شده است؛ تصمیم‌های پیش‌فرض تا تأیید کارفرما نهایی نیستند.
- «تست‌شده» فقط با خروجی واقعی ابزار تست معتبر است؛ هیچ ادعای PASSED تا زمان اجرا پذیرفته نیست.
- تست روی هاست واقعی cPanel انجام نشده؛ گزارش نهایی باید این شکاف را صریح بیان کند.
- محیط فعلی sandbox فاقد PHP و MySQL است؛ افزونه‌های PHP موردنیاز در `docs/08-deployment/SERVER_REQUIREMENTS.md` فهرست شده‌اند.
- هر Agent بعدی باید پیش از هر تغییر، وضعیت واقعی فایل‌ها را با مستندات مقایسه و اختلاف را ثبت کند.
