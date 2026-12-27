# مشخصات تست‌های تسک `P01-T005`

**فاز:** `P01` — معماری محصول و سیستم (Product & System Architecture)  
**تسک مرتبط:** [`P01-T005`](../tasks/P01-T005.md) — مقایسه معماری‌ها و طراحی SYSTEM_ARCHITECTURE و ADRها  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P01-T005-01`

### Test ID

`TEST-P01-T005-01`

### Related Task

[`P01-T005`](../tasks/P01-T005.md) — مقایسه معماری‌ها و طراحی SYSTEM_ARCHITECTURE و ADRها

### Related Requirement

`NFR-004`, `NFR-011`

### Test Objective

بررسی `ADR-006`

### Preconditions

تکمیل پیش‌نویس فایل‌های مستندات تسک `P01-T005` و دسترسی به مخزن و `MASTER_PROMPT.md`.

### Test Data

مستندات تولیدشده در تسک `P01-T005`: ADR-006

### Given

ADR-006

### When

قفل `doctor_booking_locks`

### Then

`SELECT ... FOR UPDATE`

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

## مورد آزمون 2: `TEST-P01-T005-02`

### Test ID

`TEST-P01-T005-02`

### Related Task

[`P01-T005`](../tasks/P01-T005.md) — مقایسه معماری‌ها و طراحی SYSTEM_ARCHITECTURE و ADRها

### Related Requirement

`NFR-004`, `NFR-011`

### Test Objective

بررسی `ADR-007`

### Preconditions

تکمیل پیش‌نویس فایل‌های مستندات تسک `P01-T005` و دسترسی به مخزن و `MASTER_PROMPT.md`.

### Test Data

مستندات تولیدشده در تسک `P01-T005`: ADR-007

### Given

ADR-007

### When

استراتژی تاریخ

### Then

`DATE` + `TIME` + `UTC`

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

## مورد آزمون 3: `TEST-P01-T005-03`

### Test ID

`TEST-P01-T005-03`

### Related Task

[`P01-T005`](../tasks/P01-T005.md) — مقایسه معماری‌ها و طراحی SYSTEM_ARCHITECTURE و ADRها

### Related Requirement

`NFR-004`, `NFR-011`

### Test Objective

بررسی `ADR-009/010`

### Preconditions

تکمیل پیش‌نویس فایل‌های مستندات تسک `P01-T005` و دسترسی به مخزن و `MASTER_PROMPT.md`.

### Test Data

مستندات تولیدشده در تسک `P01-T005`: ADR-009/010

### Given

ADR-009/010

### When

بکاپ و رمزنگاری

### Then

Pure-PHP و `AES-256-GCM`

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
