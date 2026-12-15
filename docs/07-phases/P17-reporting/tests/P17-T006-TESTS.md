# Test Plan — P17-T006: خروجی PDF فارسی/RTL و نسخه چاپ

- **Task**: `P17-T006` — خروجی PDF فارسی/RTL و نسخه چاپ
- **Phase**: `P17` — Reporting Engine
- **Requirements**: FR-026
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-RPT-007

### Test ID
`TEST-RPT-007`

### Related Task
`P17-T006`

### Related Requirement
FR-026

### Test Objective
تولید PDF فارسی/RTL

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
گزارش نمونه

### When
PdfExporter::export

### Then
فایل PDF با متن فارسی صحیح

### Expected Database State
—

### Expected UI State
پیش‌نمایش/چاپ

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
