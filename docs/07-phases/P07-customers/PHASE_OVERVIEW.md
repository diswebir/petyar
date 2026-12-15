# P07 — Customer Management

## Phase Identity

| Field | Value |
|---|---|
| Phase ID | P07 |
| Phase Name | Customer Management |
| نام فارسی | مدیریت مشتریان |
| Directory | `docs/07-phases/P07-customers/` |
| Status | NOT_STARTED |
| Priority | HIGH |

## Phase Objective

پیاده‌سازی CRM مشتریان: ثبت، ویرایش، پروفایل، جست‌وجو، فیلتر، بایگانی، تاریخچه تغییرات و اختصاص پزشک.

## Deliverable

ماژول Customers + Doctor Assignment

## Exit Criteria (خلاصه)

شناسه یکتا، جست‌وجو/فیلتر، بایگانی، تاریخچه تغییرات و اختصاص پزشک با تست‌های Feature سبز هستند.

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
- `tasks/` — سند مستقل هر تسک اتمیک (4 تسک)
- `tests/` — سند مشخصات تست هر تسک (4 سند)

## Task Index

| Task ID | Title | Priority | Dependencies | #Tests |
|---|---|---|---|---|
| [P07-T001](tasks/P07-T001.md) | طراحی و مایگریشن جداول مشتریان و تاریخچه تغییرات | CRITICAL | P06-T004 | 2 |
| [P07-T002](tasks/P07-T002.md) | پیاده‌سازی سرویس و عملیات CRUD مشتریان با اعتبارسنجی و Audit | HIGH | P07-T001 | 3 |
| [P07-T003](tasks/P07-T003.md) | ساخت صفحات مدیریت مشتریان (فهرست، جست‌وجو، فیلتر، پروفایل، ایجاد/ویرایش) | HIGH | P07-T002 | 3 |
| [P07-T004](tasks/P07-T004.md) | پیاده‌سازی اختصاص پزشک به مشتری با تاریخچه و قواعد دسترسی | HIGH | P07-T003 | 2 |
