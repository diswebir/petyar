# مشخصات تست‌های تسک `P10-T004`

**فاز:** `P10` — تقویم شمسی و موتور زمان‌بندی (Calendar & Scheduling)  
**تسک مرتبط:** [`P10-T004`](../tasks/P10-T004.md) — پیاده‌سازی سرویس ساعات کاری کلینیک (چندشیفته)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P10-T004-01`

### Test ID

`TEST-P10-T004-01`

### Related Task

[`P10-T004`](../tasks/P10-T004.md) — پیاده‌سازی سرویس ساعات کاری کلینیک (چندشیفته)

### Related Requirement

`FR-010`

### Test Objective

ثبت دو شیفت صبح و عصر

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P10-T004` و پیاده‌سازی قابلیت مرتبط.

### Test Data

شنبه `09:00-13:00` و `16:00-20:00`

### Given

شنبه `09:00-13:00` و `16:00-20:00`

### When

ذخیره

### Then

هر دو ثبت شوند

### Expected Database State

۲ ردیف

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

## مورد آزمون 2: `TEST-P10-T004-02`

### Test ID

`TEST-P10-T004-02`

### Related Task

[`P10-T004`](../tasks/P10-T004.md) — پیاده‌سازی سرویس ساعات کاری کلینیک (چندشیفته)

### Related Requirement

`FR-010`

### Test Objective

رد دو شیفت هم‌پوشان

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P10-T004` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`09:00-13:00` موجود

### Given

`09:00-13:00` موجود

### When

افزودن `12:30-15:00`

### Then

`422`

### Expected Database State

۱ ردیف

### Expected UI State

خطای هم‌پوشانی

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

## مورد آزمون 3: `TEST-P10-T004-03`

### Test ID

`TEST-P10-T004-03`

### Related Task

[`P10-T004`](../tasks/P10-T004.md) — پیاده‌سازی سرویس ساعات کاری کلینیک (چندشیفته)

### Related Requirement

`FR-010`

### Test Objective

روز بدون شیفت (جمعه) → آرایه خالی

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P10-T004` و پیاده‌سازی قابلیت مرتبط.

### Test Data

جمعه

### Given

جمعه

### When

`getOpenIntervalsForDate`

### Then

`[]`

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
