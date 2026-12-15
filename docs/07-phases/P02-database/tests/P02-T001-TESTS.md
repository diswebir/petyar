# مشخصات تست‌های تسک `P02-T001`

**فاز:** `P02` — طراحی پایگاه داده (Database Design)  
**تسک مرتبط:** [`P02-T001`](../tasks/P02-T001.md) — طراحی نمودار ERD جامع (۴۲ جدول)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P02-T001-01`

### Test ID

`TEST-P02-T001-01`

### Related Task

[`P02-T001`](../tasks/P02-T001.md) — طراحی نمودار ERD جامع (۴۲ جدول)

### Related Requirement

`FR-001`, `FR-002`, `FR-003`, `FR-014`

### Test Objective

تطابق تعداد جداول ERD با Schema

### Preconditions

تکمیل پیش‌نویس فایل‌های مستندات تسک `P02-T001` و دسترسی به مخزن و `MASTER_PROMPT.md`.

### Test Data

مستندات تولیدشده در تسک `P02-T001`: ERD.md

### Given

ERD.md

### When

مقایسه نام جداول

### Then

۴۲ جدول یکسان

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

## مورد آزمون 2: `TEST-P02-T001-02`

### Test ID

`TEST-P02-T001-02`

### Related Task

[`P02-T001`](../tasks/P02-T001.md) — طراحی نمودار ERD جامع (۴۲ جدول)

### Related Requirement

`FR-001`, `FR-002`, `FR-003`, `FR-014`

### Test Objective

صحت کاردینالیتی روابط کلیدی

### Preconditions

تکمیل پیش‌نویس فایل‌های مستندات تسک `P02-T001` و دسترسی به مخزن و `MASTER_PROMPT.md`.

### Test Data

مستندات تولیدشده در تسک `P02-T001`: ERD.md

### Given

ERD.md

### When

بررسی نمودارها

### Then

1:N و 1:0..1 دقیق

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

## مورد آزمون 3: `TEST-P02-T001-03`

### Test ID

`TEST-P02-T001-03`

### Related Task

[`P02-T001`](../tasks/P02-T001.md) — طراحی نمودار ERD جامع (۴۲ جدول)

### Related Requirement

`FR-001`, `FR-002`, `FR-003`, `FR-014`

### Test Objective

عدم ذخیره سن ثابت

### Preconditions

تکمیل پیش‌نویس فایل‌های مستندات تسک `P02-T001` و دسترسی به مخزن و `MASTER_PROMPT.md`.

### Test Data

مستندات تولیدشده در تسک `P02-T001`: DATABASE_SCHEMA.md

### Given

DATABASE_SCHEMA.md

### When

بررسی `pets`

### Then

فقط `birth_date`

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
