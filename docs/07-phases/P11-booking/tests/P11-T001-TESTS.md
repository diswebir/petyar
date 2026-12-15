# Test Plan — P11-T001: جداول appointment_types, appointments, appointment_status_histories و مدل‌ها

- **Task**: `P11-T001` — جداول appointment_types, appointments, appointment_status_histories و مدل‌ها
- **Phase**: `P11` — Booking Engine
- **Requirements**: FR-014، FR-015
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-BOOKING-003

### Test ID
`TEST-BOOKING-003`

### Related Task
`P11-T001`

### Related Requirement
FR-014، FR-015

### Test Objective
ایجاد نوبت و ثبت تاریخچه وضعیت

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
داده معتبر

### When
ایجاد Appointment و history

### Then
رکوردها با FK درست

### Expected Database State
appointments + appointment_status_histories

### Expected UI State
—

### Test Type
Database (دیتابیس)

### Execution Method
خودکار (PHPUnit Feature/Unit) در محیط تست؛ در حالت PLAN: اجرا نشده.

### Actual Result
PENDING

### Status
`NOT_RUN`

### Evidence
PENDING — خروجی واقعی اجرا پس از IMPLEMENT ثبت می‌شود.

---
