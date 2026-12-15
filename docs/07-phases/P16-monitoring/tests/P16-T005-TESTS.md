# مشخصات تست‌های تسک `P16-T005`

**فاز:** `P16` — مانیتورینگ، لاگ‌ها و ممیزی (Monitoring & Audit)  
**تسک مرتبط:** [`P16-T005`](../tasks/P16-T005.md) — پیاده‌سازی دستور پاک‌سازی و آرشیو خودکار لاگ‌ها (`petyar:prune-logs`)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P16-T005-01`

### Test ID

`TEST-P16-T005-01`

### Related Task

[`P16-T005`](../tasks/P16-T005.md) — پیاده‌سازی دستور پاک‌سازی و آرشیو خودکار لاگ‌ها (`petyar:prune-logs`)

### Related Requirement

`FR-005`, `NFR-012`

### Test Objective

آرشیو `.gz` و حذف لاگ‌های ۲۰۰روزه (سقف ۱۸۰)

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P16-T005` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۱ لاگ ۲۰۰روزه، ۱ لاگ ۱۰روزه

### Given

۱ لاگ ۲۰۰روزه، ۱ لاگ ۱۰روزه

### When

`artisan petyar:prune-logs`

### Then

حذف ۲۰۰روزه، ایجاد فایل `.gz` خوانا، حفظ ۱۰روزه

### Expected Database State

۱ ردیف باقی

### Expected UI State

ندارد

### Test Type

`Integration`

### Execution Method

خودکار (Pest)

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

## مورد آزمون 2: `TEST-P16-T005-02`

### Test ID

`TEST-P16-T005-02`

### Related Task

[`P16-T005`](../tasks/P16-T005.md) — پیاده‌سازی دستور پاک‌سازی و آرشیو خودکار لاگ‌ها (`petyar:prune-logs`)

### Related Requirement

`FR-005`, `NFR-012`

### Test Objective

نگهداری دائمی Audit وقتی `audit_retention_days=0`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P16-T005` و پیاده‌سازی قابلیت مرتبط.

### Test Data

Audit ۵۰۰روزه، تنظیم `0`

### Given

Audit ۵۰۰روزه، تنظیم `0`

### When

اجرای دستور

### Then

هیچ ردیفی از `audit_logs` حذف نشود

### Expected Database State

۱ ردیف باقی

### Expected UI State

ندارد

### Test Type

`Integration`

### Execution Method

خودکار (Pest)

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

## مورد آزمون 3: `TEST-P16-T005-03`

### Test ID

`TEST-P16-T005-03`

### Related Task

[`P16-T005`](../tasks/P16-T005.md) — پیاده‌سازی دستور پاک‌سازی و آرشیو خودکار لاگ‌ها (`petyar:prune-logs`)

### Related Requirement

`FR-005`, `NFR-012`

### Test Objective

حذف بدون آرشیو وقتی `archive_before_prune=false`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P16-T005` و پیاده‌سازی قابلیت مرتبط.

### Test Data

تنظیم `false`

### Given

تنظیم `false`

### When

اجرای دستور

### Then

حذف بدون تولید `.gz`

### Expected Database State

پاک‌شده

### Expected UI State

ندارد

### Test Type

`Integration`

### Execution Method

خودکار (Pest)

### Actual Result

`PENDING` — این تست هنوز اجرا نشده است.

### Status

- [x] `NOT_RUN`
- [ ] `PASSED`
- [ ] `FAILED`
- [ ] `BLOCKED`

### Evidence

`PENDING` — شواهد واقعی اجرا (خروجی CLI، لاگ، اسکرین‌شات یا خروجی اسکریپت بررسی) پس از اجرای تست در اینجا ثبت می‌شود.
