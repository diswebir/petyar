# مشخصات تست‌های تسک `P01-T006`

**فاز:** `P01` — معماری محصول و سیستم (Product & System Architecture)  
**تسک مرتبط:** [`P01-T006`](../tasks/P01-T006.md) — انتخاب پشته فنی و طراحی ساختار پروژه و مدیریت خطا  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P01-T006-01`

### Test ID

`TEST-P01-T006-01`

### Related Task

[`P01-T006`](../tasks/P01-T006.md) — انتخاب پشته فنی و طراحی ساختار پروژه و مدیریت خطا

### Related Requirement

`NFR-002`, `NFR-004`, `NFR-014`

### Test Objective

ذکر مجوز کتابخانه‌ها

### Preconditions

تکمیل پیش‌نویس فایل‌های مستندات تسک `P01-T006` و دسترسی به مخزن و `MASTER_PROMPT.md`.

### Test Data

مستندات تولیدشده در تسک `P01-T006`: TECHNOLOGY_STACK.md

### Given

TECHNOLOGY_STACK.md

### When

ستون مجوز

### Then

ذکر MIT/Apache-2.0 و GPL-2.0 برای mPDF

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

## مورد آزمون 2: `TEST-P01-T006-02`

### Test ID

`TEST-P01-T006-02`

### Related Task

[`P01-T006`](../tasks/P01-T006.md) — انتخاب پشته فنی و طراحی ساختار پروژه و مدیریت خطا

### Related Requirement

`NFR-002`, `NFR-004`, `NFR-014`

### Test Objective

حذف `docs/` و `tests/` در `dist/`

### Preconditions

تکمیل پیش‌نویس فایل‌های مستندات تسک `P01-T006` و دسترسی به مخزن و `MASTER_PROMPT.md`.

### Test Data

مستندات تولیدشده در تسک `P01-T006`: PROJECT_STRUCTURE.md

### Given

PROJECT_STRUCTURE.md

### When

توضیح پوشه‌ها

### Then

صراحتاً ذکر شود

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

## مورد آزمون 3: `TEST-P01-T006-03`

### Test ID

`TEST-P01-T006-03`

### Related Task

[`P01-T006`](../tasks/P01-T006.md) — انتخاب پشته فنی و طراحی ساختار پروژه و مدیریت خطا

### Related Requirement

`NFR-002`, `NFR-004`, `NFR-014`

### Test Objective

پوشش خطاهای HTTP

### Preconditions

تکمیل پیش‌نویس فایل‌های مستندات تسک `P01-T006` و دسترسی به مخزن و `MASTER_PROMPT.md`.

### Test Data

مستندات تولیدشده در تسک `P01-T006`: ERROR_HANDLING.md

### Given

ERROR_HANDLING.md

### When

جدول نگاشت

### Then

`401/403/404/409/419/422/429/500/503`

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
