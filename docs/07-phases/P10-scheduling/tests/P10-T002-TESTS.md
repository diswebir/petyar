# مشخصات تست‌های تسک `P10-T002`

**فاز:** `P10` — تقویم شمسی و موتور زمان‌بندی (Calendar & Scheduling)  
**تسک مرتبط:** [`P10-T002`](../tasks/P10-T002.md) — پیاده‌سازی کامپوننت Date Picker شمسی (`x-jalali-picker`)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P10-T002-01`

### Test ID

`TEST-P10-T002-01`

### Related Task

[`P10-T002`](../tasks/P10-T002.md) — پیاده‌سازی کامپوننت Date Picker شمسی (`x-jalali-picker`)

### Related Requirement

`FR-020`, `NFR-008`, `NFR-014`

### Test Objective

شروع هفته از شنبه و نمایش نام ماه‌های فارسی

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P10-T002` و پیاده‌سازی قابلیت مرتبط.

### Test Data

صفحه دارای `x-jalali-picker`

### Given

صفحه دارای `x-jalali-picker`

### When

باز کردن پاپ‌اوور

### Then

اولین ستون راست «ش» و آخرین «ج»

### Expected Database State

ندارد

### Expected UI State

تقویم RTL

### Test Type

`UI`

### Execution Method

خودکار (Playwright)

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

## مورد آزمون 2: `TEST-P10-T002-02`

### Test ID

`TEST-P10-T002-02`

### Related Task

[`P10-T002`](../tasks/P10-T002.md) — پیاده‌سازی کامپوننت Date Picker شمسی (`x-jalali-picker`)

### Related Requirement

`FR-020`, `NFR-008`, `NFR-014`

### Test Objective

تطابق ۳۰ اسفند ۱۴۰۳ و ۲۹ اسفند ۱۴۰۵

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P10-T002` و پیاده‌سازی قابلیت مرتبط.

### Test Data

انتخاب اسفند ۱۴۰۳ و ۱۴۰۵

### Given

انتخاب اسفند ۱۴۰۳ و ۱۴۰۵

### When

شمارش روزها

### Then

۱۴۰۳ دارای ۳۰ روز؛ ۱۴۰۵ دارای ۲۹ روز

### Expected Database State

ندارد

### Expected UI State

نمایش صحیح

### Test Type

`Date Conversion`

### Execution Method

خودکار (Playwright)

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

## مورد آزمون 3: `TEST-P10-T002-03`

### Test ID

`TEST-P10-T002-03`

### Related Task

[`P10-T002`](../tasks/P10-T002.md) — پیاده‌سازی کامپوننت Date Picker شمسی (`x-jalali-picker`)

### Related Requirement

`FR-020`, `NFR-008`, `NFR-014`

### Test Objective

ارسال مقدار میلادی مخفی

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P10-T002` و پیاده‌سازی قابلیت مرتبط.

### Test Data

انتخاب `1405/09/24`

### Given

انتخاب `1405/09/24`

### When

بررسی مقدار hidden input

### Then

`2026-12-15`

### Expected Database State

ندارد

### Expected UI State

ورودی نمایشی `1405/09/24`

### Test Type

`UI`

### Execution Method

خودکار (Playwright)

### Actual Result

`PENDING` — این تست هنوز اجرا نشده است.

### Status

- [x] `NOT_RUN`
- [ ] `PASSED`
- [ ] `FAILED`
- [ ] `BLOCKED`

### Evidence

`PENDING` — شواهد واقعی اجرا (خروجی CLI، لاگ، اسکرین‌شات یا خروجی اسکریپت بررسی) پس از اجرای تست در اینجا ثبت می‌شود.
