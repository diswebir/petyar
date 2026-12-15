# پیشرفت فاز `P11` — موتور رزرواسیون ضد تداخل (Booking Engine)

**شناسه فاز:** `P11` | **وضعیت فاز:** `NOT_STARTED`  
**آخرین به‌روزرسانی:** `2026-12-15` (`1405/09/24`)

## ۱. خلاصه عددی واقعی

- **Total Tasks:** `14`
- **Completed Tasks:** `0`
- **In Review Tasks:** `0`
- **In Progress Tasks:** `0`
- **Not Started Tasks:** `14`
- **Failed Tasks:** `0`
- **Blocked Tasks:** `0`
- **Progress Percentage (فقط `COMPLETED / TOTAL`):** `0.0%`
- **Total Tests:** `42` (`Passed: 0`, `Failed: 0`, `Not Run: 42`, `Blocked: 0`)

> **فرمول محاسبه:** `(Completed Tasks / Total Tasks) * 100 = (0 / 14) * 100 = 0.0%`. 

## ۲. جدول وضعیت تسک‌ها

| تسک | عنوان | اولویت | وضعیت تسک | تست‌های PASSED | نتیجه DoD |
|---|---|---|---|---|---|
| `P11-T001` | ایجاد Migrationها، مدل‌ها و Seeder پایه جداول رزرواسیون (`TBL-25..29`) | `CRITICAL` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P11-T002` | پیاده‌سازی Enum وضعیت‌ها و ماشین وضعیت (`AppointmentStateMachine`) | `CRITICAL` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P11-T003` | پیاده‌سازی منطق تداخل بازه، Buffer و اسنپ‌شات نوبت | `CRITICAL` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P11-T004` | پیاده‌سازی `BookingService` با قفل تراکنشی `doctor_booking_locks` (ضد Double Booking) | `CRITICAL` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P11-T005` | پیاده‌سازی محدودیت‌های روزانه، هفتگی و فعال رزرو (`BookingLimitService`) | `HIGH` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P11-T006` | پیاده‌سازی محدودیت‌های زمانی (حداقل فاصله، حداکثر افق، مهلت لغو و انقضای `pending`) | `HIGH` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P11-T007` | پیاده‌سازی ثبت نوبت توسط مشتری، پزشک و مدیر (کنترلرها و Policyها) | `CRITICAL` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P11-T008` | پیاده‌سازی تأیید، رد، شروع و عدم حضور نوبت (پزشک/مدیر) | `CRITICAL` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P11-T009` | پیاده‌سازی لغو نوبت (مشتری/پزشک/مدیر) و آزادسازی ظرفیت | `CRITICAL` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P11-T010` | پیاده‌سازی تغییر زمان نوبت (Reschedule) ایمن در برابر هم‌زمانی | `MEDIUM` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P11-T011` | پیاده‌سازی موتور تولید تاریخ و پیش‌نمایش رزروهای دوره‌ای شمسی | `HIGH` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P11-T012` | پیاده‌سازی ساخت، ویرایش و لغو سری دوره‌ای (تفکیک یادآوری و رزرو قطعی) | `HIGH` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P11-T013` | پیاده‌سازی صفحات مدیریت نوبت‌ها و جزئیات نوبت ادمین (`ADM-13`, `ADM-14`) | `HIGH` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P11-T014` | پیاده‌سازی صفحه مدیریت رزروهای دوره‌ای ادمین (`ADM-15`) | `MEDIUM` | `NOT_STARTED` | `0 / 3` | `PENDING` |
