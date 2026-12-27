# مشخصات تست‌های تسک `P00-T006`

**فاز:** `P00` — کشف و تحلیل نیازمندی‌ها (Discovery & Requirements Analysis)  
**تسک مرتبط:** [`P00-T006`](../tasks/P00-T006.md) — شناسایی و ثبت ریسک‌های فنی و عملیاتی  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P00-T006-01`

### Test ID

`TEST-P00-T006-01`

### Related Task

[`P00-T006`](../tasks/P00-T006.md) — شناسایی و ثبت ریسک‌های فنی و عملیاتی

### Related Requirement

`NFR-004`, `NFR-005`, `NFR-010`

### Test Objective

پوشش ریسک Double Booking

### Preconditions

تکمیل پیش‌نویس فایل‌های مستندات تسک `P00-T006` و دسترسی به مخزن و `MASTER_PROMPT.md`.

### Test Data

مستندات تولیدشده در تسک `P00-T006`: RISK_REGISTER.md

### Given

RISK_REGISTER.md

### When

بررسی `RSK-002`

### Then

قفل `FOR UPDATE` و تست هم‌زمانی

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

## مورد آزمون 2: `TEST-P00-T006-02`

### Test ID

`TEST-P00-T006-02`

### Related Task

[`P00-T006`](../tasks/P00-T006.md) — شناسایی و ثبت ریسک‌های فنی و عملیاتی

### Related Requirement

`NFR-004`, `NFR-005`, `NFR-010`

### Test Objective

پوشش ریسک حجم و مجوز mPDF

### Preconditions

تکمیل پیش‌نویس فایل‌های مستندات تسک `P00-T006` و دسترسی به مخزن و `MASTER_PROMPT.md`.

### Test Data

مستندات تولیدشده در تسک `P00-T006`: RISK_REGISTER.md

### Given

RISK_REGISTER.md

### When

بررسی `RSK-008/009`

### Then

حذف فونت‌های اضافی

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

## مورد آزمون 3: `TEST-P00-T006-03`

### Test ID

`TEST-P00-T006-03`

### Related Task

[`P00-T006`](../tasks/P00-T006.md) — شناسایی و ثبت ریسک‌های فنی و عملیاتی

### Related Requirement

`NFR-004`, `NFR-005`, `NFR-010`

### Test Objective

پوشش ریسک نبود PHP

### Preconditions

تکمیل پیش‌نویس فایل‌های مستندات تسک `P00-T006` و دسترسی به مخزن و `MASTER_PROMPT.md`.

### Test Data

مستندات تولیدشده در تسک `P00-T006`: RISK_REGISTER.md

### Given

RISK_REGISTER.md

### When

بررسی `RSK-001`

### Then

شدت `25` (`CRITICAL`)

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
