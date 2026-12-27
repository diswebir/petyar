# مشخصات تست‌های تسک `P20-T003`

**فاز:** `P20` — نصب‌کننده تحت وب و انتشار نهایی (Installer & Production Release)  
**تسک مرتبط:** [`P20-T003`](../tasks/P20-T003.md) — پیاده‌سازی گام ۴ Web Installer (Migration دسته‌ای AJAX و محافظت DB غیرخالی)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P20-T003-01`

### Test ID

`TEST-P20-T003-01`

### Related Task

[`P20-T003`](../tasks/P20-T003.md) — پیاده‌سازی گام ۴ Web Installer (Migration دسته‌ای AJAX و محافظت DB غیرخالی)

### Related Requirement

`FR-032`, `NFR-004`

### Test Objective

مسدودسازی DB غیرخالی بدون تأیید صریح

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P20-T003` و پیاده‌سازی قابلیت مرتبط.

### Test Data

دیتابیس دارای ۱ جدول قدیمی `legacy`

### Given

دیتابیس دارای ۱ جدول قدیمی `legacy`

### When

`POST /install/migrate` بدون تأیید

### Then

توقف و `legacy` دست‌نخورده

### Expected Database State

جدول `legacy` سالم

### Expected UI State

هشدار قرمز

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

## مورد آزمون 2: `TEST-P20-T003-02`

### Test ID

`TEST-P20-T003-02`

### Related Task

[`P20-T003`](../tasks/P20-T003.md) — پیاده‌سازی گام ۴ Web Installer (Migration دسته‌ای AJAX و محافظت DB غیرخالی)

### Related Requirement

`FR-032`, `NFR-004`

### Test Objective

اجرای دسته‌ای موفق روی DB خالی

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P20-T003` و پیاده‌سازی قابلیت مرتبط.

### Test Data

DB خالی

### Given

DB خالی

### When

فراخوانی متوالی تا `done=true`

### Then

ایجاد ۴۲ جدول و داده‌های پایه

### Expected Database State

۴۲ جدول

### Expected UI State

نوار `100%`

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

## مورد آزمون 3: `TEST-P20-T003-03`

### Test ID

`TEST-P20-T003-03`

### Related Task

[`P20-T003`](../tasks/P20-T003.md) — پیاده‌سازی گام ۴ Web Installer (Migration دسته‌ای AJAX و محافظت DB غیرخالی)

### Related Requirement

`FR-032`, `NFR-004`

### Test Objective

صفر مشتری/حیوان/پزشک آزمایشی پس از `EssentialSeeder`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P20-T003` و پیاده‌سازی قابلیت مرتبط.

### Test Data

پس از Seed

### Given

پس از Seed

### When

شمارش `customers/pets/doctors`

### Then

همگی `0`

### Expected Database State

تمیز

### Expected UI State

ندارد

### Test Type

`Database`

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
