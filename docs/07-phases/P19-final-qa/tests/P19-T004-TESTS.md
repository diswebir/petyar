# مشخصات تست‌های تسک `P19-T004`

**فاز:** `P19` — تضمین کیفیت نهایی و بهینه‌سازی (Final QA & Optimization)  
**تسک مرتبط:** [`P19-T004`](../tasks/P19-T004.md) — تست جامع تقویم شمسی و منطقه زمانی (سال‌های ۱۳۰۰ تا ۱۴۵۰)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P19-T004-01`

### Test ID

`TEST-P19-T004-01`

### Related Task

[`P19-T004`](../tasks/P19-T004.md) — تست جامع تقویم شمسی و منطقه زمانی (سال‌های ۱۳۰۰ تا ۱۴۵۰)

### Related Requirement

`NFR-007`

### Test Objective

تطابق رفت‌وبرگشت PHP برای تمام روزهای ۱۳۰۰..۱۴۵۰

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P19-T004` و پیاده‌سازی قابلیت مرتبط.

### Test Data

~۵۵٬۰۰۰ روز

### Given

~۵۵٬۰۰۰ روز

### When

`toGregorian -> toJalali`

### Then

۰ خطا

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

---

## مورد آزمون 2: `TEST-P19-T004-02`

### Test ID

`TEST-P19-T004-02`

### Related Task

[`P19-T004`](../tasks/P19-T004.md) — تست جامع تقویم شمسی و منطقه زمانی (سال‌های ۱۳۰۰ تا ۱۴۵۰)

### Related Requirement

`NFR-007`

### Test Objective

تطابق PHP و `jalaali-js`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P19-T004` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۱٬۰۰۰ تاریخ + کبیسه‌ها

### Given

۱٬۰۰۰ تاریخ + کبیسه‌ها

### When

مقایسه خروجی

### Then

۰ اختلاف

### Expected Database State

ندارد

### Expected UI State

ندارد

### Test Type

`Date Conversion`

### Execution Method

خودکار (CLI)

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

## مورد آزمون 3: `TEST-P19-T004-03`

### Test ID

`TEST-P19-T004-03`

### Related Task

[`P19-T004`](../tasks/P19-T004.md) — تست جامع تقویم شمسی و منطقه زمانی (سال‌های ۱۳۰۰ تا ۱۴۵۰)

### Related Requirement

`NFR-007`

### Test Objective

مرز نیمه‌شب `Asia/Tehran` (`23:59` و `00:01`)

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P19-T004` و پیاده‌سازی قابلیت مرتبط.

### Test Data

نوبت و تاریخ تولد

### Given

نوبت و تاریخ تولد

### When

ذخیره و نمایش

### Then

بدون جابه‌جایی روز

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
