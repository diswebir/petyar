# مشخصات تست‌های تسک `P18-T010`

**فاز:** `P18` — پشتیبان‌گیری خودکار، رمزنگاری و پیام‌رسان‌ها (Backup & Integrations)  
**تسک مرتبط:** [`P18-T010`](../tasks/P18-T010.md) — پیاده‌سازی آپلود و بازیابی فایل بکاپ خارجی (آرشیو دانلودشده قبلی)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P18-T010-01`

### Test ID

`TEST-P18-T010-01`

### Related Task

[`P18-T010`](../tasks/P18-T010.md) — پیاده‌سازی آپلود و بازیابی فایل بکاپ خارجی (آرشیو دانلودشده قبلی)

### Related Requirement

`FR-027`

### Test Objective

رد حمله Zip Slip در آرشیو آپلودی

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P18-T010` و پیاده‌سازی قابلیت مرتبط.

### Test Data

ZIP با ورودی `../../evil.php`

### Given

ZIP با ورودی `../../evil.php`

### When

`uploadAndRestore()`

### Then

`422` و عدم استخراج هیچ فایلی

### Expected Database State

DB و دیسک سالم

### Expected UI State

خطای امنیتی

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

## مورد آزمون 2: `TEST-P18-T010-02`

### Test ID

`TEST-P18-T010-02`

### Related Task

[`P18-T010`](../tasks/P18-T010.md) — پیاده‌سازی آپلود و بازیابی فایل بکاپ خارجی (آرشیو دانلودشده قبلی)

### Related Requirement

`FR-027`

### Test Objective

بازیابی موفق فایل `.enc` آپلودی با کلید

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P18-T010` و پیاده‌سازی قابلیت مرتبط.

### Test Data

فایل `.enc` معتبر

### Given

فایل `.enc` معتبر

### When

آپلود + کلید + رمز مدیر

### Then

بازگردانی کامل

### Expected Database State

سالم

### Expected UI State

موفق

### Test Type

`Restore`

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

## مورد آزمون 3: `TEST-P18-T010-03`

### Test ID

`TEST-P18-T010-03`

### Related Task

[`P18-T010`](../tasks/P18-T010.md) — پیاده‌سازی آپلود و بازیابی فایل بکاپ خارجی (آرشیو دانلودشده قبلی)

### Related Requirement

`FR-027`

### Test Objective

رد فایل بدون `manifest.json`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P18-T010` و پیاده‌سازی قابلیت مرتبط.

### Test Data

ZIP معمولی

### Given

ZIP معمولی

### When

آپلود

### Then

`422`

### Expected Database State

سالم

### Expected UI State

خطا

### Test Type

`Validation`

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
