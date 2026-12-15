# مشخصات تست‌های تسک `P14-T008`

**فاز:** `P14` — پنل اختصاصی مشتری (Customer Panel)  
**تسک مرتبط:** [`P14-T008`](../tasks/P14-T008.md) — پیاده‌سازی صفحه تاریخچه مراجعات/واکسن (`CUS-07`) و پروفایل مشتری (`CUS-08`)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P14-T008-01`

### Test ID

`TEST-P14-T008-01`

### Related Task

[`P14-T008`](../tasks/P14-T008.md) — پیاده‌سازی صفحه تاریخچه مراجعات/واکسن (`CUS-07`) و پروفایل مشتری (`CUS-08`)

### Related Requirement

`FR-001`, `FR-003`, `FR-007`, `FR-031`

### Test Objective

ویرایش نشانی و نادیده گرفتن `mobile`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P14-T008` و پیاده‌سازی قابلیت مرتبط.

### Test Data

ارسال `address` جدید + `mobile=09999999999`

### Given

ارسال `address` جدید + `mobile=09999999999`

### When

PUT profile

### Then

نشانی تغییر و موبایل ثابت

### Expected Database State

موبایل قبلی

### Expected UI State

Toast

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

## مورد آزمون 2: `TEST-P14-T008-02`

### Test ID

`TEST-P14-T008-02`

### Related Task

[`P14-T008`](../tasks/P14-T008.md) — پیاده‌سازی صفحه تاریخچه مراجعات/واکسن (`CUS-07`) و پروفایل مشتری (`CUS-08`)

### Related Requirement

`FR-001`, `FR-003`, `FR-007`, `FR-031`

### Test Objective

فیلتر تاریخچه بر اساس حیوان

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P14-T008` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۲ حیوان با ویزیت

### Given

۲ حیوان با ویزیت

### When

`?pet_id=1`

### Then

فقط ویزیت‌های حیوان ۱

### Expected Database State

ندارد

### Expected UI State

لیست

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

## مورد آزمون 3: `TEST-P14-T008-03`

### Test ID

`TEST-P14-T008-03`

### Related Task

[`P14-T008`](../tasks/P14-T008.md) — پیاده‌سازی صفحه تاریخچه مراجعات/واکسن (`CUS-07`) و پروفایل مشتری (`CUS-08`)

### Related Requirement

`FR-001`, `FR-003`, `FR-007`, `FR-031`

### Test Objective

نسخه چاپ بدون یادداشت داخلی

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P14-T008` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`?print=1`

### Given

`?print=1`

### When

GET

### Then

غیاب `internal_doctor_note`

### Expected Database State

ندارد

### Expected UI State

قالب چاپ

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
