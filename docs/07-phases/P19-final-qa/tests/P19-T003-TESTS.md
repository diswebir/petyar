# مشخصات تست‌های تسک `P19-T003`

**فاز:** `P19` — تضمین کیفیت نهایی و بهینه‌سازی (Final QA & Optimization)  
**تسک مرتبط:** [`P19-T003`](../tasks/P19-T003.md) — ممیزی کامل امنیت، OWASP و ماتریس دسترسی‌ها (IDOR / Default-Deny)  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P19-T003-01`

### Test ID

`TEST-P19-T003-01`

### Related Task

[`P19-T003`](../tasks/P19-T003.md) — ممیزی کامل امنیت، OWASP و ماتریس دسترسی‌ها (IDOR / Default-Deny)

### Related Requirement

`NFR-001`, `NFR-002`, `NFR-003`

### Test Objective

تست IDOR روی مشتری، حیوان، نوبت، ویزیت، مدرک و فایل خصوصی

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P19-T003` و پیاده‌سازی قابلیت مرتبط.

### Test Data

دو مشتری A/B و دو پزشک C/D

### Given

دو مشتری A/B و دو پزشک C/D

### When

تلاش دسترسی متقاطع

### Then

همگی `403` یا `404`

### Expected Database State

ندارد

### Expected UI State

ندارد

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

---

## مورد آزمون 2: `TEST-P19-T003-02`

### Test ID

`TEST-P19-T003-02`

### Related Task

[`P19-T003`](../tasks/P19-T003.md) — ممیزی کامل امنیت، OWASP و ماتریس دسترسی‌ها (IDOR / Default-Deny)

### Related Requirement

`NFR-001`, `NFR-002`, `NFR-003`

### Test Objective

تست Stored XSS در نام حیوان و یادداشت

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P19-T003` و پیاده‌سازی قابلیت مرتبط.

### Test Data

`<script>alert(1)</script>`

### Given

`<script>alert(1)</script>`

### When

ذخیره و رندر در ۳ پنل

### Then

Escape کامل بدون اجرا

### Expected Database State

ندارد

### Expected UI State

امن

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

---

## مورد آزمون 3: `TEST-P19-T003-03`

### Test ID

`TEST-P19-T003-03`

### Related Task

[`P19-T003`](../tasks/P19-T003.md) — ممیزی کامل امنیت، OWASP و ماتریس دسترسی‌ها (IDOR / Default-Deny)

### Related Requirement

`NFR-001`, `NFR-002`, `NFR-003`

### Test Objective

اسکن استاتیک نبود کلید/رمز در سورس و مستندات

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P19-T003` و پیاده‌سازی قابلیت مرتبط.

### Test Data

کل مخزن

### Given

کل مخزن

### When

بررسی regex رازها

### Then

۰ کلید واقعی

### Expected Database State

ندارد

### Expected UI State

ندارد

### Test Type

`Security`

### Execution Method

خودکار (CLI)

### Actual Result

`PENDING` — این تست هنوز اجرا نشده است.

### Status

- [x] `NOT_RUN`
- [ ] `PASSED`
- [ ] `FAILED`
- [ ] `BLOCKED`

### Evidence

`PENDING` — شواهد واقعی اجرا (خروجی CLI، لاگ، اسکرین‌شات یا خروجی اسکریپت بررسی) پس از اجرای تست در اینجا ثبت می‌شود.
