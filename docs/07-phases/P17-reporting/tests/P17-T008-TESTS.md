# Test Plan — P17-T008: تست‌های یکپارچه گزارش‌گیری، دسترسی و محرمانگی

- **Task**: `P17-T008` — تست‌های یکپارچه گزارش‌گیری، دسترسی و محرمانگی
- **Phase**: `P17` — Reporting Engine
- **Requirements**: FR-026
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-RPT-009

### Test ID
`TEST-RPT-009`

### Related Task
`P17-T008`

### Related Requirement
FR-026

### Test Objective
اجرای رگرسیون گزارش‌ها

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
مجموعه P17

### When
اجرای تست

### Then
PASS یا ثبت دلیل

### Expected Database State
—

### Expected UI State
—

### Test Type
Regression (بازگشتی)

### Execution Method
خودکار (PHPUnit Feature/Unit) در محیط تست؛ در حالت PLAN: اجرا نشده.

### Actual Result
PENDING

### Status
`NOT_RUN`

### Evidence
PENDING — خروجی واقعی اجرا پس از IMPLEMENT ثبت می‌شود.

---
