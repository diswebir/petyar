# مشخصات تست‌های تسک `P15-T002`

**فاز:** `P15` — داشبورد مدیریت و تقویم تجمیعی (Admin Dashboard)  
**تسک مرتبط:** [`P15-T002`](../tasks/P15-T002.md) — پیاده‌سازی کوئری‌های رتبه‌بندی و عملکرد پزشکان (شاخص‌های ۱۴ تا ۱۷)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P15-T002-01`

### Test ID

`TEST-P15-T002-01`

### Related Task

[`P15-T002`](../tasks/P15-T002.md) — پیاده‌سازی کوئری‌های رتبه‌بندی و عملکرد پزشکان (شاخص‌های ۱۴ تا ۱۷)

### Related Requirement

`FR-004`, `FR-006`

### Test Objective

رتبه‌بندی دقیق نوع حیوان

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P15-T002` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۵ ویزیت سگ، ۲ گربه

### Given

۵ ویزیت سگ، ۲ گربه

### When

`topPetTypes()`

### Then

سگ اول (۵)، گربه دوم (۲)

### Expected Database State

ندارد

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

## مورد آزمون 2: `TEST-P15-T002-02`

### Test ID

`TEST-P15-T002-02`

### Related Task

[`P15-T002`](../tasks/P15-T002.md) — پیاده‌سازی کوئری‌های رتبه‌بندی و عملکرد پزشکان (شاخص‌های ۱۴ تا ۱۷)

### Related Requirement

`FR-004`, `FR-006`

### Test Objective

عملکرد پزشک در یک کوئری واحد

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P15-T002` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۵ پزشک و ۵۰ نوبت

### Given

۵ پزشک و ۵۰ نوبت

### When

شمارش کوئری با `DB::enableQueryLog`

### Then

≤ `2` کوئری

### Expected Database State

ندارد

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

## مورد آزمون 3: `TEST-P15-T002-03`

### Test ID

`TEST-P15-T002-03`

### Related Task

[`P15-T002`](../tasks/P15-T002.md) — پیاده‌سازی کوئری‌های رتبه‌بندی و عملکرد پزشکان (شاخص‌های ۱۴ تا ۱۷)

### Related Requirement

`FR-004`, `FR-006`

### Test Objective

پزشک بدون نوبت با نرخ تکمیل `0%`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P15-T002` و پیاده‌سازی قابلیت مرتبط.

### Test Data

پزشک تازه

### Given

پزشک تازه

### When

`forRange()`

### Then

`0%` بدون خطا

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
