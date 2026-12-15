# مشخصات تست‌های تسک `P11-T011`

**فاز:** `P11` — موتور رزرواسیون ضد تداخل (Booking Engine)  
**تسک مرتبط:** [`P11-T011`](../tasks/P11-T011.md) — پیاده‌سازی موتور تولید تاریخ و پیش‌نمایش رزروهای دوره‌ای شمسی  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P11-T011-01`

### Test ID

`TEST-P11-T011-01`

### Related Task

[`P11-T011`](../tasks/P11-T011.md) — پیاده‌سازی موتور تولید تاریخ و پیش‌نمایش رزروهای دوره‌ای شمسی

### Related Requirement

`FR-017`, `FR-020`

### Test Objective

الگوی ماهانه شمسی از `1405/06/31` به مدت ۷ ماه

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P11-T011` و پیاده‌سازی قابلیت مرتبط.

### Test Data

شروع `1405/06/31`

### Given

شروع `1405/06/31`

### When

تولید تاریخ‌ها

### Then

`06/31, 07/30, 08/30, 09/30, 10/30, 11/30, 12/29`

### Expected Database State

۰ درج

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

---

## مورد آزمون 2: `TEST-P11-T011-02`

### Test ID

`TEST-P11-T011-02`

### Related Task

[`P11-T011`](../tasks/P11-T011.md) — پیاده‌سازی موتور تولید تاریخ و پیش‌نمایش رزروهای دوره‌ای شمسی

### Related Requirement

`FR-017`, `FR-020`

### Test Objective

سیاست `skip` در برخورد با تعطیلی

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P11-T011` و پیاده‌سازی قابلیت مرتبط.

### Test Data

هفته دوم تعطیل رسمی

### Given

هفته دوم تعطیل رسمی

### When

`preview(policy='skip')`

### Then

هفته دوم در `skipped` با دلیل `holiday`

### Expected Database State

۰ درج

### Expected UI State

جدول پیش‌نمایش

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

## مورد آزمون 3: `TEST-P11-T011-03`

### Test ID

`TEST-P11-T011-03`

### Related Task

[`P11-T011`](../tasks/P11-T011.md) — پیاده‌سازی موتور تولید تاریخ و پیش‌نمایش رزروهای دوره‌ای شمسی

### Related Requirement

`FR-017`, `FR-020`

### Test Objective

سیاست `shift_next_available` در اسلات پر

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P11-T011` و پیاده‌سازی قابلیت مرتبط.

### Test Data

شنبه پر، یکشنبه آزاد

### Given

شنبه پر، یکشنبه آزاد

### When

`preview(policy='shift_next_available')`

### Then

انتقال به یکشنبه

### Expected Database State

۰ درج

### Expected UI State

نشانگر جابه‌جاشده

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
