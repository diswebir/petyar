# مشخصات تست‌های تسک `P08-T007`

**فاز:** `P08` — مدیریت حیوانات، شناسنامه و بیمه (Pet Management)  
**تسک مرتبط:** [`P08-T007`](../tasks/P08-T007.md) — پیاده‌سازی بایگانی مشروط حیوان (منع حذف دارای نوبت فعال/ویزیت)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P08-T007-01`

### Test ID

`TEST-P08-T007-01`

### Related Task

[`P08-T007`](../tasks/P08-T007.md) — پیاده‌سازی بایگانی مشروط حیوان (منع حذف دارای نوبت فعال/ویزیت)

### Related Requirement

`FR-002`

### Test Objective

حذف منطقی حیوان `unvisited` بدون نوبت توسط مشتری

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P08-T007` و پیاده‌سازی قابلیت مرتبط.

### Test Data

حیوان `unvisited` بدون نوبت

### Given

حیوان `unvisited` بدون نوبت

### When

DELETE

### Then

موفق و آزادسازی سهمیه `unvisited`

### Expected Database State

`deleted_at` پر

### Expected UI State

Toast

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

## مورد آزمون 2: `TEST-P08-T007-02`

### Test ID

`TEST-P08-T007-02`

### Related Task

[`P08-T007`](../tasks/P08-T007.md) — پیاده‌سازی بایگانی مشروط حیوان (منع حذف دارای نوبت فعال/ویزیت)

### Related Requirement

`FR-002`

### Test Objective

منع حذف حیوان `visited` توسط مشتری

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P08-T007` و پیاده‌سازی قابلیت مرتبط.

### Test Data

حیوان `visited`

### Given

حیوان `visited`

### When

DELETE توسط مشتری

### Then

`403`/`422`

### Expected Database State

حفظ شود

### Expected UI State

خطای فارسی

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

## مورد آزمون 3: `TEST-P08-T007-03`

### Test ID

`TEST-P08-T007-03`

### Related Task

[`P08-T007`](../tasks/P08-T007.md) — پیاده‌سازی بایگانی مشروط حیوان (منع حذف دارای نوبت فعال/ویزیت)

### Related Requirement

`FR-002`

### Test Objective

بایگانی حیوان `visited` بدون نوبت فعال توسط مدیر

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P08-T007` و پیاده‌سازی قابلیت مرتبط.

### Test Data

حیوان `visited` بدون نوبت

### Given

حیوان `visited` بدون نوبت

### When

DELETE توسط مدیر

### Then

موفق

### Expected Database State

`deleted_at` پر

### Expected UI State

Toast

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
