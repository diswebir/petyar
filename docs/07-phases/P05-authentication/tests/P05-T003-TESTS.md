# مشخصات تست‌های تسک `P05-T003`

**فاز:** `P05` — احراز هویت و کنترل دسترسی (Authentication & Authorization)  
**تسک مرتبط:** [`P05-T003`](../tasks/P05-T003.md) — پیاده‌سازی صفحه ورود (`SHD-01`)، ورود/خروج و هدایت ریشه `/`  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-AUTH-001` **(تست اجباری مرجع بخش ۲۳ `MASTER_PROMPT.md`)**

### Test ID

`TEST-AUTH-001`

### Related Task

[`P05-T003`](../tasks/P05-T003.md) — پیاده‌سازی صفحه ورود (`SHD-01`)، ورود/خروج و هدایت ریشه `/`

### Related Requirement

`FR-028`, `NFR-001`

### Test Objective

نمایش صفحه ورود بدون دسترسی به بخش‌های خصوصی

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P05-T003` و پیاده‌سازی قابلیت مرتبط.

### Test Data

کاربر وارد سامانه نشده است

### Given

کاربر وارد سامانه نشده است

### When

آدرس `/` و مسیرهای `/admin`, `/doctor`, `/customer` را باز می‌کند

### Then

به `/login` هدایت شده و هیچ داده خصوصی نمایش داده نشود

### Expected Database State

نشست بدون `user_id`

### Expected UI State

فرم ورود فارسی/RTL بدون ثبت‌نام

### Test Type

`Authentication`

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

## مورد آزمون 2: `TEST-P05-T003-02`

### Test ID

`TEST-P05-T003-02`

### Related Task

[`P05-T003`](../tasks/P05-T003.md) — پیاده‌سازی صفحه ورود (`SHD-01`)، ورود/خروج و هدایت ریشه `/`

### Related Requirement

`FR-028`, `NFR-001`

### Test Objective

ورود موفق و هدایت هر نقش + چرخش Session

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P05-T003` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۳ کاربر فعال

### Given

۳ کاربر فعال

### When

`POST /login`

### Then

هدایت به داشبورد نقش و تغییر Session ID

### Expected Database State

بروزرسانی `last_login_at`

### Expected UI State

داشبورد نقش

### Test Type

`Authentication`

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

## مورد آزمون 3: `TEST-P05-T003-03`

### Test ID

`TEST-P05-T003-03`

### Related Task

[`P05-T003`](../tasks/P05-T003.md) — پیاده‌سازی صفحه ورود (`SHD-01`)، ورود/خروج و هدایت ریشه `/`

### Related Requirement

`FR-028`, `NFR-001`

### Test Objective

پیام خطای یکسان (ضد Enumeration)

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P05-T003` و پیاده‌سازی قابلیت مرتبط.

### Test Data

موبایل ناموجود و رمز غلط

### Given

موبایل ناموجود و رمز غلط

### When

`POST /login`

### Then

پیام دقیقاً یکسان

### Expected Database State

ثبت `login_attempts`

### Expected UI State

خطای فارسی

### Test Type

`Security`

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
