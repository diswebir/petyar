# Test Plan — P10-T001: پیاده‌سازی JalaliDate (تبدیل شمسی↔میلادی) با تست‌های مرزی

- **Task**: `P10-T001` — پیاده‌سازی JalaliDate (تبدیل شمسی↔میلادی) با تست‌های مرزی
- **Phase**: `P10` — Calendar & Scheduling (Jalali + Availability Engine)
- **Requirements**: FR-020
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-CALENDAR-001

### Test ID
`TEST-CALENDAR-001`

### Related Task
`P10-T001`

### Related Requirement
FR-020

### Test Objective
صحت تبدیل شمسی↔میلادی شامل مرزهای پایان سال و کبیسه

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
چند تاریخ مرزی + نمونه تصادفی

### Given
تاریخ‌های شمسی مرزی: 1403/12/30 (کبیسه)، 1404/12/29 (غیرکبیسه)، 1403/01/01، 1399/12/30

### When
تبدیل به میلادی و بازگشت به شمسی

### Then
تاریخ بازیابی‌شده دقیقاً برابر ورودی باشد؛ 1404/12/30 نامعتبر رد شود

### Expected Database State
—

### Expected UI State
—

### Test Type
Date Conversion (تبدیل تاریخ)

### Execution Method
خودکار (PHPUnit Unit) — در PLAN: NOT_RUN

### Actual Result
PENDING

### Status
`NOT_RUN`

### Evidence
PENDING — خروجی واقعی اجرا پس از IMPLEMENT ثبت می‌شود.

---

## TEST-CALENDAR-002

### Test ID
`TEST-CALENDAR-002`

### Related Task
`P10-T001`

### Related Requirement
FR-020

### Test Objective
عدم جابه‌جایی روز در نوبت بامدادی و مرز نیمه‌شب

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
نوبت 2026-01-01 00:30 Asia/Tehran

### When
نمایش شمسی و ذخیره دوباره

### Then
همان روز شمسی 11 دی 1404 نمایش داده شود و ذخیره بدون تغییر

### Expected Database State
starts_at بدون تغییر

### Expected UI State
تاریخ شمسی صحیح

### Test Type
Date Conversion (تبدیل تاریخ)

### Execution Method
خودکار (PHPUnit Unit)

### Actual Result
PENDING

### Status
`NOT_RUN`

### Evidence
PENDING — خروجی واقعی اجرا پس از IMPLEMENT ثبت می‌شود.

---

## TEST-CALENDAR-003

### Test ID
`TEST-CALENDAR-003`

### Related Task
`P10-T001`

### Related Requirement
FR-020

### Test Objective
مرز سال شمسی در تبدیل بازه‌های گزارش

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
بازه 1403/12/29 تا 1404/01/02

### When
تبدیل به میلادی برای کوئری

### Then
بازه پیوسته و بدون پرش روز

### Expected Database State
—

### Expected UI State
—

### Test Type
Date Conversion (تبدیل تاریخ)

### Execution Method
خودکار (PHPUnit Feature/Unit) در محیط تست؛ در حالت PLAN: اجرا نشده.

### Actual Result
PENDING

### Status
`NOT_RUN`

### Evidence
PENDING — خروجی واقعی اجرا پس از IMPLEMENT ثبت می‌شود.

---

## TEST-CALENDAR-004

### Test ID
`TEST-CALENDAR-004`

### Related Task
`P10-T001`

### Related Requirement
FR-020

### Test Objective
نام ماه‌ها و روزهای هفته فارسی و شروع هفته از شنبه

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
تقویم 1404

### When
دریافت نام ماه/روز و ایندکس روز هفته

### Then
فروردین..اسفند و شنبه=0..جمعه=6

### Expected Database State
—

### Expected UI State
—

### Test Type
Unit (واحد)

### Execution Method
خودکار (PHPUnit Feature/Unit) در محیط تست؛ در حالت PLAN: اجرا نشده.

### Actual Result
PENDING

### Status
`NOT_RUN`

### Evidence
PENDING — خروجی واقعی اجرا پس از IMPLEMENT ثبت می‌شود.

---

## TEST-CALENDAR-005

### Test ID
`TEST-CALENDAR-005`

### Related Task
`P10-T001`

### Related Requirement
FR-020

### Test Objective
صحت تشخیص سال کبیسه شمسی

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
سال‌های 1399، 1403، 1404، 1408

### When
بررسی کبیسه بودن

### Then
1399/1403/1408 کبیسه؛ 1404 غیرکبیسه (طبق الگوریتم تقویم)

### Expected Database State
—

### Expected UI State
—

### Test Type
Date Conversion (تبدیل تاریخ)

### Execution Method
خودکار (PHPUnit Unit)

### Actual Result
PENDING

### Status
`NOT_RUN`

### Evidence
PENDING — خروجی واقعی اجرا پس از IMPLEMENT ثبت می‌شود.

---
