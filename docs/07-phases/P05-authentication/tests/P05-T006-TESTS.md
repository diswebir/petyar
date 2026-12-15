# Test Plan — P05-T006: امنیت حساب: تغییر رمز، must_change_password و قفل حساب

- **Task**: `P05-T006` — امنیت حساب: تغییر رمز، must_change_password و قفل حساب
- **Phase**: `P05` — Authentication & Authorization
- **Requirements**: NFR-04
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-AUTH-006

### Test ID
`TEST-AUTH-006`

### Related Task
`P05-T006`

### Related Requirement
NFR-04

### Test Objective
نشست منقضی به صفحه ورود هدایت می‌کند

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
نشست منقضی

### When
درخواست مسیر محافظت‌شده

### Then
ریدایرکت به /login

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

## TEST-AUTH-007

### Test ID
`TEST-AUTH-007`

### Related Task
`P05-T006`

### Related Requirement
NFR-04

### Test Objective
قواعد اعتبارسنجی تغییر رمز

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
کاربر وارد شده

### When
ارسال رمز جدید کوتاه/نامعتبر

### Then
خطای اعتبارسنجی مناسب

### Expected Database State
رمز تغییر نکند

### Expected UI State
پیام خطا

### Test Type
Validation (اعتبارسنجی)

### Execution Method
خودکار (PHPUnit Feature/Unit) در محیط تست؛ در حالت PLAN: اجرا نشده.

### Actual Result
PENDING

### Status
`NOT_RUN`

### Evidence
PENDING — خروجی واقعی اجرا پس از IMPLEMENT ثبت می‌شود.

---
