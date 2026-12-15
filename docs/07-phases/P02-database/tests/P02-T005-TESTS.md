# Test Plan — P02-T005: طراحی استراتژی ایندکس‌گذاری

- **Task**: `P02-T005` — طراحی استراتژی ایندکس‌گذاری
- **Phase**: `P02` — Database Design
- **Requirements**: NFR-10، NFR-11
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-DOC-018

### Test ID
`TEST-DOC-018`

### Related Task
`P02-T005`

### Related Requirement
NFR-10، NFR-11

### Test Objective
بازبینی ایندکس کوئری‌های کلیدی

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
FR-012, FR-013, FR-018, FR-004

### When
بررسی کوئری‌های نمونه در برابر ایندکس‌ها

### Then
هر کوئری کلیدی حداقل یک ایندکس مناسب داشته باشد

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
