# Project State

> این فایل تنها مرجع وضعیت لحظه‌ای پروژه است و پس از هر تسک/جلسه به‌روزرسانی می‌شود. اعداد این فایل باید با `docs/07-phases/MASTER_TASK_LIST.md` و `docs/06-testing/TEST_RESULTS.md` هم‌خوان باشند.

## Project Information

- Project Name: **Petyar — Veterinary Clinic & Pet Shop Management Platform**
- Current Version: **0.1.0-plan** (نسخه محصول هدف: `1.0.0`)
- Last Updated: **2026-12-15**
- Execution Mode: **PLAN (کامل‌شده — منتظر تأیید کارفرما برای ورود به IMPLEMENT)**
- Architecture Status: **طراحی‌شده (Modular Monolith، PHP 8.1+، MySQL/MariaDB، بدون نیاز به SSH/Node در runtime)**

## Current Progress

- Current Phase: **P00 — Discovery & Requirements Analysis (PLAN کامل؛ اجرای فازهای IMPLEMENT شروع نشده)**
- Current Task: **—** (در PLAN هیچ تسک پیاده‌سازی شروع نشده است؛ تسک آغازین پیشنهادی برای IMPLEMENT: `P04-T001` پس از تأیید)
- Last Completed Task: **—**
- Next Task: **منتظر تأیید کارفرما؛ سپس `P00` تا `P03` بازبینی/تأیید و `P04-T001`**
- Total Phases: **21** (P00 تا P20)
- Completed Phases: **0**
- Total Tasks: **107**
- Completed Tasks: **0**
- Failed Tasks: **0**
- Blocked Tasks: **0**
- Progress Percentage: **0%** — مبنا: `Completed Tasks / Total Tasks = 0 / 107` (در PLAN هیچ تسک اجرایی تکمیل نشده؛ مستندسازی برنامه‌ریزی پیشرفت تسک محسوب نمی‌شود)

### توزیع تسک‌ها بر اساس فاز

| Phase | Name | Tasks | Tests |
|---|---|---|---|
| P00 | Discovery & Requirements Analysis | 7 | 8 |
| P01 | Product & System Architecture | 5 | 8 |
| P02 | Database Design | 5 | 7 |
| P03 | UI/UX & Design System | 7 | 8 |
| P04 | Project Foundation & Installation Proof | 8 | 14 |
| P05 | Authentication & Authorization | 5 | 12 |
| P06 | Core Settings & White Label | 4 | 11 |
| P07 | Customer Management | 4 | 10 |
| P08 | Pet Management | 7 | 16 |
| P09 | Doctor Management | 4 | 9 |
| P10 | Calendar & Scheduling | 6 | 16 |
| P11 | Booking Engine | 8 | 27 |
| P12 | Medical Records | 4 | 11 |
| P13 | Doctor Panel | 5 | 11 |
| P14 | Customer Panel | 6 | 16 |
| P15 | Admin Dashboard | 4 | 8 |
| P16 | Monitoring & Audit | 3 | 7 |
| P17 | Reporting Engine | 3 | 10 |
| P18 | Backup & Integrations | 4 | 11 |
| P19 | Final QA & Optimization | 5 | 11 |
| P20 | Installer & Production Release | 3 | 9 |
| **Total** | | **107** | **240** |

> اعداد تست در این جدول از فایل `docs/07-phases/<phase>/PHASE_TEST_PLAN.md` استخراج شده و جمع آن ۲۴۰ تست است.

## Test Summary

- Total Tests: **240** (202 تست اجرایی/خودکار یا دستیِ رفتاری + 38 تست CHECKLIST بازبینی مستند)
- Passed: **0**
- Failed: **0**
- Not Run: **240**
- Blocked: **0**

> در PLAN هیچ تستی اجرا نشده است؛ تمامی تست‌ها `NOT_RUN` هستند. این عدد در IMPLEMENT فقط با شاهد واقعی به‌روز می‌شود.

## Pending Decisions

| ID | تصمیم | وضعیت | پیشنهاد/پیش‌فرض |
|---|---|---|---|
| Q-01 | تعداد کلینیک در هر نصب (تک‌کلینیک در برابر چندکلینیک) | PENDING | تک‌کلینیک در هر نصب (A-01) |
| Q-02 | ثبت‌نام مستقل مشتری | PENDING (تصمیم پیش‌فرض) | مشتری فقط توسط مدیر ایجاد می‌شود (A-02) |
| Q-03 | روش ورود (موبایل / نام کاربری / هر دو) | PENDING (تصمیم پیش‌فرض) | هر دو؛ موبایل به‌عنوان شناسه اصلی (A-03) |
| Q-04 | مبتنی بر IP یا محدودیت شبکه فراتر از احراز هویت | PENDING (تصمیم پیش‌فرض) | الزامی نیست؛ Rate Limit و قفل حساب فعال (A-04) |
| Q-05 | پیامک/اعلان (SMS Provider) | PENDING | خارج از دامنه MVP؛ اعلان درون‌برنامه‌ای فقط (A-05) |
| Q-06 | مدیریت مالی و پرداخت آنلاین | PENDING | خارج از دامنه MVP؛ در فاز بعد (A-06) |
| Q-07 | نسخه دقیق PHP و دیتابیس هاست | PENDING | PHP 8.1 تا 8.3، MySQL 8 / MariaDB 10.4+ (A-07) |
| Q-08 | پشتیبانی Cron Jobs و محدودیت‌های هاست | PENDING | Cron پشتیبانی می‌شود؛ اگر نبود، محدودیت شفاف مستند می‌شود (A-08) |
| Q-09 | فضای ذخیره‌سازی/آپلود هاست | PENDING | پیش‌فرض ۱۰ مگابایت برای تصویر و ۲۰ مگابایت برای مدرک، قابل تنظیم (A-09) |
| Q-10 | انتخاب فریم‌ورک PHP (Laravel بسته‌بندی‌شده در برابر هستهٔ سبک اختصاصی) | PENDING | **هسته سبک PHP 8.1+ با PDO، Composer autoload و وندور بسته‌بندی‌شده** برای کمینه‌کردن ریسک cPanel؛ مقایسه کامل در `TECHNOLOGY_STACK.md` (A-10) |
| Q-11 | تأیید شناسه FR-028 (احراز هویت/ورود) و FR-029 (نصب‌کننده) | PENDING | افزوده‌شده به‌عنوان FRهای تکمیلی با منبع صریح MASTER_PROMPT (A-11) |
| Q-12 | سیاست مرخصی/تعطیل و جابه‌جایی رخدادهای دوره‌ای | PENDING (تصمیم پیش‌فرض) | جابه‌جایی به نزدیک‌ترین اسلات آزاد با گزارش رخدادهای ردشده (A-12) |
| Q-13 | دسترسی پزشک قبلی پس از تغییر پزشک | PENDING (تصمیم پیش‌فرض) | دسترسی خواندنی سوابق تاریخی؛ بدون امکان ویرایش (A-13) |
| Q-14 | نام برند پیش‌فرض و اطلاعات تماس پیش‌نمایش نصب‌کننده | PENDING (تصمیم پیش‌فرض) | «Petyar» و اطلاعات نمونه قابل ویرایش در نصب‌کننده |
| Q-15 | نقش Receptionist (پذیرش) در نسخه ۱ | PENDING (تصمیم پیش‌فرض) | خیر؛ نقش آینده (فقط سه نقش تعریف‌شده) |

جزئیات کامل سؤالات و فرضیات: `docs/00-overview/OPEN_QUESTIONS.md` و `docs/00-overview/ASSUMPTIONS.md`.

## Known Issues

- هیچ کد محصولی هنوز نوشته نشده است (طبیعی در PLAN).
- محیط توسعه فعلی (این sandbox) PHP و MySQL ندارد؛ اجرای تست‌های PHPUnit نیازمند فراهم‌کردن PHP 8.1+ و MySQL/MariaDB در فاز IMPLEMENT است. تا آن زمان وضعیت تست‌های اجرایی `NOT_RUN` است.
- تست روی هاست واقعی cPanel انجام نشده است؛ سازگاری فقط «شبیه‌سازی‌شده» خواهد بود تا زمان نصب واقعی.
- تعداد جداول نهایی (۲۹ جدول اصلی + جداول کمکی) در PLAN «پیشنهادی» است و در P02 قطعی می‌شود.

## Current Blockers

- **هیچ مسدودکننده فنی در PLAN وجود ندارد.**
- برای شروع IMPLEMENT: **تأیید کارفرما بر PLAN و تصمیم‌های Q-01 تا Q-15 (حداقل تصمیم‌های پیش‌فرض) الزامی است.**
- برای اجرای تست‌های خودکار: نصب PHP 8.1+، Composer (توسعه)، MySQL/MariaDB و در صورت امکان Node 20 (فقط برای Build دارایی‌ها در محیط توسعه) لازم است.

## Recent Changes

- 2026-12-15 — تکمیل حالت PLAN: ایجاد ۴۲۸ فایل تولیدی در `docs/07-phases` و `REQUIREMENTS_TRACEABILITY.md` + ۷۰ سند دست‌نویس در `docs/00`..`09` + فایل‌های ریشه `MASTER_PROMPT.md`، `AGENTS.md`، `PROJECT_STATE.md`، `HANDOFF.md`، `CHANGELOG.md`، `README.md`.
- 2026-12-15 — تولید `MASTER_TASK_LIST.md` با ۱۰۷ تسک اتمیک و `REQUIREMENTS_TRACEABILITY.md` با ۲۷ FR + ۱۸ NFR + ۲ FR تکمیلی و ۲۴۰ تست طراحی‌شده.
- 2026-12-15 — تدوین معماری (۸ سند شامل ADR-001..012)، دیتابیس (۶ سند: ERD/Schema/Data Dictionary/Rules/Index/Migration)، UI/UX (۷ سند + ۳ پنل با ۸۶ شناسه صفحه)، ۱۲ سند ماژول، ۷ سند تست، ۷ سند استقرار و ۵ سند انتشار.
- 2026-12-15 — یکسان‌سازی زمان (لحظه‌ها UTC؛ DATE روز محلی Asia/Tehran؛ TIME محلی)، اصلاح جمع تست‌ها (۲۴۰) و همگام‌سازی Q-01..Q-15.

## Next Recommended Action

1. کارفرما `docs/00-overview/OPEN_QUESTIONS.md` را بررسی و تصمیم‌های Q-01 تا Q-15 را تأیید/اصلاح کند.
2. پس از تأیید: `MODE = IMPLEMENT`، ابتدا بازبینی کوتاه فازهای P00–P03 و سپس شروع `P04-T001` مطابق `docs/07-phases/P04-foundation/tasks/P04-T001.md`.
3. پیش از نوشتن اولین تست: فراهم‌کردن PHP 8.1+ و MySQL/MariaDB در محیط توسعه و ثبت در `docs/06-testing/TEST_ENVIRONMENT.md`.

## Required Context Files

1. `MASTER_PROMPT.md`
2. `AGENTS.md`
3. `PROJECT_STATE.md` (همین فایل)
4. `HANDOFF.md`
5. `CHANGELOG.md`
6. `docs/07-phases/ROADMAP.md`
7. `docs/01-requirements/REQUIREMENTS_TRACEABILITY.md`
8. `docs/07-phases/P04-foundation/PHASE_OVERVIEW.md` و تسک `P04-T001`
9. `docs/06-testing/TEST_ENVIRONMENT.md`

## روش محاسبه درصد پیشرفت

`Progress % = (تعداد تسک‌های COMPLETED / 107) × 100` با گرد کردن به یک رقم اعشار. یک تسک تنها با برقراری کامل Definition of Done (بند ۲۶ MASTER_PROMPT) در شمارش COMPLETED قرار می‌گیرد. هیچ درصد تخمینی دیگری پذیرفته نیست.
