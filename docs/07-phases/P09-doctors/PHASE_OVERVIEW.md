# نمای کلی فاز `P09` — مدیریت پزشکان و اختصاص مشتری (Doctor Management)

**شناسه فاز:** `P09` | **پوشه:** `docs/07-phases/P09-doctors/`  
**وضعیت فاز:** `NOT_STARTED` | **تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)  
**تعداد تسک‌های اتمیک:** `9` | **تعداد تست‌های طراحی‌شده:** `27`  
**خروجی / محدوده اصلی:** `app/Modules/Doctors/`

## ۱. خلاصه فاز

پیاده‌سازی حساب و پروفایل پزشکان، پیش‌فرض مدت/Buffer، اختصاص پزشک اصلی به مشتری با تاریخچه کامل و `DoctorAccessService`. (هسته `P09-T001..T005` مستقل از `P08` است و می‌تواند زودتر شروع شود؛ اما `P09-T008` برای اتصال به `PetPolicy`/`PrivateFilePolicy` به `P08-T005` وابسته است.)

## ۲. جایگاه در نقشه راه

- **فازهای پیش‌نیاز مستقیم:** [`P05`](../P05-authentication/PHASE_OVERVIEW.md), [`P06`](../P06-settings/PHASE_OVERVIEW.md), [`P07`](../P07-customers/PHASE_OVERVIEW.md), [`P08`](../P08-pets/PHASE_OVERVIEW.md)
- **فازهای وابسته به خروجی این فاز:** [`P10`](../P10-scheduling/PHASE_OVERVIEW.md), [`P11`](../P11-booking/PHASE_OVERVIEW.md), [`P12`](../P12-medical-records/PHASE_OVERVIEW.md), [`P15`](../P15-admin-dashboard/PHASE_OVERVIEW.md), [`P16`](../P16-monitoring/PHASE_OVERVIEW.md)

## ۳. فهرست کامل تسک‌های اتمیک فاز (`9` تسک)

| شناسه | عنوان تسک | اولویت | وضعیت | تعداد تست |
|---|---|---|---|---|
| [`P09-T001`](./tasks/P09-T001.md) | ایجاد Migrationها و مدل‌های `doctors` و `doctor_customer_assignments` | `CRITICAL` | `NOT_STARTED` | 3 |
| [`P09-T002`](./tasks/P09-T002.md) | پیاده‌سازی سرویس CRUD پزشکان (`DoctorService`) | `CRITICAL` | `NOT_STARTED` | 3 |
| [`P09-T003`](./tasks/P09-T003.md) | پیاده‌سازی صفحه فهرست پزشکان (`ADM-08`) | `HIGH` | `NOT_STARTED` | 3 |
| [`P09-T004`](./tasks/P09-T004.md) | پیاده‌سازی فرم ایجاد و ویرایش پزشک (`ADM-10`) | `HIGH` | `NOT_STARTED` | 3 |
| [`P09-T005`](./tasks/P09-T005.md) | پیاده‌سازی صفحه پروفایل پزشک در پنل ادمین (`ADM-09`) | `HIGH` | `NOT_STARTED` | 3 |
| [`P09-T006`](./tasks/P09-T006.md) | پیاده‌سازی سرویس اختصاص و تغییر پزشک به مشتری (`DoctorAssignmentService`) | `CRITICAL` | `NOT_STARTED` | 3 |
| [`P09-T007`](./tasks/P09-T007.md) | پیاده‌سازی `DoctorAccessService` (مرجع واحد دسترسی پزشک قبلی/جدید/غیراختصاصی) | `CRITICAL` | `NOT_STARTED` | 3 |
| [`P09-T008`](./tasks/P09-T008.md) | اتصال `DoctorAccessService` به `PetPolicy`، `CustomerPolicy` و `PrivateFilePolicy` | `HIGH` | `NOT_STARTED` | 3 |
| [`P09-T009`](./tasks/P09-T009.md) | پیاده‌سازی ویرایش پروفایل شخصی پزشک و Endpoint لیست پزشکان مجاز برای رزرو | `MEDIUM` | `NOT_STARTED` | 3 |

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
