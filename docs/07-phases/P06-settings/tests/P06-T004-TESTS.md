# مشخصات تست‌های تسک `P06-T004`

**فاز:** `P06` — تنظیمات مرکزی، White Label و زیرساخت لاگ (Core Settings & White Label)  
**تسک مرتبط:** [`P06-T004`](../tasks/P06-T004.md) — پیاده‌سازی آپلود امن فایل‌های برندینگ (لوگو/Favicon/ورود)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P06-T004-01`

### Test ID

`TEST-P06-T004-01`

### Related Task

[`P06-T004`](../tasks/P06-T004.md) — پیاده‌سازی آپلود امن فایل‌های برندینگ (لوگو/Favicon/ورود)

### Related Requirement

`FR-009`, `FR-030`, `NFR-002`

### Test Objective

آپلود لوگو و حذف قبلی

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P06-T004` و پیاده‌سازی قابلیت مرتبط.

### Test Data

لوگوی قبلی

### Given

لوگوی قبلی

### When

آپلود PNG جدید

### Then

قبلی حذف شود

### Expected Database State

مسیر جدید

### Expected UI State

نمایش لوگو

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

## مورد آزمون 2: `TEST-P06-T004-02`

### Test ID

`TEST-P06-T004-02`

### Related Task

[`P06-T004`](../tasks/P06-T004.md) — پیاده‌سازی آپلود امن فایل‌های برندینگ (لوگو/Favicon/ورود)

### Related Requirement

`FR-009`, `FR-030`, `NFR-002`

### Test Objective

رد SVG

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P06-T004` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`logo.svg`

### Given

`logo.svg`

### When

آپلود

### Then

`422`

### Expected Database State

ثابت

### Expected UI State

خطای فرمت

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

## مورد آزمون 3: `TEST-P06-T004-03`

### Test ID

`TEST-P06-T004-03`

### Related Task

[`P06-T004`](../tasks/P06-T004.md) — پیاده‌سازی آپلود امن فایل‌های برندینگ (لوگو/Favicon/ورود)

### Related Requirement

`FR-009`, `FR-030`, `NFR-002`

### Test Objective

منع آپلود توسط پزشک

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P06-T004` و پیاده‌سازی قابلیت مرتبط.

### Test Data

پزشک

### Given

پزشک

### When

POST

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
