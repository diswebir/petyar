# مشخصات تست‌های تسک `P13-T007`

**فاز:** `P13` — پنل اختصاصی پزشک (Doctor Panel)  
**تسک مرتبط:** [`P13-T007`](../tasks/P13-T007.md) — تکمیل اتصال و تست صفحه برنامه کاری پزشک (`DOC-07`) در ناوبری پنل  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P13-T007-01`

### Test ID

`TEST-P13-T007-01`

### Related Task

[`P13-T007`](../tasks/P13-T007.md) — تکمیل اتصال و تست صفحه برنامه کاری پزشک (`DOC-07`) در ناوبری پنل

### Related Requirement

`FR-011`

### Test Objective

نمایش هشدار نوبت‌های متأثر

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P13-T007` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۲ نوبت `confirmed`

### Given

۲ نوبت `confirmed`

### When

ثبت مرخصی

### Then

هشدار ۲ نوبت + لینک

### Expected Database State

۱ مرخصی

### Expected UI State

بنر هشدار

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

## مورد آزمون 2: `TEST-P13-T007-02`

### Test ID

`TEST-P13-T007-02`

### Related Task

[`P13-T007`](../tasks/P13-T007.md) — تکمیل اتصال و تست صفحه برنامه کاری پزشک (`DOC-07`) در ناوبری پنل

### Related Requirement

`FR-011`

### Test Objective

ذخیره مدت/Buffer جدید بدون تغییر نوبت قبلی

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P13-T007` و پیاده‌سازی قابلیت مرتبط.

### Test Data

نوبت قبلی `30+10`

### Given

نوبت قبلی `30+10`

### When

تغییر به `45+15`

### Then

نوبت قبلی ثابت

### Expected Database State

ثابت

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

## مورد آزمون 3: `TEST-P13-T007-03`

### Test ID

`TEST-P13-T007-03`

### Related Task

[`P13-T007`](../tasks/P13-T007.md) — تکمیل اتصال و تست صفحه برنامه کاری پزشک (`DOC-07`) در ناوبری پنل

### Related Requirement

`FR-011`

### Test Objective

نمایش صحیح در موبایل

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P13-T007` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`360px`

### Given

`360px`

### When

باز کردن `DOC-07`

### Then

بدون اسکرول افقی

### Expected Database State

ندارد

### Expected UI State

کارت‌های روز هفته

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
