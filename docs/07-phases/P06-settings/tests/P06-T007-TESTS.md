# مشخصات تست‌های تسک `P06-T007`

**فاز:** `P06` — تنظیمات مرکزی، White Label و زیرساخت لاگ (Core Settings & White Label)  
**تسک مرتبط:** [`P06-T007`](../tasks/P06-T007.md) — پیاده‌سازی `SensitiveDataSanitizer`، `ActivityLogger` و `AuditLogger`  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P06-T007-01`

### Test ID

`TEST-P06-T007-01`

### Related Task

[`P06-T007`](../tasks/P06-T007.md) — پیاده‌سازی `SensitiveDataSanitizer`، `ActivityLogger` و `AuditLogger`

### Related Requirement

`FR-005`, `NFR-003`

### Test Objective

ماسک کلیدهای تودرتو

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P06-T007` و پیاده‌سازی قابلیت مرتبط.

### Test Data

آرایه حاوی `password` و `internal_doctor_note`

### Given

آرایه حاوی `password` و `internal_doctor_note`

### When

`ActivityLogger::log`

### Then

`[REDACTED]`

### Expected Database State

عدم وجود متن حساس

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

---

## مورد آزمون 2: `TEST-P06-T007-02`

### Test ID

`TEST-P06-T007-02`

### Related Task

[`P06-T007`](../tasks/P06-T007.md) — پیاده‌سازی `SensitiveDataSanitizer`، `ActivityLogger` و `AuditLogger`

### Related Requirement

`FR-005`, `NFR-003`

### Test Objective

Audit هنگام تغییر تنظیم

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P06-T007` و پیاده‌سازی قابلیت مرتبط.

### Test Data

تغییر سقف `3 -> 4`

### Given

تغییر سقف `3 -> 4`

### When

`SettingsRepository::set`

### Then

`old=3, new=4`

### Expected Database State

۱ ردیف Audit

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

## مورد آزمون 3: `TEST-P06-T007-03`

### Test ID

`TEST-P06-T007-03`

### Related Task

[`P06-T007`](../tasks/P06-T007.md) — پیاده‌سازی `SensitiveDataSanitizer`، `ActivityLogger` و `AuditLogger`

### Related Requirement

`FR-005`, `NFR-003`

### Test Objective

Audit مقدار رمزنگاری‌شده

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P06-T007` و پیاده‌سازی قابلیت مرتبط.

### Test Data

تغییر توکن ربات

### Given

تغییر توکن ربات

### When

`set`

### Then

`[ENCRYPTED_VALUE_CHANGED]`

### Expected Database State

بدون توکن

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
