# مشخصات تست‌های تسک `P13-T003`

**فاز:** `P13` — پنل اختصاصی پزشک (Doctor Panel)  
**تسک مرتبط:** [`P13-T003`](../tasks/P13-T003.md) — پیاده‌سازی صفحه مدیریت نوبت‌های پزشک (`DOC-03`)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P13-T003-01`

### Test ID

`TEST-P13-T003-01`

### Related Task

[`P13-T003`](../tasks/P13-T003.md) — پیاده‌سازی صفحه مدیریت نوبت‌های پزشک (`DOC-03`)

### Related Requirement

`FR-016`, `FR-014`

### Test Objective

فیلتر ۴ تب

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P13-T003` و پیاده‌سازی قابلیت مرتبط.

### Test Data

نوبت‌های مختلف

### Given

نوبت‌های مختلف

### When

درخواست هر ۴ تب

### Then

تعداد دقیق

### Expected Database State

ندارد

### Expected UI State

جدول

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

## مورد آزمون 2: `TEST-P13-T003-02`

### Test ID

`TEST-P13-T003-02`

### Related Task

[`P13-T003`](../tasks/P13-T003.md) — پیاده‌سازی صفحه مدیریت نوبت‌های پزشک (`DOC-03`)

### Related Requirement

`FR-016`, `FR-014`

### Test Objective

رد نوبت با دلیل و آزادسازی ظرفیت

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P13-T003` و پیاده‌سازی قابلیت مرتبط.

### Test Data

نوبت `pending`

### Given

نوبت `pending`

### When

POST reject

### Then

وضعیت `rejected`

### Expected Database State

تاریخچه + دلیل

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

## مورد آزمون 3: `TEST-P13-T003-03`

### Test ID

`TEST-P13-T003-03`

### Related Task

[`P13-T003`](../tasks/P13-T003.md) — پیاده‌سازی صفحه مدیریت نوبت‌های پزشک (`DOC-03`)

### Related Requirement

`FR-016`, `FR-014`

### Test Objective

منع تأیید نوبت پزشک دیگر

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P13-T003` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`DrA` روی نوبت `DrB`

### Given

`DrA` روی نوبت `DrB`

### When

POST confirm

### Then

`403`

### Expected Database State

بدون تغییر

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
