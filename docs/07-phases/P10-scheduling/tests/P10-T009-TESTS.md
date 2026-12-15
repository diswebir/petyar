# مشخصات تست‌های تسک `P10-T009`

**فاز:** `P10` — تقویم شمسی و موتور زمان‌بندی (Calendar & Scheduling)  
**تسک مرتبط:** [`P10-T009`](../tasks/P10-T009.md) — پیاده‌سازی موتور محاسبه زمان‌های آزاد (`AvailabilityEngine`)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P10-T009-01`

### Test ID

`TEST-P10-T009-01`

### Related Task

[`P10-T009`](../tasks/P10-T009.md) — پیاده‌سازی موتور محاسبه زمان‌های آزاد (`AvailabilityEngine`)

### Related Requirement

`FR-012`

### Test Objective

تولید دقیق اسلات‌های مثال مرجع (30+10)

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P10-T009` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`09:00-12:00`, `dur=30`, `buf=10`

### Given

`09:00-12:00`, `dur=30`, `buf=10`

### When

`getSlots()`

### Then

`09:00-09:30, 09:40-10:10, 10:20-10:50, 11:00-11:30`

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

---

## مورد آزمون 2: `TEST-P10-T009-02`

### Test ID

`TEST-P10-T009-02`

### Related Task

[`P10-T009`](../tasks/P10-T009.md) — پیاده‌سازی موتور محاسبه زمان‌های آزاد (`AvailabilityEngine`)

### Related Requirement

`FR-012`

### Test Objective

حذف اسلات‌های گذشته و داخل `min_notice`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P10-T009` و پیاده‌سازی قابلیت مرتبط.

### Test Data

ساعت فعلی `09:10`, `min_notice=60`

### Given

ساعت فعلی `09:10`, `min_notice=60`

### When

`getSlots(forCustomer=true)`

### Then

`09:00` و `09:40` حذف؛ `10:20` موجود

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

---

## مورد آزمون 3: `TEST-P10-T009-03`

### Test ID

`TEST-P10-T009-03`

### Related Task

[`P10-T009`](../tasks/P10-T009.md) — پیاده‌سازی موتور محاسبه زمان‌های آزاد (`AvailabilityEngine`)

### Related Requirement

`FR-012`

### Test Objective

آرایه خالی در روز تعطیل یا مرخصی

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P10-T009` و پیاده‌سازی قابلیت مرتبط.

### Test Data

تعطیلی رسمی

### Given

تعطیلی رسمی

### When

`getSlots()`

### Then

`[]` با `reason='holiday'`

### Expected Database State

ندارد

### Expected UI State

«زمان آزادی وجود ندارد»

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
