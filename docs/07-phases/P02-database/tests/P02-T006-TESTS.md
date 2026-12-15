# Test Plan — P02-T006: طراحی استراتژی Migration و ترتیب پایه

- **Task**: `P02-T006` — طراحی استراتژی Migration و ترتیب پایه
- **Phase**: `P02` — Database Design
- **Requirements**: NFR-02، NFR-21
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-DOC-019

### Test ID
`TEST-DOC-019`

### Related Task
`P02-T006`

### Related Requirement
NFR-02، NFR-21

### Test Objective
بازبینی ایمنی Migrationهای مخرب

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
بخش ۳۳ Master Prompt

### When
بررسی قواعد بکاپ/تأیید Migration

### Then
قاعده تأیید صریح پیش از Migration مخرب موجود باشد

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
