# مشخصات تست‌های تسک `P18-T006`

**فاز:** `P18` — پشتیبان‌گیری خودکار، رمزنگاری و پیام‌رسان‌ها (Backup & Integrations)  
**تسک مرتبط:** [`P18-T006`](../tasks/P18-T006.md) — پیاده‌سازی دستور زمان‌بندی بکاپ خودکار (`petyar:backup-scheduled`)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P18-T006-01`

### Test ID

`TEST-P18-T006-01`

### Related Task

[`P18-T006`](../tasks/P18-T006.md) — پیاده‌سازی دستور زمان‌بندی بکاپ خودکار (`petyar:backup-scheduled`)

### Related Requirement

`FR-027`

### Test Objective

اجرا در ساعت مقرر `daily`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P18-T006` و پیاده‌سازی قابلیت مرتبط.

### Test Data

تنظیم `02:30`، ساعت `02:32`

### Given

تنظیم `02:30`، ساعت `02:32`

### When

اجرای دستور

### Then

ساخت ۱ بکاپ `scheduled`

### Expected Database State

۱ ردیف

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

## مورد آزمون 2: `TEST-P18-T006-02`

### Test ID

`TEST-P18-T006-02`

### Related Task

[`P18-T006`](../tasks/P18-T006.md) — پیاده‌سازی دستور زمان‌بندی بکاپ خودکار (`petyar:backup-scheduled`)

### Related Requirement

`FR-027`

### Test Objective

عدم اجرای تکراری ۱۵ دقیقه بعد

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P18-T006` و پیاده‌سازی قابلیت مرتبط.

### Test Data

بکاپ امروز اجرا شده، ساعت `02:47`

### Given

بکاپ امروز اجرا شده، ساعت `02:47`

### When

اجرای دستور

### Then

۰ بکاپ جدید

### Expected Database State

همچنان ۱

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

## مورد آزمون 3: `TEST-P18-T006-03`

### Test ID

`TEST-P18-T006-03`

### Related Task

[`P18-T006`](../tasks/P18-T006.md) — پیاده‌سازی دستور زمان‌بندی بکاپ خودکار (`petyar:backup-scheduled`)

### Related Requirement

`FR-027`

### Test Objective

عدم اجرا وقتی `frequency=disabled`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P18-T006` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`disabled`

### Given

`disabled`

### When

اجرای دستور

### Then

۰ بکاپ

### Expected Database State

۰ ردیف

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
