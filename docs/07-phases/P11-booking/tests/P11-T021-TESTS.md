# Test Plan — P11-T021: ثبت رویدادهای Booking Log و تاریخچه وضعیت

- **Task**: `P11-T021` — ثبت رویدادهای Booking Log و تاریخچه وضعیت
- **Phase**: `P11` — Booking Engine
- **Requirements**: FR-005، FR-015
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-LOG-001B

### Test ID
`TEST-LOG-001B`

### Related Task
`P11-T021`

### Related Requirement
FR-005، FR-015

### Test Objective
ثبت رویداد و تاریخچه برای هر گذار وضعیت نوبت

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
نوبت در مسیر کامل

### When
تغییرات متوالی وضعیت

### Then
رکوردهای activity_logs(booking) و appointment_status_histories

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
