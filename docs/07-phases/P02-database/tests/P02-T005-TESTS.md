# مشخصات تست‌های تسک `P02-T005`

**فاز:** `P02` — طراحی پایگاه داده (Database Design)  
**تسک مرتبط:** [`P02-T005`](../tasks/P02-T005.md) — طراحی اسکیمای جداول زمان‌بندی و رزرواسیون (TBL-21..29)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P02-T005-01`

### Test ID

`TEST-P02-T005-01`

### Related Task

[`P02-T005`](../tasks/P02-T005.md) — طراحی اسکیمای جداول زمان‌بندی و رزرواسیون (TBL-21..29)

### Related Requirement

`FR-010`, `FR-011`, `FR-012`, `FR-013`, `FR-014`, `FR-015`, `FR-017`

### Test Objective

اسنپ‌شات مدت و Buffer

### Preconditions

تکمیل پیش‌نویس فایل‌های مستندات تسک `P02-T005` و دسترسی به مخزن و `MASTER_PROMPT.md`.

### Test Data

مستندات تولیدشده در تسک `P02-T005`: TBL-28

### Given

TBL-28

### When

۴ ستون اسنپ‌شات

### Then

`NOT NULL` موجود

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

## مورد آزمون 2: `TEST-P02-T005-02`

### Test ID

`TEST-P02-T005-02`

### Related Task

[`P02-T005`](../tasks/P02-T005.md) — طراحی اسکیمای جداول زمان‌بندی و رزرواسیون (TBL-21..29)

### Related Requirement

`FR-010`, `FR-011`, `FR-012`, `FR-013`, `FR-014`, `FR-015`, `FR-017`

### Test Objective

پوشش ۸ وضعیت نوبت

### Preconditions

تکمیل پیش‌نویس فایل‌های مستندات تسک `P02-T005` و دسترسی به مخزن و `MASTER_PROMPT.md`.

### Test Data

مستندات تولیدشده در تسک `P02-T005`: TBL-28

### Given

TBL-28

### When

`ENUM` وضعیت

### Then

هر ۸ وضعیت موجود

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

## مورد آزمون 3: `TEST-P02-T005-03`

### Test ID

`TEST-P02-T005-03`

### Related Task

[`P02-T005`](../tasks/P02-T005.md) — طراحی اسکیمای جداول زمان‌بندی و رزرواسیون (TBL-21..29)

### Related Requirement

`FR-010`, `FR-011`, `FR-012`, `FR-013`, `FR-014`, `FR-015`, `FR-017`

### Test Objective

وجود `anchor_jalali_day`

### Preconditions

تکمیل پیش‌نویس فایل‌های مستندات تسک `P02-T005` و دسترسی به مخزن و `MASTER_PROMPT.md`.

### Test Data

مستندات تولیدشده در تسک `P02-T005`: TBL-27

### Given

TBL-27

### When

سری دوره‌ای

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
