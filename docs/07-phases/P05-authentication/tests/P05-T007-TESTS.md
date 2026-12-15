# Test Plan — P05-T007: Scope مالکیت داده و Policyهای پایه

- **Task**: `P05-T007` — Scope مالکیت داده و Policyهای پایه
- **Phase**: `P05` — Authentication & Authorization
- **Requirements**: NFR-05
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-PERM-002

### Test ID
`TEST-PERM-002`

### Related Task
`P05-T007`

### Related Requirement
NFR-05

### Test Objective
مشتری به داده مشتری دیگر دسترسی ندارد

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
دو مشتری با حیوان

### When
مشتری A درخواست حیوان مشتری B

### Then
پاسخ 403/404

### Expected Database State
داده تغییر نکند

### Expected UI State
پیام عدم دسترسی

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

## TEST-PERM-004

### Test ID
`TEST-PERM-004`

### Related Task
`P05-T007`

### Related Requirement
NFR-05

### Test Objective
کاربر ناشناس به همه مسیرهای محافظت‌شده دسترسی ندارد

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
بدون احراز هویت

### When
GET مسیرهای /admin, /doctor, /customer

### Then
همه ریدایرکت به /login یا 401

### Expected Database State
—

### Expected UI State
صفحه ورود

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
