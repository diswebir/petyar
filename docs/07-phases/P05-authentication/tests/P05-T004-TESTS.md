# Test Plan — P05-T004: Middleware نقش و کاربر فعال (EnsureRole, EnsureUserActive)

- **Task**: `P05-T004` — Middleware نقش و کاربر فعال (EnsureRole, EnsureUserActive)
- **Phase**: `P05` — Authentication & Authorization
- **Requirements**: NFR-04، NFR-05
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-PERM-004B

### Test ID
`TEST-PERM-004B`

### Related Task
`P05-T004`

### Related Requirement
NFR-04، NFR-05

### Test Objective
جلوگیری از دسترسی نقش اشتباه به مسیر پنل دیگر

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
کاربر customer

### When
GET /admin/dashboard

### Then
پاسخ 403

### Expected Database State
—

### Expected UI State
صفحه عدم دسترسی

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
