# مشخصات تست‌های تسک `P05-T004`

**فاز:** `P05` — احراز هویت و کنترل دسترسی (Authentication & Authorization)  
**تسک مرتبط:** [`P05-T004`](../tasks/P05-T004.md) — پیاده‌سازی محدودیت تلاش ورود ناموفق و قفل موقت  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P05-T004-01`

### Test ID

`TEST-P05-T004-01`

### Related Task

[`P05-T004`](../tasks/P05-T004.md) — پیاده‌سازی محدودیت تلاش ورود ناموفق و قفل موقت

### Related Requirement

`FR-028`, `NFR-002`

### Test Objective

قفل پس از ۵ شکست

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P05-T004` و پیاده‌سازی قابلیت مرتبط.

### Test Data

سقف ۵

### Given

سقف ۵

### When

۵ غلط سپس ۶ام صحیح

### Then

رد ۶ام

### Expected Database State

`failure_reason='locked'`

### Expected UI State

بنر قفل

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

## مورد آزمون 2: `TEST-P05-T004-02`

### Test ID

`TEST-P05-T004-02`

### Related Task

[`P05-T004`](../tasks/P05-T004.md) — پیاده‌سازی محدودیت تلاش ورود ناموفق و قفل موقت

### Related Requirement

`FR-028`, `NFR-002`

### Test Objective

باز شدن قفل پس از ۱۶ دقیقه

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P05-T004` و پیاده‌سازی قابلیت مرتبط.

### Test Data

حساب قفل

### Given

حساب قفل

### When

`travel(16)->minutes()` و ورود

### Then

ورود موفق

### Expected Database State

ردیف موفق

### Expected UI State

داشبورد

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

## مورد آزمون 3: `TEST-P05-T004-03`

### Test ID

`TEST-P05-T004-03`

### Related Task

[`P05-T004`](../tasks/P05-T004.md) — پیاده‌سازی محدودیت تلاش ورود ناموفق و قفل موقت

### Related Requirement

`FR-028`, `NFR-002`

### Test Objective

عدم اثر روی کاربر B از IP دیگر

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P05-T004` و پیاده‌سازی قابلیت مرتبط.

### Test Data

A قفل

### Given

A قفل

### When

ورود B

### Then

موفق

### Expected Database State

ردیف موفق B

### Expected UI State

داشبورد B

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
