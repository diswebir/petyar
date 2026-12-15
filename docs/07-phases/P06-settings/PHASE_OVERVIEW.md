# P06 — Core Settings & White Label

## Phase Identity

| Field | Value |
|---|---|
| Phase ID | P06 |
| Phase Name | Core Settings & White Label |
| نام فارسی | تنظیمات مرکزی و برندینگ |
| Directory | `docs/07-phases/P06-settings/` |
| Status | NOT_STARTED |
| Priority | HIGH |

## Phase Objective

پیاده‌سازی سامانه تنظیمات دسته‌بندی‌شده با نوع داده، اعتبارسنجی و سطح دسترسی و اعمال برندینگ White Label در همه پنل‌ها.

## Deliverable

ماژول Settings + White Label + زیرساخت Activity Log

## Exit Criteria (خلاصه)

تنظیمات قابل ویرایش، دسته‌بندی‌شده، دارای Cache امن، اعتبارسنجی و Audit هستند و تغییر آن‌ها در UI و گزارش‌ها اعمال می‌شود.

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
| [P06-T001](tasks/P06-T001.md) | پیاده‌سازی هسته تنظیمات ماژولار (تعریف، نوع داده، اعتبارسنجی، کش، Audit) | CRITICAL | P04-T007, P05-T004 | 3 |
| [P06-T002](tasks/P06-T002.md) | ساخت صفحه تنظیمات دسته‌بندی‌شده پنل مدیریت با ۱۹ دسته | HIGH | P06-T001 | 3 |
| [P06-T003](tasks/P06-T003.md) | پیاده‌سازی White Label: نام سامانه، لوگو، Favicon، رنگ‌ها، تصویر ورود، Footer | HIGH | P06-T002 | 3 |
| [P06-T004](tasks/P06-T004.md) | زیرساخت Activity Log ساختاریافته با فیلدهای فیلترپذیر | HIGH | P06-T001 | 2 |
