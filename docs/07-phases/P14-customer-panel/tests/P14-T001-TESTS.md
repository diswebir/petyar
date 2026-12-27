# مشخصات تست‌های تسک `P14-T001`

**فاز:** `P14` — پنل اختصاصی مشتری (Customer Panel)  
**تسک مرتبط:** [`P14-T001`](../tasks/P14-T001.md) — پیاده‌سازی داشبورد مشتری ۱۱مؤلفه‌ای (`CUS-01`) و سایدبار مشتری  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P14-T001-01`

### Test ID

`TEST-P14-T001-01`

### Related Task

[`P14-T001`](../tasks/P14-T001.md) — پیاده‌سازی داشبورد مشتری ۱۱مؤلفه‌ای (`CUS-01`) و سایدبار مشتری

### Related Requirement

`FR-021`, `FR-031`

### Test Objective

صحت هر ۱۱ مؤلفه با داده واقعی

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P14-T001` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مشتری با ۲ visited، ۱ unvisited، ۱ نوبت و ۱ پزشک

### Given

مشتری با ۲ visited، ۱ unvisited، ۱ نوبت و ۱ پزشک

### When

`GET /customer/dashboard`

### Then

نمایش ارقام `3/2/1` و نام پزشک و نزدیک‌ترین نوبت

### Expected Database State

ندارد

### Expected UI State

داشبورد کامل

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

## مورد آزمون 2: `TEST-P14-T001-02`

### Test ID

`TEST-P14-T001-02`

### Related Task

[`P14-T001`](../tasks/P14-T001.md) — پیاده‌سازی داشبورد مشتری ۱۱مؤلفه‌ای (`CUS-01`) و سایدبار مشتری

### Related Requirement

`FR-021`, `FR-031`

### Test Objective

ایزوله‌سازی کامل از مشتری B

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P14-T001` و پیاده‌سازی قابلیت مرتبط.

### Test Data

داده‌های مشتری B

### Given

داده‌های مشتری B

### When

`GET /customer/dashboard` با A

### Then

عدم حضور نام حیوان/نوبت B

### Expected Database State

ندارد

### Expected UI State

امن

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

## مورد آزمون 3: `TEST-P14-T001-03`

### Test ID

`TEST-P14-T001-03`

### Related Task

[`P14-T001`](../tasks/P14-T001.md) — پیاده‌سازی داشبورد مشتری ۱۱مؤلفه‌ای (`CUS-01`) و سایدبار مشتری

### Related Requirement

`FR-021`, `FR-031`

### Test Objective

حالت خوشامد مشتری بدون حیوان

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P14-T001` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۰ حیوان

### Given

۰ حیوان

### When

GET

### Then

CTA «اولین حیوان خود را ثبت کنید»

### Expected Database State

ندارد

### Expected UI State

Empty State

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
