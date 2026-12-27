# مشخصات تست‌های تسک `P10-T007`

**فاز:** `P10` — تقویم شمسی و موتور زمان‌بندی (Calendar & Scheduling)  
**تسک مرتبط:** [`P10-T007`](../tasks/P10-T007.md) — پیاده‌سازی سرویس شیفت‌های پزشک (با اعتبارسنجی زیرمجموعه کلینیک و استراحت میان‌روز)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P10-T007-01`

### Test ID

`TEST-P10-T007-01`

### Related Task

[`P10-T007`](../tasks/P10-T007.md) — پیاده‌سازی سرویس شیفت‌های پزشک (با اعتبارسنجی زیرمجموعه کلینیک و استراحت میان‌روز)

### Related Requirement

`FR-011`

### Test Objective

رد شیفت پزشک خارج از ساعات کلینیک

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P10-T007` و پیاده‌سازی قابلیت مرتبط.

### Test Data

کلینیک `09:00-13:00`

### Given

کلینیک `09:00-13:00`

### When

پزشک `08:00-12:00`

### Then

`422`

### Expected Database State

۰ درج

### Expected UI State

خطای فارسی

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

## مورد آزمون 2: `TEST-P10-T007-02`

### Test ID

`TEST-P10-T007-02`

### Related Task

[`P10-T007`](../tasks/P10-T007.md) — پیاده‌سازی سرویس شیفت‌های پزشک (با اعتبارسنجی زیرمجموعه کلینیک و استراحت میان‌روز)

### Related Requirement

`FR-011`

### Test Objective

کسر استراحت میان‌روز از بازه

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P10-T007` و پیاده‌سازی قابلیت مرتبط.

### Test Data

شیفت `09:00-17:00`، استراحت `13:00-14:00`

### Given

شیفت `09:00-17:00`، استراحت `13:00-14:00`

### When

محاسبه بازه‌ها

### Then

`[09-13, 14-17]`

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

## مورد آزمون 3: `TEST-P10-T007-03`

### Test ID

`TEST-P10-T007-03`

### Related Task

[`P10-T007`](../tasks/P10-T007.md) — پیاده‌سازی سرویس شیفت‌های پزشک (با اعتبارسنجی زیرمجموعه کلینیک و استراحت میان‌روز)

### Related Requirement

`FR-011`

### Test Objective

وضعیت `pending` هنگام فعال بودن الزام تأیید

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P10-T007` و پیاده‌سازی قابلیت مرتبط.

### Test Data

تنظیم `schedule_requires_approval=true`

### Given

تنظیم `schedule_requires_approval=true`

### When

ذخیره توسط پزشک

### Then

`approval_status='pending'`

### Expected Database State

۱ ردیف pending

### Expected UI State

Badge انتظار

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
