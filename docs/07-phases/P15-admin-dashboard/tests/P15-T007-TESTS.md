# مشخصات تست‌های تسک `P15-T007`

**فاز:** `P15` — داشبورد مدیریت و تقویم تجمیعی (Admin Dashboard)  
**تسک مرتبط:** [`P15-T007`](../tasks/P15-T007.md) — پیاده‌سازی نمایشگر سلامت سامانه و هشدارهای مدیریتی در داشبورد  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P15-T007-01`

### Test ID

`TEST-P15-T007-01`

### Related Task

[`P15-T007`](../tasks/P15-T007.md) — پیاده‌سازی نمایشگر سلامت سامانه و هشدارهای مدیریتی در داشبورد

### Related Requirement

`FR-004`, `FR-027`, `FR-025`

### Test Objective

شمارش بیمه‌های نزدیک به انقضا

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P15-T007` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۲ بیمه ۱۵ روز دیگر منقضی

### Given

۲ بیمه ۱۵ روز دیگر منقضی

### When

`getAlerts()`

### Then

شمارش=`2` + لینک گزارش `RPT-15`

### Expected Database State

ندارد

### Expected UI State

کارت هشدار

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

## مورد آزمون 2: `TEST-P15-T007-02`

### Test ID

`TEST-P15-T007-02`

### Related Task

[`P15-T007`](../tasks/P15-T007.md) — پیاده‌سازی نمایشگر سلامت سامانه و هشدارهای مدیریتی در داشبورد

### Related Requirement

`FR-004`, `FR-027`, `FR-025`

### Test Objective

شمارش نوبت‌های `pending` نزدیک انقضا

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P15-T007` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۱ نوبت با ۲ ساعت مانده به انقضا

### Given

۱ نوبت با ۲ ساعت مانده به انقضا

### When

`getAlerts()`

### Then

شمارش=`1`

### Expected Database State

ندارد

### Expected UI State

کارت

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

## مورد آزمون 3: `TEST-P15-T007-03`

### Test ID

`TEST-P15-T007-03`

### Related Task

[`P15-T007`](../tasks/P15-T007.md) — پیاده‌سازی نمایشگر سلامت سامانه و هشدارهای مدیریتی در داشبورد

### Related Requirement

`FR-004`, `FR-027`, `FR-025`

### Test Objective

حالت بدون هشدار

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P15-T007` و پیاده‌سازی قابلیت مرتبط.

### Test Data

بدون مورد

### Given

بدون مورد

### When

`getAlerts()`

### Then

آرایه خالی

### Expected Database State

ندارد

### Expected UI State

پیام سبز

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
