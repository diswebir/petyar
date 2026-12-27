# مشخصات تست‌های تسک `P12-T008`

**فاز:** `P12` — پرونده پزشکی غیرقابل بازنویسی (Medical Records)  
**تسک مرتبط:** [`P12-T008`](../tasks/P12-T008.md) — پیاده‌سازی اصلاح کنترل‌شده ویزیت (Amendment) با دلیل و ممیزی  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P12-T008-01`

### Test ID

`TEST-P12-T008-01`

### Related Task

[`P12-T008`](../tasks/P12-T008.md) — پیاده‌سازی اصلاح کنترل‌شده ویزیت (Amendment) با دلیل و ممیزی

### Related Requirement

`FR-003`, `FR-005`

### Test Objective

اصلاح موفق در مهلت ۴۸ ساعت با دلیل

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P12-T008` و پیاده‌سازی قابلیت مرتبط.

### Test Data

ویزیت ۲ ساعت پیش پزشک A

### Given

ویزیت ۲ ساعت پیش پزشک A

### When

`amend(reason='تصحیح دوز')`

### Then

بروزرسانی + `amended_at` + Audit

### Expected Database State

ردیف `amended` در Audit

### Expected UI State

نشان اصلاح‌شده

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

## مورد آزمون 2: `TEST-P12-T008-02`

### Test ID

`TEST-P12-T008-02`

### Related Task

[`P12-T008`](../tasks/P12-T008.md) — پیاده‌سازی اصلاح کنترل‌شده ویزیت (Amendment) با دلیل و ممیزی

### Related Requirement

`FR-003`, `FR-005`

### Test Objective

رد اصلاح پس از ۵۰ ساعت برای پزشک

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P12-T008` و پیاده‌سازی قابلیت مرتبط.

### Test Data

ویزیت ۵۰ ساعت پیش

### Given

ویزیت ۵۰ ساعت پیش

### When

`amend()` توسط پزشک

### Then

`403`/`422` (اما مدیر مجاز)

### Expected Database State

بدون تغییر

### Expected UI State

پیام انقضای مهلت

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

---

## مورد آزمون 3: `TEST-P12-T008-03`

### Test ID

`TEST-P12-T008-03`

### Related Task

[`P12-T008`](../tasks/P12-T008.md) — پیاده‌سازی اصلاح کنترل‌شده ویزیت (Amendment) با دلیل و ممیزی

### Related Requirement

`FR-003`, `FR-005`

### Test Objective

رد اصلاح بدون `amendment_reason`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P12-T008` و پیاده‌سازی قابلیت مرتبط.

### Test Data

ویزیت ۲ ساعت پیش

### Given

ویزیت ۲ ساعت پیش

### When

`amend(reason='')`

### Then

`422`

### Expected Database State

بدون تغییر

### Expected UI State

خطای فیلد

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
