# Test Plan — P03-T004: طراحی Sitemap سه پنل و صفحات عمومی

- **Task**: `P03-T004` — طراحی Sitemap سه پنل و صفحات عمومی
- **Phase**: `P03` — UI/UX & Design System
- **Requirements**: (بخش ۷ و ۱۴.۴ Master Prompt)
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-DOC-024

### Test ID
`TEST-DOC-024`

### Related Task
`P03-T004`

### Related Requirement
(بخش ۷ و ۱۴.۴ Master Prompt)

### Test Objective
بازبینی نبود صفحات عمومی غیرمجاز

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
بخش ۲ Master Prompt

### When
بررسی SITEMAP برای صفحات عمومی

### Then
تنها login/install/errors عمومی باشند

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
