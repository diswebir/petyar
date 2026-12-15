# Test Plan — P04-T003: پیاده‌سازی ماژول Core (ServiceProvider، Helpers، بارگذار ماژول)

- **Task**: `P04-T003` — پیاده‌سازی ماژول Core (ServiceProvider، Helpers، بارگذار ماژول)
- **Phase**: `P04` — Project Foundation & Installation Proof
- **Requirements**: NFR-15
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-ENV-003

### Test ID
`TEST-ENV-003`

### Related Task
`P04-T003`

### Related Requirement
NFR-15

### Test Objective
تبدیل اعداد لاتین/فارسی در Helper

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
متن شامل ارقام لاتین

### When
فراخوانی FaDigits::toFa و toEn

### Then
تبدیل صحیح هر دو جهت

### Expected Database State
—

### Expected UI State
—

### Test Type
Unit (واحد)

### Execution Method
خودکار (PHPUnit Feature/Unit) در محیط تست؛ در حالت PLAN: اجرا نشده.

### Actual Result
PENDING

### Status
`NOT_RUN`

### Evidence
PENDING — خروجی واقعی اجرا پس از IMPLEMENT ثبت می‌شود.

---
