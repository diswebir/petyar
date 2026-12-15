# مشخصات تست‌های تسک `P08-T009`

**فاز:** `P08` — مدیریت حیوانات، شناسنامه و بیمه (Pet Management)  
**تسک مرتبط:** [`P08-T009`](../tasks/P08-T009.md) — پیاده‌سازی مدیریت بیمه‌نامه حیوان (`insurance_records`) و مدارک عمومی  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P08-T009-01`

### Test ID

`TEST-P08-T009-01`

### Related Task

[`P08-T009`](../tasks/P08-T009.md) — پیاده‌سازی مدیریت بیمه‌نامه حیوان (`insurance_records`) و مدارک عمومی

### Related Requirement

`FR-025`, `FR-030`

### Test Objective

ثبت بیمه معتبر و محاسبه وضعیت

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P08-T009` و پیاده‌سازی قابلیت مرتبط.

### Test Data

شروع دیروز، پایان ۲۰ روز دیگر

### Given

شروع دیروز، پایان ۲۰ روز دیگر

### When

POST

### Then

ثبت و وضعیت `expiring_soon`

### Expected Database State

۱ ردیف

### Expected UI State

Badge کهربایی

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

## مورد آزمون 2: `TEST-P08-T009-02`

### Test ID

`TEST-P08-T009-02`

### Related Task

[`P08-T009`](../tasks/P08-T009.md) — پیاده‌سازی مدیریت بیمه‌نامه حیوان (`insurance_records`) و مدارک عمومی

### Related Requirement

`FR-025`, `FR-030`

### Test Objective

رد `end_date < start_date`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P08-T009` و پیاده‌سازی قابلیت مرتبط.

### Test Data

پایان قبل از شروع

### Given

پایان قبل از شروع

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

---

## مورد آزمون 3: `TEST-P08-T009-03`

### Test ID

`TEST-P08-T009-03`

### Related Task

[`P08-T009`](../tasks/P08-T009.md) — پیاده‌سازی مدیریت بیمه‌نامه حیوان (`insurance_records`) و مدارک عمومی

### Related Requirement

`FR-025`, `FR-030`

### Test Objective

آپلود مدرک `is_visible_to_customer=0`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P08-T009` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مدیر مدرک داخلی آپلود کند

### Given

مدیر مدرک داخلی آپلود کند

### When

درخواست دانلود توسط مشتری

### Then

`403`

### Expected Database State

فایل محفوظ

### Expected UI State

صفحه ۴۰۳

### Test Type

`Permission`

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
