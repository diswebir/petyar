# Test Plan — P19-T004: تست‌های دسترسی و امنیت (Permission Matrix، Scope، CSRF، ورود)

- **Task**: `P19-T004` — تست‌های دسترسی و امنیت (Permission Matrix، Scope، CSRF، ورود)
- **Phase**: `P19` — Final QA & Optimization
- **Requirements**: NFR-04..NFR-09
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-PERM-006

### Test ID
`TEST-PERM-006`

### Related Task
`P19-T004`

### Related Requirement
NFR-04..NFR-09

### Test Objective
بازبینی جامع ماتریس مجوزها

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
سه نقش

### When
آزمون دسترسی هر منبع

### Then
مطابقت با PERMISSION_MATRIX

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
