# Test Plan — P12-T001: جداول visits و medical_record_entries با مدل‌ها

- **Task**: `P12-T001` — جداول visits و medical_record_entries با مدل‌ها
- **Phase**: `P12` — Medical Records
- **Requirements**: FR-003
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-MED-001

### Test ID
`TEST-MED-001`

### Related Task
`P12-T001`

### Related Requirement
FR-003

### Test Objective
ساختار ویزیت و ورودی‌های پرونده

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
داده معتبر

### When
ایجاد Visit و Entry

### Then
ذخیره و روابط درست

### Expected Database State
visits + medical_record_entries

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
