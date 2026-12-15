# Test Plan — P18-T010: مستندسازی Cron cPanel و تست‌های جامع بکاپ/بازیابی

- **Task**: `P18-T010` — مستندسازی Cron cPanel و تست‌های جامع بکاپ/بازیابی
- **Phase**: `P18` — Backup & Integrations
- **Requirements**: FR-027
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-BACKUP-008

### Test ID
`TEST-BACKUP-008`

### Related Task
`P18-T010`

### Related Requirement
FR-027

### Test Objective
اجرای رگرسیون بکاپ و بازیابی

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
مجموعه P18

### When
اجرای تست

### Then
PASS

### Expected Database State
—

### Expected UI State
—

### Test Type
Regression (بازگشتی)

### Execution Method
خودکار (PHPUnit Feature/Unit) در محیط تست؛ در حالت PLAN: اجرا نشده.

### Actual Result
PENDING

### Status
`NOT_RUN`

### Evidence
PENDING — خروجی واقعی اجرا پس از IMPLEMENT ثبت می‌شود.

---
