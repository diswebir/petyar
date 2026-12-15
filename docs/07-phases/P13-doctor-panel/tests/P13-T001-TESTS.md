# مشخصات تست‌های تسک `P13-T001`

**فاز:** `P13` — پنل اختصاصی پزشک (Doctor Panel)  
**تسک مرتبط:** [`P13-T001`](../tasks/P13-T001.md) — پیاده‌سازی داشبورد پزشک (`DOC-01`) و منوی سایدبار پزشک  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P13-T001-01`

### Test ID

`TEST-P13-T001-01`

### Related Task

[`P13-T001`](../tasks/P13-T001.md) — پیاده‌سازی داشبورد پزشک (`DOC-01`) و منوی سایدبار پزشک

### Related Requirement

`FR-006`, `FR-016`

### Test Objective

ایزوله‌سازی داشبورد پزشک

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P13-T001` و پیاده‌سازی قابلیت مرتبط.

### Test Data

نوبت برای `DrA` و `DrB`

### Given

نوبت برای `DrA` و `DrB`

### When

`DrA` در `/doctor/dashboard`

### Then

فقط نوبت `DrA`

### Expected Database State

ندارد

### Expected UI State

لیست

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

## مورد آزمون 2: `TEST-P13-T001-02`

### Test ID

`TEST-P13-T001-02`

### Related Task

[`P13-T001`](../tasks/P13-T001.md) — پیاده‌سازی داشبورد پزشک (`DOC-01`) و منوی سایدبار پزشک

### Related Requirement

`FR-006`, `FR-016`

### Test Objective

تأیید سریع نوبت `pending` از داشبورد

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P13-T001` و پیاده‌سازی قابلیت مرتبط.

### Test Data

نوبت `pending`

### Given

نوبت `pending`

### When

POST confirm

### Then

بروزرسانی شمارنده و وضعیت

### Expected Database State

`confirmed`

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

## مورد آزمون 3: `TEST-P13-T001-03`

### Test ID

`TEST-P13-T001-03`

### Related Task

[`P13-T001`](../tasks/P13-T001.md) — پیاده‌سازی داشبورد پزشک (`DOC-01`) و منوی سایدبار پزشک

### Related Requirement

`FR-006`, `FR-016`

### Test Objective

حالت خالی بدون نوبت امروز

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P13-T001` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۰ نوبت امروز

### Given

۰ نوبت امروز

### When

`GET /doctor/dashboard`

### Then

پیام «امروز نوبتی ثبت نشده»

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
