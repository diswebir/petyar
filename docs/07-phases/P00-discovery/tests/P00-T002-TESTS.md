# مشخصات تست‌های تسک `P00-T002`

**فاز:** `P00` — کشف و تحلیل نیازمندی‌ها (Discovery & Requirements Analysis)  
**تسک مرتبط:** [`P00-T002`](../tasks/P00-T002.md) — تعریف محدوده دقیق و یکپارچه‌سازی نیازمندی‌های هم‌پوشان  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P00-T002-01`

### Test ID

`TEST-P00-T002-01`

### Related Task

[`P00-T002`](../tasks/P00-T002.md) — تعریف محدوده دقیق و یکپارچه‌سازی نیازمندی‌های هم‌پوشان

### Related Requirement

`FR-001`, `FR-005`, `FR-008`, `FR-010`

### Test Objective

پوشش هم‌پوشانی ساعات کاری

### Preconditions

تکمیل پیش‌نویس فایل‌های مستندات تسک `P00-T002` و دسترسی به مخزن و `MASTER_PROMPT.md`.

### Test Data

مستندات تولیدشده در تسک `P00-T002`: PROJECT_SCOPE.md

### Given

PROJECT_SCOPE.md

### When

بررسی منبع واحد ساعات کاری

### Then

`MOD-07` منبع واحد با لینک از `MOD-10`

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

## مورد آزمون 2: `TEST-P00-T002-02`

### Test ID

`TEST-P00-T002-02`

### Related Task

[`P00-T002`](../tasks/P00-T002.md) — تعریف محدوده دقیق و یکپارچه‌سازی نیازمندی‌های هم‌پوشان

### Related Requirement

`FR-001`, `FR-005`, `FR-008`, `FR-010`

### Test Objective

ثبت شفاف Out-of-Scope

### Preconditions

تکمیل پیش‌نویس فایل‌های مستندات تسک `P00-T002` و دسترسی به مخزن و `MASTER_PROMPT.md`.

### Test Data

مستندات تولیدشده در تسک `P00-T002`: PROJECT_SCOPE.md

### Given

PROJECT_SCOPE.md

### When

بررسی بخش ۳

### Then

مالی، انبار، SMS و Landing Page خارج باشند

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

## مورد آزمون 3: `TEST-P00-T002-03`

### Test ID

`TEST-P00-T002-03`

### Related Task

[`P00-T002`](../tasks/P00-T002.md) — تعریف محدوده دقیق و یکپارچه‌سازی نیازمندی‌های هم‌پوشان

### Related Requirement

`FR-001`, `FR-005`, `FR-008`, `FR-010`

### Test Objective

عدم حذف نیازمندی ضروری

### Preconditions

تکمیل پیش‌نویس فایل‌های مستندات تسک `P00-T002` و دسترسی به مخزن و `MASTER_PROMPT.md`.

### Test Data

مستندات تولیدشده در تسک `P00-T002`: مقایسه با FR-001..027

### Given

مقایسه با FR-001..027

### When

بررسی In-Scope

### Then

هر ۲۷ FR حاضر باشند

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
