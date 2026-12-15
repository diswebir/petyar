# مشخصات تست‌های تسک `P02-T002`

**فاز:** `P02` — طراحی پایگاه داده (Database Design)  
**تسک مرتبط:** [`P02-T002`](../tasks/P02-T002.md) — طراحی اسکیمای جداول Auth و RBAC (TBL-01..09)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P02-T002-01`

### Test ID

`TEST-P02-T002-01`

### Related Task

[`P02-T002`](../tasks/P02-T002.md) — طراحی اسکیمای جداول Auth و RBAC (TBL-01..09)

### Related Requirement

`FR-028`, `FR-029`

### Test Objective

یکتایی موبایل همراه Soft Delete

### Preconditions

تکمیل پیش‌نویس فایل‌های مستندات تسک `P02-T002` و دسترسی به مخزن و `MASTER_PROMPT.md`.

### Test Data

مستندات تولیدشده در تسک `P02-T002`: TBL-01

### Given

TBL-01

### When

`uq_users_mobile_active`

### Then

ستون `active_flag` موجود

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

## مورد آزمون 2: `TEST-P02-T002-02`

### Test ID

`TEST-P02-T002-02`

### Related Task

[`P02-T002`](../tasks/P02-T002.md) — طراحی اسکیمای جداول Auth و RBAC (TBL-01..09)

### Related Requirement

`FR-028`, `FR-029`

### Test Objective

پشتیبانی IPv6

### Preconditions

تکمیل پیش‌نویس فایل‌های مستندات تسک `P02-T002` و دسترسی به مخزن و `MASTER_PROMPT.md`.

### Test Data

مستندات تولیدشده در تسک `P02-T002`: TBL-01/06/07

### Given

TBL-01/06/07

### When

طول ستون IP

### Then

`VARCHAR(45)`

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

## مورد آزمون 3: `TEST-P02-T002-03`

### Test ID

`TEST-P02-T002-03`

### Related Task

[`P02-T002`](../tasks/P02-T002.md) — طراحی اسکیمای جداول Auth و RBAC (TBL-01..09)

### Related Requirement

`FR-028`, `FR-029`

### Test Objective

پشتیبانی نشست/کش بدون Redis

### Preconditions

تکمیل پیش‌نویس فایل‌های مستندات تسک `P02-T002` و دسترسی به مخزن و `MASTER_PROMPT.md`.

### Test Data

مستندات تولیدشده در تسک `P02-T002`: TBL-06/08/09

### Given

TBL-06/08/09

### When

بررسی ساختار

### Then

استاندارد Laravel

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
