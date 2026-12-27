# نمای کلی فاز `P06` — تنظیمات مرکزی، White Label و زیرساخت لاگ (Core Settings & White Label)

**شناسه فاز:** `P06` | **پوشه:** `docs/07-phases/P06-settings/`  
**وضعیت فاز:** `NOT_STARTED` | **تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)  
**تعداد تسک‌های اتمیک:** `9` | **تعداد تست‌های طراحی‌شده:** `27`  
**خروجی / محدوده اصلی:** `app/Modules/Settings/ و هسته app/Modules/Monitoring/`

## ۱. خلاصه فاز

پیاده‌سازی جدول و مخزن تنظیمات ۱۹دسته‌ای تایپ‌دار، شخصی‌سازی ۱۳ مؤلفه White Label، و زیرساخت هسته Activity/Audit Log با پاک‌سازی اطلاعات حساس.

## ۲. جایگاه در نقشه راه

- **فازهای پیش‌نیاز مستقیم:** [`P05`](../P05-authentication/PHASE_OVERVIEW.md)
- **فازهای وابسته به خروجی این فاز:** [`P07`](../P07-customers/PHASE_OVERVIEW.md), [`P08`](../P08-pets/PHASE_OVERVIEW.md), [`P09`](../P09-doctors/PHASE_OVERVIEW.md), [`P10`](../P10-scheduling/PHASE_OVERVIEW.md), [`P16`](../P16-monitoring/PHASE_OVERVIEW.md), [`P17`](../P17-reporting/PHASE_OVERVIEW.md), [`P18`](../P18-backup/PHASE_OVERVIEW.md)

## ۳. فهرست کامل تسک‌های اتمیک فاز (`9` تسک)

| شناسه | عنوان تسک | اولویت | وضعیت | تعداد تست |
|---|---|---|---|---|
| [`P06-T001`](./tasks/P06-T001.md) | ایجاد Migration و مدل `settings` و `DefaultSettingsSeeder` | `CRITICAL` | `NOT_STARTED` | 3 |
| [`P06-T002`](./tasks/P06-T002.md) | پیاده‌سازی `SettingsRepository` با کش، Cast تایپ و رمزنگاری | `CRITICAL` | `NOT_STARTED` | 3 |
| [`P06-T003`](./tasks/P06-T003.md) | پیاده‌سازی White Label و تزریق سراسری CSS Variables | `HIGH` | `NOT_STARTED` | 3 |
| [`P06-T004`](./tasks/P06-T004.md) | پیاده‌سازی آپلود امن فایل‌های برندینگ (لوگو/Favicon/ورود) | `MEDIUM` | `NOT_STARTED` | 3 |
| [`P06-T005`](./tasks/P06-T005.md) | پیاده‌سازی کنترلر و صفحه تنظیمات ۱۹دسته‌ای (`ADM-18`) | `HIGH` | `NOT_STARTED` | 3 |
| [`P06-T006`](./tasks/P06-T006.md) | ایجاد Migrationها و مدل‌های `activity_logs` و `audit_logs` | `CRITICAL` | `NOT_STARTED` | 3 |
| [`P06-T007`](./tasks/P06-T007.md) | پیاده‌سازی `SensitiveDataSanitizer`، `ActivityLogger` و `AuditLogger` | `CRITICAL` | `NOT_STARTED` | 3 |
| [`P06-T008`](./tasks/P06-T008.md) | اتصال رویدادهای Auth و RBAC به لاگ‌ها | `HIGH` | `NOT_STARTED` | 3 |
| [`P06-T009`](./tasks/P06-T009.md) | پیاده‌سازی `petyar:cron-heartbeat` و نمایشگر سلامت Cron | `MEDIUM` | `NOT_STARTED` | 3 |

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
