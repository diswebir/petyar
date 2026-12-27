# مشخصات تست‌های تسک `P05-T008`

**فاز:** `P05` — احراز هویت و کنترل دسترسی (Authentication & Authorization)  
**تسک مرتبط:** [`P05-T008`](../tasks/P05-T008.md) — پیاده‌سازی `PermissionService`، Gateها و Middleware `Default-Deny`  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P05-T008-01`

### Test ID

`TEST-P05-T008-01`

### Related Task

[`P05-T008`](../tasks/P05-T008.md) — پیاده‌سازی `PermissionService`، Gateها و Middleware `Default-Deny`

### Related Requirement

`FR-029`, `NFR-001`

### Test Objective

Default-Deny حتی برای `admin`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P05-T008` و پیاده‌سازی قابلیت مرتبط.

### Test Data

کاربر `admin`

### Given

کاربر `admin`

### When

`Gate::allows('nonexistent.perm')`

### Then

`false`

### Expected Database State

ندارد

### Expected UI State

ندارد

### Test Type

`Permission`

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

## مورد آزمون 2: `TEST-P05-T008-02`

### Test ID

`TEST-P05-T008-02`

### Related Task

[`P05-T008`](../tasks/P05-T008.md) — پیاده‌سازی `PermissionService`، Gateها و Middleware `Default-Deny`

### Related Requirement

`FR-029`, `NFR-001`

### Test Objective

اعمال فوری پس از ابطال کش

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P05-T008` و پیاده‌سازی قابلیت مرتبط.

### Test Data

لغو مجوز X

### Given

لغو مجوز X

### When

درخواست بعدی

### Then

`403`

### Expected Database State

حذف از DB و کش

### Expected UI State

صفحه ۴۰۳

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

## مورد آزمون 3: `TEST-P05-T008-03`

### Test ID

`TEST-P05-T008-03`

### Related Task

[`P05-T008`](../tasks/P05-T008.md) — پیاده‌سازی `PermissionService`، Gateها و Middleware `Default-Deny`

### Related Requirement

`FR-029`, `NFR-001`

### Test Objective

تفکیک ۳ نقش

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P05-T008` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مشتری/پزشک

### Given

مشتری/پزشک

### When

`GET /admin/dashboard`

### Then

`403`

### Expected Database State

ندارد

### Expected UI State

صفحه ۴۰۳

### Test Type

`Permission`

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
