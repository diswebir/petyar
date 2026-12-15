# P04 — Project Foundation & Installation Proof

## Phase Identity

| Field | Value |
|---|---|
| Phase ID | P04 |
| Phase Name | Project Foundation & Installation Proof |
| نام فارسی | پایه پروژه و اثبات نصب |
| Directory | `docs/07-phases/P04-foundation/` |
| Status | NOT_STARTED |
| Priority | CRITICAL |

## Phase Objective

پیاده‌سازی اسکلت پروژه، بوت‌استرپ، مایگریشن‌ها، تنظیمات محیط، بذر اولیه و اثبات نصب روی محیط سازگار با cPanel.

## Deliverable

پروژه قابل اجرا + گزارش اثبات نصب در محیط شبیه‌سازی cPanel

## Exit Criteria (خلاصه)

مایگریشن‌ها از صفر اجرا می‌شوند، Bootstrap بدون وابستگی به Node/Composer در زمان اجرا کار می‌کند و در مسیر مستند پوشش داده می‌شود.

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
| [P04-T001](tasks/P04-T001.md) | ایجاد اسکلت پروژه، Front Controller و Bootstrap بدون وابستگی Runtime به Node/Composer | CRITICAL | P01-T003, P01-T002 | 2 |
| [P04-T002](tasks/P04-T002.md) | پیاده‌سازی مدیریت تنظیمات محیط و فایل config.php محافظت‌شده | HIGH | P04-T001 | 2 |
| [P04-T003](tasks/P04-T003.md) | پیاده‌سازی لایه دیتابیس PDO با تراکنش و مدیریت خطای یکپارچه | CRITICAL | P04-T002 | 2 |
| [P04-T004](tasks/P04-T004.md) | پیاده‌سازی Migration Runner و مایگریشن‌های پایه (users، roles، permissions، settings، migrations) | CRITICAL | P04-T003 | 2 |
| [P04-T005](tasks/P04-T005.md) | پیاده‌سازی لایه View امن و Layout پایه RTL فارسی | HIGH | P04-T001, P04-T002 | 2 |
| [P04-T006](tasks/P04-T006.md) | فرآیند دارایی‌ها: Tailwind کامپایل‌شده، Alpine/JS ماژولار، Lucide، ApexCharts | HIGH | P04-T005 | 2 |
| [P04-T007](tasks/P04-T007.md) | راه‌اندازی محیط تست خودکار (PHPUnit) و پایگاه تست | HIGH | P04-T004, P04-T003 | 1 |
| [P04-T008](tasks/P04-T008.md) | اثبات سازگاری نصب در محیط شبیه‌سازی cPanel (بدون SSH) | HIGH | P04-T001, P04-T002, P04-T006 | 1 |
