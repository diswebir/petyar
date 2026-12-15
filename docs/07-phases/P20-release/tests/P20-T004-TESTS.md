# مشخصات تست‌های تسک `P20-T004`

**فاز:** `P20` — نصب‌کننده تحت وب و انتشار نهایی (Installer & Production Release)  
**تسک مرتبط:** [`P20-T004`](../tasks/P20-T004.md) — پیاده‌سازی گام ۵ و ۶ Web Installer (حساب مدیر بدون رمز ثابت + تنظیمات اولیه)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P20-T004-01`

### Test ID

`TEST-P20-T004-01`

### Related Task

[`P20-T004`](../tasks/P20-T004.md) — پیاده‌سازی گام ۵ و ۶ Web Installer (حساب مدیر بدون رمز ثابت + تنظیمات اولیه)

### Related Requirement

`FR-032`, `FR-009`

### Test Objective

ساخت موفق مدیر و اتصال به نقش `admin`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P20-T004` و پیاده‌سازی قابلیت مرتبط.

### Test Data

رمز قوی ۱۲ کاراکتری

### Given

رمز قوی ۱۲ کاراکتری

### When

`POST /install/admin`

### Then

ساخت کاربر با نقش `admin`

### Expected Database State

۱ کاربر + نقش

### Expected UI State

هدایت به گام ۶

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

## مورد آزمون 2: `TEST-P20-T004-02`

### Test ID

`TEST-P20-T004-02`

### Related Task

[`P20-T004`](../tasks/P20-T004.md) — پیاده‌سازی گام ۵ و ۶ Web Installer (حساب مدیر بدون رمز ثابت + تنظیمات اولیه)

### Related Requirement

`FR-032`, `FR-009`

### Test Objective

رد رمز ضعیف `1234567890`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P20-T004` و پیاده‌سازی قابلیت مرتبط.

### Test Data

فقط عدد

### Given

فقط عدد

### When

POST

### Then

`422`

### Expected Database State

۰ کاربر

### Expected UI State

خطای رمز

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

## مورد آزمون 3: `TEST-P20-T004-03`

### Test ID

`TEST-P20-T004-03`

### Related Task

[`P20-T004`](../tasks/P20-T004.md) — پیاده‌سازی گام ۵ و ۶ Web Installer (حساب مدیر بدون رمز ثابت + تنظیمات اولیه)

### Related Requirement

`FR-032`, `FR-009`

### Test Objective

ذخیره تنظیمات اولیه برند در گام ۶

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P20-T004` و پیاده‌سازی قابلیت مرتبط.

### Test Data

نام «کلینیک آریا»، `Asia/Tehran`

### Given

نام «کلینیک آریا»، `Asia/Tehran`

### When

`POST /install/settings`

### Then

ذخیره در `settings`

### Expected Database State

بروزرسانی DB

### Expected UI State

هدایت به گام ۷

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
