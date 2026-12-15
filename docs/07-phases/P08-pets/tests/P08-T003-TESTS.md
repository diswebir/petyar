# مشخصات تست‌های تسک `P08-T003`

**فاز:** `P08` — مدیریت حیوانات، شناسنامه و بیمه (Pet Management)  
**تسک مرتبط:** [`P08-T003`](../tasks/P08-T003.md) — پیاده‌سازی مدل‌های `Pet`, `PetPassport`, `InsuranceRecord`, `PetDocument` و `PetAgeCalculator`  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P08-T003-01`

### Test ID

`TEST-P08-T003-01`

### Related Task

[`P08-T003`](../tasks/P08-T003.md) — پیاده‌سازی مدل‌های `Pet`, `PetPassport`, `InsuranceRecord`, `PetDocument` و `PetAgeCalculator`

### Related Requirement

`FR-002`, `FR-025`

### Test Objective

محاسبه سن دقیق سال و ماه

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P08-T003` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`birth_date` = ۲ سال و ۴ ماه پیش

### Given

`birth_date` = ۲ سال و ۴ ماه پیش

### When

`formatPersianAge()`

### Then

«۲ سال و ۴ ماه»

### Expected Database State

ندارد

### Expected UI State

ندارد

### Test Type

`Unit`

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

## مورد آزمون 2: `TEST-P08-T003-02`

### Test ID

`TEST-P08-T003-02`

### Related Task

[`P08-T003`](../tasks/P08-T003.md) — پیاده‌سازی مدل‌های `Pet`, `PetPassport`, `InsuranceRecord`, `PetDocument` و `PetAgeCalculator`

### Related Requirement

`FR-002`, `FR-025`

### Test Objective

حالت `birth_date = null`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P08-T003` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`null`

### Given

`null`

### When

`formatPersianAge()`

### Then

«نامشخص»

### Expected Database State

ندارد

### Expected UI State

ندارد

### Test Type

`Unit`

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

## مورد آزمون 3: `TEST-P08-T003-03`

### Test ID

`TEST-P08-T003-03`

### Related Task

[`P08-T003`](../tasks/P08-T003.md) — پیاده‌سازی مدل‌های `Pet`, `PetPassport`, `InsuranceRecord`, `PetDocument` و `PetAgeCalculator`

### Related Requirement

`FR-002`, `FR-025`

### Test Objective

محاسبه پویا وضعیت بیمه

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P08-T003` و پیاده‌سازی قابلیت مرتبط.

### Test Data

بیمه منقضی، ۱۰ روز مانده و ۹۰ روز مانده

### Given

بیمه منقضی، ۱۰ روز مانده و ۹۰ روز مانده

### When

`computeStatus(..., 30)`

### Then

`expired`, `expiring_soon`, `active`

### Expected Database State

ندارد

### Expected UI State

ندارد

### Test Type

`Unit`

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
