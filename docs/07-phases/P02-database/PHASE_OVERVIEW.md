# P02 — Database Design

## Phase Identity

| Field | Value |
|---|---|
| Phase ID | P02 |
| Phase Name | Database Design |
| نام فارسی | طراحی دیتابیس |
| Directory | `docs/07-phases/P02-database/` |
| Status | NOT_STARTED |
| Priority | HIGH |

## Phase Objective

طراحی مدل داده نرمال‌شده با ERD، دیکشنری داده، ایندکس‌ها، قیود یکپارچگی، استراتژی Soft Delete/Audit و Migration.

## Deliverable

مستندات 03-database نهایی (ERD، Schema، Data Dictionary، Index Strategy، Migration Strategy)

## Exit Criteria (خلاصه)

هر جدول هدف، ستون‌ها، انواع، قیود، روابط، قوانین حذف/به‌روزرسانی و ایندکس مستند دارد؛ جدول ایندکس فهرست‌های Persian مانند فهرست دامنه/گونه/نژاد در بازبینی نهایی برجسته شده است؛ هیچ ستون محاسبه‌شده غیرضروری (مانند سن ثابت) وجود ندارد.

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
| [P02-T001](tasks/P02-T001.md) | طراحی ERD و مدل داده منطقی | CRITICAL | P01-T004, P01-T005 | 2 |
| [P02-T002](tasks/P02-T002.md) | تدوین Database Schema و Data Dictionary کامل | CRITICAL | P02-T001 | 2 |
| [P02-T003](tasks/P02-T003.md) | تدوین استراتژی ایندکس و بهینه‌سازی Query | HIGH | P02-T002 | 1 |
| [P02-T004](tasks/P02-T004.md) | تدوین استراتژی Migration، Seed و ارتقای نسخه | HIGH | P02-T002 | 1 |
| [P02-T005](tasks/P02-T005.md) | طراحی سازوکار یکپارچگی ضد تداخل رزرو در سطح دیتابیس | CRITICAL | P02-T003 | 1 |
