# مشخصات تست‌های تسک `P09-T009`

**فاز:** `P09` — مدیریت پزشکان و اختصاص مشتری (Doctor Management)  
**تسک مرتبط:** [`P09-T009`](../tasks/P09-T009.md) — پیاده‌سازی ویرایش پروفایل شخصی پزشک و Endpoint لیست پزشکان مجاز برای رزرو  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P09-T009-01`

### Test ID

`TEST-P09-T009-01`

### Related Task

[`P09-T009`](../tasks/P09-T009.md) — پیاده‌سازی ویرایش پروفایل شخصی پزشک و Endpoint لیست پزشکان مجاز برای رزرو

### Related Requirement

`FR-006`, `FR-007`

### Test Objective

لیست فقط پزشک اختصاصی وقتی تنظیم `false` است

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P09-T009` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۳ پزشک فعال، `DrA` اختصاصی، تنظیم `false`

### Given

۳ پزشک فعال، `DrA` اختصاصی، تنظیم `false`

### When

`BookableDoctorsService::forCustomer`

### Then

فقط `DrA`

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

## مورد آزمون 2: `TEST-P09-T009-02`

### Test ID

`TEST-P09-T009-02`

### Related Task

[`P09-T009`](../tasks/P09-T009.md) — پیاده‌سازی ویرایش پروفایل شخصی پزشک و Endpoint لیست پزشکان مجاز برای رزرو

### Related Requirement

`FR-006`, `FR-007`

### Test Objective

لیست همه پزشکان فعال وقتی تنظیم `true` است

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P09-T009` و پیاده‌سازی قابلیت مرتبط.

### Test Data

تنظیم `true`، `DrC` با `is_accepting_bookings=0`

### Given

تنظیم `true`، `DrC` با `is_accepting_bookings=0`

### When

`forCustomer`

### Then

`DrA` و `DrB` (بدون `DrC`)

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

## مورد آزمون 3: `TEST-P09-T009-03`

### Test ID

`TEST-P09-T009-03`

### Related Task

[`P09-T009`](../tasks/P09-T009.md) — پیاده‌سازی ویرایش پروفایل شخصی پزشک و Endpoint لیست پزشکان مجاز برای رزرو

### Related Requirement

`FR-006`, `FR-007`

### Test Objective

نادیده گرفتن تغییر دستی `license_number` توسط پزشک

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P09-T009` و پیاده‌سازی قابلیت مرتبط.

### Test Data

ارسال `license_number=FAKE`

### Given

ارسال `license_number=FAKE`

### When

PUT پروفایل پزشک

### Then

مقدار قبلی حفظ شود

### Expected Database State

ثابت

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
