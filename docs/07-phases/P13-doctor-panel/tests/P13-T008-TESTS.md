# مشخصات تست‌های تسک `P13-T008`

**فاز:** `P13` — پنل اختصاصی پزشک (Doctor Panel)  
**تسک مرتبط:** [`P13-T008`](../tasks/P13-T008.md) — پیاده‌سازی صفحه رزروهای دوره‌ای پزشک (`DOC-08`)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P13-T008-01`

### Test ID

`TEST-P13-T008-01`

### Related Task

[`P13-T008`](../tasks/P13-T008.md) — پیاده‌سازی صفحه رزروهای دوره‌ای پزشک (`DOC-08`)

### Related Requirement

`FR-017`

### Test Objective

ساخت سری یادآوری واکسن توسط پزشک

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P13-T008` و پیاده‌سازی قابلیت مرتبط.

### Test Data

پزشک A

### Given

پزشک A

### When

POST با `series_mode=reminder_only`

### Then

ثبت با `doctor_id=A`

### Expected Database State

درج در DB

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

## مورد آزمون 2: `TEST-P13-T008-02`

### Test ID

`TEST-P13-T008-02`

### Related Task

[`P13-T008`](../tasks/P13-T008.md) — پیاده‌سازی صفحه رزروهای دوره‌ای پزشک (`DOC-08`)

### Related Requirement

`FR-017`

### Test Objective

نادیده گرفتن `doctor_id=B` در POST

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P13-T008` و پیاده‌سازی قابلیت مرتبط.

### Test Data

پزشک A با `doctor_id=B`

### Given

پزشک A با `doctor_id=B`

### When

POST

### Then

ذخیره با `doctor_id=A` یا `403`

### Expected Database State

ایمن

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

## مورد آزمون 3: `TEST-P13-T008-03`

### Test ID

`TEST-P13-T008-03`

### Related Task

[`P13-T008`](../tasks/P13-T008.md) — پیاده‌سازی صفحه رزروهای دوره‌ای پزشک (`DOC-08`)

### Related Requirement

`FR-017`

### Test Objective

لغو سری پزشک دیگر → `403`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P13-T008` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`DrA` روی سری `DrB`

### Given

`DrA` روی سری `DrB`

### When

DELETE

### Then

`403`

### Expected Database State

سالم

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
