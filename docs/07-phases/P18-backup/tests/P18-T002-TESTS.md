# مشخصات تست‌های تسک `P18-T002`

**فاز:** `P18` — پشتیبان‌گیری خودکار، رمزنگاری و پیام‌رسان‌ها (Backup & Integrations)  
**تسک مرتبط:** [`P18-T002`](../tasks/P18-T002.md) — پیاده‌سازی موتور بکاپ دیتابیس Pure-PHP (`PurePhpSqlDumper`)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P18-T002-01`

### Test ID

`TEST-P18-T002-01`

### Related Task

[`P18-T002`](../tasks/P18-T002.md) — پیاده‌سازی موتور بکاپ دیتابیس Pure-PHP (`PurePhpSqlDumper`)

### Related Requirement

`FR-027`, `NFR-004`

### Test Objective

تولید SQL شامل فارسی و JSON بدون ستون `GENERATED`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P18-T002` و پیاده‌سازی قابلیت مرتبط.

### Test Data

داده‌های فارسی در `customers` و `users` (دارای `active_flag`)

### Given

داده‌های فارسی در `customers` و `users` (دارای `active_flag`)

### When

`dump($path)`

### Then

فایل SQL بدون `active_flag` در `INSERT`

### Expected Database State

ندارد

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

## مورد آزمون 2: `TEST-P18-T002-02`

### Test ID

`TEST-P18-T002-02`

### Related Task

[`P18-T002`](../tasks/P18-T002.md) — پیاده‌سازی موتور بکاپ دیتابیس Pure-PHP (`PurePhpSqlDumper`)

### Related Requirement

`FR-027`, `NFR-004`

### Test Objective

حفظ ساختار و خالی بودن داده `sessions`/`cache`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P18-T002` و پیاده‌سازی قابلیت مرتبط.

### Test Data

ردیف در `sessions` و `cache`

### Given

ردیف در `sessions` و `cache`

### When

`dump()`

### Then

`CREATE TABLE` موجود، `INSERT` غایب

### Expected Database State

ندارد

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

## مورد آزمون 3: `TEST-P18-T002-03`

### Test ID

`TEST-P18-T002-03`

### Related Task

[`P18-T002`](../tasks/P18-T002.md) — پیاده‌سازی موتور بکاپ دیتابیس Pure-PHP (`PurePhpSqlDumper`)

### Related Requirement

`FR-027`, `NFR-004`

### Test Objective

اجرا با `disable_functions=exec,shell_exec`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P18-T002` و پیاده‌سازی قابلیت مرتبط.

### Test Data

PHP با `exec` بسته

### Given

PHP با `exec` بسته

### When

`dump()`

### Then

موفق بدون Fatal

### Expected Database State

ندارد

### Expected UI State

ندارد

### Test Type

`Integration`

### Execution Method

خودکار (CLI)

### Actual Result

`PENDING` — این تست هنوز اجرا نشده است.

### Status

- [x] `NOT_RUN`
- [ ] `PASSED`
- [ ] `FAILED`
- [ ] `BLOCKED`

### Evidence

`PENDING` — شواهد واقعی اجرا (خروجی CLI، لاگ، اسکرین‌شات یا خروجی اسکریپت بررسی) پس از اجرای تست در اینجا ثبت می‌شود.
