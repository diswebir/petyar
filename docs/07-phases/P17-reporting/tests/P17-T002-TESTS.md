# Test Plan — P17-T002: گزارش‌های پایه: مشتریان، حیوانات، بیمه

- **Task**: `P17-T002` — گزارش‌های پایه: مشتریان، حیوانات، بیمه
- **Phase**: `P17` — Reporting Engine
- **Requirements**: FR-026، FR-025
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-RPT-002

### Test ID
`TEST-RPT-002`

### Related Task
`P17-T002`

### Related Requirement
FR-026، FR-025

### Test Objective
صحت گزارش مشتریان/حیوانات

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
داده نمونه

### When
اجرای گزارش

### Then
ردیف‌ها مطابق فیلتر

### Expected Database State
—

### Expected UI State
جدول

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

## TEST-RPT-003

### Test ID
`TEST-RPT-003`

### Related Task
`P17-T002`

### Related Requirement
FR-026، FR-025

### Test Objective
گزارش بیمه‌های منقضی و نزدیک انقضا

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
بیمه‌ها با تاریخ‌های مختلف

### When
اجرای گزارش

### Then
فقط بیمه‌های وضعیت مورد نظر

### Expected Database State
—

### Expected UI State
جدول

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
