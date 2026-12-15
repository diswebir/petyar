# Test Plan — P11-T015: شروع، تکمیل و عدم حضور نوبت (start/complete/no_show)

- **Task**: `P11-T015` — شروع، تکمیل و عدم حضور نوبت (start/complete/no_show)
- **Phase**: `P11` — Booking Engine
- **Requirements**: FR-015، FR-016
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-BOOKING-024

### Test ID
`TEST-BOOKING-024`

### Related Task
`P11-T015`

### Related Requirement
FR-015، FR-016

### Test Objective
شروع و تکمیل نوبت

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
نوبت confirmed

### When
start سپس complete

### Then
گذارهای درست و رویداد تکمیل

### Expected Database State
appointments/status/histories

### Expected UI State
—

### Test Type
Feature (فیچر)

### Execution Method
خودکار (PHPUnit Feature/Unit) در محیط تست؛ در حالت PLAN: اجرا نشده.

### Actual Result
PENDING

### Status
`NOT_RUN`

### Evidence
PENDING — خروجی واقعی اجرا پس از IMPLEMENT ثبت می‌شود.

---

## TEST-BOOKING-025

### Test ID
`TEST-BOOKING-025`

### Related Task
`P11-T015`

### Related Requirement
FR-015، FR-016

### Test Objective
ثبت عدم حضور پس از زمان نوبت

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
نوبت confirmed با زمان گذشته

### When
markNoShow

### Then
status=no_show و آزادسازی slot

### Expected Database State
—

### Expected UI State
—

### Test Type
Feature (فیچر)

### Execution Method
خودکار (PHPUnit Feature/Unit) در محیط تست؛ در حالت PLAN: اجرا نشده.

### Actual Result
PENDING

### Status
`NOT_RUN`

### Evidence
PENDING — خروجی واقعی اجرا پس از IMPLEMENT ثبت می‌شود.

---
