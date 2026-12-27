# مشخصات تست‌های تسک `P16-T006`

**فاز:** `P16` — مانیتورینگ، لاگ‌ها و ممیزی (Monitoring & Audit)  
**تسک مرتبط:** [`P16-T006`](../tasks/P16-T006.md) — تکمیل اتصال لاگ‌گذاری تمام ماژول‌های `P07` تا `P12` و تست ممیزی پوشش  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P16-T006-01`

### Test ID

`TEST-P16-T006-01`

### Related Task

[`P16-T006`](../tasks/P16-T006.md) — تکمیل اتصال لاگ‌گذاری تمام ماژول‌های `P07` تا `P12` و تست ممیزی پوشش

### Related Requirement

`FR-005`, `NFR-012`

### Test Objective

پوشش ۱۰ رویداد مهم `FR-005`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P16-T006` و پیاده‌سازی قابلیت مرتبط.

### Test Data

اجرای هر ۱۰ عملیات

### Given

اجرای هر ۱۰ عملیات

### When

بررسی `activity_logs`/`audit_logs`

### Then

هر ۱۰ رویداد موجود با کانال صحیح

### Expected Database State

≥ ۱۰ ردیف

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

## مورد آزمون 2: `TEST-P16-T006-02`

### Test ID

`TEST-P16-T006-02`

### Related Task

[`P16-T006`](../tasks/P16-T006.md) — تکمیل اتصال لاگ‌گذاری تمام ماژول‌های `P07` تا `P12` و تست ممیزی پوشش

### Related Requirement

`FR-005`, `NFR-012`

### Test Objective

اسکن کامل لاگ‌ها برای نبود داده حساس

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P16-T006` و پیاده‌سازی قابلیت مرتبط.

### Test Data

اجرای سناریوی کامل با رمز/توکن/یادداشت پزشکی

### Given

اجرای سناریوی کامل با رمز/توکن/یادداشت پزشکی

### When

`SELECT * FROM activity_logs`

### Then

۰ تطابق با رشته‌های حساس

### Expected Database State

تمیز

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

## مورد آزمون 3: `TEST-P16-T006-03`

### Test ID

`TEST-P16-T006-03`

### Related Task

[`P16-T006`](../tasks/P16-T006.md) — تکمیل اتصال لاگ‌گذاری تمام ماژول‌های `P07` تا `P12` و تست ممیزی پوشش

### Related Requirement

`FR-005`, `NFR-012`

### Test Objective

ثبت خطای `500` در کانال `error` با `correlation_id`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P16-T006` و پیاده‌سازی قابلیت مرتبط.

### Test Data

بروز خطای غیرمنتظره

### Given

بروز خطای غیرمنتظره

### When

بررسی پاسخ و DB

### Then

`correlation_id` پاسخ با DB یکسان

### Expected Database State

۱ ردیف `error`

### Expected UI State

صفحه ۵۰۰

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
