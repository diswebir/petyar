# مشخصات تست‌های تسک `P10-T008`

**فاز:** `P10` — تقویم شمسی و موتور زمان‌بندی (Calendar & Scheduling)  
**تسک مرتبط:** [`P10-T008`](../tasks/P10-T008.md) — پیاده‌سازی سرویس مرخصی و استثناهای کاری پزشک  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P10-T008-01`

### Test ID

`TEST-P10-T008-01`

### Related Task

[`P10-T008`](../tasks/P10-T008.md) — پیاده‌سازی سرویس مرخصی و استثناهای کاری پزشک

### Related Requirement

`FR-011`

### Test Objective

مرخصی تمام‌روز چندروزه

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P10-T008` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`1405/10/01` تا `1405/10/03`

### Given

`1405/10/01` تا `1405/10/03`

### When

بررسی `1405/10/02`

### Then

بازه پزشک `[]`

### Expected Database State

۱ ردیف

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

## مورد آزمون 2: `TEST-P10-T008-02`

### Test ID

`TEST-P10-T008-02`

### Related Task

[`P10-T008`](../tasks/P10-T008.md) — پیاده‌سازی سرویس مرخصی و استثناهای کاری پزشک

### Related Requirement

`FR-011`

### Test Objective

مرخصی ساعتی داخل شیفت

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P10-T008` و پیاده‌سازی قابلیت مرتبط.

### Test Data

شیفت `09-13`، مرخصی `10-11`

### Given

شیفت `09-13`، مرخصی `10-11`

### When

محاسبه بازه

### Then

`[09-10, 11-13]`

### Expected Database State

۱ ردیف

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

## مورد آزمون 3: `TEST-P10-T008-03`

### Test ID

`TEST-P10-T008-03`

### Related Task

[`P10-T008`](../tasks/P10-T008.md) — پیاده‌سازی سرویس مرخصی و استثناهای کاری پزشک

### Related Requirement

`FR-011`

### Test Objective

بازگشت تعداد نوبت‌های فعال متأثر

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P10-T008` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۲ نوبت `confirmed` در روز مرخصی

### Given

۲ نوبت `confirmed` در روز مرخصی

### When

ثبت مرخصی

### Then

بازگشت `affected_appointments_count=2`

### Expected Database State

۱ ردیف

### Expected UI State

بنر هشدار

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
