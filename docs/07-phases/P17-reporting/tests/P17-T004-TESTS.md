# مشخصات تست‌های تسک `P17-T004`

**فاز:** `P17` — موتور گزارش‌گیری و خروجی‌ها (Reporting Engine)  
**تسک مرتبط:** [`P17-T004`](../tasks/P17-T004.md) — پیاده‌سازی گزارش‌های `RPT-13` تا `RPT-17` (بیماری‌ها، نوع حیوان، بیمه، فعالیت، بکاپ)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P17-T004-01`

### Test ID

`TEST-P17-T004-01`

### Related Task

[`P17-T004`](../tasks/P17-T004.md) — پیاده‌سازی گزارش‌های `RPT-13` تا `RPT-17` (بیماری‌ها، نوع حیوان، بیمه، فعالیت، بکاپ)

### Related Requirement

`FR-026`, `FR-025`

### Test Objective

فیلتر `RPT-15` روی `expiring_soon` و `expired`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P17-T004` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۱ منقضی، ۱ در ۱۵ روز، ۱ در ۹۰ روز (آستانه ۳۰)

### Given

۱ منقضی، ۱ در ۱۵ روز، ۱ در ۹۰ روز (آستانه ۳۰)

### When

اجرای فیلترها

### Then

دقیقاً ۱، ۱ و ۱

### Expected Database State

ندارد

### Expected UI State

Badge رنگی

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

## مورد آزمون 2: `TEST-P17-T004-02`

### Test ID

`TEST-P17-T004-02`

### Related Task

[`P17-T004`](../tasks/P17-T004.md) — پیاده‌سازی گزارش‌های `RPT-13` تا `RPT-17` (بیماری‌ها، نوع حیوان، بیمه، فعالیت، بکاپ)

### Related Requirement

`FR-026`, `FR-025`

### Test Objective

تجمیع پرتکرارترین بیماری‌ها در `RPT-13`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P17-T004` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۴ مورد پاروویروس، ۲ مورد قارچ

### Given

۴ مورد پاروویروس، ۲ مورد قارچ

### When

اجرا

### Then

پاروویروس اول (۴)

### Expected Database State

ندارد

### Expected UI State

نمودار افقی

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

## مورد آزمون 3: `TEST-P17-T004-03`

### Test ID

`TEST-P17-T004-03`

### Related Task

[`P17-T004`](../tasks/P17-T004.md) — پیاده‌سازی گزارش‌های `RPT-13` تا `RPT-17` (بیماری‌ها، نوع حیوان، بیمه، فعالیت، بکاپ)

### Related Requirement

`FR-026`, `FR-025`

### Test Objective

عدم افشای داده حساس در `RPT-16`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P17-T004` و پیاده‌سازی قابلیت مرتبط.

### Test Data

لاگ‌ها

### Given

لاگ‌ها

### When

اجرا

### Then

بدون `password`/توکن

### Expected Database State

ندارد

### Expected UI State

جدول

### Test Type

`Security`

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
