# مشخصات تست‌های تسک `P00-T001`

**فاز:** `P00` — کشف و تحلیل نیازمندی‌ها (Discovery & Requirements Analysis)  
**تسک مرتبط:** [`P00-T001`](../tasks/P00-T001.md) — ذخیره مرجع اصلی MASTER_PROMPT.md و تحلیل اولیه دامنه  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P00-T001-01`

### Test ID

`TEST-P00-T001-01`

### Related Task

[`P00-T001`](../tasks/P00-T001.md) — ذخیره مرجع اصلی MASTER_PROMPT.md و تحلیل اولیه دامنه

### Related Requirement

`FR-001`, `FR-028`

### Test Objective

تأیید وجود ۳۸ بخش در MASTER_PROMPT.md

### Preconditions

تکمیل پیش‌نویس فایل‌های مستندات تسک `P00-T001` و دسترسی به مخزن و `MASTER_PROMPT.md`.

### Test Data

مستندات تولیدشده در تسک `P00-T001`: فایل ذخیره شده

### Given

فایل ذخیره شده

### When

شمارش سرفصل‌های `# 1.` تا `# 38.`

### Then

هر ۳۸ بخش موجود باشند

### Expected Database State

ندارد

### Expected UI State

ندارد

### Test Type

`Acceptance`

### Execution Method

بازبینی خودکار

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

## مورد آزمون 2: `TEST-P00-T001-02`

### Test ID

`TEST-P00-T001-02`

### Related Task

[`P00-T001`](../tasks/P00-T001.md) — ذخیره مرجع اصلی MASTER_PROMPT.md و تحلیل اولیه دامنه

### Related Requirement

`FR-001`, `FR-028`

### Test Objective

عدم وجود کد اجرایی در فاز PLAN

### Preconditions

تکمیل پیش‌نویس فایل‌های مستندات تسک `P00-T001` و دسترسی به مخزن و `MASTER_PROMPT.md`.

### Test Data

مستندات تولیدشده در تسک `P00-T001`: حالت MODE=PLAN

### Given

حالت MODE=PLAN

### When

بررسی فایل‌های مخزن

### Then

هیچ پوشه app/ یا فایل php ایجاد نشده باشد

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

## مورد آزمون 3: `TEST-P00-T001-03`

### Test ID

`TEST-P00-T001-03`

### Related Task

[`P00-T001`](../tasks/P00-T001.md) — ذخیره مرجع اصلی MASTER_PROMPT.md و تحلیل اولیه دامنه

### Related Requirement

`FR-001`, `FR-028`

### Test Objective

انطباق تعداد ماژول‌ها و پنل‌ها

### Preconditions

تکمیل پیش‌نویس فایل‌های مستندات تسک `P00-T001` و دسترسی به مخزن و `MASTER_PROMPT.md`.

### Test Data

مستندات تولیدشده در تسک `P00-T001`: سند PROJECT_OVERVIEW.md

### Given

سند PROJECT_OVERVIEW.md

### When

تطبیق با Sitemap و ماژول‌ها

### Then

۱۲ ماژول، ۳ پنل و ۴۱ صفحه ذکر شود

### Expected Database State

ندارد

### Expected UI State

ندارد

### Test Type

`Acceptance`

### Execution Method

بازبینی مستندات

### Actual Result

`PENDING` — این تست هنوز اجرا نشده است.

### Status

- [x] `NOT_RUN`
- [ ] `PASSED`
- [ ] `FAILED`
- [ ] `BLOCKED`

### Evidence

`PENDING` — شواهد واقعی اجرا (خروجی CLI، لاگ، اسکرین‌شات یا خروجی اسکریپت بررسی) پس از اجرای تست در اینجا ثبت می‌شود.
