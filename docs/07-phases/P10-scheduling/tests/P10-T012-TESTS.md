# Test Plan — P10-T012: پیاده‌سازی AvailabilityEngine: تولید اسلات‌های شبکه‌ای

- **Task**: `P10-T012` — پیاده‌سازی AvailabilityEngine: تولید اسلات‌های شبکه‌ای
- **Phase**: `P10` — Calendar & Scheduling (Jalali + Availability Engine)
- **Requirements**: FR-012
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-AVAIL-001

### Test ID
`TEST-AVAIL-001`

### Related Task
`P10-T012`

### Related Requirement
FR-012

### Test Objective
تولید اسلات شبکه‌ای مطابق مثال مرجع

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
بازه 09:00-12:00، duration=30، rest=10

### When
slots()

### Then
09:00-09:30، 09:40-10:10، 10:20-10:50، 11:00-11:30 (11:40 رد چون 12:10>12:00)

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

## TEST-AVAIL-002

### Test ID
`TEST-AVAIL-002`

### Related Task
`P10-T012`

### Related Requirement
FR-012

### Test Objective
حذف اسلات متداخل با نوبت موجود (+استراحت)

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
نوبت 09:00-09:30 rest=10

### When
slots()

### Then
اسلات 09:00 حذف و اسلات‌های 09:40 به بعد باقی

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

## TEST-AVAIL-003

### Test ID
`TEST-AVAIL-003`

### Related Task
`P10-T012`

### Related Requirement
FR-012

### Test Objective
حذف اسلات‌های گذشته و کمتر از min_lead_time

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
زمان فعلی 08:30، min_lead=60

### When
slots()

### Then
اسلات‌های قبل از 09:30 حذف شوند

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

## TEST-AVAIL-004

### Test ID
`TEST-AVAIL-004`

### Related Task
`P10-T012`

### Related Requirement
FR-012

### Test Objective
پشتیبانی چند بازه کاری در یک روز (صبح/عصر)

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
بازه‌های 09:00-12:00 و 16:00-18:00

### When
slots()

### Then
اسلات‌ها جداگانه و بدون عبور از مرز بازه‌ها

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
