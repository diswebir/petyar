# Test Plan — P08-T007: تنظیم سقف حیوانات ویزیت‌نشده و سرویس canAddUnvisited

- **Task**: `P08-T007` — تنظیم سقف حیوانات ویزیت‌نشده و سرویس canAddUnvisited
- **Phase**: `P08` — Pet Management
- **Requirements**: FR-023
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-PET-001

### Test ID
`TEST-PET-001`

### Related Task
`P08-T007`

### Related Requirement
FR-023

### Test Objective
محدودیت ۳ حیوان ویزیت‌نشده

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
مشتری با ۳ حیوان unvisited

### When
درخواست افزودن حیوان چهارم

### Then
رد با پیام «سقف حیوانات ویزیت‌نشده تکمیل است»

### Expected Database State
حیوان جدید ساخته نشود

### Expected UI State
پیام خطا + شمارنده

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
