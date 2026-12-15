# Test Plan — P14-T001: Layout پنل مشتری و داشبورد مشتری

- **Task**: `P14-T001` — Layout پنل مشتری و داشبورد مشتری
- **Phase**: `P14` — Customer Panel
- **Requirements**: FR-021
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-CP-001

### Test ID
`TEST-CP-001`

### Related Task
`P14-T001`

### Related Requirement
FR-021

### Test Objective
داشبورد مشتری با شمارش درست حیوانات

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
مشتری با 2 visited و 1 unvisited

### When
GET /customer/dashboard

### Then
شمارش ۳ حیوان، ۲ ویزیت‌شده، ۱ ویزیت‌نشده

### Expected Database State
—

### Expected UI State
کارت‌ها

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
