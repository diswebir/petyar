# مشخصات تست‌های تسک `P17-T010`

**فاز:** `P17` — موتور گزارش‌گیری و خروجی‌ها (Reporting Engine)  
**تسک مرتبط:** [`P17-T010`](../tasks/P17-T010.md) — پیاده‌سازی دستور Cron یادآور بیمه‌های نزدیک به انقضا  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P17-T010-01`

### Test ID

`TEST-P17-T010-01`

### Related Task

[`P17-T010`](../tasks/P17-T010.md) — پیاده‌سازی دستور Cron یادآور بیمه‌های نزدیک به انقضا

### Related Requirement

`FR-025`, `FR-031`

### Test Objective

ارسال اعلان برای بیمه ۷ روز مانده

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P17-T010` و پیاده‌سازی قابلیت مرتبط.

### Test Data

بیمه ۷ روز دیگر منقضی

### Given

بیمه ۷ روز دیگر منقضی

### When

اجرای دستور

### Then

۲ اعلان (مشتری + مدیر)

### Expected Database State

۲ ردیف

### Expected UI State

اعلان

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

## مورد آزمون 2: `TEST-P17-T010-02`

### Test ID

`TEST-P17-T010-02`

### Related Task

[`P17-T010`](../tasks/P17-T010.md) — پیاده‌سازی دستور Cron یادآور بیمه‌های نزدیک به انقضا

### Related Requirement

`FR-025`, `FR-031`

### Test Objective

عدم ارسال تکراری در اجرای دوم همان روز

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P17-T010` و پیاده‌سازی قابلیت مرتبط.

### Test Data

اجرای مجدد

### Given

اجرای مجدد

### When

اجرای دستور

### Then

۰ اعلان جدید

### Expected Database State

همچنان ۲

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

## مورد آزمون 3: `TEST-P17-T010-03`

### Test ID

`TEST-P17-T010-03`

### Related Task

[`P17-T010`](../tasks/P17-T010.md) — پیاده‌سازی دستور Cron یادآور بیمه‌های نزدیک به انقضا

### Related Requirement

`FR-025`, `FR-031`

### Test Objective

عدم ارسال برای بیمه ۶۰ روز مانده

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P17-T010` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۶۰ روز دیگر

### Given

۶۰ روز دیگر

### When

اجرای دستور

### Then

۰ اعلان

### Expected Database State

۰ ردیف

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
