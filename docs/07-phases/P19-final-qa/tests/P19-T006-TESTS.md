# مشخصات تست‌های تسک `P19-T006`

**فاز:** `P19` — تضمین کیفیت نهایی و بهینه‌سازی (Final QA & Optimization)  
**تسک مرتبط:** [`P19-T006`](../tasks/P19-T006.md) — تست عملکرد و مقیاس (دیتاست ۲۰٬۰۰۰ نوبت و ۱۰۰٬۰۰۰ لاگ)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P19-T006-01`

### Test ID

`TEST-P19-T006-01`

### Related Task

[`P19-T006`](../tasks/P19-T006.md) — تست عملکرد و مقیاس (دیتاست ۲۰٬۰۰۰ نوبت و ۱۰۰٬۰۰۰ لاگ)

### Related Requirement

`NFR-006`

### Test Objective

زمان پاسخ صفحات CRUD و داشبورد

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P19-T006` و پیاده‌سازی قابلیت مرتبط.

### Test Data

دیتاست `TEST_DATA.md`

### Given

دیتاست `TEST_DATA.md`

### When

اندازه‌گیری ۱۰ اجرا

### Then

P50 CRUD ≤ `500ms`، داشبورد ≤ `1000ms`

### Expected Database State

ندارد

### Expected UI State

ندارد

### Test Type

`Performance`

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

## مورد آزمون 2: `TEST-P19-T006-02`

### Test ID

`TEST-P19-T006-02`

### Related Task

[`P19-T006`](../tasks/P19-T006.md) — تست عملکرد و مقیاس (دیتاست ۲۰٬۰۰۰ نوبت و ۱۰۰٬۰۰۰ لاگ)

### Related Requirement

`NFR-006`

### Test Objective

مصرف RAM در Export و Backup

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P19-T006` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۲۰٬۰۰۰ نوبت

### Given

۲۰٬۰۰۰ نوبت

### When

`memory_get_peak_usage(true)`

### Then

≤ `128MB`

### Expected Database State

ندارد

### Expected UI State

ندارد

### Test Type

`Performance`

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

## مورد آزمون 3: `TEST-P19-T006-03`

### Test ID

`TEST-P19-T006-03`

### Related Task

[`P19-T006`](../tasks/P19-T006.md) — تست عملکرد و مقیاس (دیتاست ۲۰٬۰۰۰ نوبت و ۱۰۰٬۰۰۰ لاگ)

### Related Requirement

`NFR-006`

### Test Objective

عدم وجود N+1 Query در لیست‌های اصلی

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P19-T006` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`Model::preventLazyLoading()`

### Given

`Model::preventLazyLoading()`

### When

باز کردن لیست‌های ادمین/پزشک/مشتری

### Then

۰ `LazyLoadingViolationException`

### Expected Database State

ندارد

### Expected UI State

ندارد

### Test Type

`Performance`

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
