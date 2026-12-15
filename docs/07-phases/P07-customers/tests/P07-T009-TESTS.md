# مشخصات تست‌های تسک `P07-T009`

**فاز:** `P07` — مدیریت مشتریان — CRM (Customer Management)  
**تسک مرتبط:** [`P07-T009`](../tasks/P07-T009.md) — پیاده‌سازی پروفایل کامل ۷تبه مشتری (`ADM-03`)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P07-T009-01`

### Test ID

`TEST-P07-T009-01`

### Related Task

[`P07-T009`](../tasks/P07-T009.md) — پیاده‌سازی پروفایل کامل ۷تبه مشتری (`ADM-03`)

### Related Requirement

`FR-001`, `FR-007`

### Test Objective

رندر هر ۷ تب پروفایل

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P07-T009` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مشتری نمونه

### Given

مشتری نمونه

### When

درخواست با `?tab=` برای هر ۷ تب

### Then

همگی `200`

### Expected Database State

ندارد

### Expected UI State

۷ تب کامل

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

## مورد آزمون 2: `TEST-P07-T009-02`

### Test ID

`TEST-P07-T009-02`

### Related Task

[`P07-T009`](../tasks/P07-T009.md) — پیاده‌سازی پروفایل کامل ۷تبه مشتری (`ADM-03`)

### Related Requirement

`FR-001`, `FR-007`

### Test Objective

تغییر پزشک از داخل Modal تب ۵

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P07-T009` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مشتری و ۲ پزشک

### Given

مشتری و ۲ پزشک

### When

`POST /admin/customers/{id}/assign-doctor`

### Then

بسته شدن قبلی و ثبت جدید

### Expected Database State

۲ ردیف تاریخچه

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

## مورد آزمون 3: `TEST-P07-T009-03`

### Test ID

`TEST-P07-T009-03`

### Related Task

[`P07-T009`](../tasks/P07-T009.md) — پیاده‌سازی پروفایل کامل ۷تبه مشتری (`ADM-03`)

### Related Requirement

`FR-001`, `FR-007`

### Test Objective

نمایش Empty State برای مشتری بدون حیوان

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P07-T009` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مشتری تازه

### Given

مشتری تازه

### When

`?tab=pets`

### Then

پیام خالی + دکمه افزودن

### Expected Database State

ندارد

### Expected UI State

Empty State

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
