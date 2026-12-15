# P15 — Admin Dashboard

## Phase Identity

| Field | Value |
|---|---|
| Phase ID | P15 |
| Phase Name | Admin Dashboard |
| نام فارسی | داشبورد مدیریت |
| Directory | `docs/07-phases/P15-admin-dashboard/` |
| Status | NOT_STARTED |
| Priority | HIGH |

## Phase Objective

پیاده‌سازی داشبورد مدیریت با شاخص‌های واقعی، فرمول‌های مستند، فیلترهای زمانی و نمودارها.

## Deliverable

داشبورد مدیریت + Queryهای بهینه + تست‌های محاسبه

## Exit Criteria (خلاصه)

هیچ شاخصی مقدار Mock ندارد؛ صورت‌حساب‌های تعداد رزرو با تعداد مراجعه انجام‌شده تفکیک شده‌اند؛ فیلترهای زمانی مستند پشتیبانی می‌شوند.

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
| [P15-T001](tasks/P15-T001.md) | تدوین کاتالوگ شاخص‌های داشبورد با فرمول، منبع داده و بازه زمانی | HIGH | P12-T002 | 2 |
| [P15-T002](tasks/P15-T002.md) | پیاده‌سازی سرویس کوئری و کش کوتاه‌مدت شاخص‌های مدیریتی | HIGH | P15-T001 | 3 |
| [P15-T003](tasks/P15-T003.md) | ساخت داشبورد مدیریت با کارت‌ها، فیلترهای زمانی و نمودارها | HIGH | P15-T002 | 2 |
| [P15-T004](tasks/P15-T004.md) | ساخت نمای تقویم تجمیعی مدیر برای همه پزشکان | MEDIUM | P15-T003, P11-T008 | 1 |
