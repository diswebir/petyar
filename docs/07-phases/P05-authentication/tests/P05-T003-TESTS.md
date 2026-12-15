# Test Plan — P05-T003: خروج، هدایت بر اساس نقش و مدیریت نشست

- **Task**: `P05-T003` — خروج، هدایت بر اساس نقش و مدیریت نشست
- **Phase**: `P05` — Authentication & Authorization
- **Requirements**: NFR-04
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-AUTH-004

### Test ID
`TEST-AUTH-004`

### Related Task
`P05-T003`

### Related Requirement
NFR-04

### Test Objective
کاربر غیرفعال اجازه ورود/دسترسی ندارد

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
کاربر is_active=0

### When
تلاش ورود/دسترسی با نشست قبلی

### Then
ورود رد و نشست باطل شود

### Expected Database State
—

### Expected UI State
پیام «حساب غیرفعال است»

### Test Type
Feature (فیچر)

### Execution Method
خودکار (PHPUnit Feature/Unit) در محیط تست؛ در حالت PLAN: اجرا نشده.

### Actual Result
PENDING

### Status
`NOT_RUN`

### Evidence
PENDING — خروجی واقعی اجرا پس از IMPLEMENT ثبت می‌شود.

---

## TEST-AUTH-005

### Test ID
`TEST-AUTH-005`

### Related Task
`P05-T003`

### Related Requirement
NFR-04

### Test Objective
خروج نشست را باطل می‌کند

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
کاربر وارد شده

### When
POST /logout سپس درخواست داشبورد

### Then
دسترسی رد و ریدایرکت به ورود

### Expected Database State
—

### Expected UI State
صفحه ورود

### Test Type
Feature (فیچر)

### Execution Method
خودکار (PHPUnit Feature/Unit) در محیط تست؛ در حالت PLAN: اجرا نشده.

### Actual Result
PENDING

### Status
`NOT_RUN`

### Evidence
PENDING — خروجی واقعی اجرا پس از IMPLEMENT ثبت می‌شود.

---
