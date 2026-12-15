# مشخصات تست‌های تسک `P11-T004`

**فاز:** `P11` — موتور رزرواسیون ضد تداخل (Booking Engine)  
**تسک مرتبط:** [`P11-T004`](../tasks/P11-T004.md) — پیاده‌سازی `BookingService` با قفل تراکنشی `doctor_booking_locks` (ضد Double Booking)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-BOOKING-001` **(تست اجباری مرجع بخش ۲۳ `MASTER_PROMPT.md`)**

### Test ID

`TEST-BOOKING-001`

### Related Task

[`P11-T004`](../tasks/P11-T004.md) — پیاده‌سازی `BookingService` با قفل تراکنشی `doctor_booking_locks` (ضد Double Booking)

### Related Requirement

`FR-013`, `FR-014`, `NFR-005`

### Test Objective

جلوگیری از رزرو هم‌زمان یک زمان (Double Booking)

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P11-T004` و پیاده‌سازی قابلیت مرتبط.

### Test Data

پزشک در ساعت `10:00` دارای زمان آزاد است

### Given

پزشک در ساعت `10:00` دارای زمان آزاد است

### When

۲ مشتری (و سپس ۱۰ درخواست) به‌صورت هم‌زمان با Barrier برای `10:00` درخواست رزرو می‌فرستند

### Then

دقیقاً ۱ درخواست `201/302` و بقیه `409 Conflict`؛ ۰ Double Booking

### Expected Database State

دقیقاً ۱ ردیف فعال در `appointments`

### Expected UI State

مشتری دوم پیام عدم دسترسی ببیند

### Test Type

`Concurrency`

### Execution Method

خودکار (Multi-process MySQL)

### Actual Result

`PENDING` — این تست هنوز اجرا نشده است.

### Status

- [x] `NOT_RUN`
- [ ] `PASSED`
- [ ] `FAILED`
- [ ] `BLOCKED`

### Evidence

`PENDING` — شواهد واقعی اجرا (خروجی CLI، لاگ، اسکرین‌شات یا خروجی اسکریپت بررسی) پس از اجرای تست در اینجا ثبت می‌شود.

---

## مورد آزمون 2: `TEST-P11-T004-02`

### Test ID

`TEST-P11-T004-02`

### Related Task

[`P11-T004`](../tasks/P11-T004.md) — پیاده‌سازی `BookingService` با قفل تراکنشی `doctor_booking_locks` (ضد Double Booking)

### Related Requirement

`FR-013`, `FR-014`, `NFR-005`

### Test Objective

جلوگیری از هم‌زمانی بازه‌های هم‌پوشان (`10:00` و `10:20`)

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P11-T004` و پیاده‌سازی قابلیت مرتبط.

### Test Data

بازه `10:00-10:40` آزاد

### Given

بازه `10:00-10:40` آزاد

### When

ارسال هم‌زمان `10:00` و `10:20`

### Then

دقیقاً ۱ نوبت ثبت شود

### Expected Database State

۱ ردیف فعال

### Expected UI State

پیام تداخل

### Test Type

`Concurrency`

### Execution Method

خودکار (Multi-process MySQL)

### Actual Result

`PENDING` — این تست هنوز اجرا نشده است.

### Status

- [x] `NOT_RUN`
- [ ] `PASSED`
- [ ] `FAILED`
- [ ] `BLOCKED`

### Evidence

`PENDING` — شواهد واقعی اجرا (خروجی CLI، لاگ، اسکرین‌شات یا خروجی اسکریپت بررسی) پس از اجرای تست در اینجا ثبت می‌شود.

---

## مورد آزمون 3: `TEST-P11-T004-03`

### Test ID

`TEST-P11-T004-03`

### Related Task

[`P11-T004`](../tasks/P11-T004.md) — پیاده‌سازی `BookingService` با قفل تراکنشی `doctor_booking_locks` (ضد Double Booking)

### Related Requirement

`FR-013`, `FR-014`, `NFR-005`

### Test Objective

عدم قفل شدن پزشک دیگر در همان روز

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P11-T004` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`DrA` و `DrB` هر دو آزاد در `10:00`

### Given

`DrA` و `DrB` هر دو آزاد در `10:00`

### When

ارسال هم‌زمان برای `DrA` و `DrB`

### Then

هر دو موفق شوند

### Expected Database State

۲ ردیف فعال

### Expected UI State

ندارد

### Test Type

`Concurrency`

### Execution Method

خودکار (Multi-process MySQL)

### Actual Result

`PENDING` — این تست هنوز اجرا نشده است.

### Status

- [x] `NOT_RUN`
- [ ] `PASSED`
- [ ] `FAILED`
- [ ] `BLOCKED`

### Evidence

`PENDING` — شواهد واقعی اجرا (خروجی CLI، لاگ، اسکرین‌شات یا خروجی اسکریپت بررسی) پس از اجرای تست در اینجا ثبت می‌شود.
