# مشخصات تست‌های تسک `P11-T003`

**فاز:** `P11` — موتور رزرواسیون ضد تداخل (Booking Engine)  
**تسک مرتبط:** [`P11-T003`](../tasks/P11-T003.md) — پیاده‌سازی منطق تداخل بازه، Buffer و اسنپ‌شات نوبت  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-BOOKING-002` **(تست اجباری مرجع بخش ۲۳ `MASTER_PROMPT.md`)**

### Test ID

`TEST-BOOKING-002`

### Related Task

[`P11-T003`](../tasks/P11-T003.md) — پیاده‌سازی منطق تداخل بازه، Buffer و اسنپ‌شات نوبت

### Related Requirement

`FR-012`, `FR-013`

### Test Objective

بررسی زمان استراحت بین دو ویزیت (30+10 دقیقه)

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P11-T003` و پیاده‌سازی قابلیت مرتبط.

### Test Data

نوبت موجود `10:00-10:30` با Buffer `10` دقیقه (`blocked_until=10:40`)

### Given

نوبت موجود `10:00-10:30` با Buffer `10` دقیقه (`blocked_until=10:40`)

### When

درخواست اول برای `10:30` و درخواست دوم برای `10:40`

### Then

`10:30` با `409` رد شود؛ `10:40` پذیرفته شود

### Expected Database State

۲ نوبت (`10:00` و `10:40`)

### Expected UI State

پیام عدم دسترسی برای `10:30`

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

## مورد آزمون 2: `TEST-P11-T003-02`

### Test ID

`TEST-P11-T003-02`

### Related Task

[`P11-T003`](../tasks/P11-T003.md) — پیاده‌سازی منطق تداخل بازه، Buffer و اسنپ‌شات نوبت

### Related Requirement

`FR-012`, `FR-013`

### Test Objective

مصونیت نوبت قبلی از تغییر تنظیمات پزشک

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P11-T003` و پیاده‌سازی قابلیت مرتبط.

### Test Data

نوبت ثبت‌شده `30+10`

### Given

نوبت ثبت‌شده `30+10`

### When

تغییر تنظیم پزشک به `60+15`

### Then

ردیف نوبت قبلی همچنان `30`, `10`, `blocked_until=10:40`

### Expected Database State

اسنپ‌شات ثابت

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

## مورد آزمون 3: `TEST-P11-T003-03`

### Test ID

`TEST-P11-T003-03`

### Related Task

[`P11-T003`](../tasks/P11-T003.md) — پیاده‌سازی منطق تداخل بازه، Buffer و اسنپ‌شات نوبت

### Related Requirement

`FR-012`, `FR-013`

### Test Objective

منع دو نوبت هم‌زمان برای یک حیوان نزد دو پزشک

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P11-T003` و پیاده‌سازی قابلیت مرتبط.

### Test Data

حیوان X در `10:00` نزد `DrA`

### Given

حیوان X در `10:00` نزد `DrA`

### When

تلاش رزرو X در `10:15` نزد `DrB`

### Then

پرتاب `SlotUnavailableException` (`409`)

### Expected Database State

۱ نوبت

### Expected UI State

خطای تداخل حیوان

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
