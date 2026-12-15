# نمای کلی فاز `P15` — داشبورد مدیریت و تقویم تجمیعی (Admin Dashboard)

**شناسه فاز:** `P15` | **پوشه:** `docs/07-phases/P15-admin-dashboard/`  
**وضعیت فاز:** `NOT_STARTED` | **تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)  
**تعداد تسک‌های اتمیک:** `8` | **تعداد تست‌های طراحی‌شده:** `24`  
**خروجی / محدوده اصلی:** `app/Modules/Reporting/Dashboard و ADM-01/ADM-12`

## ۱. خلاصه فاز

پیاده‌سازی ۱۸ شاخص مدیریتی با فرمول دقیق و ۷ فیلتر زمانی شمسی، نمودار روند Chart.js (تفکیک رزرو از مراجعه)، عملکرد پزشکان، تقویم تجمیعی/تفکیکی (`ADM-12`) و دسترسی‌های سریع.

## ۲. جایگاه در نقشه راه

- **فازهای پیش‌نیاز مستقیم:** [`P07`](../P07-customers/PHASE_OVERVIEW.md), [`P08`](../P08-pets/PHASE_OVERVIEW.md), [`P09`](../P09-doctors/PHASE_OVERVIEW.md), [`P10`](../P10-scheduling/PHASE_OVERVIEW.md), [`P11`](../P11-booking/PHASE_OVERVIEW.md), [`P12`](../P12-medical-records/PHASE_OVERVIEW.md)
- **فازهای وابسته به خروجی این فاز:** [`P17`](../P17-reporting/PHASE_OVERVIEW.md), [`P19`](../P19-final-qa/PHASE_OVERVIEW.md)

## ۳. فهرست کامل تسک‌های اتمیک فاز (`8` تسک)

| شناسه | عنوان تسک | اولویت | وضعیت | تعداد تست |
|---|---|---|---|---|
| [`P15-T001`](./tasks/P15-T001.md) | پیاده‌سازی سرویس شاخص‌های کلان داشبورد (`AdminDashboardService` — ۱ تا ۱۳) | `HIGH` | `NOT_STARTED` | 3 |
| [`P15-T002`](./tasks/P15-T002.md) | پیاده‌سازی کوئری‌های رتبه‌بندی و عملکرد پزشکان (شاخص‌های ۱۴ تا ۱۷) | `HIGH` | `NOT_STARTED` | 3 |
| [`P15-T003`](./tasks/P15-T003.md) | پیاده‌سازی سری زمانی نمودار روند مراجعات (شاخص ۱۸ — رزرو vs مراجعه) | `MEDIUM` | `NOT_STARTED` | 3 |
| [`P15-T004`](./tasks/P15-T004.md) | پیاده‌سازی صفحه داشبورد مدیریت (`ADM-01`) با Chart.js و فیلتر زمانی | `HIGH` | `NOT_STARTED` | 3 |
| [`P15-T005`](./tasks/P15-T005.md) | پیاده‌سازی تقویم تجمیعی و تفکیکی پزشکان در پنل ادمین (`ADM-12`) | `HIGH` | `NOT_STARTED` | 3 |
| [`P15-T006`](./tasks/P15-T006.md) | پیاده‌سازی جست‌وجوی سریع سراسری (Global Search) در هدر ادمین | `LOW` | `NOT_STARTED` | 3 |
| [`P15-T007`](./tasks/P15-T007.md) | پیاده‌سازی نمایشگر سلامت سامانه و هشدارهای مدیریتی در داشبورد | `MEDIUM` | `NOT_STARTED` | 3 |
| [`P15-T008`](./tasks/P15-T008.md) | اتصال عملکرد واقعی و نوبت‌ها در تب‌های `ADM-09` (پروفایل پزشک) | `LOW` | `NOT_STARTED` | 3 |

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
