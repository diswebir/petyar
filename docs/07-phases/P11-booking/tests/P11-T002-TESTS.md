# مشخصات تست‌های تسک `P11-T002`

**فاز:** `P11` — موتور رزرواسیون ضد تداخل (Booking Engine)  
**تسک مرتبط:** [`P11-T002`](../tasks/P11-T002.md) — پیاده‌سازی Enum وضعیت‌ها و ماشین وضعیت (`AppointmentStateMachine`)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P11-T002-01`

### Test ID

`TEST-P11-T002-01`

### Related Task

[`P11-T002`](../tasks/P11-T002.md) — پیاده‌سازی Enum وضعیت‌ها و ماشین وضعیت (`AppointmentStateMachine`)

### Related Requirement

`FR-015`

### Test Objective

رد گذار از وضعیت نهایی `completed -> cancelled`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P11-T002` و پیاده‌سازی قابلیت مرتبط.

### Test Data

نوبت `completed`

### Given

نوبت `completed`

### When

`transition(cancelled)`

### Then

پرتاب استثنای `422`

### Expected Database State

بدون تغییر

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

## مورد آزمون 2: `TEST-P11-T002-02`

### Test ID

`TEST-P11-T002-02`

### Related Task

[`P11-T002`](../tasks/P11-T002.md) — پیاده‌سازی Enum وضعیت‌ها و ماشین وضعیت (`AppointmentStateMachine`)

### Related Requirement

`FR-015`

### Test Objective

رد `pending -> completed` بدون تأیید/شروع

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P11-T002` و پیاده‌سازی قابلیت مرتبط.

### Test Data

نوبت `pending`

### Given

نوبت `pending`

### When

`transition(completed)`

### Then

پرتاب `422`

### Expected Database State

بدون تغییر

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

## مورد آزمون 3: `TEST-P11-T002-03`

### Test ID

`TEST-P11-T002-03`

### Related Task

[`P11-T002`](../tasks/P11-T002.md) — پیاده‌سازی Enum وضعیت‌ها و ماشین وضعیت (`AppointmentStateMachine`)

### Related Requirement

`FR-015`

### Test Objective

ثبت خودکار `appointment_status_history` در گذار مجاز

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P11-T002` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`pending -> confirmed`

### Given

`pending -> confirmed`

### When

`transition()`

### Then

تغییر وضعیت + ۱ ردیف تاریخچه

### Expected Database State

۱ ردیف تاریخچه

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
