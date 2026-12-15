# Test Plan — P17-T007: صفحه گزارش‌ها (انتخاب، فیلتر، جدول/نمودار، صفحه‌بندی)

- **Task**: `P17-T007` — صفحه گزارش‌ها (انتخاب، فیلتر، جدول/نمودار، صفحه‌بندی)
- **Phase**: `P17` — Reporting Engine
- **Requirements**: FR-026
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-RPT-008

### Test ID
`TEST-RPT-008`

### Related Task
`P17-T007`

### Related Requirement
FR-026

### Test Objective
نمایش و فیلتر گزارش از UI

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
admin

### When
GET /admin/reports/{key}

### Then
جدول/نمودار مطابق فیلتر

### Expected Database State
—

### Expected UI State
صفحه گزارش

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
