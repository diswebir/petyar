# Test Plan — P11-T012: اعمال محدودیت‌های زمانی: حداقل فاصله تا نوبت و حداکثر افق رزرو

- **Task**: `P11-T012` — اعمال محدودیت‌های زمانی: حداقل فاصله تا نوبت و حداکثر افق رزرو
- **Phase**: `P11` — Booking Engine
- **Requirements**: FR-018
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-BOOKING-020

### Test ID
`TEST-BOOKING-020`

### Related Task
`P11-T012`

### Related Requirement
FR-018

### Test Objective
رد نوبت زودتر از حداقل فاصله

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
min_lead=60min و زمان فعلی 10:00

### When
درخواست 10:30

### Then
رد با پیام مناسب

### Expected Database State
—

### Expected UI State
پیام خطا

### Test Type
Validation (اعتبارسنجی)

### Execution Method
خودکار (PHPUnit Feature/Unit) در محیط تست؛ در حالت PLAN: اجرا نشده.

### Actual Result
PENDING

### Status
`NOT_RUN`

### Evidence
PENDING — خروجی واقعی اجرا پس از IMPLEMENT ثبت می‌شود.

---

## TEST-BOOKING-021

### Test ID
`TEST-BOOKING-021`

### Related Task
`P11-T012`

### Related Requirement
FR-018

### Test Objective
رد نوبت فراتر از حداکثر افق

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
max_advance=60 روز

### When
درخواست روز 61

### Then
رد

### Expected Database State
—

### Expected UI State
پیام خطا

### Test Type
Validation (اعتبارسنجی)

### Execution Method
خودکار (PHPUnit Feature/Unit) در محیط تست؛ در حالت PLAN: اجرا نشده.

### Actual Result
PENDING

### Status
`NOT_RUN`

### Evidence
PENDING — خروجی واقعی اجرا پس از IMPLEMENT ثبت می‌شود.

---
