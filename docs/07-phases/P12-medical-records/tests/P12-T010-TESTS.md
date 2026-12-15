# مشخصات تست‌های تسک `P12-T010`

**فاز:** `P12` — پرونده پزشکی غیرقابل بازنویسی (Medical Records)  
**تسک مرتبط:** [`P12-T010`](../tasks/P12-T010.md) — اتصال نمای کامل پرونده پزشکی و واکسیناسیون در `ADM-06`  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P12-T010-01`

### Test ID

`TEST-P12-T010-01`

### Related Task

[`P12-T010`](../tasks/P12-T010.md) — اتصال نمای کامل پرونده پزشکی و واکسیناسیون در `ADM-06`

### Related Requirement

`FR-003`

### Test Objective

نمایش بنر حساسیت شدید در `ADM-06`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P12-T010` و پیاده‌سازی قابلیت مرتبط.

### Test Data

حیوان با حساسیت `life_threatening`

### Given

حیوان با حساسیت `life_threatening`

### When

`GET /admin/pets/{id}`

### Then

وجود متن حساسیت در بنر

### Expected Database State

ندارد

### Expected UI State

بنر قرمز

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

## مورد آزمون 2: `TEST-P12-T010-02`

### Test ID

`TEST-P12-T010-02`

### Related Task

[`P12-T010`](../tasks/P12-T010.md) — اتصال نمای کامل پرونده پزشکی و واکسیناسیون در `ADM-06`

### Related Requirement

`FR-003`

### Test Objective

رندر تایم‌لاین و واکسن‌ها

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P12-T010` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۲ ویزیت و ۲ واکسن

### Given

۲ ویزیت و ۲ واکسن

### When

تب پزشکی و واکسن

### Then

نمایش هر ۴ مورد

### Expected Database State

ندارد

### Expected UI State

کارت‌ها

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

## مورد آزمون 3: `TEST-P12-T010-03`

### Test ID

`TEST-P12-T010-03`

### Related Task

[`P12-T010`](../tasks/P12-T010.md) — اتصال نمای کامل پرونده پزشکی و واکسیناسیون در `ADM-06`

### Related Requirement

`FR-003`

### Test Objective

نمایش `internal_doctor_note` برای مدیر

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P12-T010` و پیاده‌سازی قابلیت مرتبط.

### Test Data

ویزیت با یادداشت داخلی

### Given

ویزیت با یادداشت داخلی

### When

مدیر

### Then

قابل مشاهده (با برچسب «داخلی»)

### Expected Database State

ندارد

### Expected UI State

برچسب داخلی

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
