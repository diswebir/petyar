# مشخصات تست‌های تسک `P05-T009`

**فاز:** `P05` — احراز هویت و کنترل دسترسی (Authentication & Authorization)  
**تسک مرتبط:** [`P05-T009`](../tasks/P05-T009.md) — پیاده‌سازی صفحه مدیریت نقش‌ها و ماتریس مجوزها (`ADM-20`)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P05-T009-01`

### Test ID

`TEST-P05-T009-01`

### Related Task

[`P05-T009`](../tasks/P05-T009.md) — پیاده‌سازی صفحه مدیریت نقش‌ها و ماتریس مجوزها (`ADM-20`)

### Related Requirement

`FR-029`

### Test Objective

منع لغو `roles.configure` روی `admin`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P05-T009` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مدیر

### Given

مدیر

### When

POST بدون `roles.configure`

### Then

`422` یا حفظ اجباری

### Expected Database State

مجوز بماند

### Expected UI State

خطای محافظتی

### Test Type

`Security`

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

## مورد آزمون 2: `TEST-P05-T009-02`

### Test ID

`TEST-P05-T009-02`

### Related Task

[`P05-T009`](../tasks/P05-T009.md) — پیاده‌سازی صفحه مدیریت نقش‌ها و ماتریس مجوزها (`ADM-20`)

### Related Requirement

`FR-029`

### Test Objective

ساخت و حذف نقش سفارشی

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P05-T009` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مدیر

### Given

مدیر

### When

ایجاد «پذیرش» و حذف

### Then

موفق

### Expected Database State

درج و حذف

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

## مورد آزمون 3: `TEST-P05-T009-03`

### Test ID

`TEST-P05-T009-03`

### Related Task

[`P05-T009`](../tasks/P05-T009.md) — پیاده‌سازی صفحه مدیریت نقش‌ها و ماتریس مجوزها (`ADM-20`)

### Related Requirement

`FR-029`

### Test Objective

منع حذف نقش سیستمی `doctor`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P05-T009` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مدیر

### Given

مدیر

### When

DELETE

### Then

`422`/`403`

### Expected Database State

حفظ شود

### Expected UI State

خطا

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
