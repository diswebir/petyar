# مشخصات تست‌های تسک `P13-T006`

**فاز:** `P13` — پنل اختصاصی پزشک (Doctor Panel)  
**تسک مرتبط:** [`P13-T006`](../tasks/P13-T006.md) — پیاده‌سازی صفحه پرونده پزشکی حیوان در پنل پزشک (`DOC-06`)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P13-T006-01`

### Test ID

`TEST-P13-T006-01`

### Related Task

[`P13-T006`](../tasks/P13-T006.md) — پیاده‌سازی صفحه پرونده پزشکی حیوان در پنل پزشک (`DOC-06`)

### Related Requirement

`FR-003`, `FR-007`

### Test Objective

حالت `FULL` برای پزشک اختصاصی فعلی

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P13-T006` و پیاده‌سازی قابلیت مرتبط.

### Test Data

پزشک B فعلی

### Given

پزشک B فعلی

### When

`GET /doctor/pets/{id}/medical`

### Then

دیدن کل تاریخچه + دکمه افزودن

### Expected Database State

ندارد

### Expected UI State

صفحه کامل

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

## مورد آزمون 2: `TEST-P13-T006-02`

### Test ID

`TEST-P13-T006-02`

### Related Task

[`P13-T006`](../tasks/P13-T006.md) — پیاده‌سازی صفحه پرونده پزشکی حیوان در پنل پزشک (`DOC-06`)

### Related Requirement

`FR-003`, `FR-007`

### Test Objective

حالت `SELF_READ_ONLY` برای پزشک قبلی

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P13-T006` و پیاده‌سازی قابلیت مرتبط.

### Test Data

پزشک A قبلی

### Given

پزشک A قبلی

### When

GET + POST افزودن ورودی

### Then

GET فقط ویزیت A؛ POST کد `403`

### Expected Database State

۰ درج

### Expected UI State

بنر Read-Only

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

---

## مورد آزمون 3: `TEST-P13-T006-03`

### Test ID

`TEST-P13-T006-03`

### Related Task

[`P13-T006`](../tasks/P13-T006.md) — پیاده‌سازی صفحه پرونده پزشکی حیوان در پنل پزشک (`DOC-06`)

### Related Requirement

`FR-003`, `FR-007`

### Test Objective

`403` برای پزشک بی‌ارتباط

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P13-T006` و پیاده‌سازی قابلیت مرتبط.

### Test Data

پزشک C

### Given

پزشک C

### When

GET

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
