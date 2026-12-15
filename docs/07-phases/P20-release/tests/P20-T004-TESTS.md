# Test Plan — P20-T004: Web Installer - Step4 Database Installation (Migration) + بررسی داده موجود

- **Task**: `P20-T004` — Web Installer - Step4 Database Installation (Migration) + بررسی داده موجود
- **Phase**: `P20` — Installer & Production Release
- **Requirements**: NFR-02، NFR-21
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-INSTALL-005

### Test ID
`TEST-INSTALL-005`

### Related Task
`P20-T004`

### Related Requirement
NFR-02، NFR-21

### Test Objective
اجرای Migration و Seeder پایه در نصب تازه

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
دیتابیس خالی

### When
اجرای Step4

### Then
جداول و داده‌های پایه ایجاد شوند

### Expected Database State
—

### Expected UI State
پیام موفقیت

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
