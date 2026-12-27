# مشخصات تست‌های تسک `P05-T001`

**فاز:** `P05` — احراز هویت و کنترل دسترسی (Authentication & Authorization)  
**تسک مرتبط:** [`P05-T001`](../tasks/P05-T001.md) — ایجاد Migrationها و مدل‌های `users`, `sessions`, `login_attempts`  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P05-T001-01`

### Test ID

`TEST-P05-T001-01`

### Related Task

[`P05-T001`](../tasks/P05-T001.md) — ایجاد Migrationها و مدل‌های `users`, `sessions`, `login_attempts`

### Related Requirement

`FR-028`

### Test Objective

یکتایی موبایل با Soft Delete

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P05-T001` و پیاده‌سازی قابلیت مرتبط.

### Test Data

کاربر A

### Given

کاربر A

### When

Soft Delete A سپس ساخت B با همان موبایل

### Then

B موفق، C هم‌زمان Duplicate

### Expected Database State

۲ ردیف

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

## مورد آزمون 2: `TEST-P05-T001-02`

### Test ID

`TEST-P05-T001-02`

### Related Task

[`P05-T001`](../tasks/P05-T001.md) — ایجاد Migrationها و مدل‌های `users`, `sessions`, `login_attempts`

### Related Requirement

`FR-028`

### Test Objective

مخفی بودن `password` در JSON

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P05-T001` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مدل User

### Given

مدل User

### When

`$user->toArray()`

### Then

نبود `password`

### Expected Database State

ندارد

### Expected UI State

ندارد

### Test Type

`Unit`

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

## مورد آزمون 3: `TEST-P05-T001-03`

### Test ID

`TEST-P05-T001-03`

### Related Task

[`P05-T001`](../tasks/P05-T001.md) — ایجاد Migrationها و مدل‌های `users`, `sessions`, `login_attempts`

### Related Requirement

`FR-028`

### Test Objective

برگشت‌پذیری `migrate:rollback`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P05-T001` و پیاده‌سازی قابلیت مرتبط.

### Test Data

Migration اجرا شده

### Given

Migration اجرا شده

### When

rollback سپس migrate

### Then

بدون خطا

### Expected Database State

بازسازی سالم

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
