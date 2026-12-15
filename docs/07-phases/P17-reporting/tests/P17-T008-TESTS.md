# مشخصات تست‌های تسک `P17-T008`

**فاز:** `P17` — موتور گزارش‌گیری و خروجی‌ها (Reporting Engine)  
**تسک مرتبط:** [`P17-T008`](../tasks/P17-T008.md) — پیاده‌سازی نسخه مناسب چاپ (`layouts/print`)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P17-T008-01`

### Test ID

`TEST-P17-T008-01`

### Related Task

[`P17-T008`](../tasks/P17-T008.md) — پیاده‌سازی نسخه مناسب چاپ (`layouts/print`)

### Related Requirement

`FR-026`, `FR-009`

### Test Objective

رندر نمای چاپ بدون Sidebar

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P17-T008` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`GET /admin/reports/RPT-01?format=print`

### Given

`GET /admin/reports/RPT-01?format=print`

### When

بررسی HTML

### Then

استفاده از `layouts/print` و نام برند

### Expected Database State

ندارد

### Expected UI State

آماده چاپ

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

## مورد آزمون 2: `TEST-P17-T008-02`

### Test ID

`TEST-P17-T008-02`

### Related Task

[`P17-T008`](../tasks/P17-T008.md) — پیاده‌سازی نسخه مناسب چاپ (`layouts/print`)

### Related Requirement

`FR-026`, `FR-009`

### Test Objective

منع دسترسی مشتری به گزارش چاپ

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P17-T008` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مشتری

### Given

مشتری

### When

GET

### Then

`403`

### Expected Database State

ندارد

### Expected UI State

صفحه ۴۰۳

### Test Type

`Permission`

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

## مورد آزمون 3: `TEST-P17-T008-03`

### Test ID

`TEST-P17-T008-03`

### Related Task

[`P17-T008`](../tasks/P17-T008.md) — پیاده‌سازی نسخه مناسب چاپ (`layouts/print`)

### Related Requirement

`FR-026`, `FR-009`

### Test Objective

درج تاریخ تولید شمسی

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P17-T008` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مدیر

### Given

مدیر

### When

GET

### Then

وجود تاریخ شمسی امروز

### Expected Database State

ندارد

### Expected UI State

سربرگ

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
