# Test Plan — P20-T003: Web Installer - Step3 Database Configuration + تست اتصال

- **Task**: `P20-T003` — Web Installer - Step3 Database Configuration + تست اتصال
- **Phase**: `P20` — Installer & Production Release
- **Requirements**: NFR-02
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-INSTALL-004

### Test ID
`TEST-INSTALL-004`

### Related Task
`P20-T003`

### Related Requirement
NFR-02

### Test Objective
تست اتصال دیتابیس معتبر و نامعتبر

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
دو مجموعه اعتبارنامه

### When
ارسال فرم

### Then
نامعتبر رد با پیام؛ معتبر پذیرفته و پیکربندی نوشته شود

### Expected Database State
—

### Expected UI State
پیام نتیجه

### Test Type
Installation (نصب)

### Execution Method
خودکار (PHPUnit Feature/Unit) در محیط تست؛ در حالت PLAN: اجرا نشده.

### Actual Result
PENDING

### Status
`NOT_RUN`

### Evidence
PENDING — خروجی واقعی اجرا پس از IMPLEMENT ثبت می‌شود.

---
