# Test Plan — P14-T004: اعمال سقف حیوانات ویزیت‌نشده در UI و Backend پنل مشتری

- **Task**: `P14-T004` — اعمال سقف حیوانات ویزیت‌نشده در UI و Backend پنل مشتری
- **Phase**: `P14` — Customer Panel
- **Requirements**: FR-023
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-PET-014

### Test ID
`TEST-PET-014`

### Related Task
`P14-T004`

### Related Requirement
FR-023

### Test Objective
رد افزودن حیوان چهارم از پنل مشتری

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
مشتری با ۳ حیوان unvisited

### When
POST /customer/pets

### Then
رد با پیام «سقف تکمیل است»

### Expected Database State
—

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
