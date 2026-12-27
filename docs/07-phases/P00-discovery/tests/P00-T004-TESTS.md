# مشخصات تست‌های تسک `P00-T004`

**فاز:** `P00` — کشف و تحلیل نیازمندی‌ها (Discovery & Requirements Analysis)  
**تسک مرتبط:** [`P00-T004`](../tasks/P00-T004.md) — ثبت فرضیات پیشنهادی پروژه (Assumptions)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P00-T004-01`

### Test ID

`TEST-P00-T004-01`

### Related Task

[`P00-T004`](../tasks/P00-T004.md) — ثبت فرضیات پیشنهادی پروژه (Assumptions)

### Related Requirement

`FR-017`, `FR-018`, `FR-028`

### Test Objective

انطباق فرضیات با سؤالات بحرانی

### Preconditions

تکمیل پیش‌نویس فایل‌های مستندات تسک `P00-T004` و دسترسی به مخزن و `MASTER_PROMPT.md`.

### Test Data

مستندات تولیدشده در تسک `P00-T004`: ASSUMPTIONS.md

### Given

ASSUMPTIONS.md

### When

تطبیق شناسه‌ها

### Then

همه `OQ-C01..C12` به `ASM-001..012` متصل باشند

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

## مورد آزمون 2: `TEST-P00-T004-02`

### Test ID

`TEST-P00-T004-02`

### Related Task

[`P00-T004`](../tasks/P00-T004.md) — ثبت فرضیات پیشنهادی پروژه (Assumptions)

### Related Requirement

`FR-017`, `FR-018`, `FR-028`

### Test Objective

شفافیت تقویم رزرو دوره‌ای

### Preconditions

تکمیل پیش‌نویس فایل‌های مستندات تسک `P00-T004` و دسترسی به مخزن و `MASTER_PROMPT.md`.

### Test Data

مستندات تولیدشده در تسک `P00-T004`: ASM-013

### Given

ASM-013

### When

بررسی مبنای ماهانه/سالانه

### Then

مبنای تقویم شمسی باشد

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

## مورد آزمون 3: `TEST-P00-T004-03`

### Test ID

`TEST-P00-T004-03`

### Related Task

[`P00-T004`](../tasks/P00-T004.md) — ثبت فرضیات پیشنهادی پروژه (Assumptions)

### Related Requirement

`FR-017`, `FR-018`, `FR-028`

### Test Objective

شفافیت وضعیت‌های سقف رزرو

### Preconditions

تکمیل پیش‌نویس فایل‌های مستندات تسک `P00-T004` و دسترسی به مخزن و `MASTER_PROMPT.md`.

### Test Data

مستندات تولیدشده در تسک `P00-T004`: ASM-019

### Given

ASM-019

### When

بررسی وضعیت‌ها

### Then

تفکیک دقیق باشد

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
