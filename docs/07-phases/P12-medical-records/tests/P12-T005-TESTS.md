# مشخصات تست‌های تسک `P12-T005`

**فاز:** `P12` — پرونده پزشکی غیرقابل بازنویسی (Medical Records)  
**تسک مرتبط:** [`P12-T005`](../tasks/P12-T005.md) — پیاده‌سازی مدیریت حساسیت‌ها (`pet_allergies`) و هشدار بالینی  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P12-T005-01`

### Test ID

`TEST-P12-T005-01`

### Related Task

[`P12-T005`](../tasks/P12-T005.md) — پیاده‌سازی مدیریت حساسیت‌ها (`pet_allergies`) و هشدار بالینی

### Related Requirement

`FR-003`

### Test Objective

ثبت حساسیت `life_threatening`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P12-T005` و پیاده‌سازی قابلیت مرتبط.

### Test Data

حیوان

### Given

حیوان

### When

`addAllergy('پنی‌سیلین','drug','life_threatening')`

### Then

ثبت موفق

### Expected Database State

۱ ردیف فعال

### Expected UI State

بنر قرمز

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

## مورد آزمون 2: `TEST-P12-T005-02`

### Test ID

`TEST-P12-T005-02`

### Related Task

[`P12-T005`](../tasks/P12-T005.md) — پیاده‌سازی مدیریت حساسیت‌ها (`pet_allergies`) و هشدار بالینی

### Related Requirement

`FR-003`

### Test Objective

غیرفعال‌سازی بدون حذف فیزیکی

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P12-T005` و پیاده‌سازی قابلیت مرتبط.

### Test Data

حساسیت فعال

### Given

حساسیت فعال

### When

`deactivate()`

### Then

`is_active=0` و رکورد باقی

### Expected Database State

۱ ردیف غیرفعال

### Expected UI State

حذف از بنر فعال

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

## مورد آزمون 3: `TEST-P12-T005-03`

### Test ID

`TEST-P12-T005-03`

### Related Task

[`P12-T005`](../tasks/P12-T005.md) — پیاده‌سازی مدیریت حساسیت‌ها (`pet_allergies`) و هشدار بالینی

### Related Requirement

`FR-003`

### Test Objective

مرتب‌سازی بر اساس شدت (خطرناک‌تر اول)

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P12-T005` و پیاده‌سازی قابلیت مرتبط.

### Test Data

حساسیت `mild` و `severe`

### Given

حساسیت `mild` و `severe`

### When

`activeForPet()`

### Then

`severe` اول

### Expected Database State

ندارد

### Expected UI State

ندارد

### Test Type

`Unit`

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
