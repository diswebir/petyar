# مشخصات تست‌های تسک `P02-T008`

**فاز:** `P02` — طراحی پایگاه داده (Database Design)  
**تسک مرتبط:** [`P02-T008`](../tasks/P02-T008.md) — تهیه دیکشنری داده، قوانین، استراتژی ایندکس و Migration  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P02-T008-01`

### Test ID

`TEST-P02-T008-01`

### Related Task

[`P02-T008`](../tasks/P02-T008.md) — تهیه دیکشنری داده، قوانین، استراتژی ایندکس و Migration

### Related Requirement

`NFR-004`, `NFR-005`, `NFR-006`

### Test Objective

تطابق دیکشنری با Schema

### Preconditions

تکمیل پیش‌نویس فایل‌های مستندات تسک `P02-T008` و دسترسی به مخزن و `MASTER_PROMPT.md`.

### Test Data

مستندات تولیدشده در تسک `P02-T008`: DATA_DICTIONARY.md

### Given

DATA_DICTIONARY.md

### When

شمارش

### Then

۴۲ جدول و ۴۵۳ ستون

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

## مورد آزمون 2: `TEST-P02-T008-02`

### Test ID

`TEST-P02-T008-02`

### Related Task

[`P02-T008`](../tasks/P02-T008.md) — تهیه دیکشنری داده، قوانین، استراتژی ایندکس و Migration

### Related Requirement

`NFR-004`, `NFR-005`, `NFR-006`

### Test Objective

ایندکس Covering تداخل نوبت

### Preconditions

تکمیل پیش‌نویس فایل‌های مستندات تسک `P02-T008` و دسترسی به مخزن و `MASTER_PROMPT.md`.

### Test Data

مستندات تولیدشده در تسک `P02-T008`: INDEX_STRATEGY.md

### Given

INDEX_STRATEGY.md

### When

`idx_apt_doctor_date_status`

### Then

۵ ستون کلیدی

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

## مورد آزمون 3: `TEST-P02-T008-03`

### Test ID

`TEST-P02-T008-03`

### Related Task

[`P02-T008`](../tasks/P02-T008.md) — تهیه دیکشنری داده، قوانین، استراتژی ایندکس و Migration

### Related Requirement

`NFR-004`, `NFR-005`, `NFR-006`

### Test Objective

Migration دسته‌ای برای cPanel

### Preconditions

تکمیل پیش‌نویس فایل‌های مستندات تسک `P02-T008` و دسترسی به مخزن و `MASTER_PROMPT.md`.

### Test Data

مستندات تولیدشده در تسک `P02-T008`: MIGRATION_STRATEGY.md

### Given

MIGRATION_STRATEGY.md

### When

بخش ۲

### Then

`ChunkedMigrationRunner`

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
