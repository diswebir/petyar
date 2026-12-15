# مشخصات تست‌های تسک `P08-T006`

**فاز:** `P08` — مدیریت حیوانات، شناسنامه و بیمه (Pet Management)  
**تسک مرتبط:** [`P08-T006`](../tasks/P08-T006.md) — پیاده‌سازی `PetVisitStatusService` و کنترل اتمیک سقف حیوانات ویزیت‌نشده  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-PET-001` **(تست اجباری مرجع بخش ۲۳ `MASTER_PROMPT.md`)**

### Test ID

`TEST-PET-001`

### Related Task

[`P08-T006`](../tasks/P08-T006.md) — پیاده‌سازی `PetVisitStatusService` و کنترل اتمیک سقف حیوانات ویزیت‌نشده

### Related Requirement

`FR-023`, `NFR-005`

### Test Objective

بررسی محدودیت حیوانات ویزیت‌نشده (۸ ویزیت‌شده + ۳ ویزیت‌نشده)

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P08-T006` و پیاده‌سازی قابلیت مرتبط.

### Test Data

سقف برابر `3`؛ مشتری دارای `8` حیوان `visited` و `3` حیوان `unvisited` است

### Given

سقف برابر `3`؛ مشتری دارای `8` حیوان `visited` و `3` حیوان `unvisited` است

### When

مشتری درخواست افزودن حیوان چهارم ویزیت‌نشده می‌دهد

### Then

درخواست با `422` (`UNVISITED_LIMIT_REACHED`) رد شود و پیام راهنما نمایش داده شود

### Expected Database State

تعداد `unvisited` همچنان `3`

### Expected UI State

پیام تکمیل ظرفیت + لینک رزرو

### Test Type

`Feature`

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

## مورد آزمون 2: `TEST-P08-T006-02`

### Test ID

`TEST-P08-T006-02`

### Related Task

[`P08-T006`](../tasks/P08-T006.md) — پیاده‌سازی `PetVisitStatusService` و کنترل اتمیک سقف حیوانات ویزیت‌نشده

### Related Requirement

`FR-023`, `NFR-005`

### Test Objective

آزادی ثبت پس از افزایش سقف توسط مدیر به `4`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P08-T006` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مشتری با `3` حیوان `unvisited`

### Given

مشتری با `3` حیوان `unvisited`

### When

تغییر تنظیم به `4` و ثبت حیوان

### Then

ثبت موفق شود

### Expected Database State

۴ حیوان `unvisited`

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

## مورد آزمون 3: `TEST-P08-T006-03`

### Test ID

`TEST-P08-T006-03`

### Related Task

[`P08-T006`](../tasks/P08-T006.md) — پیاده‌سازی `PetVisitStatusService` و کنترل اتمیک سقف حیوانات ویزیت‌نشده

### Related Requirement

`FR-023`, `NFR-005`

### Test Objective

Override سقف توسط مدیر با دلیل ثبت‌شده

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P08-T006` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مشتری با `3` `unvisited`، مدیر با مجوز override

### Given

مشتری با `3` `unvisited`، مدیر با مجوز override

### When

`create(..., overrideLimit=true, reason='ورود گروهی')`

### Then

موفق و ثبت دلیل در `audit_logs`

### Expected Database State

۴ `unvisited` + Audit

### Expected UI State

Toast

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
