# Test Plan — P11-T002: جدول appointment_slots با قید یکتایی مؤثر (doctor_id, slot_start)

- **Task**: `P11-T002` — جدول appointment_slots با قید یکتایی مؤثر (doctor_id, slot_start)
- **Phase**: `P11` — Booking Engine
- **Requirements**: FR-013
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-BOOKING-004

### Test ID
`TEST-BOOKING-004`

### Related Task
`P11-T002`

### Related Requirement
FR-013

### Test Objective
قید یکتایی اسلات مانع درج تکراری می‌شود

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
یک ردیف slot موجود

### When
درج ردیف دوم با همان doctor_id/slot_start

### Then
خطای یکتایی دیتابیس

### Expected Database State
فقط یک ردیف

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
