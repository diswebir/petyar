# Test Plan — P17-T005: خروجی CSV سازگار با فارسی و Excel

- **Task**: `P17-T005` — خروجی CSV سازگار با فارسی و Excel
- **Phase**: `P17` — Reporting Engine
- **Requirements**: FR-026
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-RPT-006

### Test ID
`TEST-RPT-006`

### Related Task
`P17-T005`

### Related Requirement
FR-026

### Test Objective
خروجی CSV فارسی صحیح

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
داده فارسی

### When
اجرای خروجی

### Then
فایل با BOM و نمایش صحیح فارسی

### Expected Database State
—

### Expected UI State
دانلود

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
