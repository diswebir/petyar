# مشخصات تست‌های تسک `P20-T009`

**فاز:** `P20` — نصب‌کننده تحت وب و انتشار نهایی (Installer & Production Release)  
**تسک مرتبط:** [`P20-T009`](../tasks/P20-T009.md) — نهایی‌سازی مستندات انتشار، `RELEASE_NOTES.md` و `RELEASE_CHECKLIST.md`  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P20-T009-01`

### Test ID

`TEST-P20-T009-01`

### Related Task

[`P20-T009`](../tasks/P20-T009.md) — نهایی‌سازی مستندات انتشار، `RELEASE_NOTES.md` و `RELEASE_CHECKLIST.md`

### Related Requirement

`FR-033`

### Test Objective

تطابق چک‌سام `SHA-256` ثبت‌شده با فایل واقعی

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P20-T009` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`dist/*.zip` و `RELEASE_NOTES.md`

### Given

`dist/*.zip` و `RELEASE_NOTES.md`

### When

مقایسه

### Then

دقیقاً یکسان

### Expected Database State

ندارد

### Expected UI State

ندارد

### Test Type

`Acceptance`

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

---

## مورد آزمون 2: `TEST-P20-T009-02`

### Test ID

`TEST-P20-T009-02`

### Related Task

[`P20-T009`](../tasks/P20-T009.md) — نهایی‌سازی مستندات انتشار، `RELEASE_NOTES.md` و `RELEASE_CHECKLIST.md`

### Related Requirement

`FR-033`

### Test Objective

عدم ادعای `VERIFIED` بدون تست روی هاست واقعی

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P20-T009` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`FINAL_QA_REPORT.md`

### Given

`FINAL_QA_REPORT.md`

### When

بررسی بخش cPanel

### Then

`SIMULATED_ONLY` (مگر با شواهد هاست واقعی)

### Expected Database State

ندارد

### Expected UI State

ندارد

### Test Type

`Acceptance`

### Execution Method

بازبینی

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

## مورد آزمون 3: `TEST-P20-T009-03`

### Test ID

`TEST-P20-T009-03`

### Related Task

[`P20-T009`](../tasks/P20-T009.md) — نهایی‌سازی مستندات انتشار، `RELEASE_NOTES.md` و `RELEASE_CHECKLIST.md`

### Related Requirement

`FR-033`

### Test Objective

تکمیل ۲۱ شرط `RELEASE_CHECKLIST.md`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P20-T009` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`RELEASE_CHECKLIST.md`

### Given

`RELEASE_CHECKLIST.md`

### When

شمارش

### Then

۲۱/۲۱ بررسی‌شده با شواهد

### Expected Database State

ندارد

### Expected UI State

ندارد

### Test Type

`Acceptance`

### Execution Method

چک‌لیست

### Actual Result

`PENDING` — این تست هنوز اجرا نشده است.

### Status

- [x] `NOT_RUN`
- [ ] `PASSED`
- [ ] `FAILED`
- [ ] `BLOCKED`

### Evidence

`PENDING` — شواهد واقعی اجرا (خروجی CLI، لاگ، اسکرین‌شات یا خروجی اسکریپت بررسی) پس از اجرای تست در اینجا ثبت می‌شود.
