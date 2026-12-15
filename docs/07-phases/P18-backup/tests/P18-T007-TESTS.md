# مشخصات تست‌های تسک `P18-T007`

**فاز:** `P18` — پشتیبان‌گیری خودکار، رمزنگاری و پیام‌رسان‌ها (Backup & Integrations)  
**تسک مرتبط:** [`P18-T007`](../tasks/P18-T007.md) — پیاده‌سازی کلاینت Telegram Bot و Bale Bot و تست اتصال  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P18-T007-01`

### Test ID

`TEST-P18-T007-01`

### Related Task

[`P18-T007`](../tasks/P18-T007.md) — پیاده‌سازی کلاینت Telegram Bot و Bale Bot و تست اتصال

### Related Requirement

`FR-027`, `NFR-003`

### Test Objective

ارسال موفق فایل `.enc` به تلگرام و بله (بدون کلید)

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P18-T007` و پیاده‌سازی قابلیت مرتبط.

### Test Data

کلید بازیابی `MY_SUPER_SECRET_KEY`، بکاپ `1MB`

### Given

کلید بازیابی `MY_SUPER_SECRET_KEY`، بکاپ `1MB`

### When

`deliver()`

### Then

ارسال `.enc`؛ `MY_SUPER_SECRET_KEY` در هیچ بخشی از request نباشد

### Expected Database State

۲ ردیف `sent` با مقصد ماسک‌شده

### Expected UI State

Badge ارسال‌شده

### Test Type

`Integration`

### Execution Method

خودکار (Pest + Http::fake)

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

## مورد آزمون 2: `TEST-P18-T007-02`

### Test ID

`TEST-P18-T007-02`

### Related Task

[`P18-T007`](../tasks/P18-T007.md) — پیاده‌سازی کلاینت Telegram Bot و Bale Bot و تست اتصال

### Related Requirement

`FR-027`, `NFR-003`

### Test Objective

رد ارسال فایل `> 50MB` و حفظ نسخه محلی

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P18-T007` و پیاده‌سازی قابلیت مرتبط.

### Test Data

فایل `55MB`

### Given

فایل `55MB`

### When

`deliver()`

### Then

`status='skipped_size_limit'`، فایل محلی سالم + اعلان مدیر

### Expected Database State

۱ ردیف + اعلان

### Expected UI State

هشدار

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

## مورد آزمون 3: `TEST-P18-T007-03`

### Test ID

`TEST-P18-T007-03`

### Related Task

[`P18-T007`](../tasks/P18-T007.md) — پیاده‌سازی کلاینت Telegram Bot و Bale Bot و تست اتصال

### Related Requirement

`FR-027`, `NFR-003`

### Test Objective

ماسک توکن هنگام خطای شبکه `500`/Timeout

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P18-T007` و پیاده‌سازی قابلیت مرتبط.

### Test Data

خطای شبکه با URL حاوی توکن `999:SECRET`

### Given

خطای شبکه با URL حاوی توکن `999:SECRET`

### When

`deliver()`

### Then

`failed`، فایل محلی سالم، نبود `999:SECRET` در DB/لاگ

### Expected Database State

تمیز

### Expected UI State

اعلان خطا

### Test Type

`Security`

### Execution Method

خودکار (Pest + Http::fake)

### Actual Result

`PENDING` — این تست هنوز اجرا نشده است.

### Status

- [x] `NOT_RUN`
- [ ] `PASSED`
- [ ] `FAILED`
- [ ] `BLOCKED`

### Evidence

`PENDING` — شواهد واقعی اجرا (خروجی CLI، لاگ، اسکرین‌شات یا خروجی اسکریپت بررسی) پس از اجرای تست در اینجا ثبت می‌شود.
