# Test Plan — P20-T009: مستندات نصب cPanel، به‌روزرسانی، عیب‌یابی و یادداشت انتشار

- **Task**: `P20-T009` — مستندات نصب cPanel، به‌روزرسانی، عیب‌یابی و یادداشت انتشار
- **Phase**: `P20` — Installer & Production Release
- **Requirements**: NFR-16
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-RELEASE-003

### Test ID
`TEST-RELEASE-003`

### Related Task
`P20-T009`

### Related Requirement
NFR-16

### Test Objective
بازبینی کامل بودن راهنمای نصب برای کاربر غیربرنامه‌نویس

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
مستندات نصب

### When
پیگیری گام‌ها

### Then
همه گام‌ها بدون SSH قابل انجام باشد

### Expected Database State
—

### Expected UI State
—

### Test Type
Manual Checklist (چک‌لیست مستند)

### Execution Method
خودکار (PHPUnit Feature/Unit) در محیط تست؛ در حالت PLAN: اجرا نشده.

### Actual Result
PENDING

### Status
`NOT_RUN`

### Evidence
PENDING — خروجی واقعی اجرا پس از IMPLEMENT ثبت می‌شود.

---
