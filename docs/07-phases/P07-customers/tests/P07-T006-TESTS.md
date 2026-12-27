# مشخصات تست‌های تسک `P07-T006`

**فاز:** `P07` — مدیریت مشتریان — CRM (Customer Management)  
**تسک مرتبط:** [`P07-T006`](../tasks/P07-T006.md) — پیاده‌سازی یادداشت‌های مدیریتی مشتری (`customer_notes`)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P07-T006-01`

### Test ID

`TEST-P07-T006-01`

### Related Task

[`P07-T006`](../tasks/P07-T006.md) — پیاده‌سازی یادداشت‌های مدیریتی مشتری (`customer_notes`)

### Related Requirement

`FR-001`, `FR-029`

### Test Objective

ایجاد و حذف منطقی یادداشت توسط مدیر

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P07-T006` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مدیر

### Given

مدیر

### When

POST سپس DELETE

### Then

ثبت و Soft Delete موفق

### Expected Database State

`deleted_at` پر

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

## مورد آزمون 2: `TEST-P07-T006-02`

### Test ID

`TEST-P07-T006-02`

### Related Task

[`P07-T006`](../tasks/P07-T006.md) — پیاده‌سازی یادداشت‌های مدیریتی مشتری (`customer_notes`)

### Related Requirement

`FR-001`, `FR-029`

### Test Objective

منع دسترسی مشتری به یادداشت مدیریتی

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P07-T006` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مشتری مالک پرونده

### Given

مشتری مالک پرونده

### When

درخواست به endpoint یادداشت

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

---

## مورد آزمون 3: `TEST-P07-T006-03`

### Test ID

`TEST-P07-T006-03`

### Related Task

[`P07-T006`](../tasks/P07-T006.md) — پیاده‌سازی یادداشت‌های مدیریتی مشتری (`customer_notes`)

### Related Requirement

`FR-001`, `FR-029`

### Test Objective

منع دیدن یادداشت `visible_to_doctor=0` توسط پزشک

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P07-T006` و پیاده‌سازی قابلیت مرتبط.

### Test Data

پزشک اختصاصی

### Given

پزشک اختصاصی

### When

`CustomerNotePolicy::view`

### Then

`false`؛ برای `visible_to_doctor=1` برابر `true`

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
