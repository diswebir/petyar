# مشخصات تست‌های تسک `P07-T008`

**فاز:** `P07` — مدیریت مشتریان — CRM (Customer Management)  
**تسک مرتبط:** [`P07-T008`](../tasks/P07-T008.md) — پیاده‌سازی فرم ایجاد و ویرایش مشتری (`ADM-04`) و بازنشانی رمز  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P07-T008-01`

### Test ID

`TEST-P07-T008-01`

### Related Task

[`P07-T008`](../tasks/P07-T008.md) — پیاده‌سازی فرم ایجاد و ویرایش مشتری (`ADM-04`) و بازنشانی رمز

### Related Requirement

`FR-001`, `FR-028`

### Test Objective

ثبت مشتری از فرم و هدایت به پروفایل

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P07-T008` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مدیر

### Given

مدیر

### When

`POST /admin/customers`

### Then

`302` به `ADM-03`

### Expected Database State

۱ مشتری جدید

### Expected UI State

Toast موفقیت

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

## مورد آزمون 2: `TEST-P07-T008-02`

### Test ID

`TEST-P07-T008-02`

### Related Task

[`P07-T008`](../tasks/P07-T008.md) — پیاده‌سازی فرم ایجاد و ویرایش مشتری (`ADM-04`) و بازنشانی رمز

### Related Requirement

`FR-001`, `FR-028`

### Test Objective

بازنشانی رمز و تنظیم `must_change_password=1`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P07-T008` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مدیر و مشتری

### Given

مدیر و مشتری

### When

`POST /admin/customers/{id}/reset-password`

### Then

رمز ۱۲+ در Flash Session و غایب در لاگ

### Expected Database State

`must_change_password=1`

### Expected UI State

کادر کپی رمز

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

## مورد آزمون 3: `TEST-P07-T008-03`

### Test ID

`TEST-P07-T008-03`

### Related Task

[`P07-T008`](../tasks/P07-T008.md) — پیاده‌سازی فرم ایجاد و ویرایش مشتری (`ADM-04`) و بازنشانی رمز

### Related Requirement

`FR-001`, `FR-028`

### Test Objective

حفظ ورودی‌ها در خطای اعتبارسنجی

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P07-T008` و پیاده‌سازی قابلیت مرتبط.

### Test Data

موبایل تکراری

### Given

موبایل تکراری

### When

POST

### Then

`302` با `errors` و `old('first_name')`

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
