# مشخصات تست‌های تسک `P04-T004`

**فاز:** `P04` — زیرساخت پروژه و اثبات نصب cPanel (Foundation & Installation Proof)  
**تسک مرتبط:** [`P04-T004`](../tasks/P04-T004.md) — پیاده‌سازی ۴ Layout پایه و ۲۳ کامپوننت Blade  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P04-T004-01`

### Test ID

`TEST-P04-T004-01`

### Related Task

[`P04-T004`](../tasks/P04-T004.md) — پیاده‌سازی ۴ Layout پایه و ۲۳ کامپوننت Blade

### Related Requirement

`NFR-007`, `NFR-008`, `NFR-009`

### Test Objective

رندر `dir="rtl" lang="fa"`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P04-T004` و پیاده‌سازی قابلیت مرتبط.

### Test Data

رندر Layout

### Given

رندر Layout

### When

بررسی HTML

### Then

`dir="rtl"` و `lang="fa"`

### Expected Database State

ندارد

### Expected UI State

چیدمان RTL

### Test Type

`UI`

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

## مورد آزمون 2: `TEST-P04-T004-02`

### Test ID

`TEST-P04-T004-02`

### Related Task

[`P04-T004`](../tasks/P04-T004.md) — پیاده‌سازی ۴ Layout پایه و ۲۳ کامپوننت Blade

### Related Requirement

`NFR-007`, `NFR-008`, `NFR-009`

### Test Objective

ویژگی ARIA روی `x-modal`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P04-T004` و پیاده‌سازی قابلیت مرتبط.

### Test Data

رندر Modal

### Given

رندر Modal

### When

بررسی HTML

### Then

`role="dialog"` و `aria-modal="true"`

### Expected Database State

ندارد

### Expected UI State

Focus Trap

### Test Type

`UI`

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

## مورد آزمون 3: `TEST-P04-T004-03`

### Test ID

`TEST-P04-T004-03`

### Related Task

[`P04-T004`](../tasks/P04-T004.md) — پیاده‌سازی ۴ Layout پایه و ۲۳ کامپوننت Blade

### Related Requirement

`NFR-007`, `NFR-008`, `NFR-009`

### Test Objective

Escape خودکار XSS در `x-alert`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P04-T004` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`<script>x</script>`

### Given

`<script>x</script>`

### When

رندر کامپوننت

### Then

اسکریپت Escape شود

### Expected Database State

ندارد

### Expected UI State

امن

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
