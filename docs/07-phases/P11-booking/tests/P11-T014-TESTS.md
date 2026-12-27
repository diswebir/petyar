# مشخصات تست‌های تسک `P11-T014`

**فاز:** `P11` — موتور رزرواسیون ضد تداخل (Booking Engine)  
**تسک مرتبط:** [`P11-T014`](../tasks/P11-T014.md) — پیاده‌سازی صفحه مدیریت رزروهای دوره‌ای ادمین (`ADM-15`)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P11-T014-01`

### Test ID

`TEST-P11-T014-01`

### Related Task

[`P11-T014`](../tasks/P11-T014.md) — پیاده‌سازی صفحه مدیریت رزروهای دوره‌ای ادمین (`ADM-15`)

### Related Requirement

`FR-017`

### Test Objective

دریافت JSON پیش‌نمایش از UI

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P11-T014` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مدیر

### Given

مدیر

### When

`POST /admin/appointments/recurring/preview`

### Then

JSON لیست تاریخ‌ها

### Expected Database State

۰ درج

### Expected UI State

جدول پیش‌نمایش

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

## مورد آزمون 2: `TEST-P11-T014-02`

### Test ID

`TEST-P11-T014-02`

### Related Task

[`P11-T014`](../tasks/P11-T014.md) — پیاده‌سازی صفحه مدیریت رزروهای دوره‌ای ادمین (`ADM-15`)

### Related Requirement

`FR-017`

### Test Objective

ساخت سری دوره‌ای از فرم

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P11-T014` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مدیر

### Given

مدیر

### When

POST

### Then

ایجاد سری و رخدادها

### Expected Database State

درج در DB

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

---

## مورد آزمون 3: `TEST-P11-T014-03`

### Test ID

`TEST-P11-T014-03`

### Related Task

[`P11-T014`](../tasks/P11-T014.md) — پیاده‌سازی صفحه مدیریت رزروهای دوره‌ای ادمین (`ADM-15`)

### Related Requirement

`FR-017`

### Test Objective

لغو کل آینده یک سری

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P11-T014` و پیاده‌سازی قابلیت مرتبط.

### Test Data

سری فعال

### Given

سری فعال

### When

DELETE با `scope=all_future`

### Then

لغو آینده و وضعیت `cancelled`

### Expected Database State

بروزرسانی DB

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
