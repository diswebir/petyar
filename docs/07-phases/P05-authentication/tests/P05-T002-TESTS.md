# مشخصات تست‌های تسک `P05-T002`

**فاز:** `P05` — احراز هویت و کنترل دسترسی (Authentication & Authorization)  
**تسک مرتبط:** [`P05-T002`](../tasks/P05-T002.md) — ایجاد Migrationها، مدل‌ها و Seeder نقش‌ها و مجوزها  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P05-T002-01`

### Test ID

`TEST-P05-T002-01`

### Related Task

[`P05-T002`](../tasks/P05-T002.md) — ایجاد Migrationها، مدل‌ها و Seeder نقش‌ها و مجوزها

### Related Requirement

`FR-029`

### Test Objective

Idempotency Seeder

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P05-T002` و پیاده‌سازی قابلیت مرتبط.

### Test Data

DB خالی

### Given

DB خالی

### When

۲ بار اجرا

### Then

۳ نقش، بدون تکراری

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

---

## مورد آزمون 2: `TEST-P05-T002-02`

### Test ID

`TEST-P05-T002-02`

### Related Task

[`P05-T002`](../tasks/P05-T002.md) — ایجاد Migrationها، مدل‌ها و Seeder نقش‌ها و مجوزها

### Related Requirement

`FR-029`

### Test Objective

قفل حذف نقش دارای کاربر

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P05-T002` و پیاده‌سازی قابلیت مرتبط.

### Test Data

کاربر با نقش `customer`

### Given

کاربر با نقش `customer`

### When

حذف نقش

### Then

خطای FK RESTRICT

### Expected Database State

نقش حفظ شود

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

## مورد آزمون 3: `TEST-P05-T002-03`

### Test ID

`TEST-P05-T002-03`

### Related Task

[`P05-T002`](../tasks/P05-T002.md) — ایجاد Migrationها، مدل‌ها و Seeder نقش‌ها و مجوزها

### Related Requirement

`FR-029`

### Test Objective

`is_system=1` برای ۳ نقش

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P05-T002` و پیاده‌سازی قابلیت مرتبط.

### Test Data

پس از Seed

### Given

پس از Seed

### When

خواندن `roles`

### Then

هر ۳ نقش `is_system=1`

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
