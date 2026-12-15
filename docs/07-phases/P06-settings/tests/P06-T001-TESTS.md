# Test Plan — P06-T001: جدول settings و ثبت‌نام (Registry) همه تنظیمات

- **Task**: `P06-T001` — جدول settings و ثبت‌نام (Registry) همه تنظیمات
- **Phase**: `P06` — Core Settings & White Label (+ Activity Log Base)
- **Requirements**: FR-008
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-SET-001

### Test ID
`TEST-SET-001`

### Related Task
`P06-T001`

### Related Requirement
FR-008

### Test Objective
خواندن تنظیمات پیش‌فرض با نوع صحیح

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
Seeder اجرا شده

### When
Settings::get("booking.default_visit_duration")

### Then
مقدار 30 از نوع int برگردد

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
