# مشخصات تست‌های تسک `P16-T002`

**فاز:** `P16` — مانیتورینگ، لاگ‌ها و ممیزی (Monitoring & Audit)  
**تسک مرتبط:** [`P16-T002`](../tasks/P16-T002.md) — پیاده‌سازی سرویس کوئری `audit_logs` و محاسبه Diff خوانای قبل/بعد  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P16-T002-01`

### Test ID

`TEST-P16-T002-01`

### Related Task

[`P16-T002`](../tasks/P16-T002.md) — پیاده‌سازی سرویس کوئری `audit_logs` و محاسبه Diff خوانای قبل/بعد

### Related Requirement

`FR-005`

### Test Objective

تولید Diff فقط برای فیلدهای تغییریافته

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P16-T002` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`old={a:1,b:2}, new={a:1,b:3}`

### Given

`old={a:1,b:2}, new={a:1,b:3}`

### When

`format()`

### Then

فقط ردیف `b: 2 -> 3`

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

## مورد آزمون 2: `TEST-P16-T002-02`

### Test ID

`TEST-P16-T002-02`

### Related Task

[`P16-T002`](../tasks/P16-T002.md) — پیاده‌سازی سرویس کوئری `audit_logs` و محاسبه Diff خوانای قبل/بعد

### Related Requirement

`FR-005`

### Test Objective

دفاع در عمق روی کلید `password`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P16-T002` و پیاده‌سازی قابلیت مرتبط.

### Test Data

ورودی خام حاوی `password`

### Given

ورودی خام حاوی `password`

### When

`format()`

### Then

`[REDACTED]`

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

## مورد آزمون 3: `TEST-P16-T002-03`

### Test ID

`TEST-P16-T002-03`

### Related Task

[`P16-T002`](../tasks/P16-T002.md) — پیاده‌سازی سرویس کوئری `audit_logs` و محاسبه Diff خوانای قبل/بعد

### Related Requirement

`FR-005`

### Test Objective

فیلتر ممیزی بر اساس `event` و `actor`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P16-T002` و پیاده‌سازی قابلیت مرتبط.

### Test Data

ممیزی‌های متعدد

### Given

ممیزی‌های متعدد

### When

فیلتر

### Then

نتیجه دقیق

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
