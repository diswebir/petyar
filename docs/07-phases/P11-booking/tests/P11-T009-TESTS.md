# Test Plan — P11-T009: State Machine نوبت: تعریف گذارهای مجاز و نگهبان‌ها

- **Task**: `P11-T009` — State Machine نوبت: تعریف گذارهای مجاز و نگهبان‌ها
- **Phase**: `P11` — Booking Engine
- **Requirements**: FR-015
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-BOOKING-010

### Test ID
`TEST-BOOKING-010`

### Related Task
`P11-T009`

### Related Requirement
FR-015

### Test Objective
گذارهای مجاز و نامعتبر وضعیت

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
نوبت در هر وضعیت

### When
فراخوانی transition برای گذارهای مختلف

### Then
فقط گذارهای جدول مجاز؛ نامعتبر استثنا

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
