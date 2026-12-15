# Test Plan — P05-T008: مدیریت کاربران و نقش‌ها (Admin) و تست‌های احراز/مجوز

- **Task**: `P05-T008` — مدیریت کاربران و نقش‌ها (Admin) و تست‌های احراز/مجوز
- **Phase**: `P05` — Authentication & Authorization
- **Requirements**: NFR-05
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-PERM-005

### Test ID
`TEST-PERM-005`

### Related Task
`P05-T008`

### Related Requirement
NFR-05

### Test Objective
فقط admin به مدیریت کاربران دسترسی دارد

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
کاربر doctor/customer

### When
GET /admin/users

### Then
403 برای غیر admin

### Expected Database State
—

### Expected UI State
—

### Test Type
Permission (دسترسی)

### Execution Method
خودکار (PHPUnit Feature/Unit) در محیط تست؛ در حالت PLAN: اجرا نشده.

### Actual Result
PENDING

### Status
`NOT_RUN`

### Evidence
PENDING — خروجی واقعی اجرا پس از IMPLEMENT ثبت می‌شود.

---
