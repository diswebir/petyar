# Test Plan — P00-T005: تحلیل ریسک‌ها و ثبت راهبرد کاهش

- **Task**: `P00-T005` — تحلیل ریسک‌ها و ثبت راهبرد کاهش
- **Phase**: `P00` — Discovery & Requirements Analysis
- **Requirements**: (بخش ۳۸ بند ۲۷)
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-DOC-005

### Test ID
`TEST-DOC-005`

### Related Task
`P00-T005`

### Related Requirement
(بخش ۳۸ بند ۲۷)

### Test Objective
بازبینی پوشش ریسک‌های کلیدی

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
فهرست ریسک‌های Master Prompt

### When
بررسی R-01..R-15

### Then
ریسک‌های کلیدی پوشش داده شده باشند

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
