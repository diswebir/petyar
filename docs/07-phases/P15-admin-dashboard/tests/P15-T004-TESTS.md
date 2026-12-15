# مشخصات تست‌های تسک `P15-T004`

**فاز:** `P15` — داشبورد مدیریت و تقویم تجمیعی (Admin Dashboard)  
**تسک مرتبط:** [`P15-T004`](../tasks/P15-T004.md) — پیاده‌سازی صفحه داشبورد مدیریت (`ADM-01`) با Chart.js و فیلتر زمانی  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P15-T004-01`

### Test ID

`TEST-P15-T004-01`

### Related Task

[`P15-T004`](../tasks/P15-T004.md) — پیاده‌سازی صفحه داشبورد مدیریت (`ADM-01`) با Chart.js و فیلتر زمانی

### Related Requirement

`FR-004`, `NFR-009`

### Test Objective

رندر `ADM-01` با ۷ فیلتر زمانی

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P15-T004` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مدیر

### Given

مدیر

### When

درخواست با هر ۷ preset

### Then

`200` بدون خطا

### Expected Database State

ندارد

### Expected UI State

کارت‌ها و نمودارها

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

## مورد آزمون 2: `TEST-P15-T004-02`

### Test ID

`TEST-P15-T004-02`

### Related Task

[`P15-T004`](../tasks/P15-T004.md) — پیاده‌سازی صفحه داشبورد مدیریت (`ADM-01`) با Chart.js و فیلتر زمانی

### Related Requirement

`FR-004`, `NFR-009`

### Test Objective

رد بازه سفارشی معکوس (`from > to`)

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P15-T004` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`from=1405/10/10&to=1405/10/01`

### Given

`from=1405/10/10&to=1405/10/01`

### When

GET

### Then

`422` یا پیام خطای فارسی

### Expected Database State

ندارد

### Expected UI State

هشدار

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

## مورد آزمون 3: `TEST-P15-T004-03`

### Test ID

`TEST-P15-T004-03`

### Related Task

[`P15-T004`](../tasks/P15-T004.md) — پیاده‌سازی صفحه داشبورد مدیریت (`ADM-01`) با Chart.js و فیلتر زمانی

### Related Requirement

`FR-004`, `NFR-009`

### Test Objective

نمایش بنر هشدار وقتی Cron از کار افتاده

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P15-T004` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`last_cron_run_at` ۳۰ دقیقه پیش

### Given

`last_cron_run_at` ۳۰ دقیقه پیش

### When

`GET /admin/dashboard`

### Then

وجود متن «Cron فعال نیست»

### Expected Database State

ندارد

### Expected UI State

بنر هشدار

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
