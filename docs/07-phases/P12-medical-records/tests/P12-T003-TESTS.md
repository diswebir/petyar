# مشخصات تست‌های تسک `P12-T003`

**فاز:** `P12` — پرونده پزشکی غیرقابل بازنویسی (Medical Records)  
**تسک مرتبط:** [`P12-T003`](../tasks/P12-T003.md) — پیاده‌سازی سرویس ثبت ورودی‌های پرونده پزشکی (Append-Only)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P12-T003-01`

### Test ID

`TEST-P12-T003-01`

### Related Task

[`P12-T003`](../tasks/P12-T003.md) — پیاده‌سازی سرویس ثبت ورودی‌های پرونده پزشکی (Append-Only)

### Related Requirement

`FR-003`

### Test Objective

افزودن بدون بازنویسی

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P12-T003` و پیاده‌سازی قابلیت مرتبط.

### Test Data

ورودی ۱ موجود

### Given

ورودی ۱ موجود

### When

افزودن ورودی ۲

### Then

هر دو با زمان مستقل حفظ شوند

### Expected Database State

۲ ردیف

### Expected UI State

تایم‌لاین ۲ ردیفی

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

## مورد آزمون 2: `TEST-P12-T003-02`

### Test ID

`TEST-P12-T003-02`

### Related Task

[`P12-T003`](../tasks/P12-T003.md) — پیاده‌سازی سرویس ثبت ورودی‌های پرونده پزشکی (Append-Only)

### Related Requirement

`FR-003`

### Test Objective

عدم ثبت `content` در `activity_logs`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P12-T003` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`content='توضیح محرمانه بالینی'`

### Given

`content='توضیح محرمانه بالینی'`

### When

`addEntry()`

### Then

متن در `activity_logs` یافت نشود

### Expected Database State

لاگ خلاصه بدون متن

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

---

## مورد آزمون 3: `TEST-P12-T003-03`

### Test ID

`TEST-P12-T003-03`

### Related Task

[`P12-T003`](../tasks/P12-T003.md) — پیاده‌سازی سرویس ثبت ورودی‌های پرونده پزشکی (Append-Only)

### Related Requirement

`FR-003`

### Test Objective

منع افزودن ورودی توسط مشتری

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P12-T003` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مشتری

### Given

مشتری

### When

`POST`

### Then

`403`

### Expected Database State

۰ درج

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
