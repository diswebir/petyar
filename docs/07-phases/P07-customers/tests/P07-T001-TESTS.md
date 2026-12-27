# مشخصات تست‌های تسک `P07-T001`

**فاز:** `P07` — مدیریت مشتریان — CRM (Customer Management)  
**تسک مرتبط:** [`P07-T001`](../tasks/P07-T001.md) — ایجاد Migrationها و مدل‌های `customers` و `customer_notes`  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P07-T001-01`

### Test ID

`TEST-P07-T001-01`

### Related Task

[`P07-T001`](../tasks/P07-T001.md) — ایجاد Migrationها و مدل‌های `customers` و `customer_notes`

### Related Requirement

`FR-001`

### Test Objective

یکتایی `customer_code` و `user_id`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P07-T001` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مشتری موجود

### Given

مشتری موجود

### When

درج مشتری با `user_id` یا کد تکراری

### Then

پرتاب `QueryException`

### Expected Database State

۱ ردیف

### Expected UI State

ندارد

### Test Type

`Database`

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

## مورد آزمون 2: `TEST-P07-T001-02`

### Test ID

`TEST-P07-T001-02`

### Related Task

[`P07-T001`](../tasks/P07-T001.md) — ایجاد Migrationها و مدل‌های `customers` و `customer_notes`

### Related Requirement

`FR-001`

### Test Objective

پیش‌فرض `visible_to_doctor=0` روی یادداشت

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P07-T001` و پیاده‌سازی قابلیت مرتبط.

### Test Data

درج یادداشت بدون فیلد

### Given

درج یادداشت بدون فیلد

### When

بررسی مقدار

### Then

`0` باشد

### Expected Database State

۱ ردیف

### Expected UI State

ندارد

### Test Type

`Database`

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

## مورد آزمون 3: `TEST-P07-T001-03`

### Test ID

`TEST-P07-T001-03`

### Related Task

[`P07-T001`](../tasks/P07-T001.md) — ایجاد Migrationها و مدل‌های `customers` و `customer_notes`

### Related Requirement

`FR-001`

### Test Objective

حفظ تاریخچه با Soft Delete

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P07-T001` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مشتری با یادداشت

### Given

مشتری با یادداشت

### When

`$customer->delete()`

### Then

یادداشت باقی بماند و `deleted_at` پر شود

### Expected Database State

بدون حذف فیزیکی

### Expected UI State

ندارد

### Test Type

`Database`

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
