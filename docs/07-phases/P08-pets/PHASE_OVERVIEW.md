# نمای کلی فاز `P08` — مدیریت حیوانات، شناسنامه و بیمه (Pet Management)

**شناسه فاز:** `P08` | **پوشه:** `docs/07-phases/P08-pets/`  
**وضعیت فاز:** `NOT_STARTED` | **تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)  
**تعداد تسک‌های اتمیک:** `11` | **تعداد تست‌های طراحی‌شده:** `33`  
**خروجی / محدوده اصلی:** `app/Modules/Pets/`

## ۱. خلاصه فاز

پیاده‌سازی انواع و نژادهای قابل تنظیم، پرونده حیوان، محاسبه پویا سن، تصویر خصوصی، وضعیت ویزیت و سقف ویزیت‌نشده (پیش‌فرض ۳)، شناسنامه و بیمه.

## ۲. جایگاه در نقشه راه

- **فازهای پیش‌نیاز مستقیم:** [`P06`](../P06-settings/PHASE_OVERVIEW.md), [`P07`](../P07-customers/PHASE_OVERVIEW.md)
- **فازهای وابسته به خروجی این فاز:** [`P09`](../P09-doctors/PHASE_OVERVIEW.md), [`P11`](../P11-booking/PHASE_OVERVIEW.md), [`P12`](../P12-medical-records/PHASE_OVERVIEW.md), [`P14`](../P14-customer-panel/PHASE_OVERVIEW.md), [`P15`](../P15-admin-dashboard/PHASE_OVERVIEW.md)

## ۳. فهرست کامل تسک‌های اتمیک فاز (`11` تسک)

| شناسه | عنوان تسک | اولویت | وضعیت | تعداد تست |
|---|---|---|---|---|
| [`P08-T001`](./tasks/P08-T001.md) | ایجاد Migrationها، مدل‌ها و Seeder پایه انواع و نژادهای حیوانات | `CRITICAL` | `NOT_STARTED` | 3 |
| [`P08-T002`](./tasks/P08-T002.md) | پیاده‌سازی CRUD و صفحه مدیریت انواع و نژادها (`ADM-07`) + Endpoint AJAX | `HIGH` | `NOT_STARTED` | 3 |
| [`P08-T003`](./tasks/P08-T003.md) | پیاده‌سازی مدل‌های `Pet`, `PetPassport`, `InsuranceRecord`, `PetDocument` و `PetAgeCalculator` | `CRITICAL` | `NOT_STARTED` | 3 |
| [`P08-T004`](./tasks/P08-T004.md) | پیاده‌سازی سرویس ایجاد و ویرایش حیوان (`PetService`) با ساخت سرپرونده پزشکی | `CRITICAL` | `NOT_STARTED` | 3 |
| [`P08-T005`](./tasks/P08-T005.md) | پیاده‌سازی آپلود و نمایش امن تصویر حیوان و Policy دانلود فایل خصوصی | `HIGH` | `NOT_STARTED` | 3 |
| [`P08-T006`](./tasks/P08-T006.md) | پیاده‌سازی `PetVisitStatusService` و کنترل اتمیک سقف حیوانات ویزیت‌نشده | `CRITICAL` | `NOT_STARTED` | 3 |
| [`P08-T007`](./tasks/P08-T007.md) | پیاده‌سازی بایگانی مشروط حیوان (منع حذف دارای نوبت فعال/ویزیت) | `MEDIUM` | `NOT_STARTED` | 3 |
| [`P08-T008`](./tasks/P08-T008.md) | پیاده‌سازی مدیریت شناسنامه حیوان (`pet_passports`) | `MEDIUM` | `NOT_STARTED` | 3 |
| [`P08-T009`](./tasks/P08-T009.md) | پیاده‌سازی مدیریت بیمه‌نامه حیوان (`insurance_records`) و مدارک عمومی | `MEDIUM` | `NOT_STARTED` | 3 |
| [`P08-T010`](./tasks/P08-T010.md) | پیاده‌سازی صفحه فهرست حیوانات ادمین (`ADM-05`) | `HIGH` | `NOT_STARTED` | 3 |
| [`P08-T011`](./tasks/P08-T011.md) | پیاده‌سازی صفحه پروفایل کامل حیوان ادمین (`ADM-06`) | `HIGH` | `NOT_STARTED` | 3 |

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
