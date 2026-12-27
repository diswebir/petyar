# مشخصات تست‌های تسک `P10-T011`

**فاز:** `P10` — تقویم شمسی و موتور زمان‌بندی (Calendar & Scheduling)  
**تسک مرتبط:** [`P10-T011`](../tasks/P10-T011.md) — پیاده‌سازی کامپوننت تقویم شمسی روز/هفته/ماه (`x-jalali-calendar`)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P10-T011-01`

### Test ID

`TEST-P10-T011-01`

### Related Task

[`P10-T011`](../tasks/P10-T011.md) — پیاده‌سازی کامپوننت تقویم شمسی روز/هفته/ماه (`x-jalali-calendar`)

### Related Requirement

`FR-019`, `FR-020`, `NFR-014`

### Test Objective

تغییر بین نمای روزانه، هفتگی و ماهانه

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P10-T011` و پیاده‌سازی قابلیت مرتبط.

### Test Data

کامپوننت با داده‌های نمونه

### Given

کامپوننت با داده‌های نمونه

### When

کلیک دکمه‌های نما

### Then

رندر صحیح هر ۳ نما

### Expected Database State

ندارد

### Expected UI State

ستون‌ها درست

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

## مورد آزمون 2: `TEST-P10-T011-02`

### Test ID

`TEST-P10-T011-02`

### Related Task

[`P10-T011`](../tasks/P10-T011.md) — پیاده‌سازی کامپوننت تقویم شمسی روز/هفته/ماه (`x-jalali-calendar`)

### Related Requirement

`FR-019`, `FR-020`, `NFR-014`

### Test Objective

انتشار رویداد `slot-selected` با کلیک اسلات آزاد

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P10-T011` و پیاده‌سازی قابلیت مرتبط.

### Test Data

اسلات `10:20` آزاد

### Given

اسلات `10:20` آزاد

### When

کلیک

### Then

ارسال تاریخ میلادی و `10:20`

### Expected Database State

ندارد

### Expected UI State

باز شدن Modal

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

## مورد آزمون 3: `TEST-P10-T011-03`

### Test ID

`TEST-P10-T011-03`

### Related Task

[`P10-T011`](../tasks/P10-T011.md) — پیاده‌سازی کامپوننت تقویم شمسی روز/هفته/ماه (`x-jalali-calendar`)

### Related Requirement

`FR-019`, `FR-020`, `NFR-014`

### Test Objective

نمای پیش‌فرض روزانه در عرض `360px`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P10-T011` و پیاده‌سازی قابلیت مرتبط.

### Test Data

عرض `360px`

### Given

عرض `360px`

### When

بارگذاری

### Then

نمای روزانه بدون اسکرول افقی

### Expected Database State

ندارد

### Expected UI State

واکنش‌گرا

### Test Type

`Responsive`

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
