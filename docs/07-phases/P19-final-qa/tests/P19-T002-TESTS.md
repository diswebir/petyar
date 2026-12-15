# مشخصات تست‌های تسک `P19-T002`

**فاز:** `P19` — تضمین کیفیت نهایی و بهینه‌سازی (Final QA & Optimization)  
**تسک مرتبط:** [`P19-T002`](../tasks/P19-T002.md) — تست استرس هم‌زمانی رزرو و سقف حیوان ویزیت‌نشده (MySQL InnoDB)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P19-T002-01`

### Test ID

`TEST-P19-T002-01`

### Related Task

[`P19-T002`](../tasks/P19-T002.md) — تست استرس هم‌زمانی رزرو و سقف حیوان ویزیت‌نشده (MySQL InnoDB)

### Related Requirement

`NFR-005`

### Test Objective

۲۰ پروسس هم‌زمان روی یک اسلات

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P19-T002` و پیاده‌سازی قابلیت مرتبط.

### Test Data

اسلات آزاد

### Given

اسلات آزاد

### When

۲۰ درخواست هم‌زمان

### Then

۱ موفق + ۱۹ `409`

### Expected Database State

دقیقاً ۱ ردیف

### Expected UI State

ندارد

### Test Type

`Concurrency`

### Execution Method

خودکار (MySQL)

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

## مورد آزمون 2: `TEST-P19-T002-02`

### Test ID

`TEST-P19-T002-02`

### Related Task

[`P19-T002`](../tasks/P19-T002.md) — تست استرس هم‌زمانی رزرو و سقف حیوان ویزیت‌نشده (MySQL InnoDB)

### Related Requirement

`NFR-005`

### Test Objective

۱۰ پروسس هم‌زمان برای افزودن حیوان سوم (وقتی ۲ موجود است)

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P19-T002` و پیاده‌سازی قابلیت مرتبط.

### Test Data

سقف ۳، ۲ `unvisited`

### Given

سقف ۳، ۲ `unvisited`

### When

۱۰ درخواست هم‌زمان

### Then

۱ موفق + ۹ `422`

### Expected Database State

دقیقاً ۳ `unvisited`

### Expected UI State

ندارد

### Test Type

`Concurrency`

### Execution Method

خودکار (MySQL)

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

## مورد آزمون 3: `TEST-P19-T002-03`

### Test ID

`TEST-P19-T002-03`

### Related Task

[`P19-T002`](../tasks/P19-T002.md) — تست استرس هم‌زمانی رزرو و سقف حیوان ویزیت‌نشده (MySQL InnoDB)

### Related Requirement

`NFR-005`

### Test Objective

Reschedule متقابل بدون Deadlock

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P19-T002` و پیاده‌سازی قابلیت مرتبط.

### Test Data

جابه‌جایی ۲ نوبت بین دوشنبه و سه‌شنبه

### Given

جابه‌جایی ۲ نوبت بین دوشنبه و سه‌شنبه

### When

اجرای هم‌زمان

### Then

۰ خطای `500`/Deadlock

### Expected Database State

سازگار

### Expected UI State

ندارد

### Test Type

`Concurrency`

### Execution Method

خودکار (MySQL)

### Actual Result

`PENDING` — این تست هنوز اجرا نشده است.

### Status

- [x] `NOT_RUN`
- [ ] `PASSED`
- [ ] `FAILED`
- [ ] `BLOCKED`

### Evidence

`PENDING` — شواهد واقعی اجرا (خروجی CLI، لاگ، اسکرین‌شات یا خروجی اسکریپت بررسی) پس از اجرای تست در اینجا ثبت می‌شود.
