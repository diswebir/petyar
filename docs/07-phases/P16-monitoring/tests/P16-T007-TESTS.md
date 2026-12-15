# مشخصات تست‌های تسک `P16-T007`

**فاز:** `P16` — مانیتورینگ، لاگ‌ها و ممیزی (Monitoring & Audit)  
**تسک مرتبط:** [`P16-T007`](../tasks/P16-T007.md) — پیاده‌سازی پاک‌سازی دوره‌ای `login_attempts`، نشست‌های منقضی و اعلان‌های قدیمی  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P16-T007-01`

### Test ID

`TEST-P16-T007-01`

### Related Task

[`P16-T007`](../tasks/P16-T007.md) — پیاده‌سازی پاک‌سازی دوره‌ای `login_attempts`، نشست‌های منقضی و اعلان‌های قدیمی

### Related Requirement

`FR-005`, `FR-028`

### Test Objective

حذف `login_attempts` ۴۰روزه و حفظ ۵روزه

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P16-T007` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۲ ردیف

### Given

۲ ردیف

### When

اجرای دستور

### Then

حذف ۴۰روزه، حفظ ۵روزه

### Expected Database State

۱ ردیف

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

## مورد آزمون 2: `TEST-P16-T007-02`

### Test ID

`TEST-P16-T007-02`

### Related Task

[`P16-T007`](../tasks/P16-T007.md) — پیاده‌سازی پاک‌سازی دوره‌ای `login_attempts`، نشست‌های منقضی و اعلان‌های قدیمی

### Related Requirement

`FR-005`, `FR-028`

### Test Objective

حفظ اعلان خوانده‌نشده ۱۲۰روزه و حذف خوانده‌شده ۱۲۰روزه

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P16-T007` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۲ اعلان

### Given

۲ اعلان

### When

اجرای دستور

### Then

خوانده‌نشده حفظ، خوانده‌شده حذف

### Expected Database State

۱ ردیف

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

## مورد آزمون 3: `TEST-P16-T007-03`

### Test ID

`TEST-P16-T007-03`

### Related Task

[`P16-T007`](../tasks/P16-T007.md) — پیاده‌سازی پاک‌سازی دوره‌ای `login_attempts`، نشست‌های منقضی و اعلان‌های قدیمی

### Related Requirement

`FR-005`, `FR-028`

### Test Objective

حذف `doctor_booking_locks` ۷۰روزه

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P16-T007` و پیاده‌سازی قابلیت مرتبط.

### Test Data

قفل قدیمی و آینده

### Given

قفل قدیمی و آینده

### When

اجرای دستور

### Then

فقط قدیمی حذف

### Expected Database State

۱ ردیف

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
