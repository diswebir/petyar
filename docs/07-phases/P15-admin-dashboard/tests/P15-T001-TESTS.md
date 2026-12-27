# مشخصات تست‌های تسک `P15-T001`

**فاز:** `P15` — داشبورد مدیریت و تقویم تجمیعی (Admin Dashboard)  
**تسک مرتبط:** [`P15-T001`](../tasks/P15-T001.md) — پیاده‌سازی سرویس شاخص‌های کلان داشبورد (`AdminDashboardService` — ۱ تا ۱۳)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P15-T001-01`

### Test ID

`TEST-P15-T001-01`

### Related Task

[`P15-T001`](../tasks/P15-T001.md) — پیاده‌سازی سرویس شاخص‌های کلان داشبورد (`AdminDashboardService` — ۱ تا ۱۳)

### Related Requirement

`FR-004`

### Test Objective

تفکیک رزرو از مراجعه انجام‌شده

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P15-T001` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۵ رزرو (۲ `confirmed`, ۱ `completed`, ۱ `cancelled`, ۱ `reminder_only`)

### Given

۵ رزرو (۲ `confirmed`, ۱ `completed`, ۱ `cancelled`, ۱ `reminder_only`)

### When

`getKpis()`

### Then

نوبت فعال=`3`، انجام‌شده=`1`، لغو=`1`، یادآوری حذف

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

---

## مورد آزمون 2: `TEST-P15-T001-02`

### Test ID

`TEST-P15-T001-02`

### Related Task

[`P15-T001`](../tasks/P15-T001.md) — پیاده‌سازی سرویس شاخص‌های کلان داشبورد (`AdminDashboardService` — ۱ تا ۱۳)

### Related Requirement

`FR-004`

### Test Objective

شمارش متمایز مراجعین (۱ مشتری با ۲ ویزیت در امروز)

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P15-T001` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مشتری A با ۲ حیوان و ۲ ویزیت امروز

### Given

مشتری A با ۲ حیوان و ۲ ویزیت امروز

### When

`getKpis()`

### Then

مراجعین امروز=`1`، مراجعات انجام‌شده=`2`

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

---

## مورد آزمون 3: `TEST-P15-T001-03`

### Test ID

`TEST-P15-T001-03`

### Related Task

[`P15-T001`](../tasks/P15-T001.md) — پیاده‌سازی سرویس شاخص‌های کلان داشبورد (`AdminDashboardService` — ۱ تا ۱۳)

### Related Requirement

`FR-004`

### Test Objective

دقت هر ۷ فیلتر زمانی شمسی

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P15-T001` و پیاده‌سازی قابلیت مرتبط.

### Test Data

داده‌های دیروز، امروز، هفته پیش، ماه پیش

### Given

داده‌های دیروز، امروز، هفته پیش، ماه پیش

### When

تست ۷ فیلتر

### Then

شمارش دقیق در هر فیلتر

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
