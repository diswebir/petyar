# مشخصات تست‌های تسک `P12-T006`

**فاز:** `P12` — پرونده پزشکی غیرقابل بازنویسی (Medical Records)  
**تسک مرتبط:** [`P12-T006`](../tasks/P12-T006.md) — پیاده‌سازی مدیریت واکسیناسیون (`vaccination_records`)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P12-T006-01`

### Test ID

`TEST-P12-T006-01`

### Related Task

[`P12-T006`](../tasks/P12-T006.md) — پیاده‌سازی مدیریت واکسیناسیون (`vaccination_records`)

### Related Requirement

`FR-003`

### Test Objective

ثبت واکسن با دوز یادآور سال آینده

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P12-T006` و پیاده‌سازی قابلیت مرتبط.

### Test Data

هاری، دوز بعدی ۱ سال دیگر

### Given

هاری، دوز بعدی ۱ سال دیگر

### When

`record()`

### Then

ثبت موفق

### Expected Database State

۱ ردیف

### Expected UI State

جدول واکسن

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

## مورد آزمون 2: `TEST-P12-T006-02`

### Test ID

`TEST-P12-T006-02`

### Related Task

[`P12-T006`](../tasks/P12-T006.md) — پیاده‌سازی مدیریت واکسیناسیون (`vaccination_records`)

### Related Requirement

`FR-003`

### Test Objective

رد `next_due_date <= administered_date`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P12-T006` و پیاده‌سازی قابلیت مرتبط.

### Test Data

دوز بعدی دیروز

### Given

دوز بعدی دیروز

### When

POST

### Then

`422`

### Expected Database State

۰ درج

### Expected UI State

خطای فیلد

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

---

## مورد آزمون 3: `TEST-P12-T006-03`

### Test ID

`TEST-P12-T006-03`

### Related Task

[`P12-T006`](../tasks/P12-T006.md) — پیاده‌سازی مدیریت واکسیناسیون (`vaccination_records`)

### Related Requirement

`FR-003`

### Test Objective

رد تاریخ تزریق آینده

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P12-T006` و پیاده‌سازی قابلیت مرتبط.

### Test Data

فردا

### Given

فردا

### When

POST

### Then

`422`

### Expected Database State

۰ درج

### Expected UI State

خطای فیلد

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
