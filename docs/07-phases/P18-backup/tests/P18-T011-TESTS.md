# مشخصات تست‌های تسک `P18-T011`

**فاز:** `P18` — پشتیبان‌گیری خودکار، رمزنگاری و پیام‌رسان‌ها (Backup & Integrations)  
**تسک مرتبط:** [`P18-T011`](../tasks/P18-T011.md) — ممیزی امنیتی کامل ماژول بکاپ و پیام‌رسان‌ها  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P18-T011-01`

### Test ID

`TEST-P18-T011-01`

### Related Task

[`P18-T011`](../tasks/P18-T011.md) — ممیزی امنیتی کامل ماژول بکاپ و پیام‌رسان‌ها

### Related Requirement

`FR-027`, `NFR-003`

### Test Objective

اسکن استاتیک نبود `exec`/`shell_exec` در `Backup`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P18-T011` و پیاده‌سازی قابلیت مرتبط.

### Test Data

فایل‌های `app/Modules/Backup/`

### Given

فایل‌های `app/Modules/Backup/`

### When

جست‌وجوی regex

### Then

۰ تطابق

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

---

## مورد آزمون 2: `TEST-P18-T011-02`

### Test ID

`TEST-P18-T011-02`

### Related Task

[`P18-T011`](../tasks/P18-T011.md) — ممیزی امنیتی کامل ماژول بکاپ و پیام‌رسان‌ها

### Related Requirement

`FR-027`, `NFR-003`

### Test Objective

وجود `Deny from all` در `storage/app/.htaccess`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P18-T011` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`.htaccess`

### Given

`.htaccess`

### When

بررسی

### Then

موجود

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

---

## مورد آزمون 3: `TEST-P18-T011-03`

### Test ID

`TEST-P18-T011-03`

### Related Task

[`P18-T011`](../tasks/P18-T011.md) — ممیزی امنیتی کامل ماژول بکاپ و پیام‌رسان‌ها

### Related Requirement

`FR-027`, `NFR-003`

### Test Objective

اسکن لاگ‌ها پس از بکاپ، ارسال و بازیابی

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P18-T011` و پیاده‌سازی قابلیت مرتبط.

### Test Data

اجرای چرخه کامل

### Given

اجرای چرخه کامل

### When

بررسی `activity_logs`

### Then

۰ اثر از توکن یا `recovery_key`

### Expected Database State

تمیز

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
