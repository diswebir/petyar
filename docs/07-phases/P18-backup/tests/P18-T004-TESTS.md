# Test Plan — P18-T004: سیاست نگهداری: حذف نسخه‌های قدیمی طبق keep_copies

- **Task**: `P18-T004` — سیاست نگهداری: حذف نسخه‌های قدیمی طبق keep_copies
- **Phase**: `P18` — Backup & Integrations
- **Requirements**: FR-027
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-BACKUP-004

### Test ID
`TEST-BACKUP-004`

### Related Task
`P18-T004`

### Related Requirement
FR-027

### Test Objective
اعمال سیاست نگهداری تعداد نسخه

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
keep_copies=3 و 5 بکاپ

### When
اجرای retention

### Then
۲ نسخه قدیمی حذف، ۳ جدید بماند

### Expected Database State
—

### Expected UI State
—

### Test Type
Feature (فیچر)

### Execution Method
خودکار (PHPUnit Feature/Unit) در محیط تست؛ در حالت PLAN: اجرا نشده.

### Actual Result
PENDING

### Status
`NOT_RUN`

### Evidence
PENDING — خروجی واقعی اجرا پس از IMPLEMENT ثبت می‌شود.

---
