# مشخصات تست‌های تسک `P09-T003`

**فاز:** `P09` — مدیریت پزشکان و اختصاص مشتری (Doctor Management)  
**تسک مرتبط:** [`P09-T003`](../tasks/P09-T003.md) — پیاده‌سازی صفحه فهرست پزشکان (`ADM-08`)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P09-T003-01`

### Test ID

`TEST-P09-T003-01`

### Related Task

[`P09-T003`](../tasks/P09-T003.md) — پیاده‌سازی صفحه فهرست پزشکان (`ADM-08`)

### Related Requirement

`FR-006`

### Test Objective

رندر لیست پزشکان و شمارش مشتریان

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P09-T003` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۳ پزشک

### Given

۳ پزشک

### When

`GET /admin/doctors`

### Then

نمایش دقیق

### Expected Database State

ندارد

### Expected UI State

جدول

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

## مورد آزمون 2: `TEST-P09-T003-02`

### Test ID

`TEST-P09-T003-02`

### Related Task

[`P09-T003`](../tasks/P09-T003.md) — پیاده‌سازی صفحه فهرست پزشکان (`ADM-08`)

### Related Requirement

`FR-006`

### Test Objective

فیلتر بر اساس تخصص

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P09-T003` و پیاده‌سازی قابلیت مرتبط.

### Test Data

جراحی و داخلی

### Given

جراحی و داخلی

### When

`?specialty=جراحی`

### Then

۱ ردیف

### Expected Database State

ندارد

### Expected UI State

جدول فیلترشده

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

## مورد آزمون 3: `TEST-P09-T003-03`

### Test ID

`TEST-P09-T003-03`

### Related Task

[`P09-T003`](../tasks/P09-T003.md) — پیاده‌سازی صفحه فهرست پزشکان (`ADM-08`)

### Related Requirement

`FR-006`

### Test Objective

منع دسترسی مشتری

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P09-T003` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مشتری

### Given

مشتری

### When

`GET /admin/doctors`

### Then

`403`

### Expected Database State

ندارد

### Expected UI State

صفحه ۴۰۳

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
