# مشخصات تست‌های تسک `P07-T007`

**فاز:** `P07` — مدیریت مشتریان — CRM (Customer Management)  
**تسک مرتبط:** [`P07-T007`](../tasks/P07-T007.md) — پیاده‌سازی صفحه فهرست مشتریان (`ADM-02`)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P07-T007-01`

### Test ID

`TEST-P07-T007-01`

### Related Task

[`P07-T007`](../tasks/P07-T007.md) — پیاده‌سازی صفحه فهرست مشتریان (`ADM-02`)

### Related Requirement

`FR-001`, `NFR-009`

### Test Objective

رندر لیست مشتریان با صفحه‌بندی

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P07-T007` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۲۰ مشتری، صفحه‌بندی ۱۵

### Given

۲۰ مشتری، صفحه‌بندی ۱۵

### When

`GET /admin/customers`

### Then

۱۵ ردیف و لینک صفحه ۲

### Expected Database State

ندارد

### Expected UI State

جدول کامل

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

## مورد آزمون 2: `TEST-P07-T007-02`

### Test ID

`TEST-P07-T007-02`

### Related Task

[`P07-T007`](../tasks/P07-T007.md) — پیاده‌سازی صفحه فهرست مشتریان (`ADM-02`)

### Related Requirement

`FR-001`, `NFR-009`

### Test Objective

نمایش پیام بدون نتیجه جست‌وجو

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P07-T007` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۱۰ مشتری

### Given

۱۰ مشتری

### When

`GET /admin/customers?q=zzzz`

### Then

پیام «نتیجه‌ای یافت نشد»

### Expected Database State

ندارد

### Expected UI State

No Search Results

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

## مورد آزمون 3: `TEST-P07-T007-03`

### Test ID

`TEST-P07-T007-03`

### Related Task

[`P07-T007`](../tasks/P07-T007.md) — پیاده‌سازی صفحه فهرست مشتریان (`ADM-02`)

### Related Requirement

`FR-001`, `NFR-009`

### Test Objective

مسدود بودن برای پزشک و مشتری

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P07-T007` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مشتری

### Given

مشتری

### When

`GET /admin/customers`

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
