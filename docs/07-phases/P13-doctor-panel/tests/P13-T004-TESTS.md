# Test Plan — P13-T004: فهرست نوبت‌های پزشک با فیلتر وضعیت/تاریخ و صفحه‌بندی

- **Task**: `P13-T004` — فهرست نوبت‌های پزشک با فیلتر وضعیت/تاریخ و صفحه‌بندی
- **Phase**: `P13` — Doctor Panel
- **Requirements**: FR-019
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-CAL-006

### Test ID
`TEST-CAL-006`

### Related Task
`P13-T004`

### Related Requirement
FR-019

### Test Objective
فیلتر نوبت‌های پزشک

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
نوبت‌ها با وضعیت‌های مختلف

### When
GET /doctor/appointments?status=pending

### Then
فقط نوبت‌های pending پزشک جاری

### Expected Database State
—

### Expected UI State
جدول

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
