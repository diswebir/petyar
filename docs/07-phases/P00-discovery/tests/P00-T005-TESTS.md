# مشخصات تست‌های تسک `P00-T005`

**فاز:** `P00` — کشف و تحلیل نیازمندی‌ها (Discovery & Requirements Analysis)  
**تسک مرتبط:** [`P00-T005`](../tasks/P00-T005.md) — تحلیل محدودیت‌های هاست cPanel و محیط Sandbox  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P00-T005-01`

### Test ID

`TEST-P00-T005-01`

### Related Task

[`P00-T005`](../tasks/P00-T005.md) — تحلیل محدودیت‌های هاست cPanel و محیط Sandbox

### Related Requirement

`NFR-004`

### Test Objective

پوشش موارد ممنوعه cPanel

### Preconditions

تکمیل پیش‌نویس فایل‌های مستندات تسک `P00-T005` و دسترسی به مخزن و `MASTER_PROMPT.md`.

### Test Data

مستندات تولیدشده در تسک `P00-T005`: SERVER_REQUIREMENTS.md

### Given

SERVER_REQUIREMENTS.md

### When

بررسی بخش ۳

### Then

همه موارد بخش ۶.۱ ذکر شوند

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

---

## مورد آزمون 2: `TEST-P00-T005-02`

### Test ID

`TEST-P00-T005-02`

### Related Task

[`P00-T005`](../tasks/P00-T005.md) — تحلیل محدودیت‌های هاست cPanel و محیط Sandbox

### Related Requirement

`NFR-004`

### Test Objective

تعیین افزونه‌های اجباری PHP

### Preconditions

تکمیل پیش‌نویس فایل‌های مستندات تسک `P00-T005` و دسترسی به مخزن و `MASTER_PROMPT.md`.

### Test Data

مستندات تولیدشده در تسک `P00-T005`: SERVER_REQUIREMENTS.md

### Given

SERVER_REQUIREMENTS.md

### When

بررسی بخش ۲

### Then

`pdo_mysql, openssl, intl, zip, gd, fileinfo, curl, mbstring`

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

---

## مورد آزمون 3: `TEST-P00-T005-03`

### Test ID

`TEST-P00-T005-03`

### Related Task

[`P00-T005`](../tasks/P00-T005.md) — تحلیل محدودیت‌های هاست cPanel و محیط Sandbox

### Related Requirement

`NFR-004`

### Test Objective

مجوز امن فایل‌ها

### Preconditions

تکمیل پیش‌نویس فایل‌های مستندات تسک `P00-T005` و دسترسی به مخزن و `MASTER_PROMPT.md`.

### Test Data

مستندات تولیدشده در تسک `P00-T005`: SERVER_REQUIREMENTS.md

### Given

SERVER_REQUIREMENTS.md

### When

بررسی بخش ۴

### Then

`0755` و `0600` برای `.env`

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
