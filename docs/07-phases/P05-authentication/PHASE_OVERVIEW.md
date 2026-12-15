# P05 — Authentication & Authorization

## Phase Identity

| Field | Value |
|---|---|
| Phase ID | P05 |
| Phase Name | Authentication & Authorization |
| نام فارسی | احراز هویت و مجوزدهی |
| Directory | `docs/07-phases/P05-authentication/` |
| Status | NOT_STARTED |
| Priority | CRITICAL |

## Phase Objective

پیاده‌سازی احراز هویت مبتنی بر نشست، مدیریت نشست، RBAC، مالکیت داده‌ها، محدودیت تلاش ورود و محافظت از مسیرها.

## Deliverable

ماژول Auth و Permission قابل تست

## Exit Criteria (خلاصه)

هر مسیر محافظت‌شده در Backend کنترل می‌شود؛ دسترسی پیش‌فرض deny است؛ تست‌های Permission و Auth سبز هستند.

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
| [P05-T001](tasks/P05-T001.md) | پیاده‌سازی ورود مبتنی بر شناسه کاربر (موبایل/نام کاربری) با Session امن | CRITICAL | P04-T007 | 3 |
| [P05-T002](tasks/P05-T002.md) | پیاده‌سازی خروج، انقضای نشست و محافظت از نشست | HIGH | P05-T001 | 2 |
| [P05-T003](tasks/P05-T003.md) | پیاده‌سازی RBAC: نقش‌ها، مجوزها، Gate و Policyهای پایه | CRITICAL | P05-T001 | 3 |
| [P05-T004](tasks/P05-T004.md) | ثبت رویدادهای احراز هویت و مجوز در Activity Log | HIGH | P05-T003 | 2 |
| [P05-T005](tasks/P05-T005.md) | قفل نصب‌کننده پس از نصب و محافظت از مسیرهای نصب | HIGH | P05-T003 | 2 |
