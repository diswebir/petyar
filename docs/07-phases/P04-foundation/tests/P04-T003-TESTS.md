# مشخصات تست‌های تسک `P04-T003`

**فاز:** `P04` — زیرساخت پروژه و اثبات نصب cPanel (Foundation & Installation Proof)  
**تسک مرتبط:** [`P04-T003`](../tasks/P04-T003.md) — راه‌اندازی Vite، Tailwind CSS (RTL)، Alpine.js و Assetهای Self-Hosted  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P04-T003-01`

### Test ID

`TEST-P04-T003-01`

### Related Task

[`P04-T003`](../tasks/P04-T003.md) — راه‌اندازی Vite، Tailwind CSS (RTL)، Alpine.js و Assetهای Self-Hosted

### Related Requirement

`NFR-007`, `NFR-009`, `NFR-014`

### Test Objective

تولید `manifest.json`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P04-T003` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`npm install`

### Given

`npm install`

### When

`npm run build`

### Then

خروجی `0` و وجود مانیفست

### Expected Database State

ندارد

### Expected UI State

ندارد

### Test Type

`Integration`

### Execution Method

خودکار (CLI)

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

## مورد آزمون 2: `TEST-P04-T003-02`

### Test ID

`TEST-P04-T003-02`

### Related Task

[`P04-T003`](../tasks/P04-T003.md) — راه‌اندازی Vite، Tailwind CSS (RTL)، Alpine.js و Assetهای Self-Hosted

### Related Requirement

`NFR-007`, `NFR-009`, `NFR-014`

### Test Objective

صفر لینک CDN خارجی

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P04-T003` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`public/build/assets/*`

### Given

`public/build/assets/*`

### When

جست‌وجوی `googleapis|jsdelivr|unpkg`

### Then

۰ تطابق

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

## مورد آزمون 3: `TEST-P04-T003-03`

### Test ID

`TEST-P04-T003-03`

### Related Task

[`P04-T003`](../tasks/P04-T003.md) — راه‌اندازی Vite، Tailwind CSS (RTL)، Alpine.js و Assetهای Self-Hosted

### Related Requirement

`NFR-007`, `NFR-009`, `NFR-014`

### Test Objective

وجود فونت `Vazirmatn`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P04-T003` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`public/fonts/`

### Given

`public/fonts/`

### When

بررسی حجم WOFF2

### Then

حجم > `50KB`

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
