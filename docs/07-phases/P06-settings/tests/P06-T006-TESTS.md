# مشخصات تست‌های تسک `P06-T006`

**فاز:** `P06` — تنظیمات مرکزی، White Label و زیرساخت لاگ (Core Settings & White Label)  
**تسک مرتبط:** [`P06-T006`](../tasks/P06-T006.md) — ایجاد Migrationها و مدل‌های `activity_logs` و `audit_logs`  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P06-T006-01`

### Test ID

`TEST-P06-T006-01`

### Related Task

[`P06-T006`](../tasks/P06-T006.md) — ایجاد Migrationها و مدل‌های `activity_logs` و `audit_logs`

### Related Requirement

`FR-005`, `NFR-012`

### Test Objective

درج هر ۶ کانال

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P06-T006` و پیاده‌سازی قابلیت مرتبط.

### Test Data

جدول آماده

### Given

جدول آماده

### When

درج ۶ ردیف

### Then

موفق

### Expected Database State

۶ ردیف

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

## مورد آزمون 2: `TEST-P06-T006-02`

### Test ID

`TEST-P06-T006-02`

### Related Task

[`P06-T006`](../tasks/P06-T006.md) — ایجاد Migrationها و مدل‌های `activity_logs` و `audit_logs`

### Related Requirement

`FR-005`, `NFR-012`

### Test Objective

ذخیره JSON فارسی سالم

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P06-T006` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مقدار فارسی

### Given

مقدار فارسی

### When

درج در `audit_logs`

### Then

حروف سالم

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

## مورد آزمون 3: `TEST-P06-T006-03`

### Test ID

`TEST-P06-T006-03`

### Related Task

[`P06-T006`](../tasks/P06-T006.md) — ایجاد Migrationها و مدل‌های `activity_logs` و `audit_logs`

### Related Requirement

`FR-005`, `NFR-012`

### Test Objective

وجود ۵ ایندکس ترکیبی

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P06-T006` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`SHOW INDEX`

### Given

`SHOW INDEX`

### When

بررسی

### Then

موجود باشند

### Expected Database State

ندارد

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
