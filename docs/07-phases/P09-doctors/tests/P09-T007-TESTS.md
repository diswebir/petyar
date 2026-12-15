# مشخصات تست‌های تسک `P09-T007`

**فاز:** `P09` — مدیریت پزشکان و اختصاص مشتری (Doctor Management)  
**تسک مرتبط:** [`P09-T007`](../tasks/P09-T007.md) — پیاده‌سازی `DoctorAccessService` (مرجع واحد دسترسی پزشک قبلی/جدید/غیراختصاصی)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P09-T007-01`

### Test ID

`TEST-P09-T007-01`

### Related Task

[`P09-T007`](../tasks/P09-T007.md) — پیاده‌سازی `DoctorAccessService` (مرجع واحد دسترسی پزشک قبلی/جدید/غیراختصاصی)

### Related Requirement

`FR-007`, `FR-029`, `NFR-001`

### Test Objective

دسترسی `FULL` پزشک جدید پس از انتقال

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P09-T007` و پیاده‌سازی قابلیت مرتبط.

### Test Data

انتقال از A به B

### Given

انتقال از A به B

### When

`petAccess(DrB, pet)`

### Then

`AccessLevel::FULL`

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

---

## مورد آزمون 2: `TEST-P09-T007-02`

### Test ID

`TEST-P09-T007-02`

### Related Task

[`P09-T007`](../tasks/P09-T007.md) — پیاده‌سازی `DoctorAccessService` (مرجع واحد دسترسی پزشک قبلی/جدید/غیراختصاصی)

### Related Requirement

`FR-007`, `FR-029`, `NFR-001`

### Test Objective

دسترسی `SELF_READ_ONLY` پزشک قبلی

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P09-T007` و پیاده‌سازی قابلیت مرتبط.

### Test Data

انتقال از A به B؛ A قبلاً ویزیت ثبت کرده

### Given

انتقال از A به B؛ A قبلاً ویزیت ثبت کرده

### When

`petAccess(DrA, pet)`

### Then

`AccessLevel::SELF_READ_ONLY`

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

---

## مورد آزمون 3: `TEST-P09-T007-03`

### Test ID

`TEST-P09-T007-03`

### Related Task

[`P09-T007`](../tasks/P09-T007.md) — پیاده‌سازی `DoctorAccessService` (مرجع واحد دسترسی پزشک قبلی/جدید/غیراختصاصی)

### Related Requirement

`FR-007`, `FR-029`, `NFR-001`

### Test Objective

دسترسی `DENY` پزشک بی‌ارتباط C

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P09-T007` و پیاده‌سازی قابلیت مرتبط.

### Test Data

پزشک C بدون اختصاص/نوبت/ویزیت

### Given

پزشک C بدون اختصاص/نوبت/ویزیت

### When

`petAccess(DrC, pet)`

### Then

`AccessLevel::DENY`

### Expected Database State

ندارد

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
