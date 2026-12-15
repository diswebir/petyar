# مشخصات تست‌های تسک `P10-T001`

**فاز:** `P10` — تقویم شمسی و موتور زمان‌بندی (Calendar & Scheduling)  
**تسک مرتبط:** [`P10-T001`](../tasks/P10-T001.md) — پیاده‌سازی سرویس تقویم شمسی (`JalaliDateService`) و تست مرزهای سال/کبیسه  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-CALENDAR-001` **(تست اجباری مرجع بخش ۲۳ `MASTER_PROMPT.md`)**

### Test ID

`TEST-CALENDAR-001`

### Related Task

[`P10-T001`](../tasks/P10-T001.md) — پیاده‌سازی سرویس تقویم شمسی (`JalaliDateService`) و تست مرزهای سال/کبیسه

### Related Requirement

`FR-020`, `NFR-007`

### Test Objective

بررسی تبدیل صحیح تاریخ شمسی و میلادی در مرز سال و سال کبیسه

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P10-T001` و پیاده‌سازی قابلیت مرتبط.

### Test Data

تاریخ‌های `1403/12/30` (کبیسه)، `1404/01/01`، `1405/09/24`، `1405/12/29` (غیرکبیسه) و `1406/01/01`

### Given

تاریخ‌های `1403/12/30` (کبیسه)، `1404/01/01`، `1405/09/24`، `1405/12/29` (غیرکبیسه) و `1406/01/01`

### When

تبدیل به میلادی، ذخیره در ستون `DATE` و بازیابی به شمسی در منطقه زمانی `Asia/Tehran`

### Then

دقیقاً مطابق تاریخ اولیه (`2025-03-20`, `2025-03-21`, `2026-12-15`, `2027-03-20`, `2027-03-21`) بدون جابه‌جایی روز

### Expected Database State

میلادی دقیق در ستون `DATE`

### Expected UI State

نمایش شمسی دقیق

### Test Type

`Date Conversion`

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

## مورد آزمون 2: `TEST-P10-T001-02`

### Test ID

`TEST-P10-T001-02`

### Related Task

[`P10-T001`](../tasks/P10-T001.md) — پیاده‌سازی سرویس تقویم شمسی (`JalaliDateService`) و تست مرزهای سال/کبیسه

### Related Requirement

`FR-020`, `NFR-007`

### Test Objective

رد تاریخ‌های نامعتبر `1405/12/30` و `1405/07/31`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P10-T001` و پیاده‌سازی قابلیت مرتبط.

### Test Data

تاریخ‌های نامعتبر

### Given

تاریخ‌های نامعتبر

### When

`ValidJalaliDateRule`

### Then

رد با پیام خطای فارسی

### Expected Database State

ندارد

### Expected UI State

خطای زیر فیلد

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

## مورد آزمون 3: `TEST-P10-T001-03`

### Test ID

`TEST-P10-T001-03`

### Related Task

[`P10-T001`](../tasks/P10-T001.md) — پیاده‌سازی سرویس تقویم شمسی (`JalaliDateService`) و تست مرزهای سال/کبیسه

### Related Requirement

`FR-020`, `NFR-007`

### Test Objective

عدم رانش روز در `addJalaliMonthsClamped`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P10-T001` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`1405/01/31` (`anchor=31`)

### Given

`1405/01/31` (`anchor=31`)

### When

افزودن `6`، `11` و `12` ماه

### Then

`1405/07/30`، `1405/12/29` و `1406/01/31`

### Expected Database State

ندارد

### Expected UI State

ندارد

### Test Type

`Date Conversion`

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
