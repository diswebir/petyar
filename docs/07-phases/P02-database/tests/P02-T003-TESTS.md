# Test Plan — P02-T003: تدوین فرهنگ داده، Enumها و قواعد محاسباتی

- **Task**: `P02-T003` — تدوین فرهنگ داده، Enumها و قواعد محاسباتی
- **Phase**: `P02` — Database Design
- **Requirements**: FR-004، FR-020، FR-023
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-DOC-016

### Test ID
`TEST-DOC-016`

### Related Task
`P02-T003`

### Related Requirement
FR-004، FR-020، FR-023

### Test Objective
بازبینی هم‌خوانی Enumهای فرهنگ داده با اسکیما

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
DATA_DICTIONARY و DATABASE_SCHEMA

### When
مقایسه مقادیر Enum

### Then
همه مقادیر یکسان باشند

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
