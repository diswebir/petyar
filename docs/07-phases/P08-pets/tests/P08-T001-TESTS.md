# Test Plan — P08-T001: جداول و CRUD انواع حیوانات و نژادها

- **Task**: `P08-T001` — جداول و CRUD انواع حیوانات و نژادها
- **Phase**: `P08` — Pet Management
- **Requirements**: FR-002
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-PET-003

### Test ID
`TEST-PET-003`

### Related Task
`P08-T001`

### Related Requirement
FR-002

### Test Objective
ایجاد نوع/نژاد و رد نژاد نامرتبط

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
نوع سگ و گربه

### When
تلاش ثبت حیوان با نوع سگ و نژاد گربه

### Then
خطای اعتبارسنجی وابستگی

### Expected Database State
رکورد ساخته نشود

### Expected UI State
پیام خطا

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
