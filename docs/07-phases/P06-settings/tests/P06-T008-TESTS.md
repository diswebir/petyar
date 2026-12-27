# مشخصات تست‌های تسک `P06-T008`

**فاز:** `P06` — تنظیمات مرکزی، White Label و زیرساخت لاگ (Core Settings & White Label)  
**تسک مرتبط:** [`P06-T008`](../tasks/P06-T008.md) — اتصال رویدادهای Auth و RBAC به لاگ‌ها  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P06-T008-01`

### Test ID

`TEST-P06-T008-01`

### Related Task

[`P06-T008`](../tasks/P06-T008.md) — اتصال رویدادهای Auth و RBAC به لاگ‌ها

### Related Requirement

`FR-005`, `FR-028`

### Test Objective

ثبت ورود و خروج

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P06-T008` و پیاده‌سازی قابلیت مرتبط.

### Test Data

کاربر فعال

### Given

کاربر فعال

### When

ورود ثم خروج

### Then

۲ ردیف `auth`

### Expected Database State

۲ ردیف

### Expected UI State

ندارد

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

---

## مورد آزمون 2: `TEST-P06-T008-02`

### Test ID

`TEST-P06-T008-02`

### Related Task

[`P06-T008`](../tasks/P06-T008.md) — اتصال رویدادهای Auth و RBAC به لاگ‌ها

### Related Requirement

`FR-005`, `FR-028`

### Test Objective

ثبت تغییر مجوز نقش

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P06-T008` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مدیر

### Given

مدیر

### When

تغییر مجوز

### Then

`permission_changed`

### Expected Database State

۱ ردیف Audit

### Expected UI State

ندارد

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

---

## مورد آزمون 3: `TEST-P06-T008-03`

### Test ID

`TEST-P06-T008-03`

### Related Task

[`P06-T008`](../tasks/P06-T008.md) — اتصال رویدادهای Auth و RBAC به لاگ‌ها

### Related Requirement

`FR-005`, `FR-028`

### Test Objective

ثبت `403` با `denied`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P06-T008` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مشتری

### Given

مشتری

### When

`/admin/settings`

### Then

`status='denied'`

### Expected Database State

۱ ردیف

### Expected UI State

صفحه ۴۰۳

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
