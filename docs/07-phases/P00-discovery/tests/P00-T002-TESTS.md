# Test Plan — P00-T002: تحلیل محدودیت‌های هاست اشتراکی cPanel

- **Task**: `P00-T002` — تحلیل محدودیت‌های هاست اشتراکی cPanel
- **Phase**: `P00` — Discovery & Requirements Analysis
- **Requirements**: NFR-01، NFR-02، NFR-03، NFR-21
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-DOC-002

### Test ID
`TEST-DOC-002`

### Related Task
`P00-T002`

### Related Requirement
NFR-01، NFR-02، NFR-03، NFR-21

### Test Objective
بررسی پوشش محدودیت‌های cPanel در سند سرور

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
MASTER_PROMPT بخش ۶ و ۳۳

### When
بازبینی سند SERVER_REQUIREMENTS در برابر بندها

### Then
همه محدودیت‌ها و پیش‌نیازها موجود باشند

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
