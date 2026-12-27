# مشخصات تست‌های تسک `P04-T005`

**فاز:** `P04` — زیرساخت پروژه و اثبات نصب cPanel (Foundation & Installation Proof)  
**تسک مرتبط:** [`P04-T005`](../tasks/P04-T005.md) — پیاده‌سازی مدیریت خطای متمرکز، `correlation_id` و صفحات خطا (`SHD-02`)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P04-T005-01`

### Test ID

`TEST-P04-T005-01`

### Related Task

[`P04-T005`](../tasks/P04-T005.md) — پیاده‌سازی مدیریت خطای متمرکز، `correlation_id` و صفحات خطا (`SHD-02`)

### Related Requirement

`NFR-002`, `NFR-003`

### Test Objective

عدم افشای Stack Trace در `500`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P04-T005` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`APP_DEBUG=false`

### Given

`APP_DEBUG=false`

### When

مسیر خطاساز

### Then

کد `500`، وجود `ERR-`، نبود `vendor/`

### Expected Database State

ندارد

### Expected UI State

صفحه ۵۰۰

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

## مورد آزمون 2: `TEST-P04-T005-02`

### Test ID

`TEST-P04-T005-02`

### Related Task

[`P04-T005`](../tasks/P04-T005.md) — پیاده‌سازی مدیریت خطای متمرکز، `correlation_id` و صفحات خطا (`SHD-02`)

### Related Requirement

`NFR-002`, `NFR-003`

### Test Objective

پاسخ JSON در AJAX

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P04-T005` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`Accept: application/json`

### Given

`Accept: application/json`

### When

`DomainException(409)`

### Then

JSON شامل `code` و `message`

### Expected Database State

ندارد

### Expected UI State

ندارد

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

## مورد آزمون 3: `TEST-P04-T005-03`

### Test ID

`TEST-P04-T005-03`

### Related Task

[`P04-T005`](../tasks/P04-T005.md) — پیاده‌سازی مدیریت خطای متمرکز، `correlation_id` و صفحات خطا (`SHD-02`)

### Related Requirement

`NFR-002`, `NFR-003`

### Test Objective

عدم کرش `503` بدون DB

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P04-T005` و پیاده‌سازی قابلیت مرتبط.

### Test Data

DB قطع

### Given

DB قطع

### When

رندر `503`

### Then

کد `503` و پیام فارسی

### Expected Database State

ندارد

### Expected UI State

صفحه ۵۰۳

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
