# مشخصات تست‌های تسک `P09-T002`

**فاز:** `P09` — مدیریت پزشکان و اختصاص مشتری (Doctor Management)  
**تسک مرتبط:** [`P09-T002`](../tasks/P09-T002.md) — پیاده‌سازی سرویس CRUD پزشکان (`DoctorService`)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P09-T002-01`

### Test ID

`TEST-P09-T002-01`

### Related Task

[`P09-T002`](../tasks/P09-T002.md) — پیاده‌سازی سرویس CRUD پزشکان (`DoctorService`)

### Related Requirement

`FR-006`

### Test Objective

ایجاد موفق پزشک با کد `DOC-0001`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P09-T002` و پیاده‌سازی قابلیت مرتبط.

### Test Data

داده معتبر

### Given

داده معتبر

### When

`DoctorService::create`

### Then

ساخت `user` + نقش `doctor` + کد

### Expected Database State

درج در ۳ جدول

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

## مورد آزمون 2: `TEST-P09-T002-02`

### Test ID

`TEST-P09-T002-02`

### Related Task

[`P09-T002`](../tasks/P09-T002.md) — پیاده‌سازی سرویس CRUD پزشکان (`DoctorService`)

### Related Requirement

`FR-006`

### Test Objective

رد Buffer منفی یا `> 180`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P09-T002` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`default_buffer_minutes=-5`

### Given

`default_buffer_minutes=-5`

### When

اعتبارسنجی

### Then

`422`

### Expected Database State

۰ درج

### Expected UI State

خطای فیلد

### Test Type

`Validation`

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

## مورد آزمون 3: `TEST-P09-T002-03`

### Test ID

`TEST-P09-T002-03`

### Related Task

[`P09-T002`](../tasks/P09-T002.md) — پیاده‌سازی سرویس CRUD پزشکان (`DoctorService`)

### Related Requirement

`FR-006`

### Test Objective

منع بایگانی پزشک دارای نوبت فعال

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P09-T002` و پیاده‌سازی قابلیت مرتبط.

### Test Data

پزشک با نوبت `confirmed`

### Given

پزشک با نوبت `confirmed`

### When

`archive()`

### Then

`422`

### Expected Database State

پزشک فعال بماند

### Expected UI State

هشدار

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
