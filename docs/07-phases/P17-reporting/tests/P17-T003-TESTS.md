# مشخصات تست‌های تسک `P17-T003`

**فاز:** `P17` — موتور گزارش‌گیری و خروجی‌ها (Reporting Engine)  
**تسک مرتبط:** [`P17-T003`](../tasks/P17-T003.md) — پیاده‌سازی گزارش‌های `RPT-08` تا `RPT-12` (پزشکان، عملکرد، رزروها، لغوها، عدم حضور)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P17-T003-01`

### Test ID

`TEST-P17-T003-01`

### Related Task

[`P17-T003`](../tasks/P17-T003.md) — پیاده‌سازی گزارش‌های `RPT-08` تا `RPT-12` (پزشکان، عملکرد، رزروها، لغوها، عدم حضور)

### Related Requirement

`FR-026`

### Test Objective

تفکیک نقش لغوکننده در `RPT-11`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P17-T003` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۲ لغو مشتری، ۱ پزشک

### Given

۲ لغو مشتری، ۱ پزشک

### When

اجرا

### Then

شمارش دقیق

### Expected Database State

ندارد

### Expected UI State

نمودار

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

## مورد آزمون 2: `TEST-P17-T003-02`

### Test ID

`TEST-P17-T003-02`

### Related Task

[`P17-T003`](../tasks/P17-T003.md) — پیاده‌سازی گزارش‌های `RPT-08` تا `RPT-12` (پزشکان، عملکرد، رزروها، لغوها، عدم حضور)

### Related Requirement

`FR-026`

### Test Objective

فیلتر منبع رزرو در `RPT-10`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P17-T003` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`source=customer_panel`

### Given

`source=customer_panel`

### When

اجرا

### Then

دقیق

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

## مورد آزمون 3: `TEST-P17-T003-03`

### Test ID

`TEST-P17-T003-03`

### Related Task

[`P17-T003`](../tasks/P17-T003.md) — پیاده‌سازی گزارش‌های `RPT-08` تا `RPT-12` (پزشکان، عملکرد، رزروها، لغوها، عدم حضور)

### Related Requirement

`FR-026`

### Test Objective

لیست عدم حضورها در `RPT-12`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P17-T003` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۳ `no_show`

### Given

۳ `no_show`

### When

اجرا

### Then

۳ ردیف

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
