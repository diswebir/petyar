# Test Plan — P11-T007: BookingService::reschedule (جابه‌جایی نوبت با حفظ قوانین)

- **Task**: `P11-T007` — BookingService::reschedule (جابه‌جایی نوبت با حفظ قوانین)
- **Phase**: `P11` — Booking Engine
- **Requirements**: FR-014، FR-016
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-BOOKING-017

### Test ID
`TEST-BOOKING-017`

### Related Task
`P11-T007`

### Related Requirement
FR-014، FR-016

### Test Objective
جابه‌جایی موفق نوبت

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
نوبت موجود

### When
reschedule به اسلات آزاد

### Then
اسلات قبلی آزاد و جدید اشغال، تاریخچه ثبت

### Expected Database State
appointment_slots به‌روز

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

## TEST-BOOKING-018

### Test ID
`TEST-BOOKING-018`

### Related Task
`P11-T007`

### Related Requirement
FR-014، FR-016

### Test Objective
شکست جابه‌جایی در صورت اشغال بودن اسلات جدید و بازگشت

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
اسلات جدید اشغال

### When
reschedule

### Then
خطا و حفظ نوبت قبلی

### Expected Database State
اسلات قبلی همچنان اشغال

### Expected UI State
پیام خطا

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
