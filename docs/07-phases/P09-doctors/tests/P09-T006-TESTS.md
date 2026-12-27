# مشخصات تست‌های تسک `P09-T006`

**فاز:** `P09` — مدیریت پزشکان و اختصاص مشتری (Doctor Management)  
**تسک مرتبط:** [`P09-T006`](../tasks/P09-T006.md) — پیاده‌سازی سرویس اختصاص و تغییر پزشک به مشتری (`DoctorAssignmentService`)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P09-T006-01`

### Test ID

`TEST-P09-T006-01`

### Related Task

[`P09-T006`](../tasks/P09-T006.md) — پیاده‌سازی سرویس اختصاص و تغییر پزشک به مشتری (`DoctorAssignmentService`)

### Related Requirement

`FR-007`, `FR-005`

### Test Objective

اختصاص اولیه و ارسال اعلان

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P09-T006` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مشتری بدون پزشک

### Given

مشتری بدون پزشک

### When

`assign(C, DrA, 'ورود')`

### Then

`DrA` فعال + ۲ اعلان

### Expected Database State

۱ ردیف فعال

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

## مورد آزمون 2: `TEST-P09-T006-02`

### Test ID

`TEST-P09-T006-02`

### Related Task

[`P09-T006`](../tasks/P09-T006.md) — پیاده‌سازی سرویس اختصاص و تغییر پزشک به مشتری (`DoctorAssignmentService`)

### Related Requirement

`FR-007`, `FR-005`

### Test Objective

تغییر پزشک A به B با حفظ تاریخچه

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P09-T006` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`DrA` فعال

### Given

`DrA` فعال

### When

`assign(C, DrB, 'تغییر شیفت')`

### Then

`DrA` `is_active=0` و `unassigned_at` پر؛ `DrB` فعال

### Expected Database State

۲ ردیف (۱ فعال)

### Expected UI State

Toast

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

## مورد آزمون 3: `TEST-P09-T006-03`

### Test ID

`TEST-P09-T006-03`

### Related Task

[`P09-T006`](../tasks/P09-T006.md) — پیاده‌سازی سرویس اختصاص و تغییر پزشک به مشتری (`DoctorAssignmentService`)

### Related Requirement

`FR-007`, `FR-005`

### Test Objective

رد اختصاص پزشک غیرفعال

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P09-T006` و پیاده‌سازی قابلیت مرتبط.

### Test Data

پزشک `is_active=0`

### Given

پزشک `is_active=0`

### When

`assign()`

### Then

`422`

### Expected Database State

بدون تغییر

### Expected UI State

خطای فارسی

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
