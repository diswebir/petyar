# مشخصات تست‌های تسک `P11-T012`

**فاز:** `P11` — موتور رزرواسیون ضد تداخل (Booking Engine)  
**تسک مرتبط:** [`P11-T012`](../tasks/P11-T012.md) — پیاده‌سازی ساخت، ویرایش و لغو سری دوره‌ای (تفکیک یادآوری و رزرو قطعی)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P11-T012-01`

### Test ID

`TEST-P11-T012-01`

### Related Task

[`P11-T012`](../tasks/P11-T012.md) — پیاده‌سازی ساخت، ویرایش و لغو سری دوره‌ای (تفکیک یادآوری و رزرو قطعی)

### Related Requirement

`FR-017`, `FR-013`

### Test Objective

ساخت سری `reminder_only` بدون اشغال ظرفیت

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P11-T012` و پیاده‌سازی قابلیت مرتبط.

### Test Data

ساخت ۴ یادآوری هفتگی

### Given

ساخت ۴ یادآوری هفتگی

### When

بررسی `AvailabilityEngine` و رزرو عادی همان ساعت

### Then

اسلات همچنان آزاد باشد

### Expected Database State

۴ ردیف `is_reminder_only=1`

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

## مورد آزمون 2: `TEST-P11-T012-02`

### Test ID

`TEST-P11-T012-02`

### Related Task

[`P11-T012`](../tasks/P11-T012.md) — پیاده‌سازی ساخت، ویرایش و لغو سری دوره‌ای (تفکیک یادآوری و رزرو قطعی)

### Related Requirement

`FR-017`, `FR-013`

### Test Objective

Rollback کامل در حالت `fail_series`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P11-T012` و پیاده‌سازی قابلیت مرتبط.

### Test Data

رخداد سوم پر

### Given

رخداد سوم پر

### When

`createSeries(policy='fail_series')`

### Then

خطای `409` و ۰ نوبت ساخته شود

### Expected Database State

۰ ردیف در DB

### Expected UI State

لیست تداخل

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

## مورد آزمون 3: `TEST-P11-T012-03`

### Test ID

`TEST-P11-T012-03`

### Related Task

[`P11-T012`](../tasks/P11-T012.md) — پیاده‌سازی ساخت، ویرایش و لغو سری دوره‌ای (تفکیک یادآوری و رزرو قطعی)

### Related Requirement

`FR-017`, `FR-013`

### Test Objective

لغو `all_future` بدون تغییر رخداد `completed` گذشته

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P11-T012` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۱ `completed` + ۳ `confirmed` آینده

### Given

۱ `completed` + ۳ `confirmed` آینده

### When

`cancelSeries('all_future')`

### Then

۱ همچنان `completed`، ۳ `cancelled`

### Expected Database State

آزادسازی ۳ اسلات

### Expected UI State

Toast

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
