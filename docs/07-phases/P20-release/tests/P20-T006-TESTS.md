# مشخصات تست‌های تسک `P20-T006`

**فاز:** `P20` — نصب‌کننده تحت وب و انتشار نهایی (Installer & Production Release)  
**تسک مرتبط:** [`P20-T006`](../tasks/P20-T006.md) — تکمیل اسکریپت بیلد و تولید `dist/Veterinary-Management-v1.0.0-cPanel.zip`  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P20-T006-01`

### Test ID

`TEST-P20-T006-01`

### Related Task

[`P20-T006`](../tasks/P20-T006.md) — تکمیل اسکریپت بیلد و تولید `dist/Veterinary-Management-v1.0.0-cPanel.zip`

### Related Requirement

`FR-033`, `NFR-004`, `NFR-003`

### Test Objective

تولید واقعی ZIP و بررسی نبود فایل‌های ممنوعه

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P20-T006` و پیاده‌سازی قابلیت مرتبط.

### Test Data

اجرای `build-cpanel-zip.sh`

### Given

اجرای `build-cpanel-zip.sh`

### When

بازرسی `unzip -l`

### Then

نبود `.env`, `.git`, `tests/`, `node_modules/`, `phpunit`, `.log`, `PerformanceDatasetSeeder`

### Expected Database State

ندارد

### Expected UI State

ندارد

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

## مورد آزمون 2: `TEST-P20-T006-02`

### Test ID

`TEST-P20-T006-02`

### Related Task

[`P20-T006`](../tasks/P20-T006.md) — تکمیل اسکریپت بیلد و تولید `dist/Veterinary-Management-v1.0.0-cPanel.zip`

### Related Requirement

`FR-033`, `NFR-004`, `NFR-003`

### Test Objective

وجود `vendor/`، `public_html_files/build/manifest.json`، `Vazirmatn` و `install.token`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P20-T006` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`unzip -l`

### Given

`unzip -l`

### When

بررسی

### Then

همه موجود باشند

### Expected Database State

ندارد

### Expected UI State

ندارد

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

## مورد آزمون 3: `TEST-P20-T006-03`

### Test ID

`TEST-P20-T006-03`

### Related Task

[`P20-T006`](../tasks/P20-T006.md) — تکمیل اسکریپت بیلد و تولید `dist/Veterinary-Management-v1.0.0-cPanel.zip`

### Related Requirement

`FR-033`, `NFR-004`, `NFR-003`

### Test Objective

تولید `MANIFEST.sha256` و چک‌سام فایل ZIP

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P20-T006` و پیاده‌سازی قابلیت مرتبط.

### Test Data

فایل ZIP

### Given

فایل ZIP

### When

`sha256sum`

### Then

ثبت و معتبر

### Expected Database State

ندارد

### Expected UI State

ندارد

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
