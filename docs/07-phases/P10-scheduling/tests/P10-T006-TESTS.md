# مشخصات تست‌های تسک `P10-T006`

**فاز:** `P10` — تقویم شمسی و موتور زمان‌بندی (Calendar & Scheduling)  
**تسک مرتبط:** [`P10-T006`](../tasks/P10-T006.md) — پیاده‌سازی صفحه مدیریت ساعات کاری کلینیک، تعطیلات و انواع مراجعه (`ADM-11`)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P10-T006-01`

### Test ID

`TEST-P10-T006-01`

### Related Task

[`P10-T006`](../tasks/P10-T006.md) — پیاده‌سازی صفحه مدیریت ساعات کاری کلینیک، تعطیلات و انواع مراجعه (`ADM-11`)

### Related Requirement

`FR-010`

### Test Objective

افزودن شیفت از `ADM-11`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P10-T006` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مدیر

### Given

مدیر

### When

POST شیفت

### Then

ثبت و نمایش

### Expected Database State

۱ ردیف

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

## مورد آزمون 2: `TEST-P10-T006-02`

### Test ID

`TEST-P10-T006-02`

### Related Task

[`P10-T006`](../tasks/P10-T006.md) — پیاده‌سازی صفحه مدیریت ساعات کاری کلینیک، تعطیلات و انواع مراجعه (`ADM-11`)

### Related Requirement

`FR-010`

### Test Objective

ثبت تعطیلی رسمی با تاریخ شمسی

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P10-T006` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مدیر، `1406/01/01`

### Given

مدیر، `1406/01/01`

### When

POST

### Then

ذخیره `2027-03-21`

### Expected Database State

۱ ردیف

### Expected UI State

Badge تعطیل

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

## مورد آزمون 3: `TEST-P10-T006-03`

### Test ID

`TEST-P10-T006-03`

### Related Task

[`P10-T006`](../tasks/P10-T006.md) — پیاده‌سازی صفحه مدیریت ساعات کاری کلینیک، تعطیلات و انواع مراجعه (`ADM-11`)

### Related Requirement

`FR-010`

### Test Objective

منع دسترسی پزشک به تنظیمات کلینیک

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P10-T006` و پیاده‌سازی قابلیت مرتبط.

### Test Data

پزشک

### Given

پزشک

### When

`POST /admin/schedules/clinic`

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
