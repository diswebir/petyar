# مشخصات تست‌های تسک `P01-T004`

**فاز:** `P01` — معماری محصول و سیستم (Product & System Architecture)  
**تسک مرتبط:** [`P01-T004`](../tasks/P01-T004.md) — تدوین قوانین تجاری، User Stories و معیارهای پذیرش  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P01-T004-01`

### Test ID

`TEST-P01-T004-01`

### Related Task

[`P01-T004`](../tasks/P01-T004.md) — تدوین قوانین تجاری، User Stories و معیارهای پذیرش

### Related Requirement

`FR-007`, `FR-012`, `FR-015`, `FR-017`, `FR-023`

### Test Objective

دقت فرمول تداخل Buffer

### Preconditions

تکمیل پیش‌نویس فایل‌های مستندات تسک `P01-T004` و دسترسی به مخزن و `MASTER_PROMPT.md`.

### Test Data

مستندات تولیدشده در تسک `P01-T004`: BR-026

### Given

BR-026

### When

بررسی فرمول

### Then

`existing.start < new.blocked_until AND new.start < existing.blocked_until`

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

## مورد آزمون 2: `TEST-P01-T004-02`

### Test ID

`TEST-P01-T004-02`

### Related Task

[`P01-T004`](../tasks/P01-T004.md) — تدوین قوانین تجاری، User Stories و معیارهای پذیرش

### Related Requirement

`FR-007`, `FR-012`, `FR-015`, `FR-017`, `FR-023`

### Test Objective

دقت قانون تغییر به Visited

### Preconditions

تکمیل پیش‌نویس فایل‌های مستندات تسک `P01-T004` و دسترسی به مخزن و `MASTER_PROMPT.md`.

### Test Data

مستندات تولیدشده در تسک `P01-T004`: BR-018/019

### Given

BR-018/019

### When

بررسی شرط

### Then

فقط با تکمیل اولین ویزیت بالینی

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

## مورد آزمون 3: `TEST-P01-T004-03`

### Test ID

`TEST-P01-T004-03`

### Related Task

[`P01-T004`](../tasks/P01-T004.md) — تدوین قوانین تجاری، User Stories و معیارهای پذیرش

### Related Requirement

`FR-007`, `FR-012`, `FR-015`, `FR-017`, `FR-023`

### Test Objective

نگاشت کامل AC به FR

### Preconditions

تکمیل پیش‌نویس فایل‌های مستندات تسک `P01-T004` و دسترسی به مخزن و `MASTER_PROMPT.md`.

### Test Data

مستندات تولیدشده در تسک `P01-T004`: ACCEPTANCE_CRITERIA.md

### Given

ACCEPTANCE_CRITERIA.md

### When

شمارش AC

### Then

`AC-001..AC-033`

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
