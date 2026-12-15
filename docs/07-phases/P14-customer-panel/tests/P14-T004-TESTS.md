# مشخصات تست‌های تسک `P14-T004`

**فاز:** `P14` — پنل اختصاصی مشتری (Customer Panel)  
**تسک مرتبط:** [`P14-T004`](../tasks/P14-T004.md) — پیاده‌سازی پروفایل حیوان، شناسنامه، بیمه و سوابق مجاز مشتری (`CUS-03`)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P14-T004-01`

### Test ID

`TEST-P14-T004-01`

### Related Task

[`P14-T004`](../tasks/P14-T004.md) — پیاده‌سازی پروفایل حیوان، شناسنامه، بیمه و سوابق مجاز مشتری (`CUS-03`)

### Related Requirement

`FR-002`, `FR-025`, `FR-003`

### Test Objective

عدم وجود `internal_doctor_note` در HTML

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P14-T004` و پیاده‌سازی قابلیت مرتبط.

### Test Data

ویزیت با متن داخلی `SECRET_NOTE`

### Given

ویزیت با متن داخلی `SECRET_NOTE`

### When

`GET /customer/pets/{id}?tab=medical`

### Then

عدم وجود `SECRET_NOTE` در پاسخ

### Expected Database State

ندارد

### Expected UI State

خلاصه عمومی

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

## مورد آزمون 2: `TEST-P14-T004-02`

### Test ID

`TEST-P14-T004-02`

### Related Task

[`P14-T004`](../tasks/P14-T004.md) — پیاده‌سازی پروفایل حیوان، شناسنامه، بیمه و سوابق مجاز مشتری (`CUS-03`)

### Related Requirement

`FR-002`, `FR-025`, `FR-003`

### Test Objective

ثبت و ویرایش بیمه توسط مشتری مالک

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P14-T004` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مشتری مالک

### Given

مشتری مالک

### When

POST بیمه

### Then

ثبت موفق + Badge اعتبار

### Expected Database State

۱ بیمه

### Expected UI State

Toast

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

## مورد آزمون 3: `TEST-P14-T004-03`

### Test ID

`TEST-P14-T004-03`

### Related Task

[`P14-T004`](../tasks/P14-T004.md) — پیاده‌سازی پروفایل حیوان، شناسنامه، بیمه و سوابق مجاز مشتری (`CUS-03`)

### Related Requirement

`FR-002`, `FR-025`, `FR-003`

### Test Objective

رد مشاهده حیوان مشتری دیگر (`403`)

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P14-T004` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مشتری B

### Given

مشتری B

### When

`GET /customer/pets/{petA}`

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
