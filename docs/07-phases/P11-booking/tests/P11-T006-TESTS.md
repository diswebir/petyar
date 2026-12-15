# مشخصات تست‌های تسک `P11-T006`

**فاز:** `P11` — موتور رزرواسیون ضد تداخل (Booking Engine)  
**تسک مرتبط:** [`P11-T006`](../tasks/P11-T006.md) — پیاده‌سازی محدودیت‌های زمانی (حداقل فاصله، حداکثر افق، مهلت لغو و انقضای `pending`)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P11-T006-01`

### Test ID

`TEST-P11-T006-01`

### Related Task

[`P11-T006`](../tasks/P11-T006.md) — پیاده‌سازی محدودیت‌های زمانی (حداقل فاصله، حداکثر افق، مهلت لغو و انقضای `pending`)

### Related Requirement

`FR-018`

### Test Objective

انقضای خودکار `pending` توسط Cron و آزادسازی اسلات

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P11-T006` و پیاده‌سازی قابلیت مرتبط.

### Test Data

نوبت `pending` با `expires_at` ۵ دقیقه پیش

### Given

نوبت `pending` با `expires_at` ۵ دقیقه پیش

### When

`artisan petyar:expire-pending-appointments`

### Then

وضعیت `expired` و اسلات مجدداً آزاد

### Expected Database State

تاریخچه با نقش `system`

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

## مورد آزمون 2: `TEST-P11-T006-02`

### Test ID

`TEST-P11-T006-02`

### Related Task

[`P11-T006`](../tasks/P11-T006.md) — پیاده‌سازی محدودیت‌های زمانی (حداقل فاصله، حداکثر افق، مهلت لغو و انقضای `pending`)

### Related Requirement

`FR-018`

### Test Objective

رد لغو مشتری خارج از مهلت ۶ ساعته

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P11-T006` و پیاده‌سازی قابلیت مرتبط.

### Test Data

نوبت ۳ ساعت دیگر، مهلت `6h`

### Given

نوبت ۳ ساعت دیگر، مهلت `6h`

### When

لغو توسط مشتری

### Then

`422` با پیام راهنما

### Expected Database State

نوبت `confirmed` بماند

### Expected UI State

پیام تماس با کلینیک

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

## مورد آزمون 3: `TEST-P11-T006-03`

### Test ID

`TEST-P11-T006-03`

### Related Task

[`P11-T006`](../tasks/P11-T006.md) — پیاده‌سازی محدودیت‌های زمانی (حداقل فاصله، حداکثر افق، مهلت لغو و انقضای `pending`)

### Related Requirement

`FR-018`

### Test Objective

اجازه رزرو فوری داخل کلینیک برای مدیر

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P11-T006` و پیاده‌سازی قابلیت مرتبط.

### Test Data

شروع ۲۰ دقیقه دیگر، `min_notice=60`

### Given

شروع ۲۰ دقیقه دیگر، `min_notice=60`

### When

رزرو توسط مدیر با `override_notice`

### Then

پذیرفته شود

### Expected Database State

۱ نوبت

### Expected UI State

Toast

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
