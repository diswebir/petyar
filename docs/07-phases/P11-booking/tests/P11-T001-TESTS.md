# مشخصات تست‌های تسک `P11-T001`

**فاز:** `P11` — موتور رزرواسیون ضد تداخل (Booking Engine)  
**تسک مرتبط:** [`P11-T001`](../tasks/P11-T001.md) — ایجاد Migrationها، مدل‌ها و Seeder پایه جداول رزرواسیون (`TBL-25..29`)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P11-T001-01`

### Test ID

`TEST-P11-T001-01`

### Related Task

[`P11-T001`](../tasks/P11-T001.md) — ایجاد Migrationها، مدل‌ها و Seeder پایه جداول رزرواسیون (`TBL-25..29`)

### Related Requirement

`FR-013`, `FR-014`, `FR-015`, `FR-017`

### Test Objective

یکتایی `(doctor_id, lock_date)`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P11-T001` و پیاده‌سازی قابلیت مرتبط.

### Test Data

قفل موجود

### Given

قفل موجود

### When

درج تکراری

### Then

پرتاب Duplicate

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

## مورد آزمون 2: `TEST-P11-T001-02`

### Test ID

`TEST-P11-T001-02`

### Related Task

[`P11-T001`](../tasks/P11-T001.md) — ایجاد Migrationها، مدل‌ها و Seeder پایه جداول رزرواسیون (`TBL-25..29`)

### Related Requirement

`FR-013`, `FR-014`, `FR-015`, `FR-017`

### Test Objective

قید `end_time <= blocked_until`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P11-T001` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`blocked_until < end_time`

### Given

`blocked_until < end_time`

### When

درج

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

## مورد آزمون 3: `TEST-P11-T001-03`

### Test ID

`TEST-P11-T001-03`

### Related Task

[`P11-T001`](../tasks/P11-T001.md) — ایجاد Migrationها، مدل‌ها و Seeder پایه جداول رزرواسیون (`TBL-25..29`)

### Related Requirement

`FR-013`, `FR-014`, `FR-015`, `FR-017`

### Test Objective

Idempotency `DefaultVisitTypesSeeder`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P11-T001` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۲ بار اجرا

### Given

۲ بار اجرا

### When

شمارش

### Then

۸ نوع مراجعه بدون تکراری

### Expected Database State

سالم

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
