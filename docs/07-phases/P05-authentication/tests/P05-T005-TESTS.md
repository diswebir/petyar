# مشخصات تست‌های تسک `P05-T005`

**فاز:** `P05` — احراز هویت و کنترل دسترسی (Authentication & Authorization)  
**تسک مرتبط:** [`P05-T005`](../tasks/P05-T005.md) — پیاده‌سازی `EnsureUserIsActive` و ابطال فوری نشست  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P05-T005-01`

### Test ID

`TEST-P05-T005-01`

### Related Task

[`P05-T005`](../tasks/P05-T005.md) — پیاده‌سازی `EnsureUserIsActive` و ابطال فوری نشست

### Related Requirement

`FR-028`, `NFR-001`

### Test Objective

اخراج فوری پس از `is_active=0`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P05-T005` و پیاده‌سازی قابلیت مرتبط.

### Test Data

کاربر لاگین

### Given

کاربر لاگین

### When

`is_active=0` و درخواست

### Then

`302 /login`

### Expected Database State

حذف نشست

### Expected UI State

پیام غیرفعال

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

---

## مورد آزمون 2: `TEST-P05-T005-02`

### Test ID

`TEST-P05-T005-02`

### Related Task

[`P05-T005`](../tasks/P05-T005.md) — پیاده‌سازی `EnsureUserIsActive` و ابطال فوری نشست

### Related Requirement

`FR-028`, `NFR-001`

### Test Objective

منع ورود کاربر بایگانی‌شده

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P05-T005` و پیاده‌سازی قابلیت مرتبط.

### Test Data

Soft-Deleted

### Given

Soft-Deleted

### When

`POST /login`

### Then

رد ورود

### Expected Database State

`inactive`

### Expected UI State

خطای ورود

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

---

## مورد آزمون 3: `TEST-P05-T005-03`

### Test ID

`TEST-P05-T005-03`

### Related Task

[`P05-T005`](../tasks/P05-T005.md) — پیاده‌سازی `EnsureUserIsActive` و ابطال فوری نشست

### Related Requirement

`FR-028`, `NFR-001`

### Test Objective

عدم اثر روی کاربر B

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P05-T005` و پیاده‌سازی قابلیت مرتبط.

### Test Data

A و B لاگین

### Given

A و B لاگین

### When

غیرفعال‌سازی A

### Then

B همچنان `200`

### Expected Database State

نشست B سالم

### Expected UI State

داشبورد B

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
