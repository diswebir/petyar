# مشخصات تست‌های تسک `P04-T008`

**فاز:** `P04` — زیرساخت پروژه و اثبات نصب cPanel (Foundation & Installation Proof)  
**تسک مرتبط:** [`P04-T008`](../tasks/P04-T008.md) — پیاده‌سازی `SequenceCodeGenerator` و `NotificationService`  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P04-T008-01`

### Test ID

`TEST-P04-T008-01`

### Related Task

[`P04-T008`](../tasks/P04-T008.md) — پیاده‌سازی `SequenceCodeGenerator` و `NotificationService`

### Related Requirement

`FR-001`, `FR-002`, `FR-014`, `FR-031`

### Test Objective

تولید کد متوالی `CUS-1405-00001/00002`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P04-T008` و پیاده‌سازی قابلیت مرتبط.

### Test Data

جدول خالی

### Given

جدول خالی

### When

۲ فراخوانی

### Then

کدهای متوالی یکتا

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

## مورد آزمون 2: `TEST-P04-T008-02`

### Test ID

`TEST-P04-T008-02`

### Related Task

[`P04-T008`](../tasks/P04-T008.md) — پیاده‌سازی `SequenceCodeGenerator` و `NotificationService`

### Related Requirement

`FR-001`, `FR-002`, `FR-014`, `FR-031`

### Test Objective

ایجاد و خواندن اعلان

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P04-T008` و پیاده‌سازی قابلیت مرتبط.

### Test Data

کاربر تستی

### Given

کاربر تستی

### When

`notify` ثم `markAllAsRead`

### Then

`unreadCount` از ۱ به ۰

### Expected Database State

`read_at` پر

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

## مورد آزمون 3: `TEST-P04-T008-03`

### Test ID

`TEST-P04-T008-03`

### Related Task

[`P04-T008`](../tasks/P04-T008.md) — پیاده‌سازی `SequenceCodeGenerator` و `NotificationService`

### Related Requirement

`FR-001`, `FR-002`, `FR-014`, `FR-031`

### Test Objective

منع تغییر اعلان دیگران

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P04-T008` و پیاده‌سازی قابلیت مرتبط.

### Test Data

کاربر A و B

### Given

کاربر A و B

### When

A اعلان B را بخواند

### Then

`403`/`404`

### Expected Database State

بدون تغییر

### Expected UI State

ندارد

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
