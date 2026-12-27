# مشخصات تست‌های تسک `P08-T002`

**فاز:** `P08` — مدیریت حیوانات، شناسنامه و بیمه (Pet Management)  
**تسک مرتبط:** [`P08-T002`](../tasks/P08-T002.md) — پیاده‌سازی CRUD و صفحه مدیریت انواع و نژادها (`ADM-07`) + Endpoint AJAX  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P08-T002-01`

### Test ID

`TEST-P08-T002-01`

### Related Task

[`P08-T002`](../tasks/P08-T002.md) — پیاده‌سازی CRUD و صفحه مدیریت انواع و نژادها (`ADM-07`) + Endpoint AJAX

### Related Requirement

`FR-002`

### Test Objective

ایجاد نوع و نژاد و دریافت در AJAX

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P08-T002` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مدیر

### Given

مدیر

### When

ایجاد «سگ»/«پودل» سپس `GET /taxonomy/pet-types/{id}/breeds`

### Then

بازگشت JSON شامل «پودل»

### Expected Database State

درج در DB

### Expected UI State

نمایش در `ADM-07`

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

## مورد آزمون 2: `TEST-P08-T002-02`

### Test ID

`TEST-P08-T002-02`

### Related Task

[`P08-T002`](../tasks/P08-T002.md) — پیاده‌سازی CRUD و صفحه مدیریت انواع و نژادها (`ADM-07`) + Endpoint AJAX

### Related Requirement

`FR-002`

### Test Objective

منع حذف نژاد دارای حیوان فعال

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P08-T002` و پیاده‌سازی قابلیت مرتبط.

### Test Data

حیوان متصل به نژاد

### Given

حیوان متصل به نژاد

### When

DELETE نژاد

### Then

`422` با پیام راهنما

### Expected Database State

نژاد حفظ شود

### Expected UI State

هشدار فارسی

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

## مورد آزمون 3: `TEST-P08-T002-03`

### Test ID

`TEST-P08-T002-03`

### Related Task

[`P08-T002`](../tasks/P08-T002.md) — پیاده‌سازی CRUD و صفحه مدیریت انواع و نژادها (`ADM-07`) + Endpoint AJAX

### Related Requirement

`FR-002`

### Test Objective

منع دسترسی مشتری به `ADM-07`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P08-T002` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مشتری

### Given

مشتری

### When

`POST /admin/pets/types`

### Then

`403`

### Expected Database State

ندارد

### Expected UI State

صفحه ۴۰۳

### Test Type

`Permission`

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
