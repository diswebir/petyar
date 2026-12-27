# مشخصات تست‌های تسک `P14-T002`

**فاز:** `P14` — پنل اختصاصی مشتری (Customer Panel)  
**تسک مرتبط:** [`P14-T002`](../tasks/P14-T002.md) — پیاده‌سازی صفحه کارت‌محور «حیوانات من» (`CUS-02`) با تمایز چندبعدی  
**تعداد تست‌ها:** `3` | **وضعیت کلی:** `NOT_RUN`  
**تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)

> **یادآوری استاندارد (بخش ۲۸ `MASTER_PROMPT.md`):** این فایل جایگزین تست‌های اجرایی سورس‌کد نیست؛ تست‌های اجرایی در مرحله `MODE = IMPLEMENT` داخل پوشه `tests/` پیاده‌سازی و اجرا می‌شوند.

---

## مورد آزمون 1: `TEST-P14-T002-01`

### Test ID

`TEST-P14-T002-01`

### Related Task

[`P14-T002`](../tasks/P14-T002.md) — پیاده‌سازی صفحه کارت‌محور «حیوانات من» (`CUS-02`) با تمایز چندبعدی

### Related Requirement

`FR-022`, `FR-023`, `NFR-008`, `NFR-009`

### Test Objective

رندر ۱۰ مؤلفه و تمایز غیررنگی کارت‌ها

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P14-T002` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۱ `visited` و ۱ `unvisited`

### Given

۱ `visited` و ۱ `unvisited`

### When

`GET /customer/pets`

### Then

وجود `check-circle-2`+«ویزیت‌شده» و آیکون/متن/حاشیه خط‌چین «ویزیت‌نشده»

### Expected Database State

ندارد

### Expected UI State

۲ کارت متمایز

### Test Type

`UI`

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

## مورد آزمون 2: `TEST-P14-T002-02`

### Test ID

`TEST-P14-T002-02`

### Related Task

[`P14-T002`](../tasks/P14-T002.md) — پیاده‌سازی صفحه کارت‌محور «حیوانات من» (`CUS-02`) با تمایز چندبعدی

### Related Requirement

`FR-022`, `FR-023`, `NFR-008`, `NFR-009`

### Test Objective

نمایش نوار سهمیه «۲ از ۳»

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P14-T002` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۸ visited + ۲ unvisited

### Given

۸ visited + ۲ unvisited

### When

GET

### Then

نمایش «۲ از ۳» و دکمه افزودن فعال

### Expected Database State

ندارد

### Expected UI State

نوار سهمیه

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

## مورد آزمون 3: `TEST-P14-T002-03`

### Test ID

`TEST-P14-T002-03`

### Related Task

[`P14-T002`](../tasks/P14-T002.md) — پیاده‌سازی صفحه کارت‌محور «حیوانات من» (`CUS-02`) با تمایز چندبعدی

### Related Requirement

`FR-022`, `FR-023`, `NFR-008`, `NFR-009`

### Test Objective

نمایش پیام راهنما در تکمیل سقف `3/3`

### Preconditions

آماده بودن محیط تست ایزوله (PHP 8.2+ / MySQL 8.0+ InnoDB و دیتابیس تست Seedشده)، تکمیل وابستگی‌های `P14-T002` و پیاده‌سازی قابلیت مرتبط.

### Test Data

۳ unvisited

### Given

۳ unvisited

### When

GET

### Then

پیام راهنما + لینک رزرو نوبت

### Expected Database State

ندارد

### Expected UI State

بنر هشدار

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
