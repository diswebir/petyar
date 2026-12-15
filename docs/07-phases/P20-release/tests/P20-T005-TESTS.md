# مشخصات تست‌های تسک `P20-T005`

**فاز:** `P20` — نصب‌کننده تحت وب و انتشار نهایی (Installer & Production Release)  
**تسک مرتبط:** [`P20-T005`](../tasks/P20-T005.md) — پیاده‌سازی گام ۷ و ۸ Web Installer (بررسی نهایی، قفل `installed.lock` و حذف توکن)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P20-T005-01`

### Test ID

`TEST-P20-T005-01`

### Related Task

[`P20-T005`](../tasks/P20-T005.md) — پیاده‌سازی گام ۷ و ۸ Web Installer (بررسی نهایی، قفل `installed.lock` و حذف توکن)

### Related Requirement

`FR-032`, `NFR-001`

### Test Objective

قفل کامل و بازگشت `404` روی `/install*`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P20-T005` و پیاده‌سازی قابلیت مرتبط.

### Test Data

اتمام گام ۸

### Given

اتمام گام ۸

### When

`GET /install` و `POST /install/admin`

### Then

`404`

### Expected Database State

وجود `installed.lock`، نبود `install.token`

### Expected UI State

صفحه ۴۰۴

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

## مورد آزمون 2: `TEST-P20-T005-02`

### Test ID

`TEST-P20-T005-02`

### Related Task

[`P20-T005`](../tasks/P20-T005.md) — پیاده‌سازی گام ۷ و ۸ Web Installer (بررسی نهایی، قفل `installed.lock` و حذف توکن)

### Related Requirement

`FR-032`, `NFR-001`

### Test Objective

نمایش دستور Cron با مسیر واقعی سرور

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P20-T005` و پیاده‌سازی قابلیت مرتبط.

### Test Data

صفحه گام ۸

### Given

صفحه گام ۸

### When

بررسی HTML

### Then

شامل `base_path('artisan') . ' schedule:run'`

### Expected Database State

ندارد

### Expected UI State

کادر کپی Cron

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

## مورد آزمون 3: `TEST-P20-T005-03`

### Test ID

`TEST-P20-T005-03`

### Related Task

[`P20-T005`](../tasks/P20-T005.md) — پیاده‌سازی گام ۷ و ۸ Web Installer (بررسی نهایی، قفل `installed.lock` و حذف توکن)

### Related Requirement

`FR-032`, `NFR-001`

### Test Objective

رد تکمیل در گام ۷ اگر مدیر ساخته نشده

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P20-T005` و پیاده‌سازی قابلیت مرتبط.

### Test Data

جدول `users` خالی

### Given

جدول `users` خالی

### When

`POST /install/finish`

### Then

رد با خطا

### Expected Database State

بدون `installed.lock`

### Expected UI State

هشدار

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
