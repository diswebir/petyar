# مشخصات تست‌های تسک `P04-T001`

**فاز:** `P04` — زیرساخت پروژه و اثبات نصب cPanel (Foundation & Installation Proof)  
**تسک مرتبط:** [`P04-T001`](../tasks/P04-T001.md) — راه‌اندازی اسکلت Laravel 12 و ثبت ماژول‌های `app/Modules/`  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P04-T001-01`

### Test ID

`TEST-P04-T001-01`

### Related Task

[`P04-T001`](../tasks/P04-T001.md) — راه‌اندازی اسکلت Laravel 12 و ثبت ماژول‌های `app/Modules/`

### Related Requirement

`FR-033`, `NFR-004`, `NFR-011`

### Test Objective

اعتبار `composer.json` و PSR-4

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P04-T001` و پیاده‌سازی قابلیت مرتبط.

### Test Data

پروژه ایجاد شده

### Given

پروژه ایجاد شده

### When

`composer validate --strict` و `php artisan about`

### Then

کد خروج `0` و PHP >= 8.2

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

---

## مورد آزمون 2: `TEST-P04-T001-02`

### Test ID

`TEST-P04-T001-02`

### Related Task

[`P04-T001`](../tasks/P04-T001.md) — راه‌اندازی اسکلت Laravel 12 و ثبت ماژول‌های `app/Modules/`

### Related Requirement

`FR-033`, `NFR-004`, `NFR-011`

### Test Objective

نبود صفحه welcome پیش‌فرض

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P04-T001` و پیاده‌سازی قابلیت مرتبط.

### Test Data

درخواست مهمان به `/`

### Given

درخواست مهمان به `/`

### When

`GET /`

### Then

محتوای welcome برنگردد

### Expected Database State

ندارد

### Expected UI State

ریدایرکت به `/install` یا `/login`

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

## مورد آزمون 3: `TEST-P04-T001-03`

### Test ID

`TEST-P04-T001-03`

### Related Task

[`P04-T001`](../tasks/P04-T001.md) — راه‌اندازی اسکلت Laravel 12 و ثبت ماژول‌های `app/Modules/`

### Related Requirement

`FR-033`, `NFR-004`, `NFR-011`

### Test Objective

عدم وجود کلید/رمز در `.env.example`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P04-T001` و پیاده‌سازی قابلیت مرتبط.

### Test Data

خواندن `.env.example`

### Given

خواندن `.env.example`

### When

بررسی `APP_KEY` و `DB_PASSWORD`

### Then

خالی و `APP_DEBUG=false`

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
