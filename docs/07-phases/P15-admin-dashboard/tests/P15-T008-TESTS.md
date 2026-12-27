# مشخصات تست‌های تسک `P15-T008`

**فاز:** `P15` — داشبورد مدیریت و تقویم تجمیعی (Admin Dashboard)  
**تسک مرتبط:** [`P15-T008`](../tasks/P15-T008.md) — اتصال عملکرد واقعی و نوبت‌ها در تب‌های `ADM-09` (پروفایل پزشک)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P15-T008-01`

### Test ID

`TEST-P15-T008-01`

### Related Task

[`P15-T008`](../tasks/P15-T008.md) — اتصال عملکرد واقعی و نوبت‌ها در تب‌های `ADM-09` (پروفایل پزشک)

### Related Requirement

`FR-006`, `FR-004`

### Test Objective

تأیید مرخصی `pending` پزشک

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P15-T008` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مرخصی `pending`

### Given

مرخصی `pending`

### When

POST approve

### Then

`approved` + اعلان پزشک

### Expected Database State

بروزرسانی DB

### Expected UI State

Toast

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

## مورد آزمون 2: `TEST-P15-T008-02`

### Test ID

`TEST-P15-T008-02`

### Related Task

[`P15-T008`](../tasks/P15-T008.md) — اتصال عملکرد واقعی و نوبت‌ها در تب‌های `ADM-09` (پروفایل پزشک)

### Related Requirement

`FR-006`, `FR-004`

### Test Objective

رد مرخصی با دلیل

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P15-T008` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مرخصی `pending`

### Given

مرخصی `pending`

### When

POST reject

### Then

`rejected` + اعلان

### Expected Database State

بروزرسانی DB

### Expected UI State

Toast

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

## مورد آزمون 3: `TEST-P15-T008-03`

### Test ID

`TEST-P15-T008-03`

### Related Task

[`P15-T008`](../tasks/P15-T008.md) — اتصال عملکرد واقعی و نوبت‌ها در تب‌های `ADM-09` (پروفایل پزشک)

### Related Requirement

`FR-006`, `FR-004`

### Test Objective

نمایش آمار عملکرد در تب ۶

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P15-T008` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۱۰ نوبت

### Given

۱۰ نوبت

### When

`?tab=performance`

### Then

ارقام منطبق با `ADM-01`

### Expected Database State

ندارد

### Expected UI State

جدول/KPI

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
