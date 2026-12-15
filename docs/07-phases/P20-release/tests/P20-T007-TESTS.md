# مشخصات تست‌های تسک `P20-T007`

**فاز:** `P20` — نصب‌کننده تحت وب و انتشار نهایی (Installer & Production Release)  
**تسک مرتبط:** [`P20-T007`](../tasks/P20-T007.md) — تست نصب روی محیط پاک شبیه‌سازی‌شده cPanel (بدون SSH و `exec`)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-INSTALL-001` **(تست اجباری مرجع بخش ۲۳ `MASTER_PROMPT.md`)**

### Test ID

`TEST-INSTALL-001`

### Related Task

[`P20-T007`](../tasks/P20-T007.md) — تست نصب روی محیط پاک شبیه‌سازی‌شده cPanel (بدون SSH و `exec`)

### Related Requirement

`FR-032`, `FR-033`, `NFR-004`

### Test Objective

نصب محصول بدون ابزار خط فرمان روی محیط پاک سازگار cPanel

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P20-T007` و پیاده‌سازی قابلیت مرتبط.

### Test Data

محیط پاک شبیه‌سازی cPanel با DB خالی و `disable_functions=exec,shell_exec,proc_open,popen,symlink`

### Given

محیط پاک شبیه‌سازی cPanel با DB خالی و `disable_functions=exec,shell_exec,proc_open,popen,symlink`

### When

ZIP استخراج و ساختار دوپوشه‌ای چیده شده و ۸ گام Web Installer در مرورگر طی می‌شوند

### Then

نصب کامل بدون اجرای دستی Composer/NPM/SSH؛ ورود مدیر اولیه موفق؛ `/install` کد `404`؛ `/.env` مسدود

### Expected Database State

۴۲ جدول + ۱ مدیر + `installed.lock`

### Expected UI State

ورود به داشبورد مدیریت

### Test Type

`Installation`

### Execution Method

خودکار (Playwright + محیط پاک)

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

## مورد آزمون 2: `TEST-P20-T007-02`

### Test ID

`TEST-P20-T007-02`

### Related Task

[`P20-T007`](../tasks/P20-T007.md) — تست نصب روی محیط پاک شبیه‌سازی‌شده cPanel (بدون SSH و `exec`)

### Related Requirement

`FR-032`, `FR-033`, `NFR-004`

### Test Objective

عملکرد ثبت نوبت، آپلود فایل و دانلود PDF روی نسخه نصب‌شده

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P20-T007` و پیاده‌سازی قابلیت مرتبط.

### Test Data

نسخه تازه‌نصب‌شده

### Given

نسخه تازه‌نصب‌شده

### When

ایجاد پزشک/مشتری/حیوان + رزرو + PDF

### Then

همه بدون خطا و بدون `symlink`

### Expected Database State

داده ثبت‌شده

### Expected UI State

موفق

### Test Type

`End-to-End`

### Execution Method

خودکار (Playwright)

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

## مورد آزمون 3: `TEST-P20-T007-03`

### Test ID

`TEST-P20-T007-03`

### Related Task

[`P20-T007`](../tasks/P20-T007.md) — تست نصب روی محیط پاک شبیه‌سازی‌شده cPanel (بدون SSH و `exec`)

### Related Requirement

`FR-032`, `FR-033`, `NFR-004`

### Test Objective

عدم افشای `petyar_core/` یا `storage/` از وب

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P20-T007` و پیاده‌سازی قابلیت مرتبط.

### Test Data

نسخه تازه‌نصب‌شده

### Given

نسخه تازه‌نصب‌شده

### When

`GET /.env`, `GET /storage/logs/laravel.log`

### Then

`403`/`404`

### Expected Database State

ندارد

### Expected UI State

امن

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
