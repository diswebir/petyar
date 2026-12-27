# مشخصات تست‌های تسک `P17-T005`

**فاز:** `P17` — موتور گزارش‌گیری و خروجی‌ها (Reporting Engine)  
**تسک مرتبط:** [`P17-T005`](../tasks/P17-T005.md) — پیاده‌سازی خروجی CSV سازگار با فارسی (UTF-8 BOM + ضد Formula Injection)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P17-T005-01`

### Test ID

`TEST-P17-T005-01`

### Related Task

[`P17-T005`](../tasks/P17-T005.md) — پیاده‌سازی خروجی CSV سازگار با فارسی (UTF-8 BOM + ضد Formula Injection)

### Related Requirement

`FR-026`, `NFR-002`

### Test Objective

شروع فایل با UTF-8 BOM

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P17-T005` و پیاده‌سازی قابلیت مرتبط.

### Test Data

خروجی CSV

### Given

خروجی CSV

### When

بررسی ۳ بایت اول

### Then

`\xEF\xBB\xBF` و `charset=UTF-8`

### Expected Database State

ندارد

### Expected UI State

دانلود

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

## مورد آزمون 2: `TEST-P17-T005-02`

### Test ID

`TEST-P17-T005-02`

### Related Task

[`P17-T005`](../tasks/P17-T005.md) — پیاده‌سازی خروجی CSV سازگار با فارسی (UTF-8 BOM + ضد Formula Injection)

### Related Requirement

`FR-026`, `NFR-002`

### Test Objective

خنثی‌سازی Formula Injection

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P17-T005` و پیاده‌سازی قابلیت مرتبط.

### Test Data

نام `=1+1` و `+CMD`

### Given

نام `=1+1` و `+CMD`

### When

`CsvCellSanitizer`

### Then

تبدیل به `'=1+1` و `'+CMD`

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

## مورد آزمون 3: `TEST-P17-T005-03`

### Test ID

`TEST-P17-T005-03`

### Related Task

[`P17-T005`](../tasks/P17-T005.md) — پیاده‌سازی خروجی CSV سازگار با فارسی (UTF-8 BOM + ضد Formula Injection)

### Related Requirement

`FR-026`, `NFR-002`

### Test Objective

جریانی بودن (بدون خطای حافظه برای ۱۰٬۰۰۰ ردیف)

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P17-T005` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۱۰٬۰۰۰ ردیف

### Given

۱۰٬۰۰۰ ردیف

### When

Export CSV

### Then

مصرف RAM اضافه `< 16MB`

### Expected Database State

ندارد

### Expected UI State

ندارد

### Test Type

`Performance`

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
