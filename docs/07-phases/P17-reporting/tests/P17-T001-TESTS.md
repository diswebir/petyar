# مشخصات تست‌های تسک `P17-T001`

**فاز:** `P17` — موتور گزارش‌گیری و خروجی‌ها (Reporting Engine)  
**تسک مرتبط:** [`P17-T001`](../tasks/P17-T001.md) — پیاده‌سازی معماری پایه موتور گزارش‌گیری (`ReportRegistry`, `ReportContract`)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P17-T001-01`

### Test ID

`TEST-P17-T001-01`

### Related Task

[`P17-T001`](../tasks/P17-T001.md) — پیاده‌سازی معماری پایه موتور گزارش‌گیری (`ReportRegistry`, `ReportContract`)

### Related Requirement

`FR-026`

### Test Objective

ثبت هر ۱۷ گزارش در `ReportRegistry`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P17-T001` و پیاده‌سازی قابلیت مرتبط.

### Test Data

پروژه بوت‌شده

### Given

پروژه بوت‌شده

### When

`count(all())`

### Then

دقیقاً `17` (`RPT-01..RPT-17`)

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

## مورد آزمون 2: `TEST-P17-T001-02`

### Test ID

`TEST-P17-T001-02`

### Related Task

[`P17-T001`](../tasks/P17-T001.md) — پیاده‌سازی معماری پایه موتور گزارش‌گیری (`ReportRegistry`, `ReportContract`)

### Related Requirement

`FR-026`

### Test Objective

رد کلید گزارش نامعتبر

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P17-T001` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`find('RPT-99')`

### Given

`find('RPT-99')`

### When

فراخوانی

### Then

پرتاب `ModelNotFoundException` (`404`)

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

## مورد آزمون 3: `TEST-P17-T001-03`

### Test ID

`TEST-P17-T001-03`

### Related Task

[`P17-T001`](../tasks/P17-T001.md) — پیاده‌سازی معماری پایه موتور گزارش‌گیری (`ReportRegistry`, `ReportContract`)

### Related Requirement

`FR-026`

### Test Objective

رعایت `cursor()` بدون بارگذاری یکجا

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P17-T001` و پیاده‌سازی قابلیت مرتبط.

### Test Data

متد `streamRows()`

### Given

متد `streamRows()`

### When

بررسی بازگشت

### Then

`LazyCollection` / `Generator`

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
