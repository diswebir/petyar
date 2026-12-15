# Test Plan — P01-T005: طراحی ماتریس نقش‌ها و مجوزها (RBAC)

- **Task**: `P01-T005` — طراحی ماتریس نقش‌ها و مجوزها (RBAC)
- **Phase**: `P01` — Product & System Architecture
- **Requirements**: (بخش ۷.۴ Master Prompt)، NFR-05
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-DOC-011

### Test ID
`TEST-DOC-011`

### Related Task
`P01-T005`

### Related Requirement
(بخش ۷.۴ Master Prompt)، NFR-05

### Test Objective
بازبینی پوشش ماتریس مجوزها

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
بخش ۷.۴ Master Prompt و فهرست FRها

### When
بررسی منابع/عمل‌ها در ماتریس

### Then
هیچ منبعی بدون مجوز و Scope نباشد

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
