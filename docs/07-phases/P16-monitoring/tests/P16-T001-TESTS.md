# مشخصات تست‌های تسک `P16-T001`

**فاز:** `P16` — مانیتورینگ، لاگ‌ها و ممیزی (Monitoring & Audit)  
**تسک مرتبط:** [`P16-T001`](../tasks/P16-T001.md) — پیاده‌سازی سرویس کوئری و ۱۱ فیلتر ترکیبی `activity_logs`  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P16-T001-01`

### Test ID

`TEST-P16-T001-01`

### Related Task

[`P16-T001`](../tasks/P16-T001.md) — پیاده‌سازی سرویس کوئری و ۱۱ فیلتر ترکیبی `activity_logs`

### Related Requirement

`FR-005`, `NFR-006`

### Test Objective

فیلتر ترکیبی کانال + نقش + وضعیت + بازه

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P16-T001` و پیاده‌سازی قابلیت مرتبط.

### Test Data

لاگ‌های متنوع

### Given

لاگ‌های متنوع

### When

فیلتر `auth + customer + failed + today`

### Then

نتیجه دقیق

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

## مورد آزمون 2: `TEST-P16-T001-02`

### Test ID

`TEST-P16-T001-02`

### Related Task

[`P16-T001`](../tasks/P16-T001.md) — پیاده‌سازی سرویس کوئری و ۱۱ فیلتر ترکیبی `activity_logs`

### Related Requirement

`FR-005`, `NFR-006`

### Test Objective

فیلتر بر اساس `subject_type` و `subject_id`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P16-T001` و پیاده‌سازی قابلیت مرتبط.

### Test Data

لاگ‌های نوبت #42

### Given

لاگ‌های نوبت #42

### When

فیلتر

### Then

فقط رویدادهای #42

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

## مورد آزمون 3: `TEST-P16-T001-03`

### Test ID

`TEST-P16-T001-03`

### Related Task

[`P16-T001`](../tasks/P16-T001.md) — پیاده‌سازی سرویس کوئری و ۱۱ فیلتر ترکیبی `activity_logs`

### Related Requirement

`FR-005`, `NFR-006`

### Test Objective

جست‌وجوی متنی ایمن

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P16-T001` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`q=%_test`

### Given

`q=%_test`

### When

فیلتر

### Then

Escape صحیح بدون خطا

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
