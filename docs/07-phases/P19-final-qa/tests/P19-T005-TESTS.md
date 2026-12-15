# مشخصات تست‌های تسک `P19-T005`

**فاز:** `P19` — تضمین کیفیت نهایی و بهینه‌سازی (Final QA & Optimization)  
**تسک مرتبط:** [`P19-T005`](../tasks/P19-T005.md) — تست UI، واکنش‌گرایی، RTL، دسترس‌پذیری و نبود CDN در کل ۴۱ صفحه  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P19-T005-01`

### Test ID

`TEST-P19-T005-01`

### Related Task

[`P19-T005`](../tasks/P19-T005.md) — تست UI، واکنش‌گرایی، RTL، دسترس‌پذیری و نبود CDN در کل ۴۱ صفحه

### Related Requirement

`NFR-008`, `NFR-009`, `NFR-013`, `NFR-014`

### Test Objective

بررسی `360/768/1280/1920` روی کل صفحات

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P19-T005` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۴۱ صفحه (جز گام‌های میانی نصب)

### Given

۴۱ صفحه (جز گام‌های میانی نصب)

### When

اندازه‌گیری `scrollWidth`

### Then

`scrollWidth <= clientWidth` در همه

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

---

## مورد آزمون 2: `TEST-P19-T005-02`

### Test ID

`TEST-P19-T005-02`

### Related Task

[`P19-T005`](../tasks/P19-T005.md) — تست UI، واکنش‌گرایی، RTL، دسترس‌پذیری و نبود CDN در کل ۴۱ صفحه

### Related Requirement

`NFR-008`, `NFR-009`, `NFR-013`, `NFR-014`

### Test Objective

صفر خطای کنسول و ۴۰۴ فایل استاتیک

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P19-T005` و پیاده‌سازی قابلیت مرتبط.

### Test Data

شنود `console` و `response`

### Given

شنود `console` و `response`

### When

پیمایش کل صفحات

### Then

۰ `console.error` و ۰ Asset `404`

### Expected Database State

ندارد

### Expected UI State

تمیز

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

## مورد آزمون 3: `TEST-P19-T005-03`

### Test ID

`TEST-P19-T005-03`

### Related Task

[`P19-T005`](../tasks/P19-T005.md) — تست UI، واکنش‌گرایی، RTL، دسترس‌پذیری و نبود CDN در کل ۴۱ صفحه

### Related Requirement

`NFR-008`, `NFR-009`, `NFR-013`, `NFR-014`

### Test Objective

صفر درخواست CDN خارجی

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P19-T005` و پیاده‌سازی قابلیت مرتبط.

### Test Data

شنود `request`

### Given

شنود `request`

### When

پیمایش کل صفحات

### Then

۰ درخواست خارجی

### Expected Database State

ندارد

### Expected UI State

Self-Hosted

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
