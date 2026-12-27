# مشخصات تست‌های تسک `P08-T008`

**فاز:** `P08` — مدیریت حیوانات، شناسنامه و بیمه (Pet Management)  
**تسک مرتبط:** [`P08-T008`](../tasks/P08-T008.md) — پیاده‌سازی مدیریت شناسنامه حیوان (`pet_passports`)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P08-T008-01`

### Test ID

`TEST-P08-T008-01`

### Related Task

[`P08-T008`](../tasks/P08-T008.md) — پیاده‌سازی مدیریت شناسنامه حیوان (`pet_passports`)

### Related Requirement

`FR-025`

### Test Objective

ثبت شناسنامه همراه با تصویر

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P08-T008` و پیاده‌سازی قابلیت مرتبط.

### Test Data

حیوان موجود

### Given

حیوان موجود

### When

POST با شماره و فایل PDF/JPG

### Then

ثبت موفق و ذخیره خصوصی فایل

### Expected Database State

۱ ردیف + فایل

### Expected UI State

Toast

### Test Type

`Feature`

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

## مورد آزمون 2: `TEST-P08-T008-02`

### Test ID

`TEST-P08-T008-02`

### Related Task

[`P08-T008`](../tasks/P08-T008.md) — پیاده‌سازی مدیریت شناسنامه حیوان (`pet_passports`)

### Related Requirement

`FR-025`

### Test Objective

رد شماره شناسنامه تکراری

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P08-T008` و پیاده‌سازی قابلیت مرتبط.

### Test Data

شماره موجود برای حیوان دیگر

### Given

شماره موجود برای حیوان دیگر

### When

POST

### Then

`422`

### Expected Database State

۰ درج

### Expected UI State

خطای زیر فیلد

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

## مورد آزمون 3: `TEST-P08-T008-03`

### Test ID

`TEST-P08-T008-03`

### Related Task

[`P08-T008`](../tasks/P08-T008.md) — پیاده‌سازی مدیریت شناسنامه حیوان (`pet_passports`)

### Related Requirement

`FR-025`

### Test Objective

رد تاریخ صدور آینده

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P08-T008` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`issued_date = فردا`

### Given

`issued_date = فردا`

### When

POST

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
