# مشخصات تست‌های تسک `P11-T013`

**فاز:** `P11` — موتور رزرواسیون ضد تداخل (Booking Engine)  
**تسک مرتبط:** [`P11-T013`](../tasks/P11-T013.md) — پیاده‌سازی صفحات مدیریت نوبت‌ها و جزئیات نوبت ادمین (`ADM-13`, `ADM-14`)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P11-T013-01`

### Test ID

`TEST-P11-T013-01`

### Related Task

[`P11-T013`](../tasks/P11-T013.md) — پیاده‌سازی صفحات مدیریت نوبت‌ها و جزئیات نوبت ادمین (`ADM-13`, `ADM-14`)

### Related Requirement

`FR-014`, `FR-015`, `FR-016`

### Test Objective

رندر لیست نوبت‌ها و فیلتر ۸ وضعیت

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P11-T013` و پیاده‌سازی قابلیت مرتبط.

### Test Data

نوبت‌های متنوع

### Given

نوبت‌های متنوع

### When

`GET /admin/appointments?status=pending`

### Then

فقط `pending`

### Expected Database State

ندارد

### Expected UI State

جدول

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

## مورد آزمون 2: `TEST-P11-T013-02`

### Test ID

`TEST-P11-T013-02`

### Related Task

[`P11-T013`](../tasks/P11-T013.md) — پیاده‌سازی صفحات مدیریت نوبت‌ها و جزئیات نوبت ادمین (`ADM-13`, `ADM-14`)

### Related Requirement

`FR-014`, `FR-015`, `FR-016`

### Test Objective

نمایش فقط دکمه‌های مجاز در `ADM-14`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P11-T013` و پیاده‌سازی قابلیت مرتبط.

### Test Data

نوبت `completed`

### Given

نوبت `completed`

### When

`GET /admin/appointments/{id}`

### Then

عدم وجود دکمه تأیید/لغو/رد

### Expected Database State

ندارد

### Expected UI State

جزئیات + تاریخچه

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

## مورد آزمون 3: `TEST-P11-T013-03`

### Test ID

`TEST-P11-T013-03`

### Related Task

[`P11-T013`](../tasks/P11-T013.md) — پیاده‌سازی صفحات مدیریت نوبت‌ها و جزئیات نوبت ادمین (`ADM-13`, `ADM-14`)

### Related Requirement

`FR-014`, `FR-015`, `FR-016`

### Test Objective

نمایش پیام `409` در رزرو هم‌زمان

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P11-T013` و پیاده‌سازی قابلیت مرتبط.

### Test Data

اسلات پرشده

### Given

اسلات پرشده

### When

POST ثبت نوبت

### Then

پیام خطای فارسی

### Expected Database State

۰ درج

### Expected UI State

هشدار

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
