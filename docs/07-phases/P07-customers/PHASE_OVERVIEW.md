# نمای کلی فاز `P07` — مدیریت مشتریان — CRM (Customer Management)

**شناسه فاز:** `P07` | **پوشه:** `docs/07-phases/P07-customers/`  
**وضعیت فاز:** `NOT_STARTED` | **تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)  
**تعداد تسک‌های اتمیک:** `9` | **تعداد تست‌های طراحی‌شده:** `27`  
**خروجی / محدوده اصلی:** `app/Modules/Customers/`

## ۱. خلاصه فاز

پیاده‌سازی جداول، سرویس‌ها، جست‌وجو و فیلتر پیشرفته، بایگانی، یادداشت‌های مدیریتی و پروفایل جامع مشتریان. (نکته وابستگی: تب اختصاص پزشک در `P07-T009` به هسته پزشکان و اختصاص در `P09-T006` وابسته است.)

## ۲. جایگاه در نقشه راه

- **فازهای پیش‌نیاز مستقیم:** [`P05`](../P05-authentication/PHASE_OVERVIEW.md), [`P06`](../P06-settings/PHASE_OVERVIEW.md)
- **فازهای وابسته به خروجی این فاز:** [`P08`](../P08-pets/PHASE_OVERVIEW.md), [`P09`](../P09-doctors/PHASE_OVERVIEW.md), [`P11`](../P11-booking/PHASE_OVERVIEW.md), [`P15`](../P15-admin-dashboard/PHASE_OVERVIEW.md), [`P16`](../P16-monitoring/PHASE_OVERVIEW.md)

## ۳. فهرست کامل تسک‌های اتمیک فاز (`9` تسک)

| شناسه | عنوان تسک | اولویت | وضعیت | تعداد تست |
|---|---|---|---|---|
| [`P07-T001`](./tasks/P07-T001.md) | ایجاد Migrationها و مدل‌های `customers` و `customer_notes` | `CRITICAL` | `NOT_STARTED` | 3 |
| [`P07-T002`](./tasks/P07-T002.md) | پیاده‌سازی سرویس ایجاد مشتری و ساخت هم‌زمان حساب کاربری | `CRITICAL` | `NOT_STARTED` | 3 |
| [`P07-T003`](./tasks/P07-T003.md) | پیاده‌سازی ویرایش مشتری و ثبت تاریخچه تغییرات (Audit) | `HIGH` | `NOT_STARTED` | 3 |
| [`P07-T004`](./tasks/P07-T004.md) | پیاده‌سازی جست‌وجو و فیلتر پیشرفته مشتریان (`CustomerQueryService`) | `HIGH` | `NOT_STARTED` | 3 |
| [`P07-T005`](./tasks/P07-T005.md) | پیاده‌سازی غیرفعال‌سازی، بایگانی و بازیابی مشتری | `HIGH` | `NOT_STARTED` | 3 |
| [`P07-T006`](./tasks/P07-T006.md) | پیاده‌سازی یادداشت‌های مدیریتی مشتری (`customer_notes`) | `MEDIUM` | `NOT_STARTED` | 3 |
| [`P07-T007`](./tasks/P07-T007.md) | پیاده‌سازی صفحه فهرست مشتریان (`ADM-02`) | `HIGH` | `NOT_STARTED` | 3 |
| [`P07-T008`](./tasks/P07-T008.md) | پیاده‌سازی فرم ایجاد و ویرایش مشتری (`ADM-04`) و بازنشانی رمز | `HIGH` | `NOT_STARTED` | 3 |
| [`P07-T009`](./tasks/P07-T009.md) | پیاده‌سازی پروفایل کامل ۷تبه مشتری (`ADM-03`) | `HIGH` | `NOT_STARTED` | 3 |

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
