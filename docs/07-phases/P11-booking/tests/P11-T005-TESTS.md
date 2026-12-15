# مشخصات تست‌های تسک `P11-T005`

**فاز:** `P11` — موتور رزرواسیون ضد تداخل (Booking Engine)  
**تسک مرتبط:** [`P11-T005`](../tasks/P11-T005.md) — پیاده‌سازی محدودیت‌های روزانه، هفتگی و فعال رزرو (`BookingLimitService`)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P11-T005-01`

### Test ID

`TEST-P11-T005-01`

### Related Task

[`P11-T005`](../tasks/P11-T005.md) — پیاده‌سازی محدودیت‌های روزانه، هفتگی و فعال رزرو (`BookingLimitService`)

### Related Requirement

`FR-018`

### Test Objective

سقف روزانه: `2` مجاز، `3` رد (با شمارش `completed`)

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P11-T005` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`max_daily=2`؛ ۱ `completed` و ۱ `confirmed`

### Given

`max_daily=2`؛ ۱ `completed` و ۱ `confirmed`

### When

تلاش رزرو سوم در همان روز

### Then

پرتاب `BookingLimitExceededException` (`422`)

### Expected Database State

۲ نوبت

### Expected UI State

پیام سقف روزانه

### Test Type

`Integration`

### Execution Method

خودکار (Pest)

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

## مورد آزمون 2: `TEST-P11-T005-02`

### Test ID

`TEST-P11-T005-02`

### Related Task

[`P11-T005`](../tasks/P11-T005.md) — پیاده‌سازی محدودیت‌های روزانه، هفتگی و فعال رزرو (`BookingLimitService`)

### Related Requirement

`FR-018`

### Test Objective

سقف هفتگی شمسی (شنبه تا جمعه)

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P11-T005` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`max_weekly=5`؛ ۵ نوبت در این هفته

### Given

`max_weekly=5`؛ ۵ نوبت در این هفته

### When

تلاش ۶ام در جمعه (رد) و در شنبه هفته بعد (قبول)

### Then

جمعه رد، شنبه قبول

### Expected Database State

۶ نوبت

### Expected UI State

ندارد

### Test Type

`Integration`

### Execution Method

خودکار (Pest)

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

## مورد آزمون 3: `TEST-P11-T005-03`

### Test ID

`TEST-P11-T005-03`

### Related Task

[`P11-T005`](../tasks/P11-T005.md) — پیاده‌سازی محدودیت‌های روزانه، هفتگی و فعال رزرو (`BookingLimitService`)

### Related Requirement

`FR-018`

### Test Objective

عدم شمارش `cancelled` در سقف فعال

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P11-T005` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`max_active=2`؛ ۱ `confirmed` و ۳ `cancelled`

### Given

`max_active=2`؛ ۱ `confirmed` و ۳ `cancelled`

### When

تلاش رزرو جدید

### Then

پذیرفته شود

### Expected Database State

۲ فعال

### Expected UI State

ندارد

### Test Type

`Integration`

### Execution Method

خودکار (Pest)

### Actual Result

`PENDING` — این تست هنوز اجرا نشده است.

### Status

- [x] `NOT_RUN`
- [ ] `PASSED`
- [ ] `FAILED`
- [ ] `BLOCKED`

### Evidence

`PENDING` — شواهد واقعی اجرا (خروجی CLI، لاگ، اسکرین‌شات یا خروجی اسکریپت بررسی) پس از اجرای تست در اینجا ثبت می‌شود.
