# مشخصات تست‌های تسک `P17-T002`

**فاز:** `P17` — موتور گزارش‌گیری و خروجی‌ها (Reporting Engine)  
**تسک مرتبط:** [`P17-T002`](../tasks/P17-T002.md) — پیاده‌سازی گزارش‌های `RPT-01` تا `RPT-07` (مشتریان، حیوانات، مراجعات، روزانه/هفتگی/ماهانه/سالانه)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P17-T002-01`

### Test ID

`TEST-P17-T002-01`

### Related Task

[`P17-T002`](../tasks/P17-T002.md) — پیاده‌سازی گزارش‌های `RPT-01` تا `RPT-07` (مشتریان، حیوانات، مراجعات، روزانه/هفتگی/ماهانه/سالانه)

### Related Requirement

`FR-026`

### Test Objective

گزارش ماهانه شمسی `RPT-06`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P17-T002` و پیاده‌سازی قابلیت مرتبط.

### Test Data

آذر ۱۴۰۵

### Given

آذر ۱۴۰۵

### When

اجرای گزارش

### Then

تمام روزهای ۱ تا ۳۰ آذر با ارقام دقیق

### Expected Database State

ندارد

### Expected UI State

نمودار + جدول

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

## مورد آزمون 2: `TEST-P17-T002-02`

### Test ID

`TEST-P17-T002-02`

### Related Task

[`P17-T002`](../tasks/P17-T002.md) — پیاده‌سازی گزارش‌های `RPT-01` تا `RPT-07` (مشتریان، حیوانات، مراجعات، روزانه/هفتگی/ماهانه/سالانه)

### Related Requirement

`FR-026`

### Test Objective

فیلتر `RPT-02` حیوانات بر اساس نوع و وضعیت ویزیت

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P17-T002` و پیاده‌سازی قابلیت مرتبط.

### Test Data

گربه `unvisited`

### Given

گربه `unvisited`

### When

اجرا

### Then

نتیجه دقیق

### Expected Database State

ندارد

### Expected UI State

جدول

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

## مورد آزمون 3: `TEST-P17-T002-03`

### Test ID

`TEST-P17-T002-03`

### Related Task

[`P17-T002`](../tasks/P17-T002.md) — پیاده‌سازی گزارش‌های `RPT-01` تا `RPT-07` (مشتریان، حیوانات، مراجعات، روزانه/هفتگی/ماهانه/سالانه)

### Related Requirement

`FR-026`

### Test Objective

تطابق `RPT-03` مراجعات با KPI داشبورد

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P17-T002` و پیاده‌سازی قابلیت مرتبط.

### Test Data

بازه یکسان

### Given

بازه یکسان

### When

مقایسه `count`

### Then

دقیقاً برابر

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
