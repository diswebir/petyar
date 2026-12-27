# مشخصات تست‌های تسک `P06-T009`

**فاز:** `P06` — تنظیمات مرکزی، White Label و زیرساخت لاگ (Core Settings & White Label)  
**تسک مرتبط:** [`P06-T009`](../tasks/P06-T009.md) — پیاده‌سازی `petyar:cron-heartbeat` و نمایشگر سلامت Cron  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P06-T009-01`

### Test ID

`TEST-P06-T009-01`

### Related Task

[`P06-T009`](../tasks/P06-T009.md) — پیاده‌سازی `petyar:cron-heartbeat` و نمایشگر سلامت Cron

### Related Requirement

`FR-027`, `NFR-012`

### Test Objective

ثبت نبض سلامت

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P06-T009` و پیاده‌سازی قابلیت مرتبط.

### Test Data

خالی

### Given

خالی

### When

`artisan petyar:cron-heartbeat`

### Then

`isHealthy() === true`

### Expected Database State

UTC در `settings`

### Expected UI State

ندارد

### Test Type

`Integration`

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

## مورد آزمون 2: `TEST-P06-T009-02`

### Test ID

`TEST-P06-T009-02`

### Related Task

[`P06-T009`](../tasks/P06-T009.md) — پیاده‌سازی `petyar:cron-heartbeat` و نمایشگر سلامت Cron

### Related Requirement

`FR-027`, `NFR-012`

### Test Objective

هشدار پس از ۲۰ دقیقه

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P06-T009` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۲۰ دقیقه پیش

### Given

۲۰ دقیقه پیش

### When

`isHealthy()`

### Then

`false`

### Expected Database State

ندارد

### Expected UI State

بنر هشدار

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

---

## مورد آزمون 3: `TEST-P06-T009-03`

### Test ID

`TEST-P06-T009-03`

### Related Task

[`P06-T009`](../tasks/P06-T009.md) — پیاده‌سازی `petyar:cron-heartbeat` و نمایشگر سلامت Cron

### Related Requirement

`FR-027`, `NFR-012`

### Test Objective

ثبت در `schedule:list`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P06-T009` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`schedule:list`

### Given

`schedule:list`

### When

بررسی

### Then

موجود با هر ۵ دقیقه

### Expected Database State

ندارد

### Expected UI State

ندارد

### Test Type

`Integration`

### Execution Method

خودکار (CLI)

### Actual Result

`PENDING` — این تست هنوز اجرا نشده است.

### Status

- [x] `NOT_RUN`
- [ ] `PASSED`
- [ ] `FAILED`
- [ ] `BLOCKED`

### Evidence

`PENDING` — شواهد واقعی اجرا (خروجی CLI، لاگ، اسکرین‌شات یا خروجی اسکریپت بررسی) پس از اجرای تست در اینجا ثبت می‌شود.
