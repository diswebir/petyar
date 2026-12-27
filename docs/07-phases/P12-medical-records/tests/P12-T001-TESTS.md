# مشخصات تست‌های تسک `P12-T001`

**فاز:** `P12` — پرونده پزشکی غیرقابل بازنویسی (Medical Records)  
**تسک مرتبط:** [`P12-T001`](../tasks/P12-T001.md) — ایجاد Migrationها و مدل‌های پرونده پزشکی (`TBL-30..35`)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P12-T001-01`

### Test ID

`TEST-P12-T001-01`

### Related Task

[`P12-T001`](../tasks/P12-T001.md) — ایجاد Migrationها و مدل‌های پرونده پزشکی (`TBL-30..35`)

### Related Requirement

`FR-003`

### Test Objective

یکتایی `appointment_id` در `visits`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P12-T001` و پیاده‌سازی قابلیت مرتبط.

### Test Data

ویزیت موجود برای نوبت ۱

### Given

ویزیت موجود برای نوبت ۱

### When

درج دومین ویزیت برای نوبت ۱

### Then

پرتاب `QueryException`

### Expected Database State

۱ ردیف

### Expected UI State

ندارد

### Test Type

`Database`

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

## مورد آزمون 2: `TEST-P12-T001-02`

### Test ID

`TEST-P12-T001-02`

### Related Task

[`P12-T001`](../tasks/P12-T001.md) — ایجاد Migrationها و مدل‌های پرونده پزشکی (`TBL-30..35`)

### Related Requirement

`FR-003`

### Test Objective

یکتایی `pet_id` در `medical_records`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P12-T001` و پیاده‌سازی قابلیت مرتبط.

### Test Data

سرپرونده موجود

### Given

سرپرونده موجود

### When

درج تکراری

### Then

پرتاب خطا

### Expected Database State

۱ ردیف

### Expected UI State

ندارد

### Test Type

`Database`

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

## مورد آزمون 3: `TEST-P12-T001-03`

### Test ID

`TEST-P12-T001-03`

### Related Task

[`P12-T001`](../tasks/P12-T001.md) — ایجاد Migrationها و مدل‌های پرونده پزشکی (`TBL-30..35`)

### Related Requirement

`FR-003`

### Test Objective

rollback تمیز `000012`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P12-T001` و پیاده‌سازی قابلیت مرتبط.

### Test Data

اجراشده

### Given

اجراشده

### When

rollback

### Then

بدون خطا

### Expected Database State

حذف ۶ جدول

### Expected UI State

ندارد

### Test Type

`Database`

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
