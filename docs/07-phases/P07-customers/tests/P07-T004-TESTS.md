# مشخصات تست‌های تسک `P07-T004`

**فاز:** `P07` — مدیریت مشتریان — CRM (Customer Management)  
**تسک مرتبط:** [`P07-T004`](../tasks/P07-T004.md) — پیاده‌سازی جست‌وجو و فیلتر پیشرفته مشتریان (`CustomerQueryService`)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P07-T004-01`

### Test ID

`TEST-P07-T004-01`

### Related Task

[`P07-T004`](../tasks/P07-T004.md) — پیاده‌سازی جست‌وجو و فیلتر پیشرفته مشتریان (`CustomerQueryService`)

### Related Requirement

`FR-001`, `NFR-006`

### Test Objective

جست‌وجو با کد، موبایل و بخشی از نام

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P07-T004` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۱۰ مشتری

### Given

۱۰ مشتری

### When

فراخوانی `search()`

### Then

بازگشت دقیق ردیف منطبق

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

## مورد آزمون 2: `TEST-P07-T004-02`

### Test ID

`TEST-P07-T004-02`

### Related Task

[`P07-T004`](../tasks/P07-T004.md) — پیاده‌سازی جست‌وجو و فیلتر پیشرفته مشتریان (`CustomerQueryService`)

### Related Requirement

`FR-001`, `NFR-006`

### Test Objective

فیلتر وضعیت بایگانی در برابر فعال

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P07-T004` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۵ فعال و ۲ بایگانی

### Given

۵ فعال و ۲ بایگانی

### When

`status=archived`

### Then

دقیقاً ۲ ردیف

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

## مورد آزمون 3: `TEST-P07-T004-03`

### Test ID

`TEST-P07-T004-03`

### Related Task

[`P07-T004`](../tasks/P07-T004.md) — پیاده‌سازی جست‌وجو و فیلتر پیشرفته مشتریان (`CustomerQueryService`)

### Related Requirement

`FR-001`, `NFR-006`

### Test Objective

رد ستون مرتب‌سازی نامجاز (ضد SQLi)

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P07-T004` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`sort=id;DROP TABLE`

### Given

`sort=id;DROP TABLE`

### When

`search()`

### Then

بازگشت به پیش‌فرض `created_at` بدون خطای SQL

### Expected Database State

دیتابیس سالم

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
