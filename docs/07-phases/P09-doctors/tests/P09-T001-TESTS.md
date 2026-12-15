# Test Plan — P09-T001: جدول doctors و ایجاد همزمان حساب کاربری پزشک

- **Task**: `P09-T001` — جدول doctors و ایجاد همزمان حساب کاربری پزشک
- **Phase**: `P09` — Doctor Management
- **Requirements**: FR-006
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-DOCTOR-001

### Test ID
`TEST-DOCTOR-001`

### Related Task
`P09-T001`

### Related Requirement
FR-006

### Test Objective
ایجاد پزشک و ورود موفق

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
مدیر admin

### When
ایجاد پزشک و سپس ورود با حساب جدید

### Then
ورود موفق و ریدایرکت به داشبورد پزشک

### Expected Database State
users+doctors ساخته شوند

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
