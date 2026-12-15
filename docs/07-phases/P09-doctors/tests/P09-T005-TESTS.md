# مشخصات تست‌های تسک `P09-T005`

**فاز:** `P09` — مدیریت پزشکان و اختصاص مشتری (Doctor Management)  
**تسک مرتبط:** [`P09-T005`](../tasks/P09-T005.md) — پیاده‌سازی صفحه پروفایل پزشک در پنل ادمین (`ADM-09`)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P09-T005-01`

### Test ID

`TEST-P09-T005-01`

### Related Task

[`P09-T005`](../tasks/P09-T005.md) — پیاده‌سازی صفحه پروفایل پزشک در پنل ادمین (`ADM-09`)

### Related Requirement

`FR-006`

### Test Objective

رندر پروفایل پزشک و مشتریان اختصاصی

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P09-T005` و پیاده‌سازی قابلیت مرتبط.

### Test Data

پزشک با ۲ مشتری

### Given

پزشک با ۲ مشتری

### When

`GET /admin/doctors/{id}?tab=customers`

### Then

نمایش ۲ مشتری

### Expected Database State

ندارد

### Expected UI State

جدول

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

## مورد آزمون 2: `TEST-P09-T005-02`

### Test ID

`TEST-P09-T005-02`

### Related Task

[`P09-T005`](../tasks/P09-T005.md) — پیاده‌سازی صفحه پروفایل پزشک در پنل ادمین (`ADM-09`)

### Related Requirement

`FR-006`

### Test Objective

تغییر وضعیت `is_accepting_bookings`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P09-T005` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مدیر

### Given

مدیر

### When

POST toggle

### Then

تغییر `1 -> 0`

### Expected Database State

بروزرسانی DB

### Expected UI State

Badge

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

## مورد آزمون 3: `TEST-P09-T005-03`

### Test ID

`TEST-P09-T005-03`

### Related Task

[`P09-T005`](../tasks/P09-T005.md) — پیاده‌سازی صفحه پروفایل پزشک در پنل ادمین (`ADM-09`)

### Related Requirement

`FR-006`

### Test Objective

منع دسترسی پزشک دیگر

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P09-T005` و پیاده‌سازی قابلیت مرتبط.

### Test Data

پزشک B

### Given

پزشک B

### When

`GET /admin/doctors/{A}`

### Then

`403`

### Expected Database State

ندارد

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
