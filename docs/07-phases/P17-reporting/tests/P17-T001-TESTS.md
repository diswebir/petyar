# Test Plan — P17-T001: ReportRegistry و زیرساخت تعریف گزارش‌ها (فیلتر/ستون/نمودار/مجوز)

- **Task**: `P17-T001` — ReportRegistry و زیرساخت تعریف گزارش‌ها (فیلتر/ستون/نمودار/مجوز)
- **Phase**: `P17` — Reporting Engine
- **Requirements**: FR-026
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-RPT-001

### Test ID
`TEST-RPT-001`

### Related Task
`P17-T001`

### Related Requirement
FR-026

### Test Objective
ثبت و بازیابی تعریف گزارش در Registry

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
تعریف نمونه

### When
ثبت در Registry

### Then
متادیتای صحیح برگردد

### Expected Database State
—

### Expected UI State
—

### Test Type
Unit (واحد)

### Execution Method
خودکار (PHPUnit Feature/Unit) در محیط تست؛ در حالت PLAN: اجرا نشده.

### Actual Result
PENDING

### Status
`NOT_RUN`

### Evidence
PENDING — خروجی واقعی اجرا پس از IMPLEMENT ثبت می‌شود.

---
