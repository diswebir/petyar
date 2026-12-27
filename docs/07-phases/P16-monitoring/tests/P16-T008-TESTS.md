# مشخصات تست‌های تسک `P16-T008`

**فاز:** `P16` — مانیتورینگ، لاگ‌ها و ممیزی (Monitoring & Audit)  
**تسک مرتبط:** [`P16-T008`](../tasks/P16-T008.md) — پیاده‌سازی مشاهده لاگ خطای سیستمی و دکمه کپی `correlation_id`  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P16-T008-01`

### Test ID

`TEST-P16-T008-01`

### Related Task

[`P16-T008`](../tasks/P16-T008.md) — پیاده‌سازی مشاهده لاگ خطای سیستمی و دکمه کپی `correlation_id`

### Related Requirement

`FR-005`

### Test Objective

جست‌وجو با `correlation_id`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P16-T008` و پیاده‌سازی قابلیت مرتبط.

### Test Data

لاگ خطا با `ERR-ABC123`

### Given

لاگ خطا با `ERR-ABC123`

### When

`?correlation_id=ERR-ABC123`

### Then

۱ ردیف دقیق

### Expected Database State

ندارد

### Expected UI State

جدول

### Test Type

`Feature`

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

## مورد آزمون 2: `TEST-P16-T008-02`

### Test ID

`TEST-P16-T008-02`

### Related Task

[`P16-T008`](../tasks/P16-T008.md) — پیاده‌سازی مشاهده لاگ خطای سیستمی و دکمه کپی `correlation_id`

### Related Requirement

`FR-005`

### Test Objective

عدم افشای Stack Trace یا پسورد DB در جزئیات

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P16-T008` و پیاده‌سازی قابلیت مرتبط.

### Test Data

خطای PDO

### Given

خطای PDO

### When

مشاهده جزئیات

### Then

نبود رمز DB یا Stack Trace

### Expected Database State

ندارد

### Expected UI State

امن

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

## مورد آزمون 3: `TEST-P16-T008-03`

### Test ID

`TEST-P16-T008-03`

### Related Task

[`P16-T008`](../tasks/P16-T008.md) — پیاده‌سازی مشاهده لاگ خطای سیستمی و دکمه کپی `correlation_id`

### Related Requirement

`FR-005`

### Test Objective

فیلتر سریع خطاهای ۲۴ ساعت اخیر

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P16-T008` و پیاده‌سازی قابلیت مرتبط.

### Test Data

خطای امروز و ۱۰ روز پیش

### Given

خطای امروز و ۱۰ روز پیش

### When

فیلتر

### Then

فقط خطای امروز

### Expected Database State

ندارد

### Expected UI State

جدول

### Test Type

`Feature`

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
