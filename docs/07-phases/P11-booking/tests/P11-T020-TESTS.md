# Test Plan — P11-T020: سرویس انقضای نوبت‌های Pending (BookingExpiryService) و اتصال به زمان‌بندی

- **Task**: `P11-T020` — سرویس انقضای نوبت‌های Pending (BookingExpiryService) و اتصال به زمان‌بندی
- **Phase**: `P11` — Booking Engine
- **Requirements**: FR-015، FR-018
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-BOOKING-013

### Test ID
`TEST-BOOKING-013`

### Related Task
`P11-T020`

### Related Requirement
FR-015، FR-018

### Test Objective
انقضای نوبت Pending پس از مهلت

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
نوبت pending با created_at > 60 دقیقه

### When
اجرای expireDue

### Then
status=expired و حذف slot

### Expected Database State
status=expired، slot حذف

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
