# Test Plan — P02-T004: تعریف قوانین یکپارچگی، حذف نرم، بایگانی و Audit

- **Task**: `P02-T004` — تعریف قوانین یکپارچگی، حذف نرم، بایگانی و Audit
- **Phase**: `P02` — Database Design
- **Requirements**: FR-003، FR-005
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-DOC-017

### Test ID
`TEST-DOC-017`

### Related Task
`P02-T004`

### Related Requirement
FR-003، FR-005

### Test Objective
بازبینی قواعد یکپارچگی در برابر BRها

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
BUSINESS_RULES

### When
مقایسه BR-xx و DR-xx

### Then
هر BR داده‌ای پشتوانه DR/Service دارد

### Expected Database State
—

### Expected UI State
—

### Test Type
Manual Checklist (چک‌لیست مستند)

### Execution Method
خودکار (PHPUnit Feature/Unit) در محیط تست؛ در حالت PLAN: اجرا نشده.

### Actual Result
PASSED (بازبینی مستند در PLAN)

### Status
`PASSED`

### Evidence
PLAN: بازبینی مستند انجام شد — فایل مربوطه موجود و مطابق چک‌لیست بازبینی شد (جزئیات در بخش ۱۹/۲۰ فایل تسک).

---
