# مشخصات تست‌های تسک `P14-T003`

**فاز:** `P14` — پنل اختصاصی مشتری (Customer Panel)  
**تسک مرتبط:** [`P14-T003`](../tasks/P14-T003.md) — پیاده‌سازی Modal حرفه‌ای افزودن حیوان (`FR-024`) با پیش‌نمایش و نژاد وابسته  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P14-T003-01`

### Test ID

`TEST-P14-T003-01`

### Related Task

[`P14-T003`](../tasks/P14-T003.md) — پیاده‌سازی Modal حرفه‌ای افزودن حیوان (`FR-024`) با پیش‌نمایش و نژاد وابسته

### Related Requirement

`FR-024`, `FR-023`

### Test Objective

تغییر لیست نژاد با تغییر نوع حیوان

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P14-T003` و پیاده‌سازی قابلیت مرتبط.

### Test Data

باز بودن Modal

### Given

باز بودن Modal

### When

انتخاب «گربه» سپس «سگ»

### Then

بارگذاری نژادهای گربه و جایگزینی با نژادهای سگ

### Expected Database State

ندارد

### Expected UI State

Select وابسته

### Test Type

`UI`

### Execution Method

خودکار (Playwright)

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

## مورد آزمون 2: `TEST-P14-T003-02`

### Test ID

`TEST-P14-T003-02`

### Related Task

[`P14-T003`](../tasks/P14-T003.md) — پیاده‌سازی Modal حرفه‌ای افزودن حیوان (`FR-024`) با پیش‌نمایش و نژاد وابسته

### Related Requirement

`FR-024`, `FR-023`

### Test Objective

جلوگیری از Double-Submit با کلیک دوگانه

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P14-T003` و پیاده‌سازی قابلیت مرتبط.

### Test Data

فرم معتبر

### Given

فرم معتبر

### When

دو کلیک سریع روی «ثبت»

### Then

دکمه غیرفعال + فقط ۱ ردیف ایجاد شود

### Expected Database State

۱ ردیف

### Expected UI State

Toast + کارت جدید

### Test Type

`UI`

### Execution Method

خودکار (Playwright)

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

## مورد آزمون 3: `TEST-P14-T003-03`

### Test ID

`TEST-P14-T003-03`

### Related Task

[`P14-T003`](../tasks/P14-T003.md) — پیاده‌سازی Modal حرفه‌ای افزودن حیوان (`FR-024`) با پیش‌نمایش و نژاد وابسته

### Related Requirement

`FR-024`, `FR-023`

### Test Objective

ثبت موفق حیوان از `POST /customer/pets`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P14-T003` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مشتری با ظرفیت باز

### Given

مشتری با ظرفیت باز

### When

POST با تصویر و تاریخ تولد شمسی

### Then

`201`/`302` و `visit_status='unvisited'`

### Expected Database State

۱ حیوان + فایل خصوصی

### Expected UI State

کارت جدید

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
