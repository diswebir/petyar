# مشخصات تست‌های تسک `P02-T004`

**فاز:** `P02` — طراحی پایگاه داده (Database Design)  
**تسک مرتبط:** [`P02-T004`](../tasks/P02-T004.md) — طراحی اسکیمای جداول حیوانات، فایل‌ها، شناسنامه و بیمه (TBL-14..20)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P02-T004-01`

### Test ID

`TEST-P02-T004-01`

### Related Task

[`P02-T004`](../tasks/P02-T004.md) — طراحی اسکیمای جداول حیوانات، فایل‌ها، شناسنامه و بیمه (TBL-14..20)

### Related Requirement

`FR-002`, `FR-023`, `FR-025`, `FR-030`

### Test Objective

پیش‌فرض `unvisited`

### Preconditions

تکمیل پیش‌نویس فایل‌های مستندات تسک `P02-T004` و دسترسی به مخزن و `MASTER_PROMPT.md`.

### Test Data

مستندات تولیدشده در تسک `P02-T004`: TBL-16

### Given

TBL-16

### When

`visit_status`

### Then

پیش‌فرض `'unvisited'`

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

## مورد آزمون 2: `TEST-P02-T004-02`

### Test ID

`TEST-P02-T004-02`

### Related Task

[`P02-T004`](../tasks/P02-T004.md) — طراحی اسکیمای جداول حیوانات، فایل‌ها، شناسنامه و بیمه (TBL-14..20)

### Related Requirement

`FR-002`, `FR-023`, `FR-025`, `FR-030`

### Test Objective

ذخیره `birth_date` به‌صورت `DATE`

### Preconditions

تکمیل پیش‌نویس فایل‌های مستندات تسک `P02-T004` و دسترسی به مخزن و `MASTER_PROMPT.md`.

### Test Data

مستندات تولیدشده در تسک `P02-T004`: TBL-16

### Given

TBL-16

### When

نوع داده

### Then

`DATE` و Nullable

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

## مورد آزمون 3: `TEST-P02-T004-03`

### Test ID

`TEST-P02-T004-03`

### Related Task

[`P02-T004`](../tasks/P02-T004.md) — طراحی اسکیمای جداول حیوانات، فایل‌ها، شناسنامه و بیمه (TBL-14..20)

### Related Requirement

`FR-002`, `FR-023`, `FR-025`, `FR-030`

### Test Objective

چک‌سام و UUID روی فایل‌ها

### Preconditions

تکمیل پیش‌نویس فایل‌های مستندات تسک `P02-T004` و دسترسی به مخزن و `MASTER_PROMPT.md`.

### Test Data

مستندات تولیدشده در تسک `P02-T004`: TBL-17

### Given

TBL-17

### When

`uploaded_files`

### Then

`CHAR(36)` و `CHAR(64)`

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
