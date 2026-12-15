# Test Plan — P12-T003: جدول medical_record_revisions (تاریخچه اصلاح)

- **Task**: `P12-T003` — جدول medical_record_revisions (تاریخچه اصلاح)
- **Phase**: `P12` — Medical Records
- **Requirements**: FR-003
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-MED-003

### Test ID
`TEST-MED-003`

### Related Task
`P12-T003`

### Related Requirement
FR-003

### Test Objective
اصلاح رکورد پزشکی نسخه قبلی را حفظ می‌کند

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
ویزیت موجود

### When
اصلاح diagnosis_summary

### Then
رکورد revision با مقدار قبلی ذخیره شود

### Expected Database State
medical_record_revisions ردیف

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
