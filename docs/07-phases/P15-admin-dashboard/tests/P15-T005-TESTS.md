# مشخصات تست‌های تسک `P15-T005`

**فاز:** `P15` — داشبورد مدیریت و تقویم تجمیعی (Admin Dashboard)  
**تسک مرتبط:** [`P15-T005`](../tasks/P15-T005.md) — پیاده‌سازی تقویم تجمیعی و تفکیکی پزشکان در پنل ادمین (`ADM-12`)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P15-T005-01`

### Test ID

`TEST-P15-T005-01`

### Related Task

[`P15-T005`](../tasks/P15-T005.md) — پیاده‌سازی تقویم تجمیعی و تفکیکی پزشکان در پنل ادمین (`ADM-12`)

### Related Requirement

`FR-019`, `FR-020`

### Test Objective

فید تجمیعی شامل همه پزشکان

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P15-T005` و پیاده‌سازی قابلیت مرتبط.

### Test Data

نوبت برای `DrA` و `DrB`

### Given

نوبت برای `DrA` و `DrB`

### When

`GET /admin/calendar/events?doctor_id=all`

### Then

هر دو نوبت با رنگ پزشک

### Expected Database State

ندارد

### Expected UI State

ستون‌های مجزا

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

## مورد آزمون 2: `TEST-P15-T005-02`

### Test ID

`TEST-P15-T005-02`

### Related Task

[`P15-T005`](../tasks/P15-T005.md) — پیاده‌سازی تقویم تجمیعی و تفکیکی پزشکان در پنل ادمین (`ADM-12`)

### Related Requirement

`FR-019`, `FR-020`

### Test Objective

فید تفکیکی فقط ۱ پزشک

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P15-T005` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`?doctor_id=1`

### Given

`?doctor_id=1`

### When

GET

### Then

فقط نوبت‌ها و اسلات‌های `DrA`

### Expected Database State

ندارد

### Expected UI State

تک‌ستون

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

## مورد آزمون 3: `TEST-P15-T005-03`

### Test ID

`TEST-P15-T005-03`

### Related Task

[`P15-T005`](../tasks/P15-T005.md) — پیاده‌سازی تقویم تجمیعی و تفکیکی پزشکان در پنل ادمین (`ADM-12`)

### Related Requirement

`FR-019`, `FR-020`

### Test Objective

ثبت نوبت مستقیم از `ADM-12`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P15-T005` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مدیر

### Given

مدیر

### When

POST

### Then

ساخت نوبت با `source='admin_panel'`

### Expected Database State

۱ نوبت

### Expected UI State

Toast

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
