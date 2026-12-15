# مشخصات تست‌های تسک `P18-T001`

**فاز:** `P18` — پشتیبان‌گیری خودکار، رمزنگاری و پیام‌رسان‌ها (Backup & Integrations)  
**تسک مرتبط:** [`P18-T001`](../tasks/P18-T001.md) — ایجاد Migrationها و مدل‌های `backup_records` و `backup_deliveries`  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P18-T001-01`

### Test ID

`TEST-P18-T001-01`

### Related Task

[`P18-T001`](../tasks/P18-T001.md) — ایجاد Migrationها و مدل‌های `backup_records` و `backup_deliveries`

### Related Requirement

`FR-027`

### Test Objective

درج و حذف آبشاری `backup_deliveries`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P18-T001` و پیاده‌سازی قابلیت مرتبط.

### Test Data

بکاپ با ۲ ارسال

### Given

بکاپ با ۲ ارسال

### When

حذف فیزیکی بکاپ

### Then

حذف ۲ ارسال

### Expected Database State

۰ ارسال

### Expected UI State

ندارد

### Test Type

`Database`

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

## مورد آزمون 2: `TEST-P18-T001-02`

### Test ID

`TEST-P18-T001-02`

### Related Task

[`P18-T001`](../tasks/P18-T001.md) — ایجاد Migrationها و مدل‌های `backup_records` و `backup_deliveries`

### Related Requirement

`FR-027`

### Test Objective

پشتیبانی `pre_restore` در `trigger_type`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P18-T001` و پیاده‌سازی قابلیت مرتبط.

### Test Data

درج `pre_restore`

### Given

درج `pre_restore`

### When

بررسی

### Then

موفق

### Expected Database State

۱ ردیف

### Expected UI State

ندارد

### Test Type

`Database`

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

## مورد آزمون 3: `TEST-P18-T001-03`

### Test ID

`TEST-P18-T001-03`

### Related Task

[`P18-T001`](../tasks/P18-T001.md) — ایجاد Migrationها و مدل‌های `backup_records` و `backup_deliveries`

### Related Requirement

`FR-027`

### Test Objective

rollback تمیز `000013`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P18-T001` و پیاده‌سازی قابلیت مرتبط.

### Test Data

اجراشده

### Given

اجراشده

### When

rollback

### Then

بدون خطا

### Expected Database State

حذف ۲ جدول

### Expected UI State

ندارد

### Test Type

`Database`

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
