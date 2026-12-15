# مشخصات تست‌های تسک `P13-T004`

**فاز:** `P13` — پنل اختصاصی پزشک (Doctor Panel)  
**تسک مرتبط:** [`P13-T004`](../tasks/P13-T004.md) — پیاده‌سازی صفحه جزئیات نوبت و فرم ثبت ویزیت (`DOC-04`)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P13-T004-01`

### Test ID

`TEST-P13-T004-01`

### Related Task

[`P13-T004`](../tasks/P13-T004.md) — پیاده‌سازی صفحه جزئیات نوبت و فرم ثبت ویزیت (`DOC-04`)

### Related Requirement

`FR-003`, `FR-016`, `FR-023`

### Test Objective

نمایش بنر اولین مراجعه برای حیوان `unvisited`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P13-T004` و پیاده‌سازی قابلیت مرتبط.

### Test Data

حیوان `unvisited`

### Given

حیوان `unvisited`

### When

`GET /doctor/appointments/{id}`

### Then

وجود بنر راهنما

### Expected Database State

ندارد

### Expected UI State

بنر آبی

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

## مورد آزمون 2: `TEST-P13-T004-02`

### Test ID

`TEST-P13-T004-02`

### Related Task

[`P13-T004`](../tasks/P13-T004.md) — پیاده‌سازی صفحه جزئیات نوبت و فرم ثبت ویزیت (`DOC-04`)

### Related Requirement

`FR-003`, `FR-016`, `FR-023`

### Test Objective

ثبت کامل ویزیت + واکسن + بیماری در یک ارسال

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P13-T004` و پیاده‌سازی قابلیت مرتبط.

### Test Data

نوبت `in_progress`

### Given

نوبت `in_progress`

### When

POST complete

### Then

نوبت `completed`، حیوان `visited`، واکسن و بیماری ثبت

### Expected Database State

۳+ جدول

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

## مورد آزمون 3: `TEST-P13-T004-03`

### Test ID

`TEST-P13-T004-03`

### Related Task

[`P13-T004`](../tasks/P13-T004.md) — پیاده‌سازی صفحه جزئیات نوبت و فرم ثبت ویزیت (`DOC-04`)

### Related Requirement

`FR-003`, `FR-016`, `FR-023`

### Test Objective

حفظ متن‌های فرم در خطای اعتبارسنجی

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P13-T004` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`actions_taken` خالی

### Given

`actions_taken` خالی

### When

POST

### Then

`302` با `old('chief_complaint')`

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
