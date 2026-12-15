# مشخصات تست‌های تسک `P00-T003`

**فاز:** `P00` — کشف و تحلیل نیازمندی‌ها (Discovery & Requirements Analysis)  
**تسک مرتبط:** [`P00-T003`](../tasks/P00-T003.md) — استخراج و دسته‌بندی سؤالات باز (بحرانی و غیربحرانی)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P00-T003-01`

### Test ID

`TEST-P00-T003-01`

### Related Task

[`P00-T003`](../tasks/P00-T003.md) — استخراج و دسته‌بندی سؤالات باز (بحرانی و غیربحرانی)

### Related Requirement

`NFR-004`

### Test Objective

پوشش سؤالات بخش ۵

### Preconditions

تکمیل پیش‌نویس فایل‌های مستندات تسک `P00-T003` و دسترسی به مخزن و `MASTER_PROMPT.md`.

### Test Data

مستندات تولیدشده در تسک `P00-T003`: OPEN_QUESTIONS.md

### Given

OPEN_QUESTIONS.md

### When

بررسی ۱۱ محور

### Then

همگی در `OQ-C01..C11` باشند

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

## مورد آزمون 2: `TEST-P00-T003-02`

### Test ID

`TEST-P00-T003-02`

### Related Task

[`P00-T003`](../tasks/P00-T003.md) — استخراج و دسته‌بندی سؤالات باز (بحرانی و غیربحرانی)

### Related Requirement

`NFR-004`

### Test Objective

ثبت محدودیت واقعی Sandbox

### Preconditions

تکمیل پیش‌نویس فایل‌های مستندات تسک `P00-T003` و دسترسی به مخزن و `MASTER_PROMPT.md`.

### Test Data

مستندات تولیدشده در تسک `P00-T003`: بازرسی ابزارها

### Given

بازرسی ابزارها

### When

بررسی `OQ-C13`

### Then

نبود PHP/Composer/MySQL ثبت باشد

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

## مورد آزمون 3: `TEST-P00-T003-03`

### Test ID

`TEST-P00-T003-03`

### Related Task

[`P00-T003`](../tasks/P00-T003.md) — استخراج و دسته‌بندی سؤالات باز (بحرانی و غیربحرانی)

### Related Requirement

`NFR-004`

### Test Objective

عدم تکرار سؤالات مشخص‌شده

### Preconditions

تکمیل پیش‌نویس فایل‌های مستندات تسک `P00-T003` و دسترسی به مخزن و `MASTER_PROMPT.md`.

### Test Data

مستندات تولیدشده در تسک `P00-T003`: OPEN_QUESTIONS.md

### Given

OPEN_QUESTIONS.md

### When

بررسی RTL و شمسی

### Then

سؤالی درباره انتخاب آن‌ها نباشد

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
