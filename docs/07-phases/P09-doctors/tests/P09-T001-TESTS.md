# مشخصات تست‌های تسک `P09-T001`

**فاز:** `P09` — مدیریت پزشکان و اختصاص مشتری (Doctor Management)  
**تسک مرتبط:** [`P09-T001`](../tasks/P09-T001.md) — ایجاد Migrationها و مدل‌های `doctors` و `doctor_customer_assignments`  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P09-T001-01`

### Test ID

`TEST-P09-T001-01`

### Related Task

[`P09-T001`](../tasks/P09-T001.md) — ایجاد Migrationها و مدل‌های `doctors` و `doctor_customer_assignments`

### Related Requirement

`FR-006`, `FR-007`

### Test Objective

قید تک پزشک فعال در DB

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P09-T001` و پیاده‌سازی قابلیت مرتبط.

### Test Data

اختصاص فعال موجود

### Given

اختصاص فعال موجود

### When

درج دومین `is_active=1` برای همان مشتری

### Then

پرتاب `QueryException`

### Expected Database State

۱ فعال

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

## مورد آزمون 2: `TEST-P09-T001-02`

### Test ID

`TEST-P09-T001-02`

### Related Task

[`P09-T001`](../tasks/P09-T001.md) — ایجاد Migrationها و مدل‌های `doctors` و `doctor_customer_assignments`

### Related Requirement

`FR-006`, `FR-007`

### Test Objective

اجازه چند ردیف تاریخی `is_active=0`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P09-T001` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۳ اختصاص گذشته با `is_active=0`

### Given

۳ اختصاص گذشته با `is_active=0`

### When

درج هر ۳

### Then

موفق

### Expected Database State

۳ غیرفعال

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

## مورد آزمون 3: `TEST-P09-T001-03`

### Test ID

`TEST-P09-T001-03`

### Related Task

[`P09-T001`](../tasks/P09-T001.md) — ایجاد Migrationها و مدل‌های `doctors` و `doctor_customer_assignments`

### Related Requirement

`FR-006`, `FR-007`

### Test Objective

پیش‌فرض `30` دقیقه و `10` دقیقه Buffer

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P09-T001` و پیاده‌سازی قابلیت مرتبط.

### Test Data

درج پزشک بدون مقادیر

### Given

درج پزشک بدون مقادیر

### When

بررسی

### Then

`30` و `10`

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
