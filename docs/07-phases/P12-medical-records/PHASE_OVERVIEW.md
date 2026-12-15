# P12 — Medical Records

## Phase Identity

| Field | Value |
|---|---|
| Phase ID | P12 |
| Phase Name | Medical Records |
| نام فارسی | پرونده پزشکی |
| Directory | `docs/07-phases/P12-medical-records/` |
| Status | NOT_STARTED |
| Priority | HIGH |

## Phase Objective

پیاده‌سازی پرونده پزشکی کامل حیوان: ویزیت، بیماری، حساسیت، یادداشت، اقدام، توصیه، واکسیناسیون، مدارک و تاریخچه تغییرات.

## Deliverable

ماژول Medical Records + تکمیل ویزیت و آزادسازی ظرفیت

## Exit Criteria (خلاصه)

ثبت ویزیت جدید باعث از بین رفتن داده‌های قبلی نمی‌شود؛ تکمیل اولین ویزیت وضعیت حیوان را Visited می‌کند؛ تمام تغییرات Audit می‌شوند.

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
| [P12-T001](tasks/P12-T001.md) | طراحی و مایگریشن جداول پرونده پزشکی، ویزیت‌ها، بیماری‌ها، حساسیت‌ها، واکسیناسیون و مدارک | CRITICAL | P11-T002, P08-T005 | 2 |
| [P12-T002](tasks/P12-T002.md) | پیاده‌سازی تکمیل ویزیت با تغییر نوبت به Completed و وضعیت حیوان به Visited | CRITICAL | P12-T001 | 3 |
| [P12-T003](tasks/P12-T003.md) | پیاده‌سازی ثبت بیماری، حساسیت، یادداشت، اقدام، توصیه و واکسیناسیون در پرونده | HIGH | P12-T002 | 3 |
| [P12-T004](tasks/P12-T004.md) | پیاده‌سازی آپلود و مدیریت مدارک پزشکی (تصویر/PDF) با دسترسی کنترل‌شده | MEDIUM | P12-T003 | 3 |
