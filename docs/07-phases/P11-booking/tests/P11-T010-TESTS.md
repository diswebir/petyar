# مشخصات تست‌های تسک `P11-T010`

**فاز:** `P11` — موتور رزرواسیون ضد تداخل (Booking Engine)  
**تسک مرتبط:** [`P11-T010`](../tasks/P11-T010.md) — پیاده‌سازی تغییر زمان نوبت (Reschedule) ایمن در برابر هم‌زمانی  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P11-T010-01`

### Test ID

`TEST-P11-T010-01`

### Related Task

[`P11-T010`](../tasks/P11-T010.md) — پیاده‌سازی تغییر زمان نوبت (Reschedule) ایمن در برابر هم‌زمانی

### Related Requirement

`FR-013`, `FR-014`

### Test Objective

تغییر زمان موفق در همان روز یا روز دیگر

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P11-T010` و پیاده‌سازی قابلیت مرتبط.

### Test Data

نوبت `10:00`، `11:00` آزاد

### Given

نوبت `10:00`، `11:00` آزاد

### When

`reschedule('11:00')`

### Then

`10:00` آزاد و `11:00` قفل

### Expected Database State

بروزرسانی + Audit

### Expected UI State

Toast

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

## مورد آزمون 2: `TEST-P11-T010-02`

### Test ID

`TEST-P11-T010-02`

### Related Task

[`P11-T010`](../tasks/P11-T010.md) — پیاده‌سازی تغییر زمان نوبت (Reschedule) ایمن در برابر هم‌زمانی

### Related Requirement

`FR-013`, `FR-014`

### Test Objective

رد انتقال به اسلات پر بدون تخریب قبلی

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P11-T010` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`11:00` پر

### Given

`11:00` پر

### When

`reschedule('11:00')`

### Then

`409` و نوبت همچنان `10:00`

### Expected Database State

بدون تغییر

### Expected UI State

خطا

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

## مورد آزمون 3: `TEST-P11-T010-03`

### Test ID

`TEST-P11-T010-03`

### Related Task

[`P11-T010`](../tasks/P11-T010.md) — پیاده‌سازی تغییر زمان نوبت (Reschedule) ایمن در برابر هم‌زمانی

### Related Requirement

`FR-013`, `FR-014`

### Test Objective

منع تغییر زمان نوبت `completed`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P11-T010` و پیاده‌سازی قابلیت مرتبط.

### Test Data

نوبت `completed`

### Given

نوبت `completed`

### When

`reschedule()`

### Then

`422`

### Expected Database State

بدون تغییر

### Expected UI State

خطا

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
