# مشخصات تست‌های تسک `P04-T007`

**فاز:** `P04` — زیرساخت پروژه و اثبات نصب cPanel (Foundation & Installation Proof)  
**تسک مرتبط:** [`P04-T007`](../tasks/P04-T007.md) — پیاده‌سازی جداول فایل/اعلان و `PrivateStorageService`  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P04-T007-01`

### Test ID

`TEST-P04-T007-01`

### Related Task

[`P04-T007`](../tasks/P04-T007.md) — پیاده‌سازی جداول فایل/اعلان و `PrivateStorageService`

### Related Requirement

`FR-030`, `FR-031`, `NFR-002`

### Test Objective

آپلود PNG معتبر

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P04-T007` و پیاده‌سازی قابلیت مرتبط.

### Test Data

PNG `10KB`

### Given

PNG `10KB`

### When

`storePrivate()`

### Then

ذخیره با UUID و SHA-256

### Expected Database State

۱ ردیف `uploaded_files`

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

## مورد آزمون 2: `TEST-P04-T007-02`

### Test ID

`TEST-P04-T007-02`

### Related Task

[`P04-T007`](../tasks/P04-T007.md) — پیاده‌سازی جداول فایل/اعلان و `PrivateStorageService`

### Related Requirement

`FR-030`, `FR-031`, `NFR-002`

### Test Objective

رد PHP با پسوند `.jpg`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P04-T007` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`<?php` با نام `x.jpg`

### Given

`<?php` با نام `x.jpg`

### When

`storePrivate()`

### Then

پرتاب استثنای MIME

### Expected Database State

۰ ردیف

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

## مورد آزمون 3: `TEST-P04-T007-03`

### Test ID

`TEST-P04-T007-03`

### Related Task

[`P04-T007`](../tasks/P04-T007.md) — پیاده‌سازی جداول فایل/اعلان و `PrivateStorageService`

### Related Requirement

`FR-030`, `FR-031`, `NFR-002`

### Test Objective

رد دانلود مهمان

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P04-T007` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مهمان

### Given

مهمان

### When

`GET /files/private/{uuid}`

### Then

`302 /login` یا `401`

### Expected Database State

ندارد

### Expected UI State

ندارد

### Test Type

`Authentication`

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
