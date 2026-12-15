# Test Plan — P08-T009: اعمال سقف ویزیت‌نشده در همه مسیرهای ایجاد حیوان

- **Task**: `P08-T009` — اعمال سقف ویزیت‌نشده در همه مسیرهای ایجاد حیوان
- **Phase**: `P08` — Pet Management
- **Requirements**: FR-023
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-PET-012

### Test ID
`TEST-PET-012`

### Related Task
`P08-T009`

### Related Requirement
FR-023

### Test Objective
اعمال سقف در مسیر مدیر

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
مشتری با سقف پر

### When
POST /admin/pets

### Then
رد با پیام مناسب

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
