# Test Plan — P09-T002: DoctorService: ویرایش پروفایل، تخصص و مدت ویزیت

- **Task**: `P09-T002` — DoctorService: ویرایش پروفایل، تخصص و مدت ویزیت
- **Phase**: `P09` — Doctor Management
- **Requirements**: FR-006
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-DOCTOR-002

### Test ID
`TEST-DOCTOR-002`

### Related Task
`P09-T002`

### Related Requirement
FR-006

### Test Objective
اعتبارسنجی مدت ویزیت و استراحت پزشک

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
ورودی نامعتبر

### When
ذخیره پروفایل

### Then
خطای اعتبارسنجی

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
