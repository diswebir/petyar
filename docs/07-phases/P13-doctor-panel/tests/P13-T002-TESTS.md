# مشخصات تست‌های تسک `P13-T002`

**فاز:** `P13` — پنل اختصاصی پزشک (Doctor Panel)  
**تسک مرتبط:** [`P13-T002`](../tasks/P13-T002.md) — پیاده‌سازی تقویم اختصاصی پزشک (`DOC-02`) و ثبت نوبت از داخل تقویم  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P13-T002-01`

### Test ID

`TEST-P13-T002-01`

### Related Task

[`P13-T002`](../tasks/P13-T002.md) — پیاده‌سازی تقویم اختصاصی پزشک (`DOC-02`) و ثبت نوبت از داخل تقویم

### Related Requirement

`FR-019`, `FR-020`

### Test Objective

دریافت JSON فید هفتگی شمسی

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P13-T002` و پیاده‌سازی قابلیت مرتبط.

### Test Data

پزشک A

### Given

پزشک A

### When

`GET /doctor/calendar/events?start=...&end=...`

### Then

فقط نوبت‌های A + تعطیلات + اسلات آزاد

### Expected Database State

ندارد

### Expected UI State

تقویم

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

## مورد آزمون 2: `TEST-P13-T002-02`

### Test ID

`TEST-P13-T002-02`

### Related Task

[`P13-T002`](../tasks/P13-T002.md) — پیاده‌سازی تقویم اختصاصی پزشک (`DOC-02`) و ثبت نوبت از داخل تقویم

### Related Requirement

`FR-019`, `FR-020`

### Test Objective

فیلتر وضعیت و جست‌وجوی مشتری

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P13-T002` و پیاده‌سازی قابلیت مرتبط.

### Test Data

نوبت‌های متنوع

### Given

نوبت‌های متنوع

### When

`?status=pending&q=کریمی`

### Then

فقط منطبق‌ها

### Expected Database State

ندارد

### Expected UI State

تقویم فیلترشده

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

## مورد آزمون 3: `TEST-P13-T002-03`

### Test ID

`TEST-P13-T002-03`

### Related Task

[`P13-T002`](../tasks/P13-T002.md) — پیاده‌سازی تقویم اختصاصی پزشک (`DOC-02`) و ثبت نوبت از داخل تقویم

### Related Requirement

`FR-019`, `FR-020`

### Test Objective

ثبت نوبت مستقیم از Modal تقویم

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P13-T002` و پیاده‌سازی قابلیت مرتبط.

### Test Data

اسلات آزاد

### Given

اسلات آزاد

### When

POST

### Then

ساخت نوبت با `source='doctor_panel'`

### Expected Database State

۱ نوبت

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
