# مشخصات تست‌های تسک `P14-T007`

**فاز:** `P14` — پنل اختصاصی مشتری (Customer Panel)  
**تسک مرتبط:** [`P14-T007`](../tasks/P14-T007.md) — پیاده‌سازی جزئیات و لغو نوبت مشتری (`CUS-06`)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P14-T007-01`

### Test ID

`TEST-P14-T007-01`

### Related Task

[`P14-T007`](../tasks/P14-T007.md) — پیاده‌سازی جزئیات و لغو نوبت مشتری (`CUS-06`)

### Related Requirement

`FR-016`, `FR-018`

### Test Objective

لغو موفق در مهلت ۲۴ ساعت قبل

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P14-T007` و پیاده‌سازی قابلیت مرتبط.

### Test Data

نوبت `confirmed` فردا

### Given

نوبت `confirmed` فردا

### When

POST cancel

### Then

`cancelled` + آزادسازی اسلات

### Expected Database State

تاریخچه ثبت

### Expected UI State

Badge لغوشده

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

## مورد آزمون 2: `TEST-P14-T007-02`

### Test ID

`TEST-P14-T007-02`

### Related Task

[`P14-T007`](../tasks/P14-T007.md) — پیاده‌سازی جزئیات و لغو نوبت مشتری (`CUS-06`)

### Related Requirement

`FR-016`, `FR-018`

### Test Objective

رد لغو ۲ ساعت قبل از نوبت

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P14-T007` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مهلت `6h`

### Given

مهلت `6h`

### When

POST cancel

### Then

`422`

### Expected Database State

ثابت

### Expected UI State

پیام تماس با کلینیک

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

## مورد آزمون 3: `TEST-P14-T007-03`

### Test ID

`TEST-P14-T007-03`

### Related Task

[`P14-T007`](../tasks/P14-T007.md) — پیاده‌سازی جزئیات و لغو نوبت مشتری (`CUS-06`)

### Related Requirement

`FR-016`, `FR-018`

### Test Objective

عدم نشت `internal_notes` در HTML

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P14-T007` و پیاده‌سازی قابلیت مرتبط.

### Test Data

نوبت با `internal_notes='INTERNAL_X'`

### Given

نوبت با `internal_notes='INTERNAL_X'`

### When

GET `CUS-06`

### Then

عدم وجود `INTERNAL_X`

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
