# مشخصات تست‌های تسک `P05-T006`

**فاز:** `P05` — احراز هویت و کنترل دسترسی (Authentication & Authorization)  
**تسک مرتبط:** [`P05-T006`](../tasks/P05-T006.md) — پیاده‌سازی تغییر رمز و الزام تغییر رمز اجباری (`SHD-04`)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P05-T006-01`

### Test ID

`TEST-P05-T006-01`

### Related Task

[`P05-T006`](../tasks/P05-T006.md) — پیاده‌سازی تغییر رمز و الزام تغییر رمز اجباری (`SHD-04`)

### Related Requirement

`FR-028`, `NFR-002`

### Test Objective

مسدودسازی داشبورد تا تغییر رمز

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P05-T006` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`must_change_password=1`

### Given

`must_change_password=1`

### When

`GET /customer/dashboard`

### Then

هدایت به `/account/security`

### Expected Database State

ثابت

### Expected UI State

بنر اجباری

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

## مورد آزمون 2: `TEST-P05-T006-02`

### Test ID

`TEST-P05-T006-02`

### Related Task

[`P05-T006`](../tasks/P05-T006.md) — پیاده‌سازی تغییر رمز و الزام تغییر رمز اجباری (`SHD-04`)

### Related Requirement

`FR-028`, `NFR-002`

### Test Objective

تغییر موفق رمز و رفع پرچم

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P05-T006` و پیاده‌سازی قابلیت مرتبط.

### Test Data

رمزهای معتبر

### Given

رمزهای معتبر

### When

`POST /account/security/password`

### Then

`must_change_password=0`

### Expected Database State

هش جدید

### Expected UI State

Toast موفقیت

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

## مورد آزمون 3: `TEST-P05-T006-03`

### Test ID

`TEST-P05-T006-03`

### Related Task

[`P05-T006`](../tasks/P05-T006.md) — پیاده‌سازی تغییر رمز و الزام تغییر رمز اجباری (`SHD-04`)

### Related Requirement

`FR-028`, `NFR-002`

### Test Objective

رد رمز تکراری

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P05-T006` و پیاده‌سازی قابلیت مرتبط.

### Test Data

فعلی=جدید

### Given

فعلی=جدید

### When

POST

### Then

`422`

### Expected Database State

ثابت

### Expected UI State

خطای فیلد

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
