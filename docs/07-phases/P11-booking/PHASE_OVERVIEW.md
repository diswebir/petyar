# نمای کلی فاز `P11` — موتور رزرواسیون ضد تداخل (Booking Engine)

**شناسه فاز:** `P11` | **پوشه:** `docs/07-phases/P11-booking/`  
**وضعیت فاز:** `NOT_STARTED` | **تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)  
**تعداد تسک‌های اتمیک:** `14` | **تعداد تست‌های طراحی‌شده:** `42`  
**خروجی / محدوده اصلی:** `app/Modules/Booking/`

## ۱. خلاصه فاز

پیاده‌سازی ثبت نوبت (مشتری/پزشک/مدیر)، اسنپ‌شات مدت/Buffer، قفل هم‌زمانی `doctor_booking_locks`، State Machine ۸ وضعیتی، تأیید/رد/لغو/انقضا، محدودیت‌های رزرو و رزروهای دوره‌ای شمسی.

## ۲. جایگاه در نقشه راه

- **فازهای پیش‌نیاز مستقیم:** [`P07`](../P07-customers/PHASE_OVERVIEW.md), [`P08`](../P08-pets/PHASE_OVERVIEW.md), [`P09`](../P09-doctors/PHASE_OVERVIEW.md), [`P10`](../P10-scheduling/PHASE_OVERVIEW.md)
- **فازهای وابسته به خروجی این فاز:** [`P12`](../P12-medical-records/PHASE_OVERVIEW.md), [`P13`](../P13-doctor-panel/PHASE_OVERVIEW.md), [`P14`](../P14-customer-panel/PHASE_OVERVIEW.md), [`P15`](../P15-admin-dashboard/PHASE_OVERVIEW.md), [`P16`](../P16-monitoring/PHASE_OVERVIEW.md)

## ۳. فهرست کامل تسک‌های اتمیک فاز (`14` تسک)

| شناسه | عنوان تسک | اولویت | وضعیت | تعداد تست |
|---|---|---|---|---|
| [`P11-T001`](./tasks/P11-T001.md) | ایجاد Migrationها، مدل‌ها و Seeder پایه جداول رزرواسیون (`TBL-25..29`) | `CRITICAL` | `NOT_STARTED` | 3 |
| [`P11-T002`](./tasks/P11-T002.md) | پیاده‌سازی Enum وضعیت‌ها و ماشین وضعیت (`AppointmentStateMachine`) | `CRITICAL` | `NOT_STARTED` | 3 |
| [`P11-T003`](./tasks/P11-T003.md) | پیاده‌سازی منطق تداخل بازه، Buffer و اسنپ‌شات نوبت | `CRITICAL` | `NOT_STARTED` | 3 |
| [`P11-T004`](./tasks/P11-T004.md) | پیاده‌سازی `BookingService` با قفل تراکنشی `doctor_booking_locks` (ضد Double Booking) | `CRITICAL` | `NOT_STARTED` | 3 |
| [`P11-T005`](./tasks/P11-T005.md) | پیاده‌سازی محدودیت‌های روزانه، هفتگی و فعال رزرو (`BookingLimitService`) | `HIGH` | `NOT_STARTED` | 3 |
| [`P11-T006`](./tasks/P11-T006.md) | پیاده‌سازی محدودیت‌های زمانی (حداقل فاصله، حداکثر افق، مهلت لغو و انقضای `pending`) | `HIGH` | `NOT_STARTED` | 3 |
| [`P11-T007`](./tasks/P11-T007.md) | پیاده‌سازی ثبت نوبت توسط مشتری، پزشک و مدیر (کنترلرها و Policyها) | `CRITICAL` | `NOT_STARTED` | 3 |
| [`P11-T008`](./tasks/P11-T008.md) | پیاده‌سازی تأیید، رد، شروع و عدم حضور نوبت (پزشک/مدیر) | `CRITICAL` | `NOT_STARTED` | 3 |
| [`P11-T009`](./tasks/P11-T009.md) | پیاده‌سازی لغو نوبت (مشتری/پزشک/مدیر) و آزادسازی ظرفیت | `CRITICAL` | `NOT_STARTED` | 3 |
| [`P11-T010`](./tasks/P11-T010.md) | پیاده‌سازی تغییر زمان نوبت (Reschedule) ایمن در برابر هم‌زمانی | `MEDIUM` | `NOT_STARTED` | 3 |
| [`P11-T011`](./tasks/P11-T011.md) | پیاده‌سازی موتور تولید تاریخ و پیش‌نمایش رزروهای دوره‌ای شمسی | `HIGH` | `NOT_STARTED` | 3 |
| [`P11-T012`](./tasks/P11-T012.md) | پیاده‌سازی ساخت، ویرایش و لغو سری دوره‌ای (تفکیک یادآوری و رزرو قطعی) | `HIGH` | `NOT_STARTED` | 3 |
| [`P11-T013`](./tasks/P11-T013.md) | پیاده‌سازی صفحات مدیریت نوبت‌ها و جزئیات نوبت ادمین (`ADM-13`, `ADM-14`) | `HIGH` | `NOT_STARTED` | 3 |
| [`P11-T014`](./tasks/P11-T014.md) | پیاده‌سازی صفحه مدیریت رزروهای دوره‌ای ادمین (`ADM-15`) | `MEDIUM` | `NOT_STARTED` | 3 |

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
