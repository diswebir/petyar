# Test Plan — P02-T001: طراحی ERD و روابط موجودیت‌ها

- **Task**: `P02-T001` — طراحی ERD و روابط موجودیت‌ها
- **Phase**: `P02` — Database Design
- **Requirements**: (بخش ۱۵ Master Prompt)
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-DOC-014

### Test ID
`TEST-DOC-014`

### Related Task
`P02-T001`

### Related Requirement
(بخش ۱۵ Master Prompt)

### Test Objective
بازبینی پوشش موجودیت‌های پیشنهادی

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
فهرست موجودیت‌های بخش ۱۵ Master Prompt

### When
مقایسه با ERD

### Then
همه موجودیت‌ها یا معادل منطقی موجود باشند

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
