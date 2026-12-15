# مشخصات تست‌های تسک `P19-T008`

**فاز:** `P19` — تضمین کیفیت نهایی و بهینه‌سازی (Final QA & Optimization)  
**تسک مرتبط:** [`P19-T008`](../tasks/P19-T008.md) — تست کامل بکاپ، رمزنگاری و بازیابی روی دیتاست بزرگ  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P19-T008-01`

### Test ID

`TEST-P19-T008-01`

### Related Task

[`P19-T008`](../tasks/P19-T008.md) — تست کامل بکاپ، رمزنگاری و بازیابی روی دیتاست بزرگ

### Related Requirement

`NFR-010`, `FR-027`

### Test Objective

تطابق شمارش تمام جداول غیرموقت پس از بازیابی

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P19-T008` و پیاده‌سازی قابلیت مرتبط.

### Test Data

دیتاست نمونه + ۱۰ فایل

### Given

دیتاست نمونه + ۱۰ فایل

### When

بکاپ → پاک‌سازی → Restore

### Then

تعداد ردیف ۳۹ جدول غیرموقت ۱۰۰٪ برابر

### Expected Database State

دقیقاً یکسان

### Expected UI State

ندارد

### Test Type

`Restore`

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

## مورد آزمون 2: `TEST-P19-T008-02`

### Test ID

`TEST-P19-T008-02`

### Related Task

[`P19-T008`](../tasks/P19-T008.md) — تست کامل بکاپ، رمزنگاری و بازیابی روی دیتاست بزرگ

### Related Requirement

`NFR-010`, `FR-027`

### Test Objective

تطابق `SHA-256` فایل‌های خصوصی پس از بازیابی

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P19-T008` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۱۰ فایل

### Given

۱۰ فایل

### When

Restore

### Then

همه ۱۰ هش برابر

### Expected Database State

فایل‌ها سالم

### Expected UI State

ندارد

### Test Type

`Restore`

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

## مورد آزمون 3: `TEST-P19-T008-03`

### Test ID

`TEST-P19-T008-03`

### Related Task

[`P19-T008`](../tasks/P19-T008.md) — تست کامل بکاپ، رمزنگاری و بازیابی روی دیتاست بزرگ

### Related Requirement

`NFR-010`, `FR-027`

### Test Objective

تست اسکریپت اضطراری `decrypt-backup.php`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P19-T008` و پیاده‌سازی قابلیت مرتبط.

### Test Data

فایل `.enc`

### Given

فایل `.enc`

### When

رمزگشایی مستقل

### Then

ZIP قابل باز شدن و سالم

### Expected Database State

ندارد

### Expected UI State

ندارد

### Test Type

`Restore`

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
