# Test Plan — P17-T004: گزارش‌های تخصصی: پزشکان، عملکرد، بیماری‌ها، نوع حیوان، فعالیت کاربران، پشتیبان‌گیری

- **Task**: `P17-T004` — گزارش‌های تخصصی: پزشکان، عملکرد، بیماری‌ها، نوع حیوان، فعالیت کاربران، پشتیبان‌گیری
- **Phase**: `P17` — Reporting Engine
- **Requirements**: FR-026، FR-005
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-RPT-005

### Test ID
`TEST-RPT-005`

### Related Task
`P17-T004`

### Related Requirement
FR-026، FR-005

### Test Objective
گزارش عملکرد پزشک با محدودیت دسترسی

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
پزشک و مدیر

### When
اجرای گزارش

### Then
پزشک فقط عملکرد خود؛ مدیر همه

### Expected Database State
—

### Expected UI State
—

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
