# مشخصات تست‌های تسک `P14-T006`

**فاز:** `P14` — پنل اختصاصی مشتری (Customer Panel)  
**تسک مرتبط:** [`P14-T006`](../tasks/P14-T006.md) — پیاده‌سازی صفحه نوبت‌های من و مراجعات دوره‌ای (`CUS-05`)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P14-T006-01`

### Test ID

`TEST-P14-T006-01`

### Related Task

[`P14-T006`](../tasks/P14-T006.md) — پیاده‌سازی صفحه نوبت‌های من و مراجعات دوره‌ای (`CUS-05`)

### Related Requirement

`FR-014`, `FR-017`

### Test Objective

تفکیک تب آینده و گذشته

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P14-T006` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۱ آینده، ۱ گذشته

### Given

۱ آینده، ۱ گذشته

### When

درخواست هر دو تب

### Then

تفکیک دقیق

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

## مورد آزمون 2: `TEST-P14-T006-02`

### Test ID

`TEST-P14-T006-02`

### Related Task

[`P14-T006`](../tasks/P14-T006.md) — پیاده‌سازی صفحه نوبت‌های من و مراجعات دوره‌ای (`CUS-05`)

### Related Requirement

`FR-014`, `FR-017`

### Test Objective

نمایش برچسب یادآوری در تب دوره‌ای

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P14-T006` و پیاده‌سازی قابلیت مرتبط.

### Test Data

سری `reminder_only`

### Given

سری `reminder_only`

### When

`?tab=recurring`

### Then

وجود برچسب «یادآوری»

### Expected Database State

ندارد

### Expected UI State

Badge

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

## مورد آزمون 3: `TEST-P14-T006-03`

### Test ID

`TEST-P14-T006-03`

### Related Task

[`P14-T006`](../tasks/P14-T006.md) — پیاده‌سازی صفحه نوبت‌های من و مراجعات دوره‌ای (`CUS-05`)

### Related Requirement

`FR-014`, `FR-017`

### Test Objective

Empty State با دکمه رزرو

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P14-T006` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۰ نوبت

### Given

۰ نوبت

### When

GET

### Then

پیام + CTA رزرو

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
