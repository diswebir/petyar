# مشخصات تست‌های تسک `P15-T003`

**فاز:** `P15` — داشبورد مدیریت و تقویم تجمیعی (Admin Dashboard)  
**تسک مرتبط:** [`P15-T003`](../tasks/P15-T003.md) — پیاده‌سازی سری زمانی نمودار روند مراجعات (شاخص ۱۸ — رزرو vs مراجعه)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P15-T003-01`

### Test ID

`TEST-P15-T003-01`

### Related Task

[`P15-T003`](../tasks/P15-T003.md) — پیاده‌سازی سری زمانی نمودار روند مراجعات (شاخص ۱۸ — رزرو vs مراجعه)

### Related Requirement

`FR-004`, `FR-020`

### Test Objective

گرانولاریتی روزانه برای ۷ روز با پر کردن صفرها

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P15-T003` و پیاده‌سازی قابلیت مرتبط.

### Test Data

فقط روز اول و سوم داده دارد

### Given

فقط روز اول و سوم داده دارد

### When

`trend(7 days)`

### Then

آرایه دقیقاً ۷ عضوی با `0` در روزهای خالی

### Expected Database State

ندارد

### Expected UI State

ندارد

### Test Type

`Unit`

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

## مورد آزمون 2: `TEST-P15-T003-02`

### Test ID

`TEST-P15-T003-02`

### Related Task

[`P15-T003`](../tasks/P15-T003.md) — پیاده‌سازی سری زمانی نمودار روند مراجعات (شاخص ۱۸ — رزرو vs مراجعه)

### Related Requirement

`FR-004`, `FR-020`

### Test Objective

گرانولاریتی ماهانه شمسی برای بازه ۱ ساله

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P15-T003` و پیاده‌سازی قابلیت مرتبط.

### Test Data

بازه `1405/01/01` تا `1405/12/29`

### Given

بازه `1405/01/01` تا `1405/12/29`

### When

`trend()`

### Then

۱۲ برچسب فروردین تا اسفند

### Expected Database State

ندارد

### Expected UI State

ندارد

### Test Type

`Date Conversion`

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

## مورد آزمون 3: `TEST-P15-T003-03`

### Test ID

`TEST-P15-T003-03`

### Related Task

[`P15-T003`](../tasks/P15-T003.md) — پیاده‌سازی سری زمانی نمودار روند مراجعات (شاخص ۱۸ — رزرو vs مراجعه)

### Related Requirement

`FR-004`, `FR-020`

### Test Objective

تفکیک دو سری `bookings` و `completed_visits`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P15-T003` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۳ رزرو، ۱ تکمیل در یک روز

### Given

۳ رزرو، ۱ تکمیل در یک روز

### When

`trend()`

### Then

`bookings=3`, `completed=1`

### Expected Database State

ندارد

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
