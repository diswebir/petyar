# P08 — Pet Management

## Phase Identity

| Field | Value |
|---|---|
| Phase ID | P08 |
| Phase Name | Pet Management |
| نام فارسی | مدیریت حیوانات |
| Directory | `docs/07-phases/P08-pets/` |
| Status | NOT_STARTED |
| Priority | HIGH |

## Phase Objective

پیاده‌سازی مدیریت حیوانات خانگی، انواع/گونه/نژاد قابل تنظیم، آپلود تصویر، وضعیت ویزیت‌شده/ویزیت‌نشده، محدودیت حیوانات ویزیت‌نشده، شناسنامه و بیمه.

## Deliverable

ماژول Pets + محدودیت ویزیت‌نشده + شناسنامه/بیمه

## Exit Criteria (خلاصه)

تست‌های TEST-PET-001 و TEST-PET-002 و قواعد مالکیت/اعتبارسنجی سبز هستند؛ هیچ ستون سن ذخیره نشده است.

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
- `tasks/` — سند مستقل هر تسک اتمیک (7 تسک)
- `tests/` — سند مشخصات تست هر تسک (7 سند)

## Task Index

| Task ID | Title | Priority | Dependencies | #Tests |
|---|---|---|---|---|
| [P08-T001](tasks/P08-T001.md) | پیاده‌سازی فهرست‌های قابل تنظیم انواع حیوان، گونه و نژاد | HIGH | P07-T001 | 2 |
| [P08-T002](tasks/P08-T002.md) | طراحی و مایگریشن جداول حیوانات، تصاویر و وضعیت ویزیت | CRITICAL | P08-T001 | 2 |
| [P08-T003](tasks/P08-T003.md) | پیاده‌سازی PetService: ایجاد، ویرایش، مالکیت و محدودیت حیوانات ویزیت‌نشده | CRITICAL | P08-T002 | 4 |
| [P08-T004](tasks/P08-T004.md) | ساخت صفحات مدیریت حیوانات پنل مدیریت (فهرست، پروفایل، ایجاد/ویرایش) | HIGH | P08-T003 | 2 |
| [P08-T005](tasks/P08-T005.md) | پیاده‌سازی آپلود و مدیریت امن تصاویر حیوانات با پیش‌نمایش | HIGH | P08-T003 | 2 |
| [P08-T006](tasks/P08-T006.md) | پیاده‌سازی شناسنامه و بیمه حیوان با وضعیت اعتبار و گزارش انقضا | HIGH | P08-T003, P08-T005 | 3 |
| [P08-T007](tasks/P08-T007.md) | ساخت Endpoint و سرویس‌های آمار حیوانات ویزیت‌شده/ویزیت‌نشده | MEDIUM | P08-T003 | 1 |
