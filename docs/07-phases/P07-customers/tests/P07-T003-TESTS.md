# مشخصات تست‌های تسک `P07-T003`

**فاز:** `P07` — مدیریت مشتریان — CRM (Customer Management)  
**تسک مرتبط:** [`P07-T003`](../tasks/P07-T003.md) — پیاده‌سازی ویرایش مشتری و ثبت تاریخچه تغییرات (Audit)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P07-T003-01`

### Test ID

`TEST-P07-T003-01`

### Related Task

[`P07-T003`](../tasks/P07-T003.md) — پیاده‌سازی ویرایش مشتری و ثبت تاریخچه تغییرات (Audit)

### Related Requirement

`FR-001`, `FR-005`

### Test Objective

ثبت Diff در `audit_logs` هنگام ویرایش

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P07-T003` و پیاده‌سازی قابلیت مرتبط.

### Test Data

تغییر `address`

### Given

تغییر `address`

### When

`update()`

### Then

`old_values` و `new_values` ثبت شوند

### Expected Database State

۱ ردیف Audit

### Expected UI State

ندارد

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

## مورد آزمون 2: `TEST-P07-T003-02`

### Test ID

`TEST-P07-T003-02`

### Related Task

[`P07-T003`](../tasks/P07-T003.md) — پیاده‌سازی ویرایش مشتری و ثبت تاریخچه تغییرات (Audit)

### Related Requirement

`FR-001`, `FR-005`

### Test Objective

عدم تغییر `customer_code` با Mass Assignment

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P07-T003` و پیاده‌سازی قابلیت مرتبط.

### Test Data

ارسال `customer_code=HACK`

### Given

ارسال `customer_code=HACK`

### When

`PUT /admin/customers/{id}`

### Then

کد قبلی حفظ شود

### Expected Database State

کد ثابت

### Expected UI State

ندارد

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

---

## مورد آزمون 3: `TEST-P07-T003-03`

### Test ID

`TEST-P07-T003-03`

### Related Task

[`P07-T003`](../tasks/P07-T003.md) — پیاده‌سازی ویرایش مشتری و ثبت تاریخچه تغییرات (Audit)

### Related Requirement

`FR-001`, `FR-005`

### Test Objective

منع ویرایش مشتری توسط مشتری دیگر

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P07-T003` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مشتری B

### Given

مشتری B

### When

`PUT /admin/customers/{A}`

### Then

`403`

### Expected Database State

ثابت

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
