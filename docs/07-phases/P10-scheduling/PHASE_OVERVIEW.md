# نمای کلی فاز `P10` — تقویم شمسی و موتور زمان‌بندی (Calendar & Scheduling)

**شناسه فاز:** `P10` | **پوشه:** `docs/07-phases/P10-scheduling/`  
**وضعیت فاز:** `NOT_STARTED` | **تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)  
**تعداد تسک‌های اتمیک:** `11` | **تعداد تست‌های طراحی‌شده:** `33`  
**خروجی / محدوده اصلی:** `app/Modules/Scheduling/`

## ۱. خلاصه فاز

پیاده‌سازی سرویس تقویم شمسی (`JalaliDateService`)، Date Picker شمسی، ساعات کاری کلینیک، تعطیلات، شیفت و مرخصی پزشکان، موتور محاسبه زمان آزاد (`AvailabilityEngine`) و کامپوننت تقویم روز/هفته/ماه.

## ۲. جایگاه در نقشه راه

- **فازهای پیش‌نیاز مستقیم:** [`P06`](../P06-settings/PHASE_OVERVIEW.md), [`P09`](../P09-doctors/PHASE_OVERVIEW.md)
- **فازهای وابسته به خروجی این فاز:** [`P11`](../P11-booking/PHASE_OVERVIEW.md), [`P13`](../P13-doctor-panel/PHASE_OVERVIEW.md), [`P15`](../P15-admin-dashboard/PHASE_OVERVIEW.md)

## ۳. فهرست کامل تسک‌های اتمیک فاز (`11` تسک)

| شناسه | عنوان تسک | اولویت | وضعیت | تعداد تست |
|---|---|---|---|---|
| [`P10-T001`](./tasks/P10-T001.md) | پیاده‌سازی سرویس تقویم شمسی (`JalaliDateService`) و تست مرزهای سال/کبیسه | `CRITICAL` | `NOT_STARTED` | 3 |
| [`P10-T002`](./tasks/P10-T002.md) | پیاده‌سازی کامپوننت Date Picker شمسی (`x-jalali-picker`) | `HIGH` | `NOT_STARTED` | 3 |
| [`P10-T003`](./tasks/P10-T003.md) | ایجاد Migrationها، مدل‌ها و Seeder پایه جداول زمان‌بندی (`TBL-21..24`) | `CRITICAL` | `NOT_STARTED` | 3 |
| [`P10-T004`](./tasks/P10-T004.md) | پیاده‌سازی سرویس ساعات کاری کلینیک (چندشیفته) | `CRITICAL` | `NOT_STARTED` | 3 |
| [`P10-T005`](./tasks/P10-T005.md) | پیاده‌سازی سرویس تعطیلات (رسمی/اختصاصی/اضطراری) و ساعات ویژه + ایمپورت JSON | `HIGH` | `NOT_STARTED` | 3 |
| [`P10-T006`](./tasks/P10-T006.md) | پیاده‌سازی صفحه مدیریت ساعات کاری کلینیک، تعطیلات و انواع مراجعه (`ADM-11`) | `HIGH` | `NOT_STARTED` | 3 |
| [`P10-T007`](./tasks/P10-T007.md) | پیاده‌سازی سرویس شیفت‌های پزشک (با اعتبارسنجی زیرمجموعه کلینیک و استراحت میان‌روز) | `CRITICAL` | `NOT_STARTED` | 3 |
| [`P10-T008`](./tasks/P10-T008.md) | پیاده‌سازی سرویس مرخصی و استثناهای کاری پزشک | `HIGH` | `NOT_STARTED` | 3 |
| [`P10-T009`](./tasks/P10-T009.md) | پیاده‌سازی موتور محاسبه زمان‌های آزاد (`AvailabilityEngine`) | `CRITICAL` | `NOT_STARTED` | 3 |
| [`P10-T010`](./tasks/P10-T010.md) | پیاده‌سازی صفحه برنامه کاری و مرخصی پزشک (`DOC-07`) | `HIGH` | `NOT_STARTED` | 3 |
| [`P10-T011`](./tasks/P10-T011.md) | پیاده‌سازی کامپوننت تقویم شمسی روز/هفته/ماه (`x-jalali-calendar`) | `HIGH` | `NOT_STARTED` | 3 |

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
