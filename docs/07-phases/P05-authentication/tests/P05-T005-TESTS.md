# Test Plan — P05-T005: پیاده‌سازی RBAC: ثبت مجوزها، Middleware `can:` و Gateها

- **Task**: `P05-T005` — پیاده‌سازی RBAC: ثبت مجوزها، Middleware `can:` و Gateها
- **Phase**: `P05` — Authentication & Authorization
- **Requirements**: NFR-05
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-PERM-000

### Test ID
`TEST-PERM-000`

### Related Task
`P05-T005`

### Related Requirement
NFR-05

### Test Objective
مجوز تعریف‌نشده به‌صورت پیش‌فرض رد می‌شود

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
کاربر doctor

### When
دسترسی به مسیر با مجوز ناموجود

### Then
پاسخ 403

### Expected Database State
—

### Expected UI State
صفحه دسترسی غیرمجاز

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

## TEST-PERM-003

### Test ID
`TEST-PERM-003`

### Related Task
`P05-T005`

### Related Requirement
NFR-05

### Test Objective
کاربر نمی‌تواند نقش خود را ارتقا دهد

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
کاربر customer

### When
تلاش برای دسترسی به مسیر تغییر نقش

### Then
پاسخ 403

### Expected Database State
نقش تغییر نکند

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
