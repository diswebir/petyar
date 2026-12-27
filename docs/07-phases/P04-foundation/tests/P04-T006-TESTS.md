# مشخصات تست‌های تسک `P04-T006`

**فاز:** `P04` — زیرساخت پروژه و اثبات نصب cPanel (Foundation & Installation Proof)  
**تسک مرتبط:** [`P04-T006`](../tasks/P04-T006.md) — پیاده‌سازی هدرهای امنیتی و `.htaccess` / `robots.txt`  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P04-T006-01`

### Test ID

`TEST-P04-T006-01`

### Related Task

[`P04-T006`](../tasks/P04-T006.md) — پیاده‌سازی هدرهای امنیتی و `.htaccess` / `robots.txt`

### Related Requirement

`NFR-001`, `NFR-002`, `NFR-004`

### Test Objective

ارسال هدرهای امنیتی

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P04-T006` و پیاده‌سازی قابلیت مرتبط.

### Test Data

درخواست به `/login`

### Given

درخواست به `/login`

### When

بررسی Headers

### Then

`nosniff`, `SAMEORIGIN`, `noindex`

### Expected Database State

ندارد

### Expected UI State

ندارد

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

## مورد آزمون 2: `TEST-P04-T006-02`

### Test ID

`TEST-P04-T006-02`

### Related Task

[`P04-T006`](../tasks/P04-T006.md) — پیاده‌سازی هدرهای امنیتی و `.htaccess` / `robots.txt`

### Related Requirement

`NFR-001`, `NFR-002`, `NFR-004`

### Test Objective

محتوای `robots.txt`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P04-T006` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`GET /robots.txt`

### Given

`GET /robots.txt`

### When

بررسی بدنه

### Then

`Disallow: /`

### Expected Database State

ندارد

### Expected UI State

ندارد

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

## مورد آزمون 3: `TEST-P04-T006-03`

### Test ID

`TEST-P04-T006-03`

### Related Task

[`P04-T006`](../tasks/P04-T006.md) — پیاده‌سازی هدرهای امنیتی و `.htaccess` / `robots.txt`

### Related Requirement

`NFR-001`, `NFR-002`, `NFR-004`

### Test Objective

مسدود بودن Indexes در `.htaccess`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P04-T006` و پیاده‌سازی قابلیت مرتبط.

### Test Data

خواندن `.htaccess`

### Given

خواندن `.htaccess`

### When

بررسی محتوا

### Then

`Options -MultiViews -Indexes`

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
