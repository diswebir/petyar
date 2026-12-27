# مشخصات تست‌های تسک `P06-T001`

**فاز:** `P06` — تنظیمات مرکزی، White Label و زیرساخت لاگ (Core Settings & White Label)  
**تسک مرتبط:** [`P06-T001`](../tasks/P06-T001.md) — ایجاد Migration و مدل `settings` و `DefaultSettingsSeeder`  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P06-T001-01`

### Test ID

`TEST-P06-T001-01`

### Related Task

[`P06-T001`](../tasks/P06-T001.md) — ایجاد Migration و مدل `settings` و `DefaultSettingsSeeder`

### Related Requirement

`FR-008`, `FR-009`

### Test Objective

عدم بازنویسی مقدار سفارشی

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P06-T001` و پیاده‌سازی قابلیت مرتبط.

### Test Data

تغییر سقف حیوان به `5`

### Given

تغییر سقف حیوان به `5`

### When

اجرای مجدد Seeder

### Then

همچنان `5`

### Expected Database State

حفظ شود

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

## مورد آزمون 2: `TEST-P06-T001-02`

### Test ID

`TEST-P06-T001-02`

### Related Task

[`P06-T001`](../tasks/P06-T001.md) — ایجاد Migration و مدل `settings` و `DefaultSettingsSeeder`

### Related Requirement

`FR-008`, `FR-009`

### Test Objective

پوشش ۱۹ دسته

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P06-T001` و پیاده‌سازی قابلیت مرتبط.

### Test Data

پس از Seed

### Given

پس از Seed

### When

شمارش دسته‌ها

### Then

۱۷ کلیدی + ۲ ارجاعی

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

---

## مورد آزمون 3: `TEST-P06-T001-03`

### Test ID

`TEST-P06-T001-03`

### Related Task

[`P06-T001`](../tasks/P06-T001.md) — ایجاد Migration و مدل `settings` و `DefaultSettingsSeeder`

### Related Requirement

`FR-008`, `FR-009`

### Test Objective

`is_public=1` فقط برای برندینگ

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P06-T001` و پیاده‌سازی قابلیت مرتبط.

### Test Data

پس از Seed

### Given

پس از Seed

### When

بررسی عمومی‌ها

### Then

صفر توکن/تنظیم امنیتی

### Expected Database State

ندارد

### Expected UI State

ندارد

### Test Type

`Security`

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
