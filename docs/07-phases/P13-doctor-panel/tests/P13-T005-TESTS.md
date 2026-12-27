# مشخصات تست‌های تسک `P13-T005`

**فاز:** `P13` — پنل اختصاصی پزشک (Doctor Panel)  
**تسک مرتبط:** [`P13-T005`](../tasks/P13-T005.md) — پیاده‌سازی صفحه مشتریان اختصاص‌یافته به پزشک (`DOC-05`)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P13-T005-01`

### Test ID

`TEST-P13-T005-01`

### Related Task

[`P13-T005`](../tasks/P13-T005.md) — پیاده‌سازی صفحه مشتریان اختصاص‌یافته به پزشک (`DOC-05`)

### Related Requirement

`FR-006`, `FR-007`

### Test Objective

عدم نمایش مشتری منتقل‌شده به پزشک دیگر

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P13-T005` و پیاده‌سازی قابلیت مرتبط.

### Test Data

انتقال مشتری از A به B

### Given

انتقال مشتری از A به B

### When

`DrA` در `/doctor/customers`

### Then

غایب باشد

### Expected Database State

ندارد

### Expected UI State

لیست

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

## مورد آزمون 2: `TEST-P13-T005-02`

### Test ID

`TEST-P13-T005-02`

### Related Task

[`P13-T005`](../tasks/P13-T005.md) — پیاده‌سازی صفحه مشتریان اختصاص‌یافته به پزشک (`DOC-05`)

### Related Requirement

`FR-006`, `FR-007`

### Test Objective

نمایش فقط یادداشت `visible_to_doctor=1`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P13-T005` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۲ یادداشت (۱ داخلی، ۱ مجاز)

### Given

۲ یادداشت (۱ داخلی، ۱ مجاز)

### When

مشاهده مشتری

### Then

فقط یادداشت مجاز در HTML

### Expected Database State

ندارد

### Expected UI State

کارت یادداشت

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

---

## مورد آزمون 3: `TEST-P13-T005-03`

### Test ID

`TEST-P13-T005-03`

### Related Task

[`P13-T005`](../tasks/P13-T005.md) — پیاده‌سازی صفحه مشتریان اختصاص‌یافته به پزشک (`DOC-05`)

### Related Requirement

`FR-006`, `FR-007`

### Test Objective

جست‌وجو با نام و موبایل

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P13-T005` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۵ مشتری

### Given

۵ مشتری

### When

`?q=کریمی`

### Then

۱ ردیف

### Expected Database State

ندارد

### Expected UI State

لیست فیلترشده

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
