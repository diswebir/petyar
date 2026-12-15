# Test Plan — P04-T006: راه‌اندازی محیط تست (PHPUnit/Pest) و پایگاه تست دیتابیس

- **Task**: `P04-T006` — راه‌اندازی محیط تست (PHPUnit/Pest) و پایگاه تست دیتابیس
- **Phase**: `P04` — Project Foundation & Installation Proof
- **Requirements**: NFR-15
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-ENV-004

### Test ID
`TEST-ENV-004`

### Related Task
`P04-T006`

### Related Requirement
NFR-15

### Test Objective
اجرای موفق تست نمونه در محیط تست

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
محیط تست پیکربندی‌شده

### When
اجرای تست smoke

### Then
همه تست‌ها PASS

### Expected Database State
—

### Expected UI State
—

### Test Type
Integration (یکپارچگی)

### Execution Method
خودکار (PHPUnit Feature/Unit) در محیط تست؛ در حالت PLAN: اجرا نشده.

### Actual Result
PENDING

### Status
`NOT_RUN`

### Evidence
PENDING — خروجی واقعی اجرا پس از IMPLEMENT ثبت می‌شود.

---
