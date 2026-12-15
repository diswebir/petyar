# Test Plan — P01-T004: طراحی ساختار پروژه و قواعد نام‌گذاری

- **Task**: `P01-T004` — طراحی ساختار پروژه و قواعد نام‌گذاری
- **Phase**: `P01` — Product & System Architecture
- **Requirements**: NFR-15
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-DOC-010

### Test ID
`TEST-DOC-010`

### Related Task
`P01-T004`

### Related Requirement
NFR-15

### Test Objective
بازبینی سازگاری ساختار با الزام امنیت مسیرها

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
بخش ۱۶ و ۲۷ Master Prompt

### When
بررسی مسیر فایل‌های خصوصی در ساختار

### Then
documents/tests/storage خارج از public باشند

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
