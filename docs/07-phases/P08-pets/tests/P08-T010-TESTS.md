# مشخصات تست‌های تسک `P08-T010`

**فاز:** `P08` — مدیریت حیوانات، شناسنامه و بیمه (Pet Management)  
**تسک مرتبط:** [`P08-T010`](../tasks/P08-T010.md) — پیاده‌سازی صفحه فهرست حیوانات ادمین (`ADM-05`)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P08-T010-01`

### Test ID

`TEST-P08-T010-01`

### Related Task

[`P08-T010`](../tasks/P08-T010.md) — پیاده‌سازی صفحه فهرست حیوانات ادمین (`ADM-05`)

### Related Requirement

`FR-002`, `NFR-006`

### Test Objective

فیلتر `visit_status=unvisited`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P08-T010` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۳ visited و ۲ unvisited

### Given

۳ visited و ۲ unvisited

### When

`GET /admin/pets?visit_status=unvisited`

### Then

دقیقاً ۲ ردیف

### Expected Database State

ندارد

### Expected UI State

لیست فیلترشده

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

## مورد آزمون 2: `TEST-P08-T010-02`

### Test ID

`TEST-P08-T010-02`

### Related Task

[`P08-T010`](../tasks/P08-T010.md) — پیاده‌سازی صفحه فهرست حیوانات ادمین (`ADM-05`)

### Related Requirement

`FR-002`, `NFR-006`

### Test Objective

جست‌وجو با میکروچیپ و کد `PET-...`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P08-T010` و پیاده‌سازی قابلیت مرتبط.

### Test Data

حیوان دارای میکروچیپ

### Given

حیوان دارای میکروچیپ

### When

`?q=981000`

### Then

یافتن دقیق

### Expected Database State

ندارد

### Expected UI State

۱ ردیف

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

## مورد آزمون 3: `TEST-P08-T010-03`

### Test ID

`TEST-P08-T010-03`

### Related Task

[`P08-T010`](../tasks/P08-T010.md) — پیاده‌سازی صفحه فهرست حیوانات ادمین (`ADM-05`)

### Related Requirement

`FR-002`, `NFR-006`

### Test Objective

نمایش سن محاسبه‌شده بدون ذخیره

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P08-T010` و پیاده‌سازی قابلیت مرتبط.

### Test Data

تولد ۱ سال پیش

### Given

تولد ۱ سال پیش

### When

مشاهده جدول

### Then

متن «۱ سال»

### Expected Database State

ندارد

### Expected UI State

ستون سن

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
