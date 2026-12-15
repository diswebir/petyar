# P09 — Doctor Management

## Phase Identity

| Field | Value |
|---|---|
| Phase ID | P09 |
| Phase Name | Doctor Management |
| نام فارسی | مدیریت پزشکان |
| Directory | `docs/07-phases/P09-doctors/` |
| Status | NOT_STARTED |
| Priority | HIGH |

## Phase Objective

پیاده‌سازی مدیریت حساب و پروفایل پزشکان، تخصص، وضعیت فعالیت، دسترسی به پرونده‌های مجاز و گزارش عملکرد اختصاصی.

## Deliverable

ماژول Doctors + Doctor Panel پایه

## Exit Criteria (خلاصه)

پزشک فقط به مشتریان اختصاص‌یافته و سوابق مجاز دسترسی دارد؛ تغییر پزشک قواعد دسترسی را حفظ می‌کند.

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
| [P09-T001](tasks/P09-T001.md) | طراحی و مایگریشن جداول پزشکان و پروفایل حرفه‌ای | HIGH | P07-T004 | 2 |
| [P09-T002](tasks/P09-T002.md) | پیاده‌سازی سرویس و صفحات مدیریت پزشکان (ایجاد حساب، ویرایش، فعال/غیرفعال) | HIGH | P09-T001, P05-T003 | 3 |
| [P09-T003](tasks/P09-T003.md) | پیاده‌سازی Scope دسترسی پزشک به مشتریان اختصاصی و پرونده‌های مجاز | CRITICAL | P09-T002 | 3 |
| [P09-T004](tasks/P09-T004.md) | ساخت پروفایل پزشک و صفحه مشاهده مشتریان اختصاصی | MEDIUM | P09-T003 | 1 |
