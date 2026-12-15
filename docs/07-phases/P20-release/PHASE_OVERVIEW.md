# P20 — Installer & Production Release

## Phase Identity

| Field | Value |
|---|---|
| Phase ID | P20 |
| Phase Name | Installer & Production Release |
| نام فارسی | نصب‌کننده و انتشار نهایی |
| Directory | `docs/07-phases/P20-release/` |
| Status | NOT_STARTED |
| Priority | CRITICAL |

## Phase Objective

ساخت Web Installer هشت‌مرحله‌ای، آماده‌سازی بسته Production، تست نصب روی محیط پاک و محیط شبیه‌سازی cPanel و تولید ZIP قابل تحویل.

## Deliverable

Veterinary-Management-v1.0.0-cPanel.zip + راهنمای نصب فارسی

## Exit Criteria (خلاصه)

تست نصب روی محیط پاک موفق است؛ نصب‌کننده پس از نصب قفل می‌شود؛ بسته هیچ فایل توسعه/داده آزمایشی/رمز واقعی ندارد؛ محدودیت بین تست شبیه‌سازی‌شده و هاست واقعی cPanel به‌صراحت گزارش شده است.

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
| [P20-T001](tasks/P20-T001.md) | ساخت Web Installer هشت‌مرحله‌ای بدون نیاز به SSH | CRITICAL | P19-T005, P05-T005 | 4 |
| [P20-T002](tasks/P20-T002.md) | آماده‌سازی نسخه Production و ساخت بسته ZIP انتشار | CRITICAL | P20-T001 | 3 |
| [P20-T003](tasks/P20-T003.md) | تکمیل مستندات انتشار و گزارش نهایی تحویل | MEDIUM | P20-T002 | 2 |
