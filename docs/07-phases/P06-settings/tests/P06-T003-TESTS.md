# مشخصات تست‌های تسک `P06-T003`

**فاز:** `P06` — تنظیمات مرکزی، White Label و زیرساخت لاگ (Core Settings & White Label)  
**تسک مرتبط:** [`P06-T003`](../tasks/P06-T003.md) — پیاده‌سازی White Label و تزریق سراسری CSS Variables  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P06-T003-01`

### Test ID

`TEST-P06-T003-01`

### Related Task

[`P06-T003`](../tasks/P06-T003.md) — پیاده‌سازی White Label و تزریق سراسری CSS Variables

### Related Requirement

`FR-009`, `NFR-008`

### Test Objective

انتخاب `--brand-on-primary` تیره برای زرد

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P06-T003` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`#FDE047`

### Given

`#FDE047`

### When

`bestTextColor()`

### Then

`#0F172A`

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

## مورد آزمون 2: `TEST-P06-T003-02`

### Test ID

`TEST-P06-T003-02`

### Related Task

[`P06-T003`](../tasks/P06-T003.md) — پیاده‌سازی White Label و تزریق سراسری CSS Variables

### Related Requirement

`FR-009`, `NFR-008`

### Test Objective

Fallback پیش از جدول `settings`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P06-T003` و پیاده‌سازی قابلیت مرتبط.

### Test Data

جدول غایب

### Given

جدول غایب

### When

`publicData()`

### Then

پیش‌فرض پتیار

### Expected Database State

ندارد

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

## مورد آزمون 3: `TEST-P06-T003-03`

### Test ID

`TEST-P06-T003-03`

### Related Task

[`P06-T003`](../tasks/P06-T003.md) — پیاده‌سازی White Label و تزریق سراسری CSS Variables

### Related Requirement

`FR-009`, `NFR-008`

### Test Objective

اعمال نام برند در `/login`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P06-T003` و پیاده‌سازی قابلیت مرتبط.

### Test Data

برند «کلینیک مهر»

### Given

برند «کلینیک مهر»

### When

`GET /login`

### Then

وجود در `<title>`

### Expected Database State

ندارد

### Expected UI State

برند جدید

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
