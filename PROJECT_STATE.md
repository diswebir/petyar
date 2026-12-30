# Project State

> این فایل منبع مرکزی وضعیت واقعی پروژه **پتیار (Petyar)** است و مطابق بخش ۳۰ `MASTER_PROMPT.md` نگهداری می‌شود.

## Project Information

- **Project Name:** پتیار (Petyar) — سامانه جامع مدیریت کلینیک دامپزشکی و پت‌شاپ
- **Current Version:** `0.3.0` — MVP + ‏P04 زیرساخت + ‏P05 احراز هویت (نسخه هدف انتشار کامل: `v1.0.0`)
- **Last Updated:** `2026-12-27` (`1405/10/06`) — UTC
- **Execution Mode:** `MODE = IMPLEMENT` (دامنه MVP طبق دستور کارفرما در 2026-12-27؛ تکمیل فازهای کامل P04–P20 ادامه دارد)
- **Architecture Status:** `PROPOSED` (معماری Modular Monolith با Laravel 12 / PHP 8.2+ / MySQL 8.0+ یا MariaDB 10.6+ InnoDB؛ ۱۲ تصمیم `ADR-001..ADR-012` در انتظار تأیید کارفرما)
- **Git Branch:** `arena/6d670f3a-petyar`

## Current Progress

- **Current Phase:** `P00`–`P03` (مستندات طراحی در حالت `REVIEW` پس از اتمام `MODE = PLAN`)
- **Current Task:** ندارد (در انتظار بازبینی و تأیید کارفرما روی `P00`–`P03` و پاسخ به `OQ-C01..C13`)
- **Last Completed Task:** ندارد (`0` تسک `COMPLETED`)
- **Next Task:** تأیید `P00-T001..P03-T009` و سپس شروع `P04-T001` (پس از صدور دستور `MODE = IMPLEMENT` و رفع مانع محیط PHP/MySQL)
- **Total Phases:** `21` (`P00` تا `P20`)
- **Completed Phases:** `0`
- **Total Tasks:** `200`
- **Completed Tasks:** `0`
- **In Review Tasks:** `32` (`P00`–`P03` — فایل‌های مستندات واقعی ایجاد شده و منتظر تأیید کارفرما هستند)
- **Not Started Tasks:** `168` (`P04`–`P20`)
- **Failed Tasks:** `0`
- **Blocked Tasks:** `0` *(توجه: اجرای واقعی `P04` به بعد در صورت عدم تأمین محیط PHP/Composer/MySQL `BLOCKED` خواهد شد — `OQ-C13`)*
- **Progress Percentage:** `0.0%` *(محاسبه‌شده با فرمول دقیق `(Completed Tasks / Total Tasks) * 100 = (0 / 200) * 100 = 0.0%`. تسک‌های `REVIEW` پیش از تأیید رسمی `COMPLETED` محسوب نمی‌شوند.)*

## Phase Summary

| فاز | عنوان | وضعیت | Completed / Total | In Review | درصد واقعی |
|---|---|---|---|---|---|
| `P00` | کشف و تحلیل نیازمندی‌ها (Discovery & Requirements Analysis) | `PLAN_DRAFT` | `0 / 7` | `7` | `0.0%` |
| `P01` | معماری محصول و سیستم (Product & System Architecture) | `PLAN_DRAFT` | `0 / 8` | `8` | `0.0%` |
| `P02` | طراحی پایگاه داده (Database Design) | `PLAN_DRAFT` | `0 / 8` | `8` | `0.0%` |
| `P03` | طراحی رابط کاربری و سیستم طراحی (UI/UX & Design System) | `PLAN_DRAFT` | `0 / 9` | `9` | `0.0%` |
| `P04` | زیرساخت پروژه و اثبات نصب cPanel (Foundation & Installation Proof) | `NOT_STARTED` | `0 / 10` | `0` | `0.0%` |
| `P05` | احراز هویت و کنترل دسترسی (Authentication & Authorization) | `COMPLETED` | `10 / 10` | `28` | `100.0%` |
| `P06` | تنظیمات مرکزی، White Label و زیرساخت لاگ (Core Settings & White Label) | `NOT_STARTED` | `0 / 9` | `0` | `0.0%` |
| `P07` | مدیریت مشتریان — CRM (Customer Management) | `NOT_STARTED` | `0 / 9` | `0` | `0.0%` |
| `P08` | مدیریت حیوانات، شناسنامه و بیمه (Pet Management) | `NOT_STARTED` | `0 / 11` | `0` | `0.0%` |
| `P09` | مدیریت پزشکان و اختصاص مشتری (Doctor Management) | `NOT_STARTED` | `0 / 9` | `0` | `0.0%` |
| `P10` | تقویم شمسی و موتور زمان‌بندی (Calendar & Scheduling) | `NOT_STARTED` | `0 / 11` | `0` | `0.0%` |
| `P11` | موتور رزرواسیون ضد تداخل (Booking Engine) | `NOT_STARTED` | `0 / 14` | `0` | `0.0%` |
| `P12` | پرونده پزشکی غیرقابل بازنویسی (Medical Records) | `NOT_STARTED` | `0 / 10` | `0` | `0.0%` |
| `P13` | پنل اختصاصی پزشک (Doctor Panel) | `NOT_STARTED` | `0 / 9` | `0` | `0.0%` |
| `P14` | پنل اختصاصی مشتری (Customer Panel) | `NOT_STARTED` | `0 / 9` | `0` | `0.0%` |
| `P15` | داشبورد مدیریت و تقویم تجمیعی (Admin Dashboard) | `NOT_STARTED` | `0 / 8` | `0` | `0.0%` |
| `P16` | مانیتورینگ، لاگ‌ها و ممیزی (Monitoring & Audit) | `NOT_STARTED` | `0 / 8` | `0` | `0.0%` |
| `P17` | موتور گزارش‌گیری و خروجی‌ها (Reporting Engine) | `NOT_STARTED` | `0 / 10` | `0` | `0.0%` |
| `P18` | پشتیبان‌گیری خودکار، رمزنگاری و پیام‌رسان‌ها (Backup & Integrations) | `NOT_STARTED` | `0 / 11` | `0` | `0.0%` |
| `P19` | تضمین کیفیت نهایی و بهینه‌سازی (Final QA & Optimization) | `NOT_STARTED` | `0 / 10` | `0` | `0.0%` |
| `P20` | نصب‌کننده تحت وب و انتشار نهایی (Installer & Production Release) | `NOT_STARTED` | `0 / 10` | `0` | `0.0%` |

## Test Summary

- **Total Tests:** `600` (شامل تمام ۷ تست اجباری بخش ۲۳ `MASTER_PROMPT.md`)
- **Passed:** `0`
- **Failed:** `0`
- **Not Run:** `600`
- **Blocked:** `0`

## Pending Decisions

1. **تأیید ورود به `MODE = IMPLEMENT`** و تأیید بسته مستندات `P00`–`P03`.
2. **پاسخ به ۱۳ سؤال بحرانی (`OQ-C01` تا `OQ-C13`)** در `docs/00-overview/OPEN_QUESTIONS.md` (به‌ویژه تک‌کلینیک، نبود ثبت‌نام آزاد، شناسه ورود، نبود مالی/SMS در v1، مشخصات دقیق PHP/MySQL و Cron هاست cPanel هدف، وضعیت تلگرام/بله و تأمین محیط PHP/MySQL برای توسعه).
3. **تأیید ۱۲ تصمیم معماری (`ADR-001` تا `ADR-012`)** در `docs/02-architecture/ARCHITECTURE_DECISIONS.md` (از جمله لایسنس `GPL-2.0` کتابخانه `mPDF` یا جایگزینی با `TCPDF` با لایسنس `LGPL-3.0`).
4. **مرور اختیاری ۸ سؤال غیربحرانی (`OQ-N01` تا `OQ-N08`)** و ۲۰ فرض پیشنهادی (`ASM-001` تا `ASM-020`).

## Known Issues

- هیچ کد اجرایی تولید نشده است؛ بنابراین خطای اجرایی محصول وجود ندارد.
- محدودیت‌های شناخته‌شده طراحی در `docs/09-release/KNOWN_LIMITATIONS.md` (۸ مورد) ثبت شده‌اند.

## Current Blockers

1. **محیط Sandbox فعلی PHP ندارد** (`php`/`composer`/`mysql` موجود نیستند و شبکه فقط GitHub/npm/PyPI را اجازه می‌دهد)؛ بنابراین اجرای تست‌ها و بیلد بسته روی **GitHub Actions** انجام می‌شود (`.github/workflows/ci.yml`) و نتیجه آن ملاک وضعیت تست‌هاست — هیچ تستی بدون مشاهده خروجی CI «گذشته» ثبت نمی‌شود.
2. **نصب روی cPanel واقعی هنوز تست نشده** (`NOT_VERIFIED_ON_REAL_CPANEL`)؛ اسکیمای MySQL در CI روی MySQL 8 واقعی Import و Verify می‌شود.

## MVP Implementation Status (2026-12-27)

- **شاهد CI:** GitHub Actions Run ‏`52139544118` ‏(PR ‏#5) — ‏Jobهای ‏PHP tests (SQLite) ‏`PASSED` ‏(۱۴ تست)، ‏cPanel schema.sql on MySQL 8 ‏`PASSED`، ‏Build cPanel package ‏`PASSED`.

کد اجرایی MVP در مخزن ایجاد شده است (Laravel 12، ۲۱ جدول در `database/schema.sql`، سه پنل، رزرو ضدتداخل، پرونده پزشکی Append-Only، نصب‌کننده cPanel و Workflow انتشار Release). شمارنده‌های ۲۰۰ تسک برنامه (`P00`–`P20`) بدون بازبینی تک‌تک تسک‌ها تغییر نکرده‌اند؛ درصد رسمی پیشرفت همچنان از روی تسک‌های `COMPLETED` ثبت‌شده محاسبه می‌شود و وضعیت MVP در این بخش و `HANDOFF.md` گزارش شده است تا از ثبت جعلی پیشرفت جلوگیری شود.

## Recent Changes

- `2026-12-15` (`1405/09/24`): تکمیل کامل بسته مستندات `MODE = PLAN` شامل ۶ فایل ریشه، مستندات `docs/00-overview` تا `docs/09-release`، ۴۲ جدول دیتابیس، ۴۱ صفحه UI (هرکدام ۱۸ بخش)، ۱۲ ماژول، ۲۱ فاز (هرکدام ۱۰ سند)، ۲۰۰ تسک اتمیک (هرکدام ۲۴ بخش)، ۶۰۰ تست‌کیس (هرکدام ۱۶ بخش)، ماتریس ردیابی ۱۰۰٪ (`47/47`) و اجرای اسکریپت راستی‌آزمایی ساختاری.

## Next Recommended Action

1. ارائه گزارش نهایی `MODE = PLAN` مطابق بخش ۳۸ `MASTER_PROMPT.md` به کارفرما و توقف تا دریافت تأیید صریح.
2. پس از دریافت تأیید کارفرما و پاسخ به `OQ-C01..C13`: به‌روزرسانی فرضیات/مستندات در صورت تغییر، نهایی‌سازی وضعیت `P00`–`P03` به `COMPLETED`، و تغییر حالت به `MODE = IMPLEMENT` برای شروع `P04-T001` روی محیط دارای PHP/Composer/MySQL.

## Required Context Files

1. `MASTER_PROMPT.md`
2. `AGENTS.md`
3. `PROJECT_STATE.md` (همین فایل)
4. `HANDOFF.md`
5. `CHANGELOG.md`
6. `docs/00-overview/OPEN_QUESTIONS.md`
7. `docs/00-overview/ASSUMPTIONS.md`
8. `docs/01-requirements/REQUIREMENTS_TRACEABILITY.md`
9. `docs/02-architecture/ARCHITECTURE_DECISIONS.md`
10. `docs/07-phases/ROADMAP.md`

## شواهد CI — فاز P04 (‏v0.2.0)
- Run `52141248360` روی PR #5 ‏(شاخه `arena/6d670f3a-petyar`): **سبز کامل** — PHPUnit ‏25/25 (SQLite)، `schema.sql` روی MySQL 8 واقعی (۲۴ جدول)، build زیپ cPanel + verify عمیق (شامل `public_html/build/manifest.json` و مسیرهای عمیق vendor).
- پیشرفت فاز P04: ‏۹ از ۱۰ تسک `COMPLETED` ‏(۹۰٫۰٪)؛ ‏T010 ‏(`IN_REVIEW`: نصب پکیج Pest + اجرای Playwright در CI مرورگر آینده) و اثبات روی cPanel واقعی همچنان `NOT_VERIFIED_ON_REAL_CPANEL`.
- اصلاح مهم حین CI: ‏`copyTree` سازنده زیپ با `SELF_FIRST` اصلاح شد؛ پیش‌تر فایل‌های عمیق (مثل assets بیلدشده) ممکن بود در زیپ جا بیفتند — حالا verify عمیق در CI اجباری است.

## شواهد CI — فاز P05 (‏v0.3.0)
- Run `52698965623` روی PR #5: **سبز کامل** — PHPUnit ‏53/53 (‏۲۵ قبلی + ‏۲۸ تست P05 در `tests/Feature/Auth/`)، `schema.sql` روی MySQL 8 واقعی (۲۵ جدول، ۱۶ مجوز، ۱۳ ردیف migration)، build و verify زیپ cPanel.
- پیشرفت P05: ‏۱۰ از ۱۰ تسک `COMPLETED` ‏(۱۰۰٫۰٪) — جزئیات و معادل‌سازی‌ها: `docs/07-phases/P05-authentication/PHASE_PROGRESS.md`.
- نکات: ‏SQLite از partial unique index و MySQL از generated column برای موبایل فعال استفاده می‌کند؛ ماتریس نقش‌ها در `/admin/roles`؛ لیست سفید IP پنل مدیریت اختیاری و پیش‌فرض خاموش.
