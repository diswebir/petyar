# مشخصات تست‌های تسک `P20-T001`

**فاز:** `P20` — نصب‌کننده تحت وب و انتشار نهایی (Installer & Production Release)  
**تسک مرتبط:** [`P20-T001`](../tasks/P20-T001.md) — پیاده‌سازی گام ۱ و ۲ Web Installer (خوشامد + توکن نصب + بررسی محیط)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P20-T001-01`

### Test ID

`TEST-P20-T001-01`

### Related Task

[`P20-T001`](../tasks/P20-T001.md) — پیاده‌سازی گام ۱ و ۲ Web Installer (خوشامد + توکن نصب + بررسی محیط)

### Related Requirement

`FR-032`, `NFR-004`

### Test Objective

رد توکن نصب اشتباه و Rate Limit

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P20-T001` و پیاده‌سازی قابلیت مرتبط.

### Test Data

نصب‌نشده

### Given

نصب‌نشده

### When

۵ تلاش توکن غلط

### Then

`429` و عدم ورود به گام ۲

### Expected Database State

ندارد

### Expected UI State

خطای توکن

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

## مورد آزمون 2: `TEST-P20-T001-02`

### Test ID

`TEST-P20-T001-02`

### Related Task

[`P20-T001`](../tasks/P20-T001.md) — پیاده‌سازی گام ۱ و ۲ Web Installer (خوشامد + توکن نصب + بررسی محیط)

### Related Requirement

`FR-032`, `NFR-004`

### Test Objective

گزارش دقیق PHP و افزونه‌ها در گام ۲

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P20-T001` و پیاده‌سازی قابلیت مرتبط.

### Test Data

توکن تأییدشده

### Given

توکن تأییدشده

### When

`GET /install/environment`

### Then

نمایش تمام ۱۴ افزونه و پوشه‌ها

### Expected Database State

ندارد

### Expected UI State

جدول چک‌لیست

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

## مورد آزمون 3: `TEST-P20-T001-03`

### Test ID

`TEST-P20-T001-03`

### Related Task

[`P20-T001`](../tasks/P20-T001.md) — پیاده‌سازی گام ۱ و ۲ Web Installer (خوشامد + توکن نصب + بررسی محیط)

### Related Requirement

`FR-032`, `NFR-004`

### Test Objective

مسدودسازی ادامه در صورت عدم قابلیت نوشتن `storage/`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P20-T001` و پیاده‌سازی قابلیت مرتبط.

### Test Data

شبیه‌سازی پوشه غیرقابل نوشتن

### Given

شبیه‌سازی پوشه غیرقابل نوشتن

### When

GET گام ۲

### Then

دکمه ادامه غیرفعال

### Expected Database State

ندارد

### Expected UI State

هشدار قرمز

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
