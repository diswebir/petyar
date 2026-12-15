# Project State

## Project Information

- Project Name: سامانه مدیریت کلینیک دامپزشکی و پت‌شاپ (Veterinary Clinic & Pet Shop Management Platform)
- Current Version: 0.1.0-plan (هدف انتشار: v1.0.0)
- Last Updated: 2026-12-15
- Execution Mode: **PLAN** (پایان‌یافته؛ در انتظار تأیید کارفرما برای IMPLEMENT)
- Architecture Status: DESIGNED & DOCUMENTED (Modular Monolith — Laravel 13/PHP 8.3+ با مسیر جایگزین Laravel 12/PHP 8.2)

## Current Progress

- Current Phase: هیچ فاز IMPLEMENT فعال؛ PLAN (P00–P03) کامل است
- Current Task: —
- Last Completed Task: PLAN complete (P00–P03 اسناد برنامه‌ریزی؛ آخرین تسک مستند P03-T010)
- Next Task: `P04-T001` (پس از تأیید PLAN)
- Total Phases: 21 (P00..P20)
- Completed Phases: 4 (P00..P03 در PLAN) — فازهای اجرایی P04..P20: 0
- Total Tasks: 190
- Completed Tasks: 30 (فقط تسک‌های مستند PLAN در P00–P03؛ 160 تسک اجرایی NOT_STARTED)
- Failed Tasks: 0
- Blocked Tasks: 0
- Progress Percentage: **15.8%** = 30 تسک `COMPLETED` (مستندات PLAN در P00–P03) ÷ 190 تسک کل؛ ۱۶۰ تسک اجرایی P04–P20 `NOT_STARTED`.

> مبنا: شمارش واقعی وضعیت تسک‌ها در `docs/07-phases/P*/tasks/*.md` (P00=6, P01=7, P02=7, P03=10 → 30 تسک COMPLETED).

## Test Summary

- Total Tests: 240
- Passed: 30 (فقط چک‌لیست‌های مستند PLAN در P00–P03)
- Failed: 0
- Not Run: 210 (تست‌های اجرایی P04–P20)
- Blocked: 0
- Consistency check: `python3 docs/06-testing/verify_traceability.py` → tasks=190, tests=240, FR coverage=27/27, errors=0

## Pending Decisions

| شناسه | موضوع | پیش‌فرض اعمال‌شده | محل |
|---|---|---|---|
| Q-01 | نسخه PHP/MySQL هاست | PHP 8.3+ / MySQL 8 (مسیر جایگزین Laravel 12/PHP 8.2) | OPEN_QUESTIONS, ADR-002 |
| Q-02 | پشتیبانی Cron و curl در هاست | بله؛ endpoint امن `/cron/run/{token}` | OPEN_QUESTIONS, ADR-009 |
| Q-03/Q-04 | نحوه ایجاد حساب مشتری و ورود | مدیر می‌سازد؛ ورود با نام‌کاربری یا موبایل | ASSUMPTIONS A-02/A-03 |
| Q-06 | پیامک/اعلان خارجی در v1 | خیر (فقط اعلان داخلی) | PROJECT_SCOPE |
| Q-08 | مدیریت مالی/پرداخت | خیر (خارج از دامنه v1) | PROJECT_SCOPE |
| Q-21 | سیاست درخواست خارج از شبکه اسلات (TEST-BOOKING-002) | `booking.allow_off_grid_requests=false` | ADR-014 |

## Known Issues

- ابهام متن TEST-BOOKING-002 در Master Prompt با شبکه اسلات ۴۰ دقیقه‌ای (Q-21/ADR-014) — نیازمند تأیید.
- سازگاری cPanel فقط در سطح «شبیه‌سازی‌شده» برنامه‌ریزی شده؛ VERIFIED نیست.
- در محیط PLAN ابزار اجرای PHP/Composer/MySQL/Playwright موجود نیست؛ تست‌های اجرایی NOT_RUN هستند.

## Current Blockers

- برای ورود به IMPLEMENT: تأیید PLAN توسط کارفرما (Gate G1).
- برای COMPLETED کامل فازهای P04/P18/P20: پاسخ Q-01 (نسخه PHP/MySQL) و Q-02 (Cron).

## Recent Changes

- 2026-12-15: تکمیل PLAN — تولید کامل مستندات `docs/` (۶۵۹ فایل Markdown)، ۲۱ فاز، ۱۹۰ تسک اتمیک، ۲۴۰ تست طراحی‌شده، ماتریس ردیابی خودکار، اسکریپت اعتبارسنجی (۰ خطا).
- ایجاد `MASTER_PROMPT.md`, `AGENTS.md`, `HANDOFF.md`, `CHANGELOG.md`, `README.md`.

## Next Recommended Action

1. تأیید PLAN توسط کارفرما و پاسخ به Q-01، Q-02، Q-21 (و در صورت امکان Q-07).
2. ورود به `MODE = IMPLEMENT` و شروع از `P04-T001` طبق `docs/07-phases/P04-foundation/PHASE_OVERVIEW.md` و مسیر TDD.

## Required Context Files

1. `MASTER_PROMPT.md`
2. `AGENTS.md`
3. `PROJECT_STATE.md` (این فایل)
4. `HANDOFF.md`
5. `CHANGELOG.md`
6. `docs/07-phases/ROADMAP.md`
7. `docs/01-requirements/REQUIREMENTS_TRACEABILITY.md`
8. `docs/07-phases/P04-foundation/PHASE_OVERVIEW.md` (فاز بعدی)
9. `docs/07-phases/P04-foundation/tasks/P04-T001.md` و `tests/P04-T001-TESTS.md`
