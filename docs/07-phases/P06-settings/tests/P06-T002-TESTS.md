# مشخصات تست‌های تسک `P06-T002`

**فاز:** `P06` — تنظیمات مرکزی، White Label و زیرساخت لاگ (Core Settings & White Label)  
**تسک مرتبط:** [`P06-T002`](../tasks/P06-T002.md) — پیاده‌سازی `SettingsRepository` با کش، Cast تایپ و رمزنگاری  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P06-T002-01`

### Test ID

`TEST-P06-T002-01`

### Related Task

[`P06-T002`](../tasks/P06-T002.md) — پیاده‌سازی `SettingsRepository` با کش، Cast تایپ و رمزنگاری

### Related Requirement

`FR-008`, `NFR-003`

### Test Objective

تبدیل نوع دقیق

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P06-T002` و پیاده‌سازی قابلیت مرتبط.

### Test Data

پیش‌فرض‌ها

### Given

پیش‌فرض‌ها

### When

`get()`

### Then

`int/bool/array` دقیق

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

---

## مورد آزمون 2: `TEST-P06-T002-02`

### Test ID

`TEST-P06-T002-02`

### Related Task

[`P06-T002`](../tasks/P06-T002.md) — پیاده‌سازی `SettingsRepository` با کش، Cast تایپ و رمزنگاری

### Related Requirement

`FR-008`, `NFR-003`

### Test Objective

رمزنگاری مقادیر `encrypted`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P06-T002` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`set(token, '123:ABC')`

### Given

`set(token, '123:ABC')`

### When

خواندن خام DB و `get()`

### Then

در DB `123:ABC` نباشد

### Expected Database State

رمزنگاری‌شده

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

## مورد آزمون 3: `TEST-P06-T002-03`

### Test ID

`TEST-P06-T002-03`

### Related Task

[`P06-T002`](../tasks/P06-T002.md) — پیاده‌سازی `SettingsRepository` با کش، Cast تایپ و رمزنگاری

### Related Requirement

`FR-008`, `NFR-003`

### Test Objective

ابطال کش پس از `set`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P06-T002` و پیاده‌سازی قابلیت مرتبط.

### Test Data

کش قبلی

### Given

کش قبلی

### When

`set` و `get`

### Then

مقدار جدید

### Expected Database State

بروزرسانی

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
