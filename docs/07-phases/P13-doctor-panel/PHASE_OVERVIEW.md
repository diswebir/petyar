# P13 — Doctor Panel

## Phase Identity

| Field | Value |
|---|---|
| Phase ID | P13 |
| Phase Name | Doctor Panel |
| نام فارسی | پنل پزشک |
| Directory | `docs/07-phases/P13-doctor-panel/` |
| Status | NOT_STARTED |
| Priority | HIGH |

## Phase Objective

پیاده‌سازی کامل پنل پزشک: داشبورد، تقویم اختصاصی، مدیریت نوبت‌ها و ویزیت‌ها، مدیریت برنامه کاری و پرونده‌های مجاز.

## Deliverable

پنل پزشک قابل استفاده

## Exit Criteria (خلاصه)

پزشک فقط داده‌های مجاز خود را می‌بیند؛ همه عملیات نوبت از داخل پنل با کنترل مجوز و Audit انجام می‌شود.

## Phase Documents

- `PHASE_OBJECTIVES.md` — اهداف تفصیلی و خروجی‌ها
- `PHASE_REQUIREMENTS.md` — نیازمندی‌های تحت پوشش و نگاشت آن‌ها
- `PHASE_DEPENDENCIES.md` — وابستگی‌ها و ترتیب اجرا
- `PHASE_TEST_PLAN.md` — برنامه تست و پوشش
- `PHASE_ACCEPTANCE_CRITERIA.md` — معیارهای پذیرش فاز
- `PHASE_CHECKLIST.md` — چک‌لیست اجرا
- `PHASE_PROGRESS.md` — وضعیت لحظه‌ای تسک‌ها و تست‌ها
- `PHASE_REVIEW.md` — ثبت نتایج بازبینی
- `PHASE_COMPLETION_REPORT.md` — گزارش پایان فاز
- `tasks/` — سند مستقل هر تسک اتمیک (5 تسک)
- `tests/` — سند مشخصات تست هر تسک (5 سند)

## Task Index

| Task ID | Title | Priority | Dependencies | #Tests |
|---|---|---|---|---|
| [P13-T001](tasks/P13-T001.md) | ساخت داشبورد پزشک با شاخص‌های واقعی و نوبت‌های امروز | HIGH | P12-T002, P11-T008 | 2 |
| [P13-T002](tasks/P13-T002.md) | پیاده‌سازی مدیریت نوبت‌های پزشک (تأیید، رد، لغو، شروع، تکمیل، عدم حضور) | HIGH | P13-T001 | 3 |
| [P13-T003](tasks/P13-T003.md) | ساخت فرم ثبت ویزیت و پرونده پزشکی در پنل پزشک | HIGH | P13-T002, P12-T003 | 3 |
| [P13-T004](tasks/P13-T004.md) | ساخت صفحه مدیریت برنامه کاری، شیفت‌ها و مرخصی‌ها در پنل پزشک | MEDIUM | P13-T003 | 2 |
| [P13-T005](tasks/P13-T005.md) | ساخت صفحه مشتریان اختصاصی و دسترسی به پرونده‌های مجاز در پنل پزشک | MEDIUM | P13-T003 | 1 |
