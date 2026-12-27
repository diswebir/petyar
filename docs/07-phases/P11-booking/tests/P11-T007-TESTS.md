# مشخصات تست‌های تسک `P11-T007`

**فاز:** `P11` — موتور رزرواسیون ضد تداخل (Booking Engine)  
**تسک مرتبط:** [`P11-T007`](../tasks/P11-T007.md) — پیاده‌سازی ثبت نوبت توسط مشتری، پزشک و مدیر (کنترلرها و Policyها)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P11-T007-01`

### Test ID

`TEST-P11-T007-01`

### Related Task

[`P11-T007`](../tasks/P11-T007.md) — پیاده‌سازی ثبت نوبت توسط مشتری، پزشک و مدیر (کنترلرها و Policyها)

### Related Requirement

`FR-014`, `FR-029`

### Test Objective

ثبت نوبت مشتری با `status=pending` و `source=customer_panel`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P11-T007` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مشتری با حیوان خود

### Given

مشتری با حیوان خود

### When

POST رزرو

### Then

ثبت موفق + اعلان برای پزشک

### Expected Database State

۱ ردیف pending

### Expected UI State

هدایت به `CUS-06`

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

## مورد آزمون 2: `TEST-P11-T007-02`

### Test ID

`TEST-P11-T007-02`

### Related Task

[`P11-T007`](../tasks/P11-T007.md) — پیاده‌سازی ثبت نوبت توسط مشتری، پزشک و مدیر (کنترلرها و Policyها)

### Related Requirement

`FR-014`, `FR-029`

### Test Objective

رد رزرو برای حیوان مشتری دیگر

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P11-T007` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مشتری A با `pet_id` مشتری B

### Given

مشتری A با `pet_id` مشتری B

### When

POST

### Then

`403`/`422`

### Expected Database State

۰ درج

### Expected UI State

خطا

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

## مورد آزمون 3: `TEST-P11-T007-03`

### Test ID

`TEST-P11-T007-03`

### Related Task

[`P11-T007`](../tasks/P11-T007.md) — پیاده‌سازی ثبت نوبت توسط مشتری، پزشک و مدیر (کنترلرها و Policyها)

### Related Requirement

`FR-014`, `FR-029`

### Test Objective

رد `visit_type` با `allow_customer_booking=0` توسط مشتری

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P11-T007` و پیاده‌سازی قابلیت مرتبط.

### Test Data

نوع «جراحی» فقط برای پزشک

### Given

نوع «جراحی» فقط برای پزشک

### When

POST توسط مشتری

### Then

`422`

### Expected Database State

۰ درج

### Expected UI State

خطا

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
