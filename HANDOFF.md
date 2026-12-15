# Agent Handoff — انتقال کار

## Last Completed Work
- اجرای کامل حالت **PLAN** (بر اساس `MASTER_PROMPT.md`): تولید همه مستندات برنامه‌ریزی در `docs/` و فایل‌های وضعیت ریشه.
- تولید ۲۱ فاز (`P00`..`P20`) با ۱۰ سند استاندارد هر فاز، ۱۹۰ تسک اتمیک و ۲۴۰ تست طراحی‌شده.
- بازبینی سازگاری مستندات با `docs/06-testing/verify_traceability.py`: **0 خطا** (۱۹۰ تسک، ۲۴۰ تست، پوشش ۲۷/۲۷ FR).

## Current Task
- هیچ تسک IMPLEMENT فعالی وجود ندارد. پروژه در حالت **PLAN** است و منتظر تأیید کارفرما برای ورود به `MODE = IMPLEMENT`.

## Files Created
- ریشه: `MASTER_PROMPT.md`, `AGENTS.md`, `PROJECT_STATE.md`, `HANDOFF.md`, `CHANGELOG.md`, `README.md`
- `docs/00-overview/*` (۷ فایل)
- `docs/01-requirements/*` (۷ فایل)
- `docs/02-architecture/*` (۷ فایل)
- `docs/03-database/*` (۶ فایل)
- `docs/04-ui-ux/*` (۷ + ۳ فایل صفحات پنل‌ها)
- `docs/05-modules/*` (۱۱ فایل)
- `docs/06-testing/*` (۷ فایل + `verify_traceability.py`)
- `docs/07-phases/ROADMAP.md`, `DEPENDENCY_MAP.md`, `MASTER_TASK_LIST.md`
- `docs/07-phases/P00..P20/`: هر فاز ۱۰ سند + `tasks/Pxx-Txxx.md` + `tests/Pxx-Txxx-TESTS.md`
- `docs/08-deployment/*` (۷ فایل), `docs/09-release/*` (۴ فایل)

## Files Modified
- `README.md` (بازنویسی برای معرفی پروژه و وضعیت PLAN)

## Database Changes
- هیچ تغییر اجرایی روی دیتابیس انجام نشده است (PLAN). فقط طراحی اسکیمای ۴۰ جدول در `docs/03-database/DATABASE_SCHEMA.md`.

## Tests Written
- ۲۴۰ تست در فایل‌های `docs/07-phases/P*/tests/*-TESTS.md` (طراحی‌شده، نه اجرایی).
- ۳۰ چک‌لیست مستند PLAN (TEST-DOC-001..030) در P00–P03.

## Tests Executed
- فقط چک‌لیست‌های مستند PLAN (۳۰ مورد) اجرا و `PASSED` ثبت شد.
- هیچ تست اجرایی کد (PHPUnit/Playwright) اجرا نشده است.

## Test Results
- PASSED=30 (چک‌لیست‌های مستند PLAN)، NOT_RUN=210 (تست‌های اجرایی P04–P20)، FAILED=0، BLOCKED=0.
- `verify_traceability.py` → errors: 0.

## Unresolved Issues
- Q-21 (تعارض TEST-BOOKING-002 با شبکه گام اسلات) نیازمند تصمیم کارفرما؛ پیش‌فرض ADR-014 اعمال شده.
- Q-01 (نسخه PHP/MySQL هاست) و Q-02 (Cron) مسدودکننده‌های احتمالی P04/P18/P20 هستند.
- سازگاری واقعی cPanel هنوز VERIFIED نیست.

## Important Decisions
- ADR-001 Modular Monolith؛ ADR-002 Laravel 13/PHP 8.3+ با مسیر جایگزین Laravel 12/PHP 8.2؛ ADR-004 ذخیره میلادی/نمایش شمسی؛ ADR-005/006 ضدDouble-Booking و Snapshot؛ ADR-007 پرونده Append-Only؛ ADR-008 فایل خصوصی؛ ADR-009 Cron endpoint امن؛ ADR-011 RBAC Deny-by-default؛ ADR-013 bundle وابستگی‌ها؛ ADR-014 سیاست شبکه اسلات.

## Remaining Work
- ورود به IMPLEMENT پس از تأیید PLAN (Gate G1): شروع از `P04` (پس از رفع ابهامات Q-01/Q-02/Q-21 در حد لازم).
- پیاده‌سازی ۱۷ فاز اجرایی P04..P20 و ساخت بسته نهایی `dist/Veterinary-Management-v1.0.0-cPanel.zip`.

## Next Exact Action
1. منتظر تأیید کارفرما برای PLAN و پاسخ به سوالات مسدودکننده (Q-01، Q-02، Q-21).
2. پس از تأیید: `MODE = IMPLEMENT`, `TARGET_PHASE = P04`، شروع از `P04-T001` طبق `docs/07-phases/P04-foundation/tasks/P04-T001.md`.

## Required Files to Read
`MASTER_PROMPT.md` → `AGENTS.md` → `PROJECT_STATE.md` → `HANDOFF.md` → `CHANGELOG.md` → `docs/07-phases/ROADMAP.md` → `docs/01-requirements/REQUIREMENTS_TRACEABILITY.md` → `docs/07-phases/P04-foundation/PHASE_*.md` → تسک جاری و تست‌های آن.

## Warnings and Limitations
- محیط PLAN فاقد PHP/Composer/MySQL/Playwright است؛ تست‌های اجرایی در IMPLEMENT نیاز به آماده‌سازی محیط دارند.
- فایل‌های تولیدشده در `docs/` با اسکریپت تولید شده‌اند؛ در صورت تغییر ساختاری، بازتولید/اعتبارسنجی با `verify_traceability.py` انجام شود.
- هیچ کد محصولی تا این لحظه وجود ندارد؛ هیچ ادعای «پیاده‌سازی‌شده» یا «تست‌شده» برای قابلیت‌ها معتبر نیست.
