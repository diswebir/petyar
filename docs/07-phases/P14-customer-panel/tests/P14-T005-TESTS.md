# Test Plan — P14-T005: Modal افزودن حیوان: UI، آپلود تصویر و پیش‌نمایش، تاریخ تولد شمسی

- **Task**: `P14-T005` — Modal افزودن حیوان: UI، آپلود تصویر و پیش‌نمایش، تاریخ تولد شمسی
- **Phase**: `P14` — Customer Panel
- **Requirements**: FR-024
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-PET-015

### Test ID
`TEST-PET-015`

### Related Task
`P14-T005`

### Related Requirement
FR-024

### Test Objective
باز شدن Modal و فیلتر نژاد بر اساس نوع

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
کلیک افزودن حیوان

### When
انتخاب نوع سگ

### Then
نژادهای سگ نمایش و بقیه حذف شوند

### Expected Database State
—

### Expected UI State
Modal

### Test Type
UI (رابط کاربری)

### Execution Method
خودکار (PHPUnit Feature/Unit) در محیط تست؛ در حالت PLAN: اجرا نشده.

### Actual Result
PENDING

### Status
`NOT_RUN`

### Evidence
PENDING — خروجی واقعی اجرا پس از IMPLEMENT ثبت می‌شود.

---
