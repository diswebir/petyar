# مشخصات تست‌های تسک `P02-T006`

**فاز:** `P02` — طراحی پایگاه داده (Database Design)  
**تسک مرتبط:** [`P02-T006`](../tasks/P02-T006.md) — طراحی اسکیمای جداول پرونده پزشکی (TBL-30..35)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P02-T006-01`

### Test ID

`TEST-P02-T006-01`

### Related Task

[`P02-T006`](../tasks/P02-T006.md) — طراحی اسکیمای جداول پرونده پزشکی (TBL-30..35)

### Related Requirement

`FR-003`

### Test Objective

اتصال ۵مؤلفه‌ای

### Preconditions

تکمیل پیش‌نویس فایل‌های مستندات تسک `P02-T006` و دسترسی به مخزن و `MASTER_PROMPT.md`.

### Test Data

مستندات تولیدشده در تسک `P02-T006`: TBL-30/32/33/35

### Given

TBL-30/32/33/35

### When

ستون‌ها

### Then

هر ۵ ستون موجود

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

## مورد آزمون 2: `TEST-P02-T006-02`

### Test ID

`TEST-P02-T006-02`

### Related Task

[`P02-T006`](../tasks/P02-T006.md) — طراحی اسکیمای جداول پرونده پزشکی (TBL-30..35)

### Related Requirement

`FR-003`

### Test Objective

تفکیک یادداشت داخلی

### Preconditions

تکمیل پیش‌نویس فایل‌های مستندات تسک `P02-T006` و دسترسی به مخزن و `MASTER_PROMPT.md`.

### Test Data

مستندات تولیدشده در تسک `P02-T006`: TBL-30/32

### Given

TBL-30/32

### When

ستون محرمانگی

### Then

موجود باشد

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

## مورد آزمون 3: `TEST-P02-T006-03`

### Test ID

`TEST-P02-T006-03`

### Related Task

[`P02-T006`](../tasks/P02-T006.md) — طراحی اسکیمای جداول پرونده پزشکی (TBL-30..35)

### Related Requirement

`FR-003`

### Test Objective

ستون‌های اصلاح (Amend)

### Preconditions

تکمیل پیش‌نویس فایل‌های مستندات تسک `P02-T006` و دسترسی به مخزن و `MASTER_PROMPT.md`.

### Test Data

مستندات تولیدشده در تسک `P02-T006`: TBL-30

### Given

TBL-30

### When

`amended_at` و `amendment_reason`

### Then

موجود باشند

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
