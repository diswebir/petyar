# مشخصات تست‌های تسک `P10-T005`

**فاز:** `P10` — تقویم شمسی و موتور زمان‌بندی (Calendar & Scheduling)  
**تسک مرتبط:** [`P10-T005`](../tasks/P10-T005.md) — پیاده‌سازی سرویس تعطیلات (رسمی/اختصاصی/اضطراری) و ساعات ویژه + ایمپورت JSON  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P10-T005-01`

### Test ID

`TEST-P10-T005-01`

### Related Task

[`P10-T005`](../tasks/P10-T005.md) — پیاده‌سازی سرویس تعطیلات (رسمی/اختصاصی/اضطراری) و ساعات ویژه + ایمپورت JSON

### Related Requirement

`FR-010`

### Test Objective

بستن کامل روز با `emergency_closure`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P10-T005` و پیاده‌سازی قابلیت مرتبط.

### Test Data

شنبه کاری + تعطیلی اضطراری

### Given

شنبه کاری + تعطیلی اضطراری

### When

`getOpenIntervalsForDate`

### Then

`[]`

### Expected Database State

۱ استثنا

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

## مورد آزمون 2: `TEST-P10-T005-02`

### Test ID

`TEST-P10-T005-02`

### Related Task

[`P10-T005`](../tasks/P10-T005.md) — پیاده‌سازی سرویس تعطیلات (رسمی/اختصاصی/اضطراری) و ساعات ویژه + ایمپورت JSON

### Related Requirement

`FR-010`

### Test Objective

جایگزینی شیفت با `special_hours`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P10-T005` و پیاده‌سازی قابلیت مرتبط.

### Test Data

شنبه عادی `09-20` + `special_hours 10-14`

### Given

شنبه عادی `09-20` + `special_hours 10-14`

### When

`getOpenIntervalsForDate`

### Then

`[10:00-14:00]`

### Expected Database State

۱ استثنا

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

## مورد آزمون 3: `TEST-P10-T005-03`

### Test ID

`TEST-P10-T005-03`

### Related Task

[`P10-T005`](../tasks/P10-T005.md) — پیاده‌سازی سرویس تعطیلات (رسمی/اختصاصی/اضطراری) و ساعات ویژه + ایمپورت JSON

### Related Requirement

`FR-010`

### Test Objective

ایمپورت JSON تعطیلات بدون تکراری

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P10-T005` و پیاده‌سازی قابلیت مرتبط.

### Test Data

JSON با ۲۴ تعطیلی (تکرار ۱ مورد)

### Given

JSON با ۲۴ تعطیلی (تکرار ۱ مورد)

### When

`import()`

### Then

۲۴ درج، تکراری رد/آپدیت

### Expected Database State

۲۴ ردیف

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
