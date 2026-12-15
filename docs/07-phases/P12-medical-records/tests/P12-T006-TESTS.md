# Test Plan — P12-T006: UI پزشک: فرم ثبت/تکمیل ویزیت و افزودن اقلام پرونده

- **Task**: `P12-T006` — UI پزشک: فرم ثبت/تکمیل ویزیت و افزودن اقلام پرونده
- **Phase**: `P12` — Medical Records
- **Requirements**: FR-003
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-MED-008

### Test ID
`TEST-MED-008`

### Related Task
`P12-T006`

### Related Requirement
FR-003

### Test Objective
ثبت ویزیت از UI پزشک

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
پزشک مجاز

### When
POST فرم ویزیت

### Then
ذخیره Draft و امکان تکمیل

### Expected Database State
—

### Expected UI State
پیام موفقیت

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
