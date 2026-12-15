# مشخصات تست‌های تسک `P18-T004`

**فاز:** `P18` — پشتیبان‌گیری خودکار، رمزنگاری و پیام‌رسان‌ها (Backup & Integrations)  
**تسک مرتبط:** [`P18-T004`](../tasks/P18-T004.md) — پیاده‌سازی رمزنگاری و رمزگشایی قطعه‌ای `AES-256-GCM` (`AesGcmFileEncryptor`)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P18-T004-01`

### Test ID

`TEST-P18-T004-01`

### Related Task

[`P18-T004`](../tasks/P18-T004.md) — پیاده‌سازی رمزنگاری و رمزگشایی قطعه‌ای `AES-256-GCM` (`AesGcmFileEncryptor`)

### Related Requirement

`FR-027`, `NFR-003`

### Test Objective

رفت‌وبرگشت رمزنگاری/رمزگشایی با حفظ `SHA-256`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P18-T004` و پیاده‌سازی قابلیت مرتبط.

### Test Data

فایل `3MB` (۳ قطعه)

### Given

فایل `3MB` (۳ قطعه)

### When

`encrypt` سپس `decrypt`

### Then

`SHA-256` دقیقاً برابر؛ متن خروجی `.enc` شامل امضای `PK` نباشد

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

## مورد آزمون 2: `TEST-P18-T004-02`

### Test ID

`TEST-P18-T004-02`

### Related Task

[`P18-T004`](../tasks/P18-T004.md) — پیاده‌سازی رمزنگاری و رمزگشایی قطعه‌ای `AES-256-GCM` (`AesGcmFileEncryptor`)

### Related Requirement

`FR-027`, `NFR-003`

### Test Objective

رد رمزگشایی با کلید اشتباه

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P18-T004` و پیاده‌سازی قابلیت مرتبط.

### Test Data

فایل `.enc`

### Given

فایل `.enc`

### When

`decrypt` با کلید غلط

### Then

پرتاب استثنای عدم اصالت و حذف فایل خروجی ناقص

### Expected Database State

ندارد

### Expected UI State

خطای کلید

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

## مورد آزمون 3: `TEST-P18-T004-03`

### Test ID

`TEST-P18-T004-03`

### Related Task

[`P18-T004`](../tasks/P18-T004.md) — پیاده‌سازی رمزنگاری و رمزگشایی قطعه‌ای `AES-256-GCM` (`AesGcmFileEncryptor`)

### Related Requirement

`FR-027`, `NFR-003`

### Test Objective

کارکرد اسکریپت مستقل `scripts/decrypt-backup.php`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P18-T004` و پیاده‌سازی قابلیت مرتبط.

### Test Data

فایل `.enc` بدون Laravel

### Given

فایل `.enc` بدون Laravel

### When

اجرای CLI اسکریپت

### Then

تولید ZIP سالم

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
