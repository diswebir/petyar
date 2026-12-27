# نمای کلی فاز `P12` — پرونده پزشکی غیرقابل بازنویسی (Medical Records)

**شناسه فاز:** `P12` | **پوشه:** `docs/07-phases/P12-medical-records/`  
**وضعیت فاز:** `NOT_STARTED` | **تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)  
**تعداد تسک‌های اتمیک:** `10` | **تعداد تست‌های طراحی‌شده:** `30`  
**خروجی / محدوده اصلی:** `app/Modules/Medical/`

## ۱. خلاصه فاز

پیاده‌سازی جداول و سرویس‌های ویزیت، سرپرونده، ورودی‌های Append-Only، بیماری‌ها، حساسیت‌ها، واکسیناسیون، مدارک پزشکی، جریان اتمیک تکمیل ویزیت (تغییر وضعیت به Visited) و اصلاح با Audit.

## ۲. جایگاه در نقشه راه

- **فازهای پیش‌نیاز مستقیم:** [`P08`](../P08-pets/PHASE_OVERVIEW.md), [`P09`](../P09-doctors/PHASE_OVERVIEW.md), [`P11`](../P11-booking/PHASE_OVERVIEW.md)
- **فازهای وابسته به خروجی این فاز:** [`P13`](../P13-doctor-panel/PHASE_OVERVIEW.md), [`P14`](../P14-customer-panel/PHASE_OVERVIEW.md), [`P15`](../P15-admin-dashboard/PHASE_OVERVIEW.md), [`P16`](../P16-monitoring/PHASE_OVERVIEW.md), [`P17`](../P17-reporting/PHASE_OVERVIEW.md)

## ۳. فهرست کامل تسک‌های اتمیک فاز (`10` تسک)

| شناسه | عنوان تسک | اولویت | وضعیت | تعداد تست |
|---|---|---|---|---|
| [`P12-T001`](./tasks/P12-T001.md) | ایجاد Migrationها و مدل‌های پرونده پزشکی (`TBL-30..35`) | `CRITICAL` | `NOT_STARTED` | 3 |
| [`P12-T002`](./tasks/P12-T002.md) | پیاده‌سازی Policy پرونده پزشکی و ویزیت (با `FULL` / `SELF_READ_ONLY` / مشتری) | `CRITICAL` | `NOT_STARTED` | 3 |
| [`P12-T003`](./tasks/P12-T003.md) | پیاده‌سازی سرویس ثبت ورودی‌های پرونده پزشکی (Append-Only) | `HIGH` | `NOT_STARTED` | 3 |
| [`P12-T004`](./tasks/P12-T004.md) | پیاده‌سازی مدیریت بیماری‌ها (`pet_diseases`) با وضعیت و شدت | `HIGH` | `NOT_STARTED` | 3 |
| [`P12-T005`](./tasks/P12-T005.md) | پیاده‌سازی مدیریت حساسیت‌ها (`pet_allergies`) و هشدار بالینی | `HIGH` | `NOT_STARTED` | 3 |
| [`P12-T006`](./tasks/P12-T006.md) | پیاده‌سازی مدیریت واکسیناسیون (`vaccination_records`) | `HIGH` | `NOT_STARTED` | 3 |
| [`P12-T007`](./tasks/P12-T007.md) | پیاده‌سازی `VisitCompletionService` (تکمیل اتمیک ویزیت و تغییر به `Visited`) | `CRITICAL` | `NOT_STARTED` | 3 |
| [`P12-T008`](./tasks/P12-T008.md) | پیاده‌سازی اصلاح کنترل‌شده ویزیت (Amendment) با دلیل و ممیزی | `HIGH` | `NOT_STARTED` | 3 |
| [`P12-T009`](./tasks/P12-T009.md) | پیاده‌سازی پیوست مدارک پزشکی و تاریخچه یکپارچه (`MedicalTimelineService`) | `MEDIUM` | `NOT_STARTED` | 3 |
| [`P12-T010`](./tasks/P12-T010.md) | اتصال نمای کامل پرونده پزشکی و واکسیناسیون در `ADM-06` | `MEDIUM` | `NOT_STARTED` | 3 |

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
