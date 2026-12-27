# مشخصات تست‌های تسک `P10-T003`

**فاز:** `P10` — تقویم شمسی و موتور زمان‌بندی (Calendar & Scheduling)  
**تسک مرتبط:** [`P10-T003`](../tasks/P10-T003.md) — ایجاد Migrationها، مدل‌ها و Seeder پایه جداول زمان‌بندی (`TBL-21..24`)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P10-T003-01`

### Test ID

`TEST-P10-T003-01`

### Related Task

[`P10-T003`](../tasks/P10-T003.md) — ایجاد Migrationها، مدل‌ها و Seeder پایه جداول زمان‌بندی (`TBL-21..24`)

### Related Requirement

`FR-010`, `FR-011`

### Test Objective

اجرای Migration و Seed شیفت پایه

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P10-T003` و پیاده‌سازی قابلیت مرتبط.

### Test Data

DB خالی

### Given

DB خالی

### When

migrate + seed

### Then

شنبه–چهارشنبه ۲ شیفت، پنج‌شنبه ۱ شیفت، جمعه ۰

### Expected Database State

۱۱ ردیف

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

## مورد آزمون 2: `TEST-P10-T003-02`

### Test ID

`TEST-P10-T003-02`

### Related Task

[`P10-T003`](../tasks/P10-T003.md) — ایجاد Migrationها، مدل‌ها و Seeder پایه جداول زمان‌بندی (`TBL-21..24`)

### Related Requirement

`FR-010`, `FR-011`

### Test Objective

رد `start_time >= end_time`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P10-T003` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`14:00` تا `12:00`

### Given

`14:00` تا `12:00`

### When

درج در `clinic_schedules`

### Then

پرتاب خطا

### Expected Database State

۰ درج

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

## مورد آزمون 3: `TEST-P10-T003-03`

### Test ID

`TEST-P10-T003-03`

### Related Task

[`P10-T003`](../tasks/P10-T003.md) — ایجاد Migrationها، مدل‌ها و Seeder پایه جداول زمان‌بندی (`TBL-21..24`)

### Related Requirement

`FR-010`, `FR-011`

### Test Objective

Rollback تمیز `000010`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P10-T003` و پیاده‌سازی قابلیت مرتبط.

### Test Data

اجراشده

### Given

اجراشده

### When

rollback

### Then

بدون خطا

### Expected Database State

حذف ۴ جدول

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
