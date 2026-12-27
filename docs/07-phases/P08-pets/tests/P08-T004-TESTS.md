# مشخصات تست‌های تسک `P08-T004`

**فاز:** `P08` — مدیریت حیوانات، شناسنامه و بیمه (Pet Management)  
**تسک مرتبط:** [`P08-T004`](../tasks/P08-T004.md) — پیاده‌سازی سرویس ایجاد و ویرایش حیوان (`PetService`) با ساخت سرپرونده پزشکی  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P08-T004-01`

### Test ID

`TEST-P08-T004-01`

### Related Task

[`P08-T004`](../tasks/P08-T004.md) — پیاده‌سازی سرویس ایجاد و ویرایش حیوان (`PetService`) با ساخت سرپرونده پزشکی

### Related Requirement

`FR-002`, `FR-023`

### Test Objective

ثبت حیوان با کد `PET-...` و `unvisited`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P08-T004` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مشتری با ظرفیت باز

### Given

مشتری با ظرفیت باز

### When

`PetService::create`

### Then

کد `PET-1405-00001` و `unvisited`

### Expected Database State

درج در `pets`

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

## مورد آزمون 2: `TEST-P08-T004-02`

### Test ID

`TEST-P08-T004-02`

### Related Task

[`P08-T004`](../tasks/P08-T004.md) — پیاده‌سازی سرویس ایجاد و ویرایش حیوان (`PetService`) با ساخت سرپرونده پزشکی

### Related Requirement

`FR-002`, `FR-023`

### Test Objective

رد نژاد نامرتبط با نوع حیوان

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P08-T004` و پیاده‌سازی قابلیت مرتبط.

### Test Data

نوع=گربه، نژاد=ژرمن شپرد

### Given

نوع=گربه، نژاد=ژرمن شپرد

### When

`StorePetRequest`

### Then

`422`

### Expected Database State

۰ درج

### Expected UI State

خطای زیر فیلد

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

---

## مورد آزمون 3: `TEST-P08-T004-03`

### Test ID

`TEST-P08-T004-03`

### Related Task

[`P08-T004`](../tasks/P08-T004.md) — پیاده‌سازی سرویس ایجاد و ویرایش حیوان (`PetService`) با ساخت سرپرونده پزشکی

### Related Requirement

`FR-002`, `FR-023`

### Test Objective

نادیده گرفتن `visit_status=visited` در Mass Assignment

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P08-T004` و پیاده‌سازی قابلیت مرتبط.

### Test Data

ارسال `visit_status=visited` توسط مشتری

### Given

ارسال `visit_status=visited` توسط مشتری

### When

POST

### Then

ذخیره به‌صورت `unvisited`

### Expected Database State

`visit_status='unvisited'`

### Expected UI State

Badge کهربایی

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
