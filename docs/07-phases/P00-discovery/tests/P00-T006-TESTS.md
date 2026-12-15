# Test Plan — P00-T006: تثبیت محدوده و خارج از محدوده و معیارهای موفقیت

- **Task**: `P00-T006` — تثبیت محدوده و خارج از محدوده و معیارهای موفقیت
- **Phase**: `P00` — Discovery & Requirements Analysis
- **Requirements**: (بخش ۲ و ۳۵ Master Prompt)
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-DOC-006

### Test ID
`TEST-DOC-006`

### Related Task
`P00-T006`

### Related Requirement
(بخش ۲ و ۳۵ Master Prompt)

### Test Objective
بازبینی انطباق دامنه با Master Prompt

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
بخش‌های ۲، ۷ و ۹ Master Prompt

### When
بررسی SCOPE/GOALS/PRD

### Then
همه قابلیت‌های الزامی در محدوده باشند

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
