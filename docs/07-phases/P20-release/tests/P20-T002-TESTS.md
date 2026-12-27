# مشخصات تست‌های تسک `P20-T002`

**فاز:** `P20` — نصب‌کننده تحت وب و انتشار نهایی (Installer & Production Release)  
**تسک مرتبط:** [`P20-T002`](../tasks/P20-T002.md) — پیاده‌سازی گام ۳ Web Installer (تنظیم دیتابیس، تست اتصال و نوشتن `.env`)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P20-T002-01`

### Test ID

`TEST-P20-T002-01`

### Related Task

[`P20-T002`](../tasks/P20-T002.md) — پیاده‌سازی گام ۳ Web Installer (تنظیم دیتابیس، تست اتصال و نوشتن `.env`)

### Related Requirement

`FR-032`

### Test Objective

تست اتصال موفق و تولید `APP_KEY`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P20-T002` و پیاده‌سازی قابلیت مرتبط.

### Test Data

اطلاعات DB معتبر

### Given

اطلاعات DB معتبر

### When

`POST /install/database`

### Then

ساخت `.env` با `base64:...` و `APP_DEBUG=false`

### Expected Database State

ندارد

### Expected UI State

هدایت به گام ۴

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

## مورد آزمون 2: `TEST-P20-T002-02`

### Test ID

`TEST-P20-T002-02`

### Related Task

[`P20-T002`](../tasks/P20-T002.md) — پیاده‌سازی گام ۳ Web Installer (تنظیم دیتابیس، تست اتصال و نوشتن `.env`)

### Related Requirement

`FR-032`

### Test Objective

خطای خوانا در رمز DB اشتباه بدون بازگرداندن رمز

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P20-T002` و پیاده‌سازی قابلیت مرتبط.

### Test Data

رمز `WRONG_PASS`

### Given

رمز `WRONG_PASS`

### When

POST test

### Then

پیام فارسی خطا و نبود `WRONG_PASS` در HTML

### Expected Database State

ندارد

### Expected UI State

بنر خطا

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

---

## مورد آزمون 3: `TEST-P20-T002-03`

### Test ID

`TEST-P20-T002-03`

### Related Task

[`P20-T002`](../tasks/P20-T002.md) — پیاده‌سازی گام ۳ Web Installer (تنظیم دیتابیس، تست اتصال و نوشتن `.env`)

### Related Requirement

`FR-032`

### Test Objective

Escape صحیح رمز دارای `$` و `#` و `"`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P20-T002` و پیاده‌سازی قابلیت مرتبط.

### Test Data

رمز `p@$$#"w d`

### Given

رمز `p@$$#"w d`

### When

`EnvWriter::write` و بازخوانی `Dotenv`

### Then

مقدار دقیقاً برابر

### Expected Database State

ندارد

### Expected UI State

ندارد

### Test Type

`Unit`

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
