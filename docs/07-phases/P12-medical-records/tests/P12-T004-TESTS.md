# مشخصات تست‌های تسک `P12-T004`

**فاز:** `P12` — پرونده پزشکی غیرقابل بازنویسی (Medical Records)  
**تسک مرتبط:** [`P12-T004`](../tasks/P12-T004.md) — پیاده‌سازی مدیریت بیماری‌ها (`pet_diseases`) با وضعیت و شدت  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P12-T004-01`

### Test ID

`TEST-P12-T004-01`

### Related Task

[`P12-T004`](../tasks/P12-T004.md) — پیاده‌سازی مدیریت بیماری‌ها (`pet_diseases`) با وضعیت و شدت

### Related Requirement

`FR-003`

### Test Objective

ثبت بیماری و تغییر وضعیت به `resolved`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P12-T004` و پیاده‌سازی قابلیت مرتبط.

### Test Data

بیماری `active`

### Given

بیماری `active`

### When

`markResolved(today)`

### Then

وضعیت `resolved` + Audit

### Expected Database State

۱ ردیف + Audit

### Expected UI State

Badge بهبود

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

## مورد آزمون 2: `TEST-P12-T004-02`

### Test ID

`TEST-P12-T004-02`

### Related Task

[`P12-T004`](../tasks/P12-T004.md) — پیاده‌سازی مدیریت بیماری‌ها (`pet_diseases`) با وضعیت و شدت

### Related Requirement

`FR-003`

### Test Objective

رد `resolved_date < diagnosed_date`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P12-T004` و پیاده‌سازی قابلیت مرتبط.

### Test Data

تاریخ بهبود قبل از تشخیص

### Given

تاریخ بهبود قبل از تشخیص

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

## مورد آزمون 3: `TEST-P12-T004-03`

### Test ID

`TEST-P12-T004-03`

### Related Task

[`P12-T004`](../tasks/P12-T004.md) — پیاده‌سازی مدیریت بیماری‌ها (`pet_diseases`) با وضعیت و شدت

### Related Requirement

`FR-003`

### Test Objective

مخفی بودن بیماری با `is_visible_to_customer=0`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P12-T004` و پیاده‌سازی قابلیت مرتبط.

### Test Data

بیماری مخفی

### Given

بیماری مخفی

### When

کوئری پنل مشتری

### Then

حذف از خروجی

### Expected Database State

ندارد

### Expected UI State

نمایش داده نشود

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
