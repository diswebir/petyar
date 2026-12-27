# مشخصات تست‌های تسک `P17-T006`

**فاز:** `P17` — موتور گزارش‌گیری و خروجی‌ها (Reporting Engine)  
**تسک مرتبط:** [`P17-T006`](../tasks/P17-T006.md) — پیاده‌سازی خروجی Excel (XLSX) جریانی با `OpenSpout`  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P17-T006-01`

### Test ID

`TEST-P17-T006-01`

### Related Task

[`P17-T006`](../tasks/P17-T006.md) — پیاده‌سازی خروجی Excel (XLSX) جریانی با `OpenSpout`

### Related Requirement

`FR-026`, `NFR-006`

### Test Objective

تولید فایل XLSX معتبر قابل خواندن

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P17-T006` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۵۰ ردیف فارسی

### Given

۵۰ ردیف فارسی

### When

Export XLSX و بازخوانی با OpenSpout Reader

### Then

۵۰ ردیف + هدر فارسی دقیق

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

## مورد آزمون 2: `TEST-P17-T006-02`

### Test ID

`TEST-P17-T006-02`

### Related Task

[`P17-T006`](../tasks/P17-T006.md) — پیاده‌سازی خروجی Excel (XLSX) جریانی با `OpenSpout`

### Related Requirement

`FR-026`, `NFR-006`

### Test Objective

خنثی‌سازی فرمول مخرب در XLSX

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P17-T006` و پیاده‌سازی قابلیت مرتبط.

### Test Data

سلول `=HYPERLINK(...)`

### Given

سلول `=HYPERLINK(...)`

### When

Export

### Then

پیشوند `'` یا رشته ساده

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

## مورد آزمون 3: `TEST-P17-T006-03`

### Test ID

`TEST-P17-T006-03`

### Related Task

[`P17-T006`](../tasks/P17-T006.md) — پیاده‌سازی خروجی Excel (XLSX) جریانی با `OpenSpout`

### Related Requirement

`FR-026`, `NFR-006`

### Test Objective

مصرف حافظه پایین روی ۵٬۰۰۰ ردیف

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P17-T006` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۵٬۰۰۰ ردیف

### Given

۵٬۰۰۰ ردیف

### When

Export

### Then

اوج RAM `< 64MB`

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
