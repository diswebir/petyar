# Test Plan — P00-T003: استخراج ابهامات و ثبت سؤالات باز

- **Task**: `P00-T003` — استخراج ابهامات و ثبت سؤالات باز
- **Phase**: `P00` — Discovery & Requirements Analysis
- **Requirements**: (بخش ۵ Master Prompt)
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-DOC-003

### Test ID
`TEST-DOC-003`

### Related Task
`P00-T003`

### Related Requirement
(بخش ۵ Master Prompt)

### Test Objective
بازبینی تفکیک سؤالات و فرض موقت

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
فهرست سؤالات بخش ۵

### When
مقایسه OPEN_QUESTIONS با ASSUMPTIONS

### Then
هر سؤال غیرمسدودکننده فرض متناظر دارد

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
