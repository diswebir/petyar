# مشخصات تست‌های تسک `P04-T010`

**فاز:** `P04` — زیرساخت پروژه و اثبات نصب cPanel (Foundation & Installation Proof)  
**تسک مرتبط:** [`P04-T010`](../tasks/P04-T010.md) — پیکربندی محیط تست خودکار (Pest + Playwright + Pint)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P04-T010-01`

### Test ID

`TEST-P04-T010-01`

### Related Task

[`P04-T010`](../tasks/P04-T010.md) — پیکربندی محیط تست خودکار (Pest + Playwright + Pint)

### Related Requirement

`NFR-011`

### Test Objective

Smoke Test Pest

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P04-T010` و پیاده‌سازی قابلیت مرتبط.

### Test Data

پیکربندی کامل

### Given

پیکربندی کامل

### When

`vendor/bin/pest`

### Then

کد `0`

### Expected Database State

DB تمیز

### Expected UI State

ندارد

### Test Type

`Unit`

### Execution Method

خودکار (CLI)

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

## مورد آزمون 2: `TEST-P04-T010-02`

### Test ID

`TEST-P04-T010-02`

### Related Task

[`P04-T010`](../tasks/P04-T010.md) — پیکربندی محیط تست خودکار (Pest + Playwright + Pint)

### Related Requirement

`NFR-011`

### Test Objective

بررسی سبک کد Pint

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P04-T010` و پیاده‌سازی قابلیت مرتبط.

### Test Data

کد پایه

### Given

کد پایه

### When

`vendor/bin/pint --test`

### Then

۰ خطا

### Expected Database State

ندارد

### Expected UI State

ندارد

### Test Type

`Unit`

### Execution Method

خودکار (CLI)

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

## مورد آزمون 3: `TEST-P04-T010-03`

### Test ID

`TEST-P04-T010-03`

### Related Task

[`P04-T010`](../tasks/P04-T010.md) — پیکربندی محیط تست خودکار (Pest + Playwright + Pint)

### Related Requirement

`NFR-011`

### Test Objective

Smoke Test `360px` Playwright

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P04-T010` و پیاده‌سازی قابلیت مرتبط.

### Test Data

سرور محلی

### Given

سرور محلی

### When

باز کردن `/login` در `360×800`

### Then

`scrollWidth <= clientWidth`

### Expected Database State

ندارد

### Expected UI State

بدون اسکرول افقی

### Test Type

`Responsive`

### Execution Method

خودکار (Playwright)

### Actual Result

`PENDING` — این تست هنوز اجرا نشده است.

### Status

- [x] `NOT_RUN`
- [ ] `PASSED`
- [ ] `FAILED`
- [ ] `BLOCKED`

### Evidence

`PENDING` — شواهد واقعی اجرا (خروجی CLI، لاگ، اسکرین‌شات یا خروجی اسکریپت بررسی) پس از اجرای تست در اینجا ثبت می‌شود.
