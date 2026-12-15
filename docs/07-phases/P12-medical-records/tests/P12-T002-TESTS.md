# مشخصات تست‌های تسک `P12-T002`

**فاز:** `P12` — پرونده پزشکی غیرقابل بازنویسی (Medical Records)  
**تسک مرتبط:** [`P12-T002`](../tasks/P12-T002.md) — پیاده‌سازی Policy پرونده پزشکی و ویزیت (با `FULL` / `SELF_READ_ONLY` / مشتری)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P12-T002-01`

### Test ID

`TEST-P12-T002-01`

### Related Task

[`P12-T002`](../tasks/P12-T002.md) — پیاده‌سازی Policy پرونده پزشکی و ویزیت (با `FULL` / `SELF_READ_ONLY` / مشتری)

### Related Requirement

`FR-003`, `FR-007`, `FR-029`, `NFR-001`

### Test Objective

فیلتر `internal_doctor_note` در نمای مشتری

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P12-T002` و پیاده‌سازی قابلیت مرتبط.

### Test Data

ویزیت با `internal_doctor_note='محرمانه'`

### Given

ویزیت با `internal_doctor_note='محرمانه'`

### When

تبدیل به `CustomerVisitDTO`

### Then

نبود کلید یا متن «محرمانه»

### Expected Database State

ندارد

### Expected UI State

ندارد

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

## مورد آزمون 2: `TEST-P12-T002-02`

### Test ID

`TEST-P12-T002-02`

### Related Task

[`P12-T002`](../tasks/P12-T002.md) — پیاده‌سازی Policy پرونده پزشکی و ویزیت (با `FULL` / `SELF_READ_ONLY` / مشتری)

### Related Requirement

`FR-003`, `FR-007`, `FR-029`, `NFR-001`

### Test Objective

پزشک قبلی فقط ویزیت خودش را می‌بیند

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P12-T002` و پیاده‌سازی قابلیت مرتبط.

### Test Data

ویزیت ۱ از `DrA` (قبلی)، ویزیت ۲ از `DrB` (جدید)

### Given

ویزیت ۱ از `DrA` (قبلی)، ویزیت ۲ از `DrB` (جدید)

### When

`VisitPolicy::view` برای `DrA`

### Then

ویزیت ۱ `true`، ویزیت ۲ `false`

### Expected Database State

ندارد

### Expected UI State

حالت Read-Only

### Test Type

`Permission`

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

## مورد آزمون 3: `TEST-P12-T002-03`

### Test ID

`TEST-P12-T002-03`

### Related Task

[`P12-T002`](../tasks/P12-T002.md) — پیاده‌سازی Policy پرونده پزشکی و ویزیت (با `FULL` / `SELF_READ_ONLY` / مشتری)

### Related Requirement

`FR-003`, `FR-007`, `FR-029`, `NFR-001`

### Test Objective

پزشک قبلی اجازه ایجاد ویزیت جدید ندارد

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P12-T002` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`DrA` قبلی

### Given

`DrA` قبلی

### When

`MedicalRecordPolicy::create`

### Then

`false`

### Expected Database State

ندارد

### Expected UI State

دکمه مخفی

### Test Type

`Permission`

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
