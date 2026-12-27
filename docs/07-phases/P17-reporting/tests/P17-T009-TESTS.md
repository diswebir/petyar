# مشخصات تست‌های تسک `P17-T009`

**فاز:** `P17` — موتور گزارش‌گیری و خروجی‌ها (Reporting Engine)  
**تسک مرتبط:** [`P17-T009`](../tasks/P17-T009.md) — پیاده‌سازی صفحه مرکز گزارش‌گیری (`ADM-16`)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P17-T009-01`

### Test ID

`TEST-P17-T009-01`

### Related Task

[`P17-T009`](../tasks/P17-T009.md) — پیاده‌سازی صفحه مرکز گزارش‌گیری (`ADM-16`)

### Related Requirement

`FR-026`, `NFR-009`

### Test Objective

رندر تمام ۱۷ گزارش بدون خطا

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P17-T009` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مدیر

### Given

مدیر

### When

حلقه روی `RPT-01..RPT-17`

### Then

همگی `200`

### Expected Database State

ندارد

### Expected UI State

جدول/نمودار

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

## مورد آزمون 2: `TEST-P17-T009-02`

### Test ID

`TEST-P17-T009-02`

### Related Task

[`P17-T009`](../tasks/P17-T009.md) — پیاده‌سازی صفحه مرکز گزارش‌گیری (`ADM-16`)

### Related Requirement

`FR-026`, `NFR-009`

### Test Objective

ثبت لاگ ممیزی هنگام دانلود خروجی

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P17-T009` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مدیر

### Given

مدیر

### When

`GET /admin/reports/RPT-01/export/csv`

### Then

ردیف در `activity_logs`

### Expected Database State

۱ لاگ

### Expected UI State

دانلود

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

## مورد آزمون 3: `TEST-P17-T009-03`

### Test ID

`TEST-P17-T009-03`

### Related Task

[`P17-T009`](../tasks/P17-T009.md) — پیاده‌سازی صفحه مرکز گزارش‌گیری (`ADM-16`)

### Related Requirement

`FR-026`, `NFR-009`

### Test Objective

جدا بودن مجوز مشاهده از دانلود (`reports.export`)

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P17-T009` و پیاده‌سازی قابلیت مرتبط.

### Test Data

کاربر بدون `reports.export`

### Given

کاربر بدون `reports.export`

### When

تلاش دانلود CSV

### Then

`403`

### Expected Database State

ندارد

### Expected UI State

دکمه غیرفعال/۴۰۳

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
