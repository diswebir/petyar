# مشخصات تست‌های تسک `P06-T005`

**فاز:** `P06` — تنظیمات مرکزی، White Label و زیرساخت لاگ (Core Settings & White Label)  
**تسک مرتبط:** [`P06-T005`](../tasks/P06-T005.md) — پیاده‌سازی کنترلر و صفحه تنظیمات ۱۹دسته‌ای (`ADM-18`)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P06-T005-01`

### Test ID

`TEST-P06-T005-01`

### Related Task

[`P06-T005`](../tasks/P06-T005.md) — پیاده‌سازی کنترلر و صفحه تنظیمات ۱۹دسته‌ای (`ADM-18`)

### Related Requirement

`FR-008`, `FR-009`

### Test Objective

ذخیره دسته `pet`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P06-T005` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مدیر

### Given

مدیر

### When

`PUT /admin/settings/pet` سقف `5`

### Then

موفق

### Expected Database State

مقدار `5`

### Expected UI State

Toast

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

## مورد آزمون 2: `TEST-P06-T005-02`

### Test ID

`TEST-P06-T005-02`

### Related Task

[`P06-T005`](../tasks/P06-T005.md) — پیاده‌سازی کنترلر و صفحه تنظیمات ۱۹دسته‌ای (`ADM-18`)

### Related Requirement

`FR-008`, `FR-009`

### Test Objective

منع خودقفل IP Whitelist

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P06-T005` و پیاده‌سازی قابلیت مرتبط.

### Test Data

IP مدیر `10.0.0.1`

### Given

IP مدیر `10.0.0.1`

### When

فعال‌سازی با `['192.168.1.1']`

### Then

`422`

### Expected Database State

غیرفعال بماند

### Expected UI State

هشدار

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

---

## مورد آزمون 3: `TEST-P06-T005-03`

### Test ID

`TEST-P06-T005-03`

### Related Task

[`P06-T005`](../tasks/P06-T005.md) — پیاده‌سازی کنترلر و صفحه تنظیمات ۱۹دسته‌ای (`ADM-18`)

### Related Requirement

`FR-008`, `FR-009`

### Test Objective

حفظ توکن در فیلد خالی

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P06-T005` و پیاده‌سازی قابلیت مرتبط.

### Test Data

توکن موجود

### Given

توکن موجود

### When

ذخیره با توکن خالی

### Then

توکن حفظ شود

### Expected Database State

بدون تغییر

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
