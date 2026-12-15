# Test Plan — P11-T010: پیاده‌سازی آزادسازی ظرفیت هنگام گذارهای آزادکننده (cancel/reject/expire/no_show)

- **Task**: `P11-T010` — پیاده‌سازی آزادسازی ظرفیت هنگام گذارهای آزادکننده (cancel/reject/expire/no_show)
- **Phase**: `P11` — Booking Engine
- **Requirements**: FR-015، FR-016
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-BOOKING-011

### Test ID
`TEST-BOOKING-011`

### Related Task
`P11-T010`

### Related Requirement
FR-015، FR-016

### Test Objective
آزادسازی ظرفیت پس از لغو

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
نوبت confirmed

### When
cancel توسط مشتری/مدیر

### Then
حذف slot و ظهور دوباره در Availability

### Expected Database State
appointment_slots حذف، status=cancelled

### Expected UI State
پیام موفقیت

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
