# مشخصات تست‌های تسک `P19-T007`

**فاز:** `P19` — تضمین کیفیت نهایی و بهینه‌سازی (Final QA & Optimization)  
**تسک مرتبط:** [`P19-T007`](../tasks/P19-T007.md) — بهینه‌سازی دیتابیس و بررسی `EXPLAIN` ۱۰ کوئری سنگین  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P19-T007-01`

### Test ID

`TEST-P19-T007-01`

### Related Task

[`P19-T007`](../tasks/P19-T007.md) — بهینه‌سازی دیتابیس و بررسی `EXPLAIN` ۱۰ کوئری سنگین

### Related Requirement

`NFR-006`

### Test Objective

استفاده از `idx_apt_doctor_date_status` در چک تداخل

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P19-T007` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۲۰٬۰۰۰ نوبت

### Given

۲۰٬۰۰۰ نوبت

### When

`EXPLAIN`

### Then

`key = idx_apt_doctor_date_status`

### Expected Database State

ندارد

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

## مورد آزمون 2: `TEST-P19-T007-02`

### Test ID

`TEST-P19-T007-02`

### Related Task

[`P19-T007`](../tasks/P19-T007.md) — بهینه‌سازی دیتابیس و بررسی `EXPLAIN` ۱۰ کوئری سنگین

### Related Requirement

`NFR-006`

### Test Objective

استفاده از `idx_act_channel_created` در مانیتورینگ

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P19-T007` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۱۰۰٬۰۰۰ لاگ

### Given

۱۰۰٬۰۰۰ لاگ

### When

`EXPLAIN`

### Then

عدم اسکن کل جدول (`type != ALL`)

### Expected Database State

ندارد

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

## مورد آزمون 3: `TEST-P19-T007-03`

### Test ID

`TEST-P19-T007-03`

### Related Task

[`P19-T007`](../tasks/P19-T007.md) — بهینه‌سازی دیتابیس و بررسی `EXPLAIN` ۱۰ کوئری سنگین

### Related Requirement

`NFR-006`

### Test Objective

استفاده از `idx_insurance_end_date` در `RPT-15`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P19-T007` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۳٬۰۰۰ حیوان

### Given

۳٬۰۰۰ حیوان

### When

`EXPLAIN`

### Then

استفاده از ایندکس

### Expected Database State

ندارد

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
