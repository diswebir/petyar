# مشخصات تست‌های تسک `P20-T008`

**فاز:** `P20` — نصب‌کننده تحت وب و انتشار نهایی (Installer & Production Release)  
**تسک مرتبط:** [`P20-T008`](../tasks/P20-T008.md) — تست بکاپ و بازیابی روی محیط تازه‌نصب‌شده  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P20-T008-01`

### Test ID

`TEST-P20-T008-01`

### Related Task

[`P20-T008`](../tasks/P20-T008.md) — تست بکاپ و بازیابی روی محیط تازه‌نصب‌شده

### Related Requirement

`FR-027`, `NFR-010`

### Test Objective

بکاپ و بازیابی `.enc` روی محیط نصب‌شده

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P20-T008` و پیاده‌سازی قابلیت مرتبط.

### Test Data

نسخه نصب‌شده از ZIP

### Given

نسخه نصب‌شده از ZIP

### When

بکاپ → حذف مشتری → Restore

### Then

بازگشت کامل مشتری و فایل‌ها

### Expected Database State

سالم

### Expected UI State

موفق

### Test Type

`Restore`

### Execution Method

خودکار/دستی مستند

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

## مورد آزمون 2: `TEST-P20-T008-02`

### Test ID

`TEST-P20-T008-02`

### Related Task

[`P20-T008`](../tasks/P20-T008.md) — تست بکاپ و بازیابی روی محیط تازه‌نصب‌شده

### Related Requirement

`FR-027`, `NFR-010`

### Test Objective

حفظ `installed.lock` پس از بازیابی

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P20-T008` و پیاده‌سازی قابلیت مرتبط.

### Test Data

پس از Restore

### Given

پس از Restore

### When

`GET /install`

### Then

همچنان `404`

### Expected Database State

قفل سالم

### Expected UI State

صفحه ۴۰۴

### Test Type

`Restore`

### Execution Method

خودکار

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

## مورد آزمون 3: `TEST-P20-T008-03`

### Test ID

`TEST-P20-T008-03`

### Related Task

[`P20-T008`](../tasks/P20-T008.md) — تست بکاپ و بازیابی روی محیط تازه‌نصب‌شده

### Related Requirement

`FR-027`, `NFR-010`

### Test Objective

ساخت `pre_restore` و لاگ `backup`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P20-T008` و پیاده‌سازی قابلیت مرتبط.

### Test Data

پس از Restore

### Given

پس از Restore

### When

بررسی جدول

### Then

موجود

### Expected Database State

ثبت‌شده

### Expected UI State

نمایش در `ADM-19`

### Test Type

`Restore`

### Execution Method

خودکار

### Actual Result

`PENDING` — این تست هنوز اجرا نشده است.

### Status

- [x] `NOT_RUN`
- [ ] `PASSED`
- [ ] `FAILED`
- [ ] `BLOCKED`

### Evidence

`PENDING` — شواهد واقعی اجرا (خروجی CLI، لاگ، اسکرین‌شات یا خروجی اسکریپت بررسی) پس از اجرای تست در اینجا ثبت می‌شود.
