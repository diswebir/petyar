# مشخصات تست‌های تسک `P13-T009`

**فاز:** `P13` — پنل اختصاصی پزشک (Doctor Panel)  
**تسک مرتبط:** [`P13-T009`](../tasks/P13-T009.md) — پیاده‌سازی گزارش عملکرد اختصاصی و اعلان‌های پزشک (`DOC-09`)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P13-T009-01`

### Test ID

`TEST-P13-T009-01`

### Related Task

[`P13-T009`](../tasks/P13-T009.md) — پیاده‌سازی گزارش عملکرد اختصاصی و اعلان‌های پزشک (`DOC-09`)

### Related Requirement

`FR-006`, `FR-031`

### Test Objective

محاسبه دقیق نرخ تکمیل

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P13-T009` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۸ تکمیل، ۱ لغو، ۱ عدم حضور

### Given

۸ تکمیل، ۱ لغو، ۱ عدم حضور

### When

`GET /doctor/performance`

### Then

نرخ `80%`

### Expected Database State

ندارد

### Expected UI State

KPI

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

## مورد آزمون 2: `TEST-P13-T009-02`

### Test ID

`TEST-P13-T009-02`

### Related Task

[`P13-T009`](../tasks/P13-T009.md) — پیاده‌سازی گزارش عملکرد اختصاصی و اعلان‌های پزشک (`DOC-09`)

### Related Requirement

`FR-006`, `FR-031`

### Test Objective

حالت صفر نوبت بدون تقسیم بر صفر

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P13-T009` و پیاده‌سازی قابلیت مرتبط.

### Test Data

بازه خالی

### Given

بازه خالی

### When

GET

### Then

`0%` و Empty State

### Expected Database State

ندارد

### Expected UI State

بدون خطا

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

## مورد آزمون 3: `TEST-P13-T009-03`

### Test ID

`TEST-P13-T009-03`

### Related Task

[`P13-T009`](../tasks/P13-T009.md) — پیاده‌سازی گزارش عملکرد اختصاصی و اعلان‌های پزشک (`DOC-09`)

### Related Requirement

`FR-006`, `FR-031`

### Test Objective

خوانده‌شدن همه اعلان‌ها

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P13-T009` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۳ اعلان خوانده‌نشده

### Given

۳ اعلان خوانده‌نشده

### When

POST mark-all-read

### Then

شمارنده `0`

### Expected Database State

`read_at` پر

### Expected UI State

زنگ بدون عدد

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
