# Test Plan — P05-T001: Migration و مدل‌های هویت (users, roles, permissions, role_permissions, sessions, login_attempts)

- **Task**: `P05-T001` — Migration و مدل‌های هویت (users, roles, permissions, role_permissions, sessions, login_attempts)
- **Phase**: `P05` — Authentication & Authorization
- **Requirements**: NFR-04، NFR-05
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-AUTH-000

### Test ID
`TEST-AUTH-000`

### Related Task
`P05-T001`

### Related Requirement
NFR-04، NFR-05

### Test Objective
ایجاد صحیح جداول هویت و یکتایی‌ها

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
دیتابیس تست

### When
اجرای Migration و Seeder

### Then
جداول و رکوردهای نقش/مجوز ایجاد شوند

### Expected Database State
۳ نقش و مجوزهای پایه

### Expected UI State
—

### Test Type
Database (دیتابیس)

### Execution Method
خودکار (PHPUnit Feature/Unit) در محیط تست؛ در حالت PLAN: اجرا نشده.

### Actual Result
PENDING

### Status
`NOT_RUN`

### Evidence
PENDING — خروجی واقعی اجرا پس از IMPLEMENT ثبت می‌شود.

---
