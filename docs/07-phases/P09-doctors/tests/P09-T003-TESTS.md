# Test Plan — P09-T003: UI فهرست و پروفایل پزشکان (Admin)

- **Task**: `P09-T003` — UI فهرست و پروفایل پزشکان (Admin)
- **Phase**: `P09` — Doctor Management
- **Requirements**: FR-006
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-DOCTOR-003

### Test ID
`TEST-DOCTOR-003`

### Related Task
`P09-T003`

### Related Requirement
FR-006

### Test Objective
CRUD پزشک از پنل مدیریت

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
admin

### When
ایجاد/ویرایش پزشک

### Then
ذخیره و نمایش در فهرست

### Expected Database State
—

### Expected UI State
جدول/فرم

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
