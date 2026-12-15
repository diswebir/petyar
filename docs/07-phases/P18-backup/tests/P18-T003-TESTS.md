# مشخصات تست‌های تسک `P18-T003`

**فاز:** `P18` — پشتیبان‌گیری خودکار، رمزنگاری و پیام‌رسان‌ها (Backup & Integrations)  
**تسک مرتبط:** [`P18-T003`](../tasks/P18-T003.md) — پیاده‌سازی `BackupArchiveBuilder` (ZIP + `manifest.json` + انتخاب اجزا)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P18-T003-01`

### Test ID

`TEST-P18-T003-01`

### Related Task

[`P18-T003`](../tasks/P18-T003.md) — پیاده‌سازی `BackupArchiveBuilder` (ZIP + `manifest.json` + انتخاب اجزا)

### Related Requirement

`FR-027`

### Test Objective

ساخت ZIP با انتخاب همه اجزا

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P18-T003` و پیاده‌سازی قابلیت مرتبط.

### Test Data

DB + ۱ فایل خصوصی + لوگو

### Given

DB + ۱ فایل خصوصی + لوگو

### When

`build()`

### Then

ZIP شامل `database.sql`, `manifest.json`, `files/...`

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

## مورد آزمون 2: `TEST-P18-T003-02`

### Test ID

`TEST-P18-T003-02`

### Related Task

[`P18-T003`](../tasks/P18-T003.md) — پیاده‌سازی `BackupArchiveBuilder` (ZIP + `manifest.json` + انتخاب اجزا)

### Related Requirement

`FR-027`

### Test Objective

تشخیص دست‌کاری ۱ بایت با `SHA-256`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P18-T003` و پیاده‌سازی قابلیت مرتبط.

### Test Data

فایل ZIP سالم

### Given

فایل ZIP سالم

### When

تغییر ۱ بایت و `verify()`

### Then

`false`

### Expected Database State

ندارد

### Expected UI State

نشانگر نامعتبر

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

## مورد آزمون 3: `TEST-P18-T003-03`

### Test ID

`TEST-P18-T003-03`

### Related Task

[`P18-T003`](../tasks/P18-T003.md) — پیاده‌سازی `BackupArchiveBuilder` (ZIP + `manifest.json` + انتخاب اجزا)

### Related Requirement

`FR-027`

### Test Objective

ساخت بکاپ فقط-دیتابیس

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P18-T003` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`includes_files=false`

### Given

`includes_files=false`

### When

`build()`

### Then

نبود پوشه `files/` در ZIP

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
