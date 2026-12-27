# مشخصات تست‌های تسک `P04-T009`

**فاز:** `P04` — زیرساخت پروژه و اثبات نصب cPanel (Foundation & Installation Proof)  
**تسک مرتبط:** [`P04-T009`](../tasks/P04-T009.md) — اثبات اولیه نصب دوپوشه‌ای cPanel (Proof of Concept)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P04-T009-01`

### Test ID

`TEST-P04-T009-01`

### Related Task

[`P04-T009`](../tasks/P04-T009.md) — اثبات اولیه نصب دوپوشه‌ای cPanel (Proof of Concept)

### Related Requirement

`FR-033`, `NFR-004`

### Test Objective

بوت در ساختار دوپوشه‌ای

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P04-T009` و پیاده‌سازی قابلیت مرتبط.

### Test Data

ZIP استخراج‌شده

### Given

ZIP استخراج‌شده

### When

درخواست HTTP

### Then

`200`/`302`

### Expected Database State

ندارد

### Expected UI State

صفحه ورود/نصب

### Test Type

`Installation`

### Execution Method

خودکار (Script)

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

## مورد آزمون 2: `TEST-P04-T009-02`

### Test ID

`TEST-P04-T009-02`

### Related Task

[`P04-T009`](../tasks/P04-T009.md) — اثبات اولیه نصب دوپوشه‌ای cPanel (Proof of Concept)

### Related Requirement

`FR-033`, `NFR-004`

### Test Objective

عدم وابستگی به `exec`/`symlink`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P04-T009` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`disable_functions` فعال

### Given

`disable_functions` فعال

### When

اجرا و آپلود

### Then

بدون Fatal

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

## مورد آزمون 3: `TEST-P04-T009-03`

### Test ID

`TEST-P04-T009-03`

### Related Task

[`P04-T009`](../tasks/P04-T009.md) — اثبات اولیه نصب دوپوشه‌ای cPanel (Proof of Concept)

### Related Requirement

`FR-033`, `NFR-004`

### Test Objective

عدم دسترس‌پذیری `.env`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P04-T009` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`.env` در `petyar_core/`

### Given

`.env` در `petyar_core/`

### When

`GET /.env`

### Then

`403`/`404`

### Expected Database State

ندارد

### Expected UI State

ندارد

### Test Type

`Security`

### Execution Method

خودکار (HTTP)

### Actual Result

`PENDING` — این تست هنوز اجرا نشده است.

### Status

- [x] `NOT_RUN`
- [ ] `PASSED`
- [ ] `FAILED`
- [ ] `BLOCKED`

### Evidence

`PENDING` — شواهد واقعی اجرا (خروجی CLI، لاگ، اسکرین‌شات یا خروجی اسکریپت بررسی) پس از اجرای تست در اینجا ثبت می‌شود.
