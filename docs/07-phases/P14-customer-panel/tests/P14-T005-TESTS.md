# مشخصات تست‌های تسک `P14-T005`

**فاز:** `P14` — پنل اختصاصی مشتری (Customer Panel)  
**تسک مرتبط:** [`P14-T005`](../tasks/P14-T005.md) — پیاده‌سازی صفحه رزرو نوبت مشتری (`CUS-04`) و Endpoint اسلات آزاد  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P14-T005-01`

### Test ID

`TEST-P14-T005-01`

### Related Task

[`P14-T005`](../tasks/P14-T005.md) — پیاده‌سازی صفحه رزرو نوبت مشتری (`CUS-04`) و Endpoint اسلات آزاد

### Related Requirement

`FR-012`, `FR-013`, `FR-014`, `FR-018`

### Test Objective

دریافت اسلات‌های آزاد با Buffer (`30+10`)

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P14-T005` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مشتری

### Given

مشتری

### When

`GET /customer/availability?doctor_id=1&date=...`

### Then

`09:00-09:30, 09:40-10:10, ...`

### Expected Database State

ندارد

### Expected UI State

شبکه دکمه‌های اسلات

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

## مورد آزمون 2: `TEST-P14-T005-02`

### Test ID

`TEST-P14-T005-02`

### Related Task

[`P14-T005`](../tasks/P14-T005.md) — پیاده‌سازی صفحه رزرو نوبت مشتری (`CUS-04`) و Endpoint اسلات آزاد

### Related Requirement

`FR-012`, `FR-013`, `FR-014`, `FR-018`

### Test Objective

رزرو موفق و هدایت به `CUS-06`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P14-T005` و پیاده‌سازی قابلیت مرتبط.

### Test Data

اسلات آزاد

### Given

اسلات آزاد

### When

POST

### Then

نوبت `pending` + کد `APT-...`

### Expected Database State

۱ نوبت

### Expected UI State

صفحه جزئیات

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

## مورد آزمون 3: `TEST-P14-T005-03`

### Test ID

`TEST-P14-T005-03`

### Related Task

[`P14-T005`](../tasks/P14-T005.md) — پیاده‌سازی صفحه رزرو نوبت مشتری (`CUS-04`) و Endpoint اسلات آزاد

### Related Requirement

`FR-012`, `FR-013`, `FR-014`, `FR-018`

### Test Objective

پاسخ `409` در رزرو اسلات پرشده

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P14-T005` و پیاده‌سازی قابلیت مرتبط.

### Test Data

اسلات تازه پرشده

### Given

اسلات تازه پرشده

### When

POST

### Then

کد `409` با پیام فارسی

### Expected Database State

۰ درج

### Expected UI State

هشدار + رفرش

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
