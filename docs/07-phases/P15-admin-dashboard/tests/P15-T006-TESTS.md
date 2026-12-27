# مشخصات تست‌های تسک `P15-T006`

**فاز:** `P15` — داشبورد مدیریت و تقویم تجمیعی (Admin Dashboard)  
**تسک مرتبط:** [`P15-T006`](../tasks/P15-T006.md) — پیاده‌سازی جست‌وجوی سریع سراسری (Global Search) در هدر ادمین  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P15-T006-01`

### Test ID

`TEST-P15-T006-01`

### Related Task

[`P15-T006`](../tasks/P15-T006.md) — پیاده‌سازی جست‌وجوی سریع سراسری (Global Search) در هدر ادمین

### Related Requirement

`FR-001`, `FR-002`, `FR-014`

### Test Objective

یافتن مشتری، حیوان و نوبت

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P15-T006` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`?q=1405-00001`

### Given

`?q=1405-00001`

### When

GET

### Then

نتایج دسته‌بندی‌شده

### Expected Database State

ندارد

### Expected UI State

Dropdown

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

## مورد آزمون 2: `TEST-P15-T006-02`

### Test ID

`TEST-P15-T006-02`

### Related Task

[`P15-T006`](../tasks/P15-T006.md) — پیاده‌سازی جست‌وجوی سریع سراسری (Global Search) در هدر ادمین

### Related Requirement

`FR-001`, `FR-002`, `FR-014`

### Test Objective

منع دسترسی مشتری/پزشک

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P15-T006` و پیاده‌سازی قابلیت مرتبط.

### Test Data

پزشک

### Given

پزشک

### When

GET

### Then

`403`

### Expected Database State

ندارد

### Expected UI State

ندارد

### Test Type

`Permission`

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

## مورد آزمون 3: `TEST-P15-T006-03`

### Test ID

`TEST-P15-T006-03`

### Related Task

[`P15-T006`](../tasks/P15-T006.md) — پیاده‌سازی جست‌وجوی سریع سراسری (Global Search) در هدر ادمین

### Related Requirement

`FR-001`, `FR-002`, `FR-014`

### Test Objective

پاسخ خالی برای رشته ۱ کاراکتری

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P15-T006` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`?q=ا`

### Given

`?q=ا`

### When

GET

### Then

`[]`

### Expected Database State

ندارد

### Expected UI State

ندارد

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
