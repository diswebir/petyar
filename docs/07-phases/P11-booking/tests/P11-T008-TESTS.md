# مشخصات تست‌های تسک `P11-T008`

**فاز:** `P11` — موتور رزرواسیون ضد تداخل (Booking Engine)  
**تسک مرتبط:** [`P11-T008`](../tasks/P11-T008.md) — پیاده‌سازی تأیید، رد، شروع و عدم حضور نوبت (پزشک/مدیر)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P11-T008-01`

### Test ID

`TEST-P11-T008-01`

### Related Task

[`P11-T008`](../tasks/P11-T008.md) — پیاده‌سازی تأیید، رد، شروع و عدم حضور نوبت (پزشک/مدیر)

### Related Requirement

`FR-016`, `FR-015`

### Test Objective

تأیید نوبت توسط پزشک و اعلان مشتری

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P11-T008` و پیاده‌سازی قابلیت مرتبط.

### Test Data

نوبت `pending` پزشک A

### Given

نوبت `pending` پزشک A

### When

POST confirm

### Then

وضعیت `confirmed` + اعلان

### Expected Database State

تاریخچه ثبت

### Expected UI State

Badge آبی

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

## مورد آزمون 2: `TEST-P11-T008-02`

### Test ID

`TEST-P11-T008-02`

### Related Task

[`P11-T008`](../tasks/P11-T008.md) — پیاده‌سازی تأیید، رد، شروع و عدم حضور نوبت (پزشک/مدیر)

### Related Requirement

`FR-016`, `FR-015`

### Test Objective

رد نوبت بدون دلیل → `422`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P11-T008` و پیاده‌سازی قابلیت مرتبط.

### Test Data

نوبت `pending`

### Given

نوبت `pending`

### When

POST reject بدون `reason`

### Then

`422`

### Expected Database State

`pending` بماند

### Expected UI State

خطای فیلد

### Test Type

`Validation`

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

## مورد آزمون 3: `TEST-P11-T008-03`

### Test ID

`TEST-P11-T008-03`

### Related Task

[`P11-T008`](../tasks/P11-T008.md) — پیاده‌سازی تأیید، رد، شروع و عدم حضور نوبت (پزشک/مدیر)

### Related Requirement

`FR-016`, `FR-015`

### Test Objective

رد نوبت با دلیل و آزادسازی فوری اسلات

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P11-T008` و پیاده‌سازی قابلیت مرتبط.

### Test Data

نوبت `pending`

### Given

نوبت `pending`

### When

POST reject با دلیل

### Then

وضعیت `rejected` و اسلات آزاد

### Expected Database State

تاریخچه + دلیل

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
