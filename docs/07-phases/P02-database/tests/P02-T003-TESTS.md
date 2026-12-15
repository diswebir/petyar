# مشخصات تست‌های تسک `P02-T003`

**فاز:** `P02` — طراحی پایگاه داده (Database Design)  
**تسک مرتبط:** [`P02-T003`](../tasks/P02-T003.md) — طراحی اسکیمای جداول مشتریان و پزشکان (TBL-10..13)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P02-T003-01`

### Test ID

`TEST-P02-T003-01`

### Related Task

[`P02-T003`](../tasks/P02-T003.md) — طراحی اسکیمای جداول مشتریان و پزشکان (TBL-10..13)

### Related Requirement

`FR-001`, `FR-006`, `FR-007`

### Test Objective

قید تک پزشک فعال

### Preconditions

تکمیل پیش‌نویس فایل‌های مستندات تسک `P02-T003` و دسترسی به مخزن و `MASTER_PROMPT.md`.

### Test Data

مستندات تولیدشده در تسک `P02-T003`: TBL-13

### Given

TBL-13

### When

`uq_active_assignment_per_customer`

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

## مورد آزمون 2: `TEST-P02-T003-02`

### Test ID

`TEST-P02-T003-02`

### Related Task

[`P02-T003`](../tasks/P02-T003.md) — طراحی اسکیمای جداول مشتریان و پزشکان (TBL-10..13)

### Related Requirement

`FR-001`, `FR-006`, `FR-007`

### Test Objective

جداسازی یادداشت مدیریتی

### Preconditions

تکمیل پیش‌نویس فایل‌های مستندات تسک `P02-T003` و دسترسی به مخزن و `MASTER_PROMPT.md`.

### Test Data

مستندات تولیدشده در تسک `P02-T003`: TBL-11

### Given

TBL-11

### When

`visible_to_doctor`

### Then

پیش‌فرض `0`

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

## مورد آزمون 3: `TEST-P02-T003-03`

### Test ID

`TEST-P02-T003-03`

### Related Task

[`P02-T003`](../tasks/P02-T003.md) — طراحی اسکیمای جداول مشتریان و پزشکان (TBL-10..13)

### Related Requirement

`FR-001`, `FR-006`, `FR-007`

### Test Objective

کدهای یکتای داخلی

### Preconditions

تکمیل پیش‌نویس فایل‌های مستندات تسک `P02-T003` و دسترسی به مخزن و `MASTER_PROMPT.md`.

### Test Data

مستندات تولیدشده در تسک `P02-T003`: TBL-10/12

### Given

TBL-10/12

### When

`customer_code` و `doctor_code`

### Then

هر دو `UNIQUE`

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
