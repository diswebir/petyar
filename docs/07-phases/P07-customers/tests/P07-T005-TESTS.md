# مشخصات تست‌های تسک `P07-T005`

**فاز:** `P07` — مدیریت مشتریان — CRM (Customer Management)  
**تسک مرتبط:** [`P07-T005`](../tasks/P07-T005.md) — پیاده‌سازی غیرفعال‌سازی، بایگانی و بازیابی مشتری  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P07-T005-01`

### Test ID

`TEST-P07-T005-01`

### Related Task

[`P07-T005`](../tasks/P07-T005.md) — پیاده‌سازی غیرفعال‌سازی، بایگانی و بازیابی مشتری

### Related Requirement

`FR-001`

### Test Objective

بایگانی موفق و ابطال نشست

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P07-T005` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مشتری بدون نوبت فعال و لاگین‌شده

### Given

مشتری بدون نوبت فعال و لاگین‌شده

### When

`archive()`

### Then

`deleted_at` پر، `is_active=0`، نشست حذف

### Expected Database State

بایگانی‌شده

### Expected UI State

Toast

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

## مورد آزمون 2: `TEST-P07-T005-02`

### Test ID

`TEST-P07-T005-02`

### Related Task

[`P07-T005`](../tasks/P07-T005.md) — پیاده‌سازی غیرفعال‌سازی، بایگانی و بازیابی مشتری

### Related Requirement

`FR-001`

### Test Objective

مسدودسازی بایگانی هنگام وجود نوبت فعال

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P07-T005` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مشتری با نوبت `confirmed`

### Given

مشتری با نوبت `confirmed`

### When

`archive(cancelActive=false)`

### Then

پرتاب استثنای تجاری `422`

### Expected Database State

مشتری فعال بماند

### Expected UI State

هشدار فارسی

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

## مورد آزمون 3: `TEST-P07-T005-03`

### Test ID

`TEST-P07-T005-03`

### Related Task

[`P07-T005`](../tasks/P07-T005.md) — پیاده‌سازی غیرفعال‌سازی، بایگانی و بازیابی مشتری

### Related Requirement

`FR-001`

### Test Objective

بازیابی مشتری بایگانی‌شده

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P07-T005` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مشتری بایگانی‌شده

### Given

مشتری بایگانی‌شده

### When

`restore()`

### Then

`deleted_at=NULL`

### Expected Database State

بازیابی‌شده

### Expected UI State

Toast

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
