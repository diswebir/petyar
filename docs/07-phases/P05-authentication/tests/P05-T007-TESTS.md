# مشخصات تست‌های تسک `P05-T007`

**فاز:** `P05` — احراز هویت و کنترل دسترسی (Authentication & Authorization)  
**تسک مرتبط:** [`P05-T007`](../tasks/P05-T007.md) — پیاده‌سازی لیست سفید IP اختیاری پنل مدیریت  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P05-T007-01`

### Test ID

`TEST-P05-T007-01`

### Related Task

[`P05-T007`](../tasks/P05-T007.md) — پیاده‌سازی لیست سفید IP اختیاری پنل مدیریت

### Related Requirement

`FR-028`, `NFR-001`

### Test Objective

عبور IP داخل CIDR

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P05-T007` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`10.20.0.0/16` فعال

### Given

`10.20.0.0/16` فعال

### When

`10.20.5.12`

### Then

`200`

### Expected Database State

ندارد

### Expected UI State

داشبورد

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

## مورد آزمون 2: `TEST-P05-T007-02`

### Test ID

`TEST-P05-T007-02`

### Related Task

[`P05-T007`](../tasks/P05-T007.md) — پیاده‌سازی لیست سفید IP اختیاری پنل مدیریت

### Related Requirement

`FR-028`, `NFR-001`

### Test Objective

رد IP غیرمجاز

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P05-T007` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`10.20.0.0/16` فعال

### Given

`10.20.0.0/16` فعال

### When

`203.0.113.5`

### Then

`403`

### Expected Database State

لاگ `ip_blocked`

### Expected UI State

صفحه ۴۰۳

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

## مورد آزمون 3: `TEST-P05-T007-03`

### Test ID

`TEST-P05-T007-03`

### Related Task

[`P05-T007`](../tasks/P05-T007.md) — پیاده‌سازی لیست سفید IP اختیاری پنل مدیریت

### Related Requirement

`FR-028`, `NFR-001`

### Test Objective

غیرفعال پیش‌فرض

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P05-T007` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`enabled=false`

### Given

`enabled=false`

### When

هر IP

### Then

عبور

### Expected Database State

ندارد

### Expected UI State

ندارد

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
