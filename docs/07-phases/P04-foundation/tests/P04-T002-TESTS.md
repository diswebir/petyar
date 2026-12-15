# مشخصات تست‌های تسک `P04-T002`

**فاز:** `P04` — زیرساخت پروژه و اثبات نصب cPanel (Foundation & Installation Proof)  
**تسک مرتبط:** [`P04-T002`](../tasks/P04-T002.md) — پیکربندی محیط، `database` session/cache و منطقه زمانی پایه  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P04-T002-01`

### Test ID

`TEST-P04-T002-01`

### Related Task

[`P04-T002`](../tasks/P04-T002.md) — پیکربندی محیط، `database` session/cache و منطقه زمانی پایه

### Related Requirement

`NFR-004`, `NFR-007`

### Test Objective

صحت درایورهای Session و Cache

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P04-T002` و پیاده‌سازی قابلیت مرتبط.

### Test Data

بوت برنامه

### Given

بوت برنامه

### When

بررسی config

### Then

هر دو `database`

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

## مورد آزمون 2: `TEST-P04-T002-02`

### Test ID

`TEST-P04-T002-02`

### Related Task

[`P04-T002`](../tasks/P04-T002.md) — پیکربندی محیط، `database` session/cache و منطقه زمانی پایه

### Related Requirement

`NFR-004`, `NFR-007`

### Test Objective

کارکرد `Cache::lock` بدون Redis

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P04-T002` و پیاده‌سازی قابلیت مرتبط.

### Test Data

DB آماده

### Given

DB آماده

### When

گرفتن قفل هم‌زمان

### Then

قفل دوم رد شود

### Expected Database State

ردیف در `cache_locks`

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

## مورد آزمون 3: `TEST-P04-T002-03`

### Test ID

`TEST-P04-T002-03`

### Related Task

[`P04-T002`](../tasks/P04-T002.md) — پیکربندی محیط، `database` session/cache و منطقه زمانی پایه

### Related Requirement

`NFR-004`, `NFR-007`

### Test Objective

تنظیم `locale=fa` و `timezone=UTC`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P04-T002` و پیاده‌سازی قابلیت مرتبط.

### Test Data

بوت برنامه

### Given

بوت برنامه

### When

بررسی config

### Then

`fa` و `UTC`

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
