# مشخصات تست‌های تسک `P17-T007`

**فاز:** `P17` — موتور گزارش‌گیری و خروجی‌ها (Reporting Engine)  
**تسک مرتبط:** [`P17-T007`](../tasks/P17-T007.md) — پیاده‌سازی خروجی PDF فارسی/RTL با `mPDF`، `Vazirmatn` و سربرگ White Label  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P17-T007-01`

### Test ID

`TEST-P17-T007-01`

### Related Task

[`P17-T007`](../tasks/P17-T007.md) — پیاده‌سازی خروجی PDF فارسی/RTL با `mPDF`، `Vazirmatn` و سربرگ White Label

### Related Requirement

`FR-026`, `FR-009`, `NFR-007`

### Test Objective

تولید PDF معتبر با فونت `Vazirmatn`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P17-T007` و پیاده‌سازی قابلیت مرتبط.

### Test Data

گزارش مشتریان فارسی

### Given

گزارش مشتریان فارسی

### When

Export PDF

### Then

شروع با `%PDF-` و حجم `> 5KB` و `Content-Type: application/pdf`

### Expected Database State

ندارد

### Expected UI State

دانلود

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

## مورد آزمون 2: `TEST-P17-T007-02`

### Test ID

`TEST-P17-T007-02`

### Related Task

[`P17-T007`](../tasks/P17-T007.md) — پیاده‌سازی خروجی PDF فارسی/RTL با `mPDF`، `Vazirmatn` و سربرگ White Label

### Related Requirement

`FR-026`, `FR-009`, `NFR-007`

### Test Objective

رد خروجی PDF بیش از سقف `pdf_max_rows`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P17-T007` و پیاده‌سازی قابلیت مرتبط.

### Test Data

سقف `10`، داده `15` ردیف

### Given

سقف `10`، داده `15` ردیف

### When

Export PDF

### Then

`422` با پیشنهاد Excel/CSV

### Expected Database State

ندارد

### Expected UI State

هشدار فارسی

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

---

## مورد آزمون 3: `TEST-P17-T007-03`

### Test ID

`TEST-P17-T007-03`

### Related Task

[`P17-T007`](../tasks/P17-T007.md) — پیاده‌سازی خروجی PDF فارسی/RTL با `mPDF`، `Vazirmatn` و سربرگ White Label

### Related Requirement

`FR-026`, `FR-009`, `NFR-007`

### Test Objective

عدم خطا وقتی لوگوی White Label وجود ندارد

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P17-T007` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`logo_path=null`

### Given

`logo_path=null`

### When

Export PDF

### Then

تولید PDF با نام برند متنی

### Expected Database State

ندارد

### Expected UI State

دانلود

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
