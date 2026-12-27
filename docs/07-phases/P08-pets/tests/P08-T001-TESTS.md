# مشخصات تست‌های تسک `P08-T001`

**فاز:** `P08` — مدیریت حیوانات، شناسنامه و بیمه (Pet Management)  
**تسک مرتبط:** [`P08-T001`](../tasks/P08-T001.md) — ایجاد Migrationها، مدل‌ها و Seeder پایه انواع و نژادهای حیوانات  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P08-T001-01`

### Test ID

`TEST-P08-T001-01`

### Related Task

[`P08-T001`](../tasks/P08-T001.md) — ایجاد Migrationها، مدل‌ها و Seeder پایه انواع و نژادهای حیوانات

### Related Requirement

`FR-002`

### Test Objective

نبود ستون `age` در `pets`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P08-T001` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`Schema::hasColumn('pets','age')`

### Given

`Schema::hasColumn('pets','age')`

### When

بررسی

### Then

`false`

### Expected Database State

اسکیما تمیز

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

---

## مورد آزمون 2: `TEST-P08-T001-02`

### Test ID

`TEST-P08-T001-02`

### Related Task

[`P08-T001`](../tasks/P08-T001.md) — ایجاد Migrationها، مدل‌ها و Seeder پایه انواع و نژادهای حیوانات

### Related Requirement

`FR-002`

### Test Objective

پیش‌فرض `unvisited` روی `pets`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P08-T001` و پیاده‌سازی قابلیت مرتبط.

### Test Data

درج حیوان بدون `visit_status`

### Given

درج حیوان بدون `visit_status`

### When

بررسی

### Then

`'unvisited'`

### Expected Database State

۱ ردیف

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

---

## مورد آزمون 3: `TEST-P08-T001-03`

### Test ID

`TEST-P08-T001-03`

### Related Task

[`P08-T001`](../tasks/P08-T001.md) — ایجاد Migrationها، مدل‌ها و Seeder پایه انواع و نژادهای حیوانات

### Related Requirement

`FR-002`

### Test Objective

Idempotency در `DefaultTaxonomySeeder`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P08-T001` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۲ بار اجرا

### Given

۲ بار اجرا

### When

شمارش

### Then

تعداد ثابت بدون تکراری

### Expected Database State

سالم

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
