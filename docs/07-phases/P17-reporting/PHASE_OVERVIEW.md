# P17 — Reporting Engine

## Phase Identity

| Field | Value |
|---|---|
| Phase ID | P17 |
| Phase Name | Reporting Engine |
| نام فارسی | موتور گزارش‌گیری |
| Directory | `docs/07-phases/P17-reporting/` |
| Status | NOT_STARTED |
| Priority | HIGH |

## Phase Objective

پیاده‌سازی همه گزارش‌های مدیریتی با فیلتر ترکیبی، بازه زمانی، مرتب‌سازی، صفحه‌بندی، نمودار، جدول و خروجی CSV/Excel/PDF/چاپ آگاه به RTL و فارسی.

## Deliverable

ماژول Reports + خروجی‌های فایل

## Exit Criteria (خلاصه)

همه گزارش‌های تعریف‌شده با فیلتر، دسترسی و خروجی فارسی تولید می‌شوند؛ خروجی CSV با BOM و PDF با شکل‌دهی صحیح حروف فارسی تست می‌شود.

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
- `tasks/` — سند مستقل هر تسک اتمیک (3 تسک)
- `tests/` — سند مشخصات تست هر تسک (3 سند)

## Task Index

| Task ID | Title | Priority | Dependencies | #Tests |
|---|---|---|---|---|
| [P17-T001](tasks/P17-T001.md) | ساخت چارچوب گزارش‌گیری مشترک (تعریف گزارش، فیلتر، صفحه‌بندی، مرتب‌سازی) | HIGH | P15-T002, P16-T002 | 3 |
| [P17-T002](tasks/P17-T002.md) | پیاده‌سازی ۱۷ گزارش تعریف‌شده FR-026 | HIGH | P17-T001 | 4 |
| [P17-T003](tasks/P17-T003.md) | پیاده‌سازی خروجی CSV فارسی، Excel و PDF/چاپ RTL | HIGH | P17-T002 | 3 |
