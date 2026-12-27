# مشخصات تست‌های تسک `P14-T009`

**فاز:** `P14` — پنل اختصاصی مشتری (Customer Panel)  
**تسک مرتبط:** [`P14-T009`](../tasks/P14-T009.md) — تست یکپارچه واکنش‌گرایی، RTL و دسترسی پنل مشتری (Playwright)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P14-T009-01`

### Test ID

`TEST-P14-T009-01`

### Related Task

[`P14-T009`](../tasks/P14-T009.md) — تست یکپارچه واکنش‌گرایی، RTL و دسترسی پنل مشتری (Playwright)

### Related Requirement

`NFR-007`, `NFR-008`, `NFR-009`, `NFR-014`

### Test Objective

جریان E2E افزودن حیوان و رزرو نوبت

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P14-T009` و پیاده‌سازی قابلیت مرتبط.

### Test Data

مشتری تستی

### Given

مشتری تستی

### When

ورود → Modal → رزرو → جزئیات

### Then

مشاهده کد نوبت `APT-...`

### Expected Database State

۱ حیوان + ۱ نوبت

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

## مورد آزمون 2: `TEST-P14-T009-02`

### Test ID

`TEST-P14-T009-02`

### Related Task

[`P14-T009`](../tasks/P14-T009.md) — تست یکپارچه واکنش‌گرایی، RTL و دسترسی پنل مشتری (Playwright)

### Related Requirement

`NFR-007`, `NFR-008`, `NFR-009`, `NFR-014`

### Test Objective

بررسی عدم اسکرول افقی در `360px`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P14-T009` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۸ صفحه مشتری

### Given

۸ صفحه مشتری

### When

پیمایش در `360×800`

### Then

`scrollWidth <= clientWidth`

### Expected Database State

ندارد

### Expected UI State

واکنش‌گرا

### Test Type

`Responsive`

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

## مورد آزمون 3: `TEST-P14-T009-03`

### Test ID

`TEST-P14-T009-03`

### Related Task

[`P14-T009`](../tasks/P14-T009.md) — تست یکپارچه واکنش‌گرایی، RTL و دسترسی پنل مشتری (Playwright)

### Related Requirement

`NFR-007`, `NFR-008`, `NFR-009`, `NFR-014`

### Test Objective

صفر درخواست به دامنه‌های خارجی

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P14-T009` و پیاده‌سازی قابلیت مرتبط.

### Test Data

شنود `page.on('request')`

### Given

شنود `page.on('request')`

### When

بارگذاری ۸ صفحه

### Then

۰ درخواست غیر از origin محلی

### Expected Database State

ندارد

### Expected UI State

Self-Hosted

### Test Type

`UI`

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
