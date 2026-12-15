# P11 — Booking Engine

## Phase Identity

| Field | Value |
|---|---|
| Phase ID | P11 |
| Phase Name | Booking Engine |
| نام فارسی | موتور رزرواسیون |
| Directory | `docs/07-phases/P11-booking/` |
| Status | NOT_STARTED |
| Priority | CRITICAL |

## Phase Objective

پیاده‌سازی موتور رزرو با کانتین ممنوع رزرو هم‌زمان، قفل تراکنشی، State Machine نوبت، تأیید/لغو، محدودیت‌های رزرو و رزروهای دوره‌ای.

## Deliverable

ماژول Booking Engine + تست هم‌زمانی واقعی

## Exit Criteria (خلاصه)

TEST-BOOKING-001 و TEST-BOOKING-002 سبز هستند؛ هیچ دو رزرو فعال هم‌پوشان در دیتابیس قابل ثبت نیست؛ تغییر وضعیت تنها از مسیرهای مجاز State Machine انجام می‌شود.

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
- `tasks/` — سند مستقل هر تسک اتمیک (8 تسک)
- `tests/` — سند مشخصات تست هر تسک (8 سند)

## Task Index

| Task ID | Title | Priority | Dependencies | #Tests |
|---|---|---|---|---|
| [P11-T001](tasks/P11-T001.md) | طراحی و مایگریشن جداول نوبت‌ها، تاریخچه وضعیت و رزروهای دوره‌ای | CRITICAL | P10-T006, P08-T003 | 2 |
| [P11-T002](tasks/P11-T002.md) | پیاده‌سازی State Machine وضعیت نوبت و قواعد انتقال مجاز | CRITICAL | P11-T001 | 3 |
| [P11-T003](tasks/P11-T003.md) | پیاده‌سازی ثبت نوبت با قفل تراکنشی و تست هم‌زمانی واقعی (Anti-Double-Booking) | CRITICAL | P11-T002 | 4 |
| [P11-T004](tasks/P11-T004.md) | پیاده‌سازی ثبت نوبت از سه مسیر (مشتری، پزشک، مدیر) با ثبت‌کننده و قواعد مالکیت | HIGH | P11-T003 | 3 |
| [P11-T005](tasks/P11-T005.md) | پیاده‌سازی محدودیت‌های تعداد رزرو و اعتبار نوبت در انتظار | HIGH | P11-T004 | 4 |
| [P11-T006](tasks/P11-T006.md) | پیاده‌سازی لغو، رد، عدم حضور و آزادسازی ظرفیت | HIGH | P11-T005 | 3 |
| [P11-T007](tasks/P11-T007.md) | پیاده‌سازی رزروهای دوره‌ای (هفتگی/ماهانه/سالانه/هر n هفته/هر n ماه/سفارشی) با سیاست برخورد | HIGH | P11-T006, P10-T001 | 5 |
| [P11-T008](tasks/P11-T008.md) | ساخت تقویم اختصاصی پزشکان (روز/هفته/ماه) با نمایش وضعیت، فیلتر و ثبت سریع نوبت | HIGH | P11-T007 | 3 |
