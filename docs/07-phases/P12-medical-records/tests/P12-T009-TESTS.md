# مشخصات تست‌های تسک `P12-T009`

**فاز:** `P12` — پرونده پزشکی غیرقابل بازنویسی (Medical Records)  
**تسک مرتبط:** [`P12-T009`](../tasks/P12-T009.md) — پیاده‌سازی پیوست مدارک پزشکی و تاریخچه یکپارچه (`MedicalTimelineService`)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P12-T009-01`

### Test ID

`TEST-P12-T009-01`

### Related Task

[`P12-T009`](../tasks/P12-T009.md) — پیاده‌سازی پیوست مدارک پزشکی و تاریخچه یکپارچه (`MedicalTimelineService`)

### Related Requirement

`FR-003`, `FR-030`

### Test Objective

ترتیب نزولی دقیق تایم‌لاین

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P12-T009` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۳ رویداد با تاریخ‌های مختلف

### Given

۳ رویداد با تاریخ‌های مختلف

### When

`timelineForPet()`

### Then

جدیدترین اول

### Expected Database State

ندارد

### Expected UI State

تایم‌لاین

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

## مورد آزمون 2: `TEST-P12-T009-02`

### Test ID

`TEST-P12-T009-02`

### Related Task

[`P12-T009`](../tasks/P12-T009.md) — پیاده‌سازی پیوست مدارک پزشکی و تاریخچه یکپارچه (`MedicalTimelineService`)

### Related Requirement

`FR-003`, `FR-030`

### Test Objective

حذف مدرک داخلی از تایم‌لاین مشتری

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P12-T009` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مدرک با `is_visible_to_customer=0`

### Given

مدرک با `is_visible_to_customer=0`

### When

تایم‌لاین و دانلود مشتری

### Then

غایب و `403`

### Expected Database State

ندارد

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

## مورد آزمون 3: `TEST-P12-T009-03`

### Test ID

`TEST-P12-T009-03`

### Related Task

[`P12-T009`](../tasks/P12-T009.md) — پیاده‌سازی پیوست مدارک پزشکی و تاریخچه یکپارچه (`MedicalTimelineService`)

### Related Requirement

`FR-003`, `FR-030`

### Test Objective

فیلتر تایم‌لاین پزشک قبلی به رکوردهای خودش

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P12-T009` و پیاده‌سازی قابلیت مرتبط.

### Test Data

رکوردهای `DrA` و `DrB`

### Given

رکوردهای `DrA` و `DrB`

### When

تایم‌لاین برای `DrA`

### Then

فقط رکوردهای `DrA`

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
