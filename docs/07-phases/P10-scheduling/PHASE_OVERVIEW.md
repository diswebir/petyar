# P10 — Calendar & Scheduling

## Phase Identity

| Field | Value |
|---|---|
| Phase ID | P10 |
| Phase Name | Calendar & Scheduling |
| نام فارسی | تقویم و زمان‌بندی |
| Directory | `docs/07-phases/P10-scheduling/` |
| Status | NOT_STARTED |
| Priority | CRITICAL |

## Phase Objective

پیاده‌سازی تقویم شمسی، ساعات کاری کلینیک و پزشکان، شیفت‌ها، تعطیلات، مرخصی‌ها، زمان استراحت و Availability Engine.

## Deliverable

ماژول Calendar Engine + تقویم شمسی + Availability Engine

## Exit Criteria (خلاصه)

تبدیل تاریخ شمسی/میلادی با تست‌های مرزی سبز است؛ Availability Engine بازه‌های آزاد را در Backend محاسبه می‌کند و مبنای رزرو قرار می‌گیرد.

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
- `tasks/` — سند مستقل هر تسک اتمیک (6 تسک)
- `tests/` — سند مشخصات تست هر تسک (6 سند)

## Task Index

| Task ID | Title | Priority | Dependencies | #Tests |
|---|---|---|---|---|
| [P10-T001](tasks/P10-T001.md) | پیاده‌سازی و تست کتابخانه تبدیل تاریخ شمسی/میلادی | CRITICAL | P04-T007 | 3 |
| [P10-T002](tasks/P10-T002.md) | ساخت کامپوننت Date Picker شمسی و نمایش تاریخ در جدول‌ها | HIGH | P10-T001 | 2 |
| [P10-T003](tasks/P10-T003.md) | پیاده‌سازی ساعات کاری کلینیک، شیفت‌ها و بازه‌های چندگانه | CRITICAL | P10-T002, P06-T001 | 2 |
| [P10-T004](tasks/P10-T004.md) | پیاده‌سازی برنامه کاری اختصاصی پزشک (روزها، ساعات، مدت ویزیت، استراحت، مرخصی) | CRITICAL | P10-T003 | 3 |
| [P10-T005](tasks/P10-T005.md) | پیاده‌سازی تعطیلات رسمی، اختصاصی و استثناهای تقویمی و بستن کلینیک | HIGH | P10-T003 | 2 |
| [P10-T006](tasks/P10-T006.md) | پیاده‌سازی Availability Engine (محاسبه اسلات‌های آزاد با مدت ویزیت، استراحت، تعطیلات، مرخصی و نوبت‌های موجود) | CRITICAL | P10-T004, P10-T005 | 4 |
