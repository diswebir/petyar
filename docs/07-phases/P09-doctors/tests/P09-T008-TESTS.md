# مشخصات تست‌های تسک `P09-T008`

**فاز:** `P09` — مدیریت پزشکان و اختصاص مشتری (Doctor Management)  
**تسک مرتبط:** [`P09-T008`](../tasks/P09-T008.md) — اتصال `DoctorAccessService` به `PetPolicy`، `CustomerPolicy` و `PrivateFilePolicy`  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P09-T008-01`

### Test ID

`TEST-P09-T008-01`

### Related Task

[`P09-T008`](../tasks/P09-T008.md) — اتصال `DoctorAccessService` به `PetPolicy`، `CustomerPolicy` و `PrivateFilePolicy`

### Related Requirement

`FR-007`, `FR-030`

### Test Objective

دانلود عکس حیوان اختصاصی توسط پزشک فعلی

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P09-T008` و پیاده‌سازی قابلیت مرتبط.

### Test Data

پزشک B فعلی

### Given

پزشک B فعلی

### When

`GET /files/private/{uuid}`

### Then

`200`

### Expected Database State

ندارد

### Expected UI State

تصویر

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

## مورد آزمون 2: `TEST-P09-T008-02`

### Test ID

`TEST-P09-T008-02`

### Related Task

[`P09-T008`](../tasks/P09-T008.md) — اتصال `DoctorAccessService` به `PetPolicy`، `CustomerPolicy` و `PrivateFilePolicy`

### Related Requirement

`FR-007`, `FR-030`

### Test Objective

رد دانلود عکس حیوان توسط پزشک C بی‌ارتباط

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P09-T008` و پیاده‌سازی قابلیت مرتبط.

### Test Data

پزشک C

### Given

پزشک C

### When

`GET /files/private/{uuid}`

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

---

## مورد آزمون 3: `TEST-P09-T008-03`

### Test ID

`TEST-P09-T008-03`

### Related Task

[`P09-T008`](../tasks/P09-T008.md) — اتصال `DoctorAccessService` به `PetPolicy`، `CustomerPolicy` و `PrivateFilePolicy`

### Related Requirement

`FR-007`, `FR-030`

### Test Objective

منع ویرایش وزن توسط پزشک قبلی A

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P09-T008` و پیاده‌سازی قابلیت مرتبط.

### Test Data

پزشک A قبلی

### Given

پزشک A قبلی

### When

`PetPolicy::update`

### Then

`false`

### Expected Database State

ندارد

### Expected UI State

ندارد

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
