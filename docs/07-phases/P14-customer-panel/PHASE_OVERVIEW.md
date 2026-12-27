# نمای کلی فاز `P14` — پنل اختصاصی مشتری (Customer Panel)

**شناسه فاز:** `P14` | **پوشه:** `docs/07-phases/P14-customer-panel/`  
**وضعیت فاز:** `NOT_STARTED` | **تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)  
**تعداد تسک‌های اتمیک:** `9` | **تعداد تست‌های طراحی‌شده:** `27`  
**خروجی / محدوده اصلی:** `resources/views/customer/ و کنترلرهای Customer`

## ۱. خلاصه فاز

پیاده‌سازی صفحات کامل پنل مشتری: داشبورد ۱۱مؤلفه‌ای، حیوانات من (کارت‌محور + Modal افزودن)، پروفایل/شناسنامه/بیمه، رزرو نوبت، نوبت‌های من و لغو، تاریخچه و پروفایل.

## ۲. جایگاه در نقشه راه

- **فازهای پیش‌نیاز مستقیم:** [`P08`](../P08-pets/PHASE_OVERVIEW.md), [`P11`](../P11-booking/PHASE_OVERVIEW.md), [`P12`](../P12-medical-records/PHASE_OVERVIEW.md)
- **فازهای وابسته به خروجی این فاز:** [`P19`](../P19-final-qa/PHASE_OVERVIEW.md)

## ۳. فهرست کامل تسک‌های اتمیک فاز (`9` تسک)

| شناسه | عنوان تسک | اولویت | وضعیت | تعداد تست |
|---|---|---|---|---|
| [`P14-T001`](./tasks/P14-T001.md) | پیاده‌سازی داشبورد مشتری ۱۱مؤلفه‌ای (`CUS-01`) و سایدبار مشتری | `HIGH` | `NOT_STARTED` | 3 |
| [`P14-T002`](./tasks/P14-T002.md) | پیاده‌سازی صفحه کارت‌محور «حیوانات من» (`CUS-02`) با تمایز چندبعدی | `HIGH` | `NOT_STARTED` | 3 |
| [`P14-T003`](./tasks/P14-T003.md) | پیاده‌سازی Modal حرفه‌ای افزودن حیوان (`FR-024`) با پیش‌نمایش و نژاد وابسته | `HIGH` | `NOT_STARTED` | 3 |
| [`P14-T004`](./tasks/P14-T004.md) | پیاده‌سازی پروفایل حیوان، شناسنامه، بیمه و سوابق مجاز مشتری (`CUS-03`) | `HIGH` | `NOT_STARTED` | 3 |
| [`P14-T005`](./tasks/P14-T005.md) | پیاده‌سازی صفحه رزرو نوبت مشتری (`CUS-04`) و Endpoint اسلات آزاد | `CRITICAL` | `NOT_STARTED` | 3 |
| [`P14-T006`](./tasks/P14-T006.md) | پیاده‌سازی صفحه نوبت‌های من و مراجعات دوره‌ای (`CUS-05`) | `HIGH` | `NOT_STARTED` | 3 |
| [`P14-T007`](./tasks/P14-T007.md) | پیاده‌سازی جزئیات و لغو نوبت مشتری (`CUS-06`) | `HIGH` | `NOT_STARTED` | 3 |
| [`P14-T008`](./tasks/P14-T008.md) | پیاده‌سازی صفحه تاریخچه مراجعات/واکسن (`CUS-07`) و پروفایل مشتری (`CUS-08`) | `MEDIUM` | `NOT_STARTED` | 3 |
| [`P14-T009`](./tasks/P14-T009.md) | تست یکپارچه واکنش‌گرایی، RTL و دسترسی پنل مشتری (Playwright) | `MEDIUM` | `NOT_STARTED` | 3 |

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
