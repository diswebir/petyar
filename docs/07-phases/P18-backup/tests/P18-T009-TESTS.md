# مشخصات تست‌های تسک `P18-T009`

**فاز:** `P18` — پشتیبان‌گیری خودکار، رمزنگاری و پیام‌رسان‌ها (Backup & Integrations)  
**تسک مرتبط:** [`P18-T009`](../tasks/P18-T009.md) — پیاده‌سازی کنترلر و صفحه مدیریت پشتیبان‌گیری (`ADM-19`)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P18-T009-01`

### Test ID

`TEST-P18-T009-01`

### Related Task

[`P18-T009`](../tasks/P18-T009.md) — پیاده‌سازی کنترلر و صفحه مدیریت پشتیبان‌گیری (`ADM-19`)

### Related Requirement

`FR-027`, `NFR-009`

### Test Objective

الزام رمز مدیر و عبارت تأیید برای بازیابی

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P18-T009` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مدیر

### Given

مدیر

### When

POST restore با رمز اشتباه

### Then

`422`/`403`

### Expected Database State

DB دست‌نخورده

### Expected UI State

خطا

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

## مورد آزمون 2: `TEST-P18-T009-02`

### Test ID

`TEST-P18-T009-02`

### Related Task

[`P18-T009`](../tasks/P18-T009.md) — پیاده‌سازی کنترلر و صفحه مدیریت پشتیبان‌گیری (`ADM-19`)

### Related Requirement

`FR-027`, `NFR-009`

### Test Objective

دانلود امن فقط توسط مدیر

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P18-T009` و پیاده‌سازی قابلیت مرتبط.

### Test Data

پزشک

### Given

پزشک

### When

`GET /admin/backups/{id}/download`

### Then

`403`

### Expected Database State

ندارد

### Expected UI State

صفحه ۴۰۳

### Test Type

`Permission`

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

## مورد آزمون 3: `TEST-P18-T009-03`

### Test ID

`TEST-P18-T009-03`

### Related Task

[`P18-T009`](../tasks/P18-T009.md) — پیاده‌سازی کنترلر و صفحه مدیریت پشتیبان‌گیری (`ADM-19`)

### Related Requirement

`FR-027`, `NFR-009`

### Test Objective

دکمه تست اتصال تلگرام/بله

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P18-T009` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مدیر

### Given

مدیر

### When

POST test-telegram

### Then

پیام «اتصال برقرار شد»

### Expected Database State

ندارد

### Expected UI State

Toast

### Test Type

`Feature`

### Execution Method

خودکار (Pest + Http::fake)

### Actual Result

`PENDING` — این تست هنوز اجرا نشده است.

### Status

- [x] `NOT_RUN`
- [ ] `PASSED`
- [ ] `FAILED`
- [ ] `BLOCKED`

### Evidence

`PENDING` — شواهد واقعی اجرا (خروجی CLI، لاگ، اسکرین‌شات یا خروجی اسکریپت بررسی) پس از اجرای تست در اینجا ثبت می‌شود.
