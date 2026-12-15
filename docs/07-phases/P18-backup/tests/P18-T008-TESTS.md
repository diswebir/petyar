# مشخصات تست‌های تسک `P18-T008`

**فاز:** `P18` — پشتیبان‌گیری خودکار، رمزنگاری و پیام‌رسان‌ها (Backup & Integrations)  
**تسک مرتبط:** [`P18-T008`](../tasks/P18-T008.md) — پیاده‌سازی سرویس بازیابی ایمن (`RestoreService`) با Pre-Restore Snapshot  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P18-T008-01`

### Test ID

`TEST-P18-T008-01`

### Related Task

[`P18-T008`](../tasks/P18-T008.md) — پیاده‌سازی سرویس بازیابی ایمن (`RestoreService`) با Pre-Restore Snapshot

### Related Requirement

`FR-027`, `NFR-010`

### Test Objective

بکاپ کامل → تغییر/حذف داده → بازیابی موفق

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P18-T008` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مشتری «مریم» + فایل خصوصی

### Given

مشتری «مریم» + فایل خصوصی

### When

بکاپ → حذف «مریم» و افزودن «تستی» → Restore

### Then

«مریم» و فایلش برگردند، «تستی» حذف شود، `pre_restore` ساخته شده باشد

### Expected Database State

داده دقیقاً بازگردانی‌شده

### Expected UI State

خروج از ۵۰۳

### Test Type

`Restore`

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

## مورد آزمون 2: `TEST-P18-T008-02`

### Test ID

`TEST-P18-T008-02`

### Related Task

[`P18-T008`](../tasks/P18-T008.md) — پیاده‌سازی سرویس بازیابی ایمن (`RestoreService`) با Pre-Restore Snapshot

### Related Requirement

`FR-027`, `NFR-010`

### Test Objective

بازیابی بکاپ رمزنگاری‌شده `.enc`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P18-T008` و پیاده‌سازی قابلیت مرتبط.

### Test Data

بکاپ `.enc` با کلید معتبر

### Given

بکاپ `.enc` با کلید معتبر

### When

Restore با کلید

### Then

بازگردانی کامل

### Expected Database State

سالم

### Expected UI State

موفق

### Test Type

`Restore`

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

## مورد آزمون 3: `TEST-P18-T008-03`

### Test ID

`TEST-P18-T008-03`

### Related Task

[`P18-T008`](../tasks/P18-T008.md) — پیاده‌سازی سرویس بازیابی ایمن (`RestoreService`) با Pre-Restore Snapshot

### Related Requirement

`FR-027`, `NFR-010`

### Test Objective

رد فایل خراب پیش از تغییر DB

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P18-T008` و پیاده‌سازی قابلیت مرتبط.

### Test Data

فایل ZIP دست‌کاری‌شده

### Given

فایل ZIP دست‌کاری‌شده

### When

Restore

### Then

پرتاب خطا، DB دست‌نخورده و خروج از Maintenance Mode

### Expected Database State

دیتابیس فعلی سالم

### Expected UI State

خطا

### Test Type

`Restore`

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
