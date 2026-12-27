# مشخصات تست‌های تسک `P09-T004`

**فاز:** `P09` — مدیریت پزشکان و اختصاص مشتری (Doctor Management)  
**تسک مرتبط:** [`P09-T004`](../tasks/P09-T004.md) — پیاده‌سازی فرم ایجاد و ویرایش پزشک (`ADM-10`)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P09-T004-01`

### Test ID

`TEST-P09-T004-01`

### Related Task

[`P09-T004`](../tasks/P09-T004.md) — پیاده‌سازی فرم ایجاد و ویرایش پزشک (`ADM-10`)

### Related Requirement

`FR-006`

### Test Objective

ثبت پزشک جدید از فرم

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P09-T004` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مدیر

### Given

مدیر

### When

POST معتبر

### Then

`302` به `ADM-09`

### Expected Database State

۱ پزشک جدید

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

## مورد آزمون 2: `TEST-P09-T004-02`

### Test ID

`TEST-P09-T004-02`

### Related Task

[`P09-T004`](../tasks/P09-T004.md) — پیاده‌سازی فرم ایجاد و ویرایش پزشک (`ADM-10`)

### Related Requirement

`FR-006`

### Test Objective

ویرایش رنگ تقویم و مدت ویزیت

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P09-T004` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مدیر

### Given

مدیر

### When

PUT با `#2563EB` و `45`

### Then

بروزرسانی موفق

### Expected Database State

ثبت در DB و Audit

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

## مورد آزمون 3: `TEST-P09-T004-03`

### Test ID

`TEST-P09-T004-03`

### Related Task

[`P09-T004`](../tasks/P09-T004.md) — پیاده‌سازی فرم ایجاد و ویرایش پزشک (`ADM-10`)

### Related Requirement

`FR-006`

### Test Objective

رد رنگ HEX نامعتبر

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P09-T004` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`calendar_color=red`

### Given

`calendar_color=red`

### When

POST

### Then

`422`

### Expected Database State

۰ درج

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
