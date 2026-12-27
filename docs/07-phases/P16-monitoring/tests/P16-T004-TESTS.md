# مشخصات تست‌های تسک `P16-T004`

**فاز:** `P16` — مانیتورینگ، لاگ‌ها و ممیزی (Monitoring & Audit)  
**تسک مرتبط:** [`P16-T004`](../tasks/P16-T004.md) — پیاده‌سازی صفحه مانیتورینگ ۴تبه (`ADM-17`) و Drawer جزئیات/Diff  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P16-T004-01`

### Test ID

`TEST-P16-T004-01`

### Related Task

[`P16-T004`](../tasks/P16-T004.md) — پیاده‌سازی صفحه مانیتورینگ ۴تبه (`ADM-17`) و Drawer جزئیات/Diff

### Related Requirement

`FR-005`, `NFR-009`

### Test Objective

رندر هر ۴ تب `ADM-17`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P16-T004` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مدیر

### Given

مدیر

### When

درخواست ۴ تب

### Then

همگی `200`

### Expected Database State

ندارد

### Expected UI State

تب‌ها

### Test Type

`Feature`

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

## مورد آزمون 2: `TEST-P16-T004-02`

### Test ID

`TEST-P16-T004-02`

### Related Task

[`P16-T004`](../tasks/P16-T004.md) — پیاده‌سازی صفحه مانیتورینگ ۴تبه (`ADM-17`) و Drawer جزئیات/Diff

### Related Requirement

`FR-005`, `NFR-009`

### Test Objective

منع دسترسی پزشک و مشتری

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P16-T004` و پیاده‌سازی قابلیت مرتبط.

### Test Data

پزشک

### Given

پزشک

### When

`GET /admin/monitoring`

### Then

`403`

### Expected Database State

ندارد

### Expected UI State

صفحه ۴۰۳

### Test Type

`Permission`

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

## مورد آزمون 3: `TEST-P16-T004-03`

### Test ID

`TEST-P16-T004-03`

### Related Task

[`P16-T004`](../tasks/P16-T004.md) — پیاده‌سازی صفحه مانیتورینگ ۴تبه (`ADM-17`) و Drawer جزئیات/Diff

### Related Requirement

`FR-005`, `NFR-009`

### Test Objective

نمایش Drawer Diff بدون مقدار رمز

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P16-T004` و پیاده‌سازی قابلیت مرتبط.

### Test Data

تغییر تنظیم رمزنگاری

### Given

تغییر تنظیم رمزنگاری

### When

`GET /admin/monitoring/audit/{id}`

### Then

`[ENCRYPTED_VALUE_CHANGED]`

### Expected Database State

ندارد

### Expected UI State

Drawer

### Test Type

`Security`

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
