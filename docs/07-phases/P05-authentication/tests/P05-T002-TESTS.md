# Test Plan — P05-T002: صفحه و فرایند ورود (نام‌کاربری یا موبایل + رمز) با محدودیت تلاش

- **Task**: `P05-T002` — صفحه و فرایند ورود (نام‌کاربری یا موبایل + رمز) با محدودیت تلاش
- **Phase**: `P05` — Authentication & Authorization
- **Requirements**: NFR-04، NFR-06
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-AUTH-001

### Test ID
`TEST-AUTH-001`

### Related Task
`P05-T002`

### Related Requirement
NFR-04، NFR-06

### Test Objective
ناشناس صفحه ورود را می‌بیند و به داده خصوصی دسترسی ندارد

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
کاربر وارد نشده

### When
GET / و GET /admin/dashboard

### Then
/ به /login ریدایرکت و داشبورد 302/401 شود

### Expected Database State
هیچ داده خصوصی ساخته نشود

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

## TEST-AUTH-002

### Test ID
`TEST-AUTH-002`

### Related Task
`P05-T002`

### Related Requirement
NFR-04، NFR-06

### Test Objective
ورود ناموفق پیام عمومی و افزایش شمارنده

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
کاربر معتبر

### When
POST /login با رمز غلط

### Then
پیام «اطلاعات ورود نادرست است» و افزایش failed_login_attempts

### Expected Database State
یک رکورد login_attempts failure

### Expected UI State
پیام خطا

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

## TEST-AUTH-003

### Test ID
`TEST-AUTH-003`

### Related Task
`P05-T002`

### Related Requirement
NFR-04، NFR-06

### Test Objective
قفل موقت پس از سقف تلاش ناموفق

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
max_login_attempts=5

### When
۵ تلاش ناموفق متوالی

### Then
قفل موقت و پیام مناسب

### Expected Database State
locked_until پر شود

### Expected UI State
پیام قفل موقت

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
