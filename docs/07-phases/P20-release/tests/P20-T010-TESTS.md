# مشخصات تست‌های تسک `P20-T010`

**فاز:** `P20` — نصب‌کننده تحت وب و انتشار نهایی (Installer & Production Release)  
**تسک مرتبط:** [`P20-T010`](../tasks/P20-T010.md) — به‌روزرسانی نهایی `PROJECT_STATE.md`، `HANDOFF.md` و تحویل نسخه `v1.0.0`  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P20-T010-01`

### Test ID

`TEST-P20-T010-01`

### Related Task

[`P20-T010`](../tasks/P20-T010.md) — به‌روزرسانی نهایی `PROJECT_STATE.md`، `HANDOFF.md` و تحویل نسخه `v1.0.0`

### Related Requirement

`FR-033`

### Test Objective

همگامی ۱۰۰٪ شمارش‌ها در `PROJECT_STATE.md`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P20-T010` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`PROJECT_STATE.md`

### Given

`PROJECT_STATE.md`

### When

مقایسه با فایل‌های فاز/تسک/تست

### Then

۰ مغایرت

### Expected Database State

ندارد

### Expected UI State

ندارد

### Test Type

`Acceptance`

### Execution Method

اسکریپت بررسی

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

## مورد آزمون 2: `TEST-P20-T010-02`

### Test ID

`TEST-P20-T010-02`

### Related Task

[`P20-T010`](../tasks/P20-T010.md) — به‌روزرسانی نهایی `PROJECT_STATE.md`، `HANDOFF.md` و تحویل نسخه `v1.0.0`

### Related Requirement

`FR-033`

### Test Objective

پوشش ۱۰۰٪ در `REQUIREMENTS_TRACEABILITY.md`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P20-T010` و پیاده‌سازی قابلیت مرتبط.

### Test Data

ماتریس

### Given

ماتریس

### When

بررسی ۴۷ نیازمندی

### Then

همه ردیابی‌شده

### Expected Database State

ندارد

### Expected UI State

ندارد

### Test Type

`Acceptance`

### Execution Method

اسکریپت بررسی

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

## مورد آزمون 3: `TEST-P20-T010-03`

### Test ID

`TEST-P20-T010-03`

### Related Task

[`P20-T010`](../tasks/P20-T010.md) — به‌روزرسانی نهایی `PROJECT_STATE.md`، `HANDOFF.md` و تحویل نسخه `v1.0.0`

### Related Requirement

`FR-033`

### Test Objective

تمیزی مخزن و نبود `.env` واقعی

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P20-T010` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`git status`

### Given

`git status`

### When

بررسی

### Then

۰ فایل حساس ردگیری‌شده

### Expected Database State

ندارد

### Expected UI State

ندارد

### Test Type

`Security`

### Execution Method

خودکار (CLI)

### Actual Result

`PENDING` — این تست هنوز اجرا نشده است.

### Status

- [x] `NOT_RUN`
- [ ] `PASSED`
- [ ] `FAILED`
- [ ] `BLOCKED`

### Evidence

`PENDING` — شواهد واقعی اجرا (خروجی CLI، لاگ، اسکرین‌شات یا خروجی اسکریپت بررسی) پس از اجرای تست در اینجا ثبت می‌شود.
