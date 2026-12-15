# نمای کلی فاز `P04` — زیرساخت پروژه و اثبات نصب cPanel (Foundation & Installation Proof)

**شناسه فاز:** `P04` | **پوشه:** `docs/07-phases/P04-foundation/`  
**وضعیت فاز:** `NOT_STARTED` | **تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)  
**تعداد تسک‌های اتمیک:** `10` | **تعداد تست‌های طراحی‌شده:** `30`  
**خروجی / محدوده اصلی:** `app/Modules/Core/, config/, resources/, scripts/`

## ۱. خلاصه فاز

راه‌اندازی اسکلت Laravel 12 (Modular Monolith)، پیکربندی Tailwind/Vite/Alpine/Vazirmatn/Lucide، سرویس فایل امن، کدساز یکتا، مدیریت خطا و اثبات استقرار دوپوشه‌ای بدون SSH.

## ۲. جایگاه در نقشه راه

- **فازهای پیش‌نیاز مستقیم:** [`P00`](../P00-discovery/PHASE_OVERVIEW.md), [`P01`](../P01-architecture/PHASE_OVERVIEW.md), [`P02`](../P02-database/PHASE_OVERVIEW.md), [`P03`](../P03-ui-ux/PHASE_OVERVIEW.md)
- **فازهای وابسته به خروجی این فاز:** [`P05`](../P05-authentication/PHASE_OVERVIEW.md)

## ۳. فهرست کامل تسک‌های اتمیک فاز (`10` تسک)

| شناسه | عنوان تسک | اولویت | وضعیت | تعداد تست |
|---|---|---|---|---|
| [`P04-T001`](./tasks/P04-T001.md) | راه‌اندازی اسکلت Laravel 12 و ثبت ماژول‌های `app/Modules/` | `CRITICAL` | `NOT_STARTED` | 3 |
| [`P04-T002`](./tasks/P04-T002.md) | پیکربندی محیط، `database` session/cache و منطقه زمانی پایه | `CRITICAL` | `NOT_STARTED` | 3 |
| [`P04-T003`](./tasks/P04-T003.md) | راه‌اندازی Vite، Tailwind CSS (RTL)، Alpine.js و Assetهای Self-Hosted | `HIGH` | `NOT_STARTED` | 3 |
| [`P04-T004`](./tasks/P04-T004.md) | پیاده‌سازی ۴ Layout پایه و ۲۳ کامپوننت Blade | `HIGH` | `NOT_STARTED` | 3 |
| [`P04-T005`](./tasks/P04-T005.md) | پیاده‌سازی مدیریت خطای متمرکز، `correlation_id` و صفحات خطا (`SHD-02`) | `HIGH` | `NOT_STARTED` | 3 |
| [`P04-T006`](./tasks/P04-T006.md) | پیاده‌سازی هدرهای امنیتی و `.htaccess` / `robots.txt` | `CRITICAL` | `NOT_STARTED` | 3 |
| [`P04-T007`](./tasks/P04-T007.md) | پیاده‌سازی جداول فایل/اعلان و `PrivateStorageService` | `CRITICAL` | `NOT_STARTED` | 3 |
| [`P04-T008`](./tasks/P04-T008.md) | پیاده‌سازی `SequenceCodeGenerator` و `NotificationService` | `MEDIUM` | `NOT_STARTED` | 3 |
| [`P04-T009`](./tasks/P04-T009.md) | اثبات اولیه نصب دوپوشه‌ای cPanel (Proof of Concept) | `CRITICAL` | `NOT_STARTED` | 3 |
| [`P04-T010`](./tasks/P04-T010.md) | پیکربندی محیط تست خودکار (Pest + Playwright + Pint) | `HIGH` | `NOT_STARTED` | 3 |

## ۴. پرونده‌های استاندارد این فاز

- [`PHASE_OBJECTIVES.md`](./PHASE_OBJECTIVES.md) — اهداف دقیق و قابل اندازه‌گیری
- [`PHASE_REQUIREMENTS.md`](./PHASE_REQUIREMENTS.md) — نیازمندی‌های مرتبط و پوشش تسکی
- [`PHASE_DEPENDENCIES.md`](./PHASE_DEPENDENCIES.md) — وابستگی‌های سطح فاز و تسک
- [`PHASE_TEST_PLAN.md`](./PHASE_TEST_PLAN.md) — طرح تست فاز و تفکیک انواع آزمون
- [`PHASE_ACCEPTANCE_CRITERIA.md`](./PHASE_ACCEPTANCE_CRITERIA.md) — معیارهای پذیرش فاز
- [`PHASE_CHECKLIST.md`](./PHASE_CHECKLIST.md) — چک‌لیست اجرای فاز و دروازه‌های کیفیت
- [`PHASE_PROGRESS.md`](./PHASE_PROGRESS.md) — پیشرفت واقعی و آمار لحظه‌ای
- [`PHASE_REVIEW.md`](./PHASE_REVIEW.md) — بازبینی مستقل پایان فاز
- [`PHASE_COMPLETION_REPORT.md`](./PHASE_COMPLETION_REPORT.md) — گزارش پایان فاز (قالب بخش ۳۷)
