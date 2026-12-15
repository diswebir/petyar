# مشخصات تست‌های تسک `P12-T007`

**فاز:** `P12` — پرونده پزشکی غیرقابل بازنویسی (Medical Records)  
**تسک مرتبط:** [`P12-T007`](../tasks/P12-T007.md) — پیاده‌سازی `VisitCompletionService` (تکمیل اتمیک ویزیت و تغییر به `Visited`)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-PET-002` **(تست اجباری مرجع بخش ۲۳ `MASTER_PROMPT.md`)**

### Test ID

`TEST-PET-002`

### Related Task

[`P12-T007`](../tasks/P12-T007.md) — پیاده‌سازی `VisitCompletionService` (تکمیل اتمیک ویزیت و تغییر به `Visited`)

### Related Requirement

`FR-003`, `FR-023`, `FR-015`, `FR-016`

### Test Objective

بررسی تغییر وضعیت حیوان به Visited پس از اولین ویزیت و آزادسازی ظرفیت

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P12-T007` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مشتری دارای `3` حیوان `unvisited` (سقف `3`)؛ حیوان اول دارای نوبت `confirmed` بالینی است

### Given

مشتری دارای `3` حیوان `unvisited` (سقف `3`)؛ حیوان اول دارای نوبت `confirmed` بالینی است

### When

پزشک ویزیت حیوان اول را از طریق `VisitCompletionService::complete()` تکمیل می‌کند

### Then

نوبت `completed`، حیوان اول `visited` (`first_visited_at` پر)، شمارش `unvisited` برابر `2` و ثبت حیوان جدید مجاز شود

### Expected Database State

تغییر اتمیک `visits`, `appointments`, `pets`

### Expected UI State

Badge سبز «ویزیت‌شده» + سهمیه ۲ از ۳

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

## مورد آزمون 2: `TEST-P12-T007-02`

### Test ID

`TEST-P12-T007-02`

### Related Task

[`P12-T007`](../tasks/P12-T007.md) — پیاده‌سازی `VisitCompletionService` (تکمیل اتمیک ویزیت و تغییر به `Visited`)

### Related Requirement

`FR-003`, `FR-023`, `FR-015`, `FR-016`

### Test Objective

عدم تغییر به `visited` پس از تکمیل نوبت غیربالینی (مثلاً اصلاح/شست‌وشو)

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P12-T007` و پیاده‌سازی قابلیت مرتبط.

### Test Data

نوبت با `visit_type.is_clinical=0`

### Given

نوبت با `visit_type.is_clinical=0`

### When

تکمیل نوبت

### Then

حیوان همچنان `unvisited` بماند

### Expected Database State

`visit_status='unvisited'`

### Expected UI State

Badge کهربایی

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

## مورد آزمون 3: `TEST-P12-T007-03`

### Test ID

`TEST-P12-T007-03`

### Related Task

[`P12-T007`](../tasks/P12-T007.md) — پیاده‌سازی `VisitCompletionService` (تکمیل اتمیک ویزیت و تغییر به `Visited`)

### Related Requirement

`FR-003`, `FR-023`, `FR-015`, `FR-016`

### Test Objective

Rollback کامل هنگام خطا در وسط تراکنش

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P12-T007` و پیاده‌سازی قابلیت مرتبط.

### Test Data

خطای شبیه‌سازی‌شده حین تغییر وضعیت حیوان

### Given

خطای شبیه‌سازی‌شده حین تغییر وضعیت حیوان

### When

`complete()`

### Then

نوبت `confirmed` و ۰ ردیف در `visits` بماند

### Expected Database State

بدون تغییر ناقص

### Expected UI State

خطا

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
