# نمای کلی فاز `P17` — موتور گزارش‌گیری و خروجی‌ها (Reporting Engine)

**شناسه فاز:** `P17` | **پوشه:** `docs/07-phases/P17-reporting/`  
**وضعیت فاز:** `NOT_STARTED` | **تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)  
**تعداد تسک‌های اتمیک:** `10` | **تعداد تست‌های طراحی‌شده:** `30`  
**خروجی / محدوده اصلی:** `app/Modules/Reporting/ و ADM-16`

## ۱. خلاصه فاز

پیاده‌سازی ۱۷ گزارش مدیریتی، فیلتر ترکیبی، نمودار، خروجی CSV (UTF-8 BOM بدون Formula Injection)، Excel جریانی (`OpenSpout`)، PDF فارسی/RTL (`mPDF` + `Vazirmatn`) و نسخه چاپ.

## ۲. جایگاه در نقشه راه

- **فازهای پیش‌نیاز مستقیم:** [`P06`](../P06-settings/PHASE_OVERVIEW.md), [`P12`](../P12-medical-records/PHASE_OVERVIEW.md), [`P15`](../P15-admin-dashboard/PHASE_OVERVIEW.md), [`P16`](../P16-monitoring/PHASE_OVERVIEW.md)
- **فازهای وابسته به خروجی این فاز:** [`P19`](../P19-final-qa/PHASE_OVERVIEW.md)

## ۳. فهرست کامل تسک‌های اتمیک فاز (`10` تسک)

| شناسه | عنوان تسک | اولویت | وضعیت | تعداد تست |
|---|---|---|---|---|
| [`P17-T001`](./tasks/P17-T001.md) | پیاده‌سازی معماری پایه موتور گزارش‌گیری (`ReportRegistry`, `ReportContract`) | `HIGH` | `NOT_STARTED` | 3 |
| [`P17-T002`](./tasks/P17-T002.md) | پیاده‌سازی گزارش‌های `RPT-01` تا `RPT-07` (مشتریان، حیوانات، مراجعات، روزانه/هفتگی/ماهانه/سالانه) | `HIGH` | `NOT_STARTED` | 3 |
| [`P17-T003`](./tasks/P17-T003.md) | پیاده‌سازی گزارش‌های `RPT-08` تا `RPT-12` (پزشکان، عملکرد، رزروها، لغوها، عدم حضور) | `HIGH` | `NOT_STARTED` | 3 |
| [`P17-T004`](./tasks/P17-T004.md) | پیاده‌سازی گزارش‌های `RPT-13` تا `RPT-17` (بیماری‌ها، نوع حیوان، بیمه، فعالیت، بکاپ) | `HIGH` | `NOT_STARTED` | 3 |
| [`P17-T005`](./tasks/P17-T005.md) | پیاده‌سازی خروجی CSV سازگار با فارسی (UTF-8 BOM + ضد Formula Injection) | `HIGH` | `NOT_STARTED` | 3 |
| [`P17-T006`](./tasks/P17-T006.md) | پیاده‌سازی خروجی Excel (XLSX) جریانی با `OpenSpout` | `MEDIUM` | `NOT_STARTED` | 3 |
| [`P17-T007`](./tasks/P17-T007.md) | پیاده‌سازی خروجی PDF فارسی/RTL با `mPDF`، `Vazirmatn` و سربرگ White Label | `HIGH` | `NOT_STARTED` | 3 |
| [`P17-T008`](./tasks/P17-T008.md) | پیاده‌سازی نسخه مناسب چاپ (`layouts/print`) | `MEDIUM` | `NOT_STARTED` | 3 |
| [`P17-T009`](./tasks/P17-T009.md) | پیاده‌سازی صفحه مرکز گزارش‌گیری (`ADM-16`) | `HIGH` | `NOT_STARTED` | 3 |
| [`P17-T010`](./tasks/P17-T010.md) | پیاده‌سازی دستور Cron یادآور بیمه‌های نزدیک به انقضا | `MEDIUM` | `NOT_STARTED` | 3 |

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
