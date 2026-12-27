# مشخصات تست‌های تسک `P18-T005`

**فاز:** `P18` — پشتیبان‌گیری خودکار، رمزنگاری و پیام‌رسان‌ها (Backup & Integrations)  
**تسک مرتبط:** [`P18-T005`](../tasks/P18-T005.md) — پیاده‌سازی `BackupService` (دستی/خودکار) و سیاست نگهداری (`BackupRetentionService`)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P18-T005-01`

### Test ID

`TEST-P18-T005-01`

### Related Task

[`P18-T005`](../tasks/P18-T005.md) — پیاده‌سازی `BackupService` (دستی/خودکار) و سیاست نگهداری (`BackupRetentionService`)

### Related Requirement

`FR-027`, `FR-005`

### Test Objective

اجرای موفق بکاپ دستی و ثبت `SHA-256` و لاگ

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P18-T005` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مدیر

### Given

مدیر

### When

`BackupService::run(manual)`

### Then

`status='completed'`، حجم و هش پر، لاگ `backup`

### Expected Database State

۱ ردیف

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

---

## مورد آزمون 2: `TEST-P18-T005-02`

### Test ID

`TEST-P18-T005-02`

### Related Task

[`P18-T005`](../tasks/P18-T005.md) — پیاده‌سازی `BackupService` (دستی/خودکار) و سیاست نگهداری (`BackupRetentionService`)

### Related Requirement

`FR-027`, `FR-005`

### Test Objective

اعمال سیاست نگهداری `retention_count=2`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P18-T005` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۳ بکاپ موفق متوالی

### Given

۳ بکاپ موفق متوالی

### When

`prune()`

### Then

قدیمی‌ترین `pruned` و فایلش حذف؛ ۲ جدید باقی

### Expected Database State

۲ completed + ۱ pruned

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

## مورد آزمون 3: `TEST-P18-T005-03`

### Test ID

`TEST-P18-T005-03`

### Related Task

[`P18-T005`](../tasks/P18-T005.md) — پیاده‌سازی `BackupService` (دستی/خودکار) و سیاست نگهداری (`BackupRetentionService`)

### Related Requirement

`FR-027`, `FR-005`

### Test Objective

حفظ نسخه‌های قبلی در شکست بکاپ جدید

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P18-T005` و پیاده‌سازی قابلیت مرتبط.

### Test Data

خطای دیسک شبیه‌سازی‌شده

### Given

خطای دیسک شبیه‌سازی‌شده

### When

`run()`

### Then

رکورد جدید `failed`؛ نسخه قبلی سالم

### Expected Database State

۱ completed + ۱ failed

### Expected UI State

اعلان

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
