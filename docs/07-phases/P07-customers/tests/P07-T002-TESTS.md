# مشخصات تست‌های تسک `P07-T002`

**فاز:** `P07` — مدیریت مشتریان — CRM (Customer Management)  
**تسک مرتبط:** [`P07-T002`](../tasks/P07-T002.md) — پیاده‌سازی سرویس ایجاد مشتری و ساخت هم‌زمان حساب کاربری  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P07-T002-01`

### Test ID

`TEST-P07-T002-01`

### Related Task

[`P07-T002`](../tasks/P07-T002.md) — پیاده‌سازی سرویس ایجاد مشتری و ساخت هم‌زمان حساب کاربری

### Related Requirement

`FR-001`

### Test Objective

ایجاد موفق و تولید کد یکتا

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P07-T002` و پیاده‌سازی قابلیت مرتبط.

### Test Data

داده معتبر

### Given

داده معتبر

### When

`CustomerService::create`

### Then

ساخت `user` + نقش `customer` + `CUS-1405-00001`

### Expected Database State

۳ جدول + Audit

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

## مورد آزمون 2: `TEST-P07-T002-02`

### Test ID

`TEST-P07-T002-02`

### Related Task

[`P07-T002`](../tasks/P07-T002.md) — پیاده‌سازی سرویس ایجاد مشتری و ساخت هم‌زمان حساب کاربری

### Related Requirement

`FR-001`

### Test Objective

رد کد ملی نامعتبر

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P07-T002` و پیاده‌سازی قابلیت مرتبط.

### Test Data

کد ملی `1111111111` یا `1234567890`

### Given

کد ملی `1111111111` یا `1234567890`

### When

اعتبارسنجی Request

### Then

خطای `422`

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

---

## مورد آزمون 3: `TEST-P07-T002-03`

### Test ID

`TEST-P07-T002-03`

### Related Task

[`P07-T002`](../tasks/P07-T002.md) — پیاده‌سازی سرویس ایجاد مشتری و ساخت هم‌زمان حساب کاربری

### Related Requirement

`FR-001`

### Test Objective

Rollback کامل در خطای وسط تراکنش

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P07-T002` و پیاده‌سازی قابلیت مرتبط.

### Test Data

خطای شبیه‌سازی‌شده پس از ساخت `user`

### Given

خطای شبیه‌سازی‌شده پس از ساخت `user`

### When

اجرای `create`

### Then

`user` یتیم باقی نماند

### Expected Database State

۰ ردیف در `users`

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
