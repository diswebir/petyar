# مشخصات تست‌های تسک `P16-T003`

**فاز:** `P16` — مانیتورینگ، لاگ‌ها و ممیزی (Monitoring & Audit)  
**تسک مرتبط:** [`P16-T003`](../tasks/P16-T003.md) — پیاده‌سازی سرویس روند فعالیت مجزای پزشکان و مشتریان  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P16-T003-01`

### Test ID

`TEST-P16-T003-01`

### Related Task

[`P16-T003`](../tasks/P16-T003.md) — پیاده‌سازی سرویس روند فعالیت مجزای پزشکان و مشتریان

### Related Requirement

`FR-005`

### Test Objective

تفکیک فعالیت پزشکان از مشتریان

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P16-T003` و پیاده‌سازی قابلیت مرتبط.

### Test Data

لاگ‌های ۲ پزشک و ۳ مشتری

### Given

لاگ‌های ۲ پزشک و ۳ مشتری

### When

`forRole('doctor')`

### Then

صفر رکورد مشتری یا مدیر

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

## مورد آزمون 2: `TEST-P16-T003-02`

### Test ID

`TEST-P16-T003-02`

### Related Task

[`P16-T003`](../tasks/P16-T003.md) — پیاده‌سازی سرویس روند فعالیت مجزای پزشکان و مشتریان

### Related Requirement

`FR-005`

### Test Objective

تایم‌لاین یک مشتری مشخص

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P16-T003` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مشتری A

### Given

مشتری A

### When

`timelineForUser(A)`

### Then

ورود، افزودن حیوان و رزرو A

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

## مورد آزمون 3: `TEST-P16-T003-03`

### Test ID

`TEST-P16-T003-03`

### Related Task

[`P16-T003`](../tasks/P16-T003.md) — پیاده‌سازی سرویس روند فعالیت مجزای پزشکان و مشتریان

### Related Requirement

`FR-005`

### Test Objective

آمار تجمیعی عملیات پزشک

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P16-T003` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۵ تأیید، ۲ رد

### Given

۵ تأیید، ۲ رد

### When

`summaryForActor(DrA)`

### Then

`confirmed=5, rejected=2`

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
