# P14 — Customer Panel

## Phase Identity

| Field | Value |
|---|---|
| Phase ID | P14 |
| Phase Name | Customer Panel |
| نام فارسی | پنل مشتری |
| Directory | `docs/07-phases/P14-customer-panel/` |
| Status | NOT_STARTED |
| Priority | HIGH |

## Phase Objective

پیاده‌سازی کامل پنل مشتری: داشبورد، حیوانات من، افزودن حیوان با Modal، رزرو نوبت، نوبت‌های من و سوابق مجاز.

## Deliverable

پنل مشتری قابل استفاده

## Exit Criteria (خلاصه)

مشتری فقط مالکیت داده‌های خود را دارد؛ محدودیت حیوان ویزیت‌نشده در UI و Backend اعمال می‌شود؛ جریان رزرو از تعریف زمان آزاد تا ثبت نوبت با تست‌های E2E سبز است.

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
| [P14-T001](tasks/P14-T001.md) | ساخت داشبورد مشتری با شاخص‌های حیوانات و نوبت‌های واقعی | HIGH | P11-T004, P08-T003, P12-T002 | 2 |
| [P14-T002](tasks/P14-T002.md) | ساخت بخش «حیوانات من» با طراحی کارت‌محور و تمایز Visited/Unvisited | HIGH | P14-T001, P08-T006 | 2 |
| [P14-T003](tasks/P14-T003.md) | ساخت Modal افزودن حیوان با اعتبارسنجی لحظه‌ای، آپلود تصویر و جلوگیری از ثبت چندباره | HIGH | P14-T002, P08-T005 | 4 |
| [P14-T004](tasks/P14-T004.md) | ساخت جریان رزرو نوبت مشتری (انتخاب حیوان/پزشک/تاریخ شمسی/اسلات آزاد و تأیید) | HIGH | P14-T002, P10-T006, P11-T005 | 4 |
| [P14-T005](tasks/P14-T005.md) | ساخت بخش «نوبت‌های من» با تاریخچه، لغو و جزئیات | HIGH | P14-T004 | 2 |
| [P14-T006](tasks/P14-T006.md) | ساخت بخش سوابق مجاز مشتری (ویزیت‌ها، واکسن‌ها، بیمه و شناسنامه) | MEDIUM | P14-T004, P12-T002 | 2 |
