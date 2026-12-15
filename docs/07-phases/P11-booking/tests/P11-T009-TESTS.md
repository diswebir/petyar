# مشخصات تست‌های تسک `P11-T009`

**فاز:** `P11` — موتور رزرواسیون ضد تداخل (Booking Engine)  
**تسک مرتبط:** [`P11-T009`](../tasks/P11-T009.md) — پیاده‌سازی لغو نوبت (مشتری/پزشک/مدیر) و آزادسازی ظرفیت  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P11-T009-01`

### Test ID

`TEST-P11-T009-01`

### Related Task

[`P11-T009`](../tasks/P11-T009.md) — پیاده‌سازی لغو نوبت (مشتری/پزشک/مدیر) و آزادسازی ظرفیت

### Related Requirement

`FR-016`, `FR-018`

### Test Objective

لغو مشتری در مهلت و آزادسازی ظرفیت

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P11-T009` و پیاده‌سازی قابلیت مرتبط.

### Test Data

نوبت `24h` دیگر

### Given

نوبت `24h` دیگر

### When

POST cancel

### Then

`cancelled`, `cancelled_by_role='customer'` و اسلات آزاد

### Expected Database State

تاریخچه ثبت

### Expected UI State

Badge لغوشده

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

## مورد آزمون 2: `TEST-P11-T009-02`

### Test ID

`TEST-P11-T009-02`

### Related Task

[`P11-T009`](../tasks/P11-T009.md) — پیاده‌سازی لغو نوبت (مشتری/پزشک/مدیر) و آزادسازی ظرفیت

### Related Requirement

`FR-016`, `FR-018`

### Test Objective

رد لغو چهارم مشتری در یک ماه (سقف ۳)

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P11-T009` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۳ لغو در همین ماه شمسی

### Given

۳ لغو در همین ماه شمسی

### When

تلاش لغو ۴ام

### Then

`422`

### Expected Database State

نوبت حفظ شود

### Expected UI State

پیام سقف لغو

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

## مورد آزمون 3: `TEST-P11-T009-03`

### Test ID

`TEST-P11-T009-03`

### Related Task

[`P11-T009`](../tasks/P11-T009.md) — پیاده‌سازی لغو نوبت (مشتری/پزشک/مدیر) و آزادسازی ظرفیت

### Related Requirement

`FR-016`, `FR-018`

### Test Objective

لغو بدون اثر بر سقف مشتری وقتی پزشک لغو می‌کند

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P11-T009` و پیاده‌سازی قابلیت مرتبط.

### Test Data

پزشک ۳ نوبت مشتری را لغو کرده

### Given

پزشک ۳ نوبت مشتری را لغو کرده

### When

مشتری نوبت جدیدی را لغو کند

### Then

مجاز باشد

### Expected Database State

`cancelled_by_role` دقیق

### Expected UI State

Toast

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
