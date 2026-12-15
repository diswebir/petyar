# Test Plan — P04-T004: ساخت Layout پایه فارسی/RTL و دارایی‌های پیش‌ساخته

- **Task**: `P04-T004` — ساخت Layout پایه فارسی/RTL و دارایی‌های پیش‌ساخته
- **Phase**: `P04` — Project Foundation & Installation Proof
- **Requirements**: NFR-13، NFR-25
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-UI-001

### Test ID
`TEST-UI-001`

### Related Task
`P04-T004`

### Related Requirement
NFR-13، NFR-25

### Test Objective
رندر صحیح Layout RTL با فونت محلی

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
Layout پایه

### When
باز کردن صفحه نمونه

### Then
dir=rtl، فونت Vazirmatn بارگذاری شده، بدون منبع خارجی

### Expected Database State
—

### Expected UI State
صفحه فارسی راست‌چین

### Test Type
UI (رابط کاربری)

### Execution Method
خودکار (PHPUnit Feature/Unit) در محیط تست؛ در حالت PLAN: اجرا نشده.

### Actual Result
PENDING

### Status
`NOT_RUN`

### Evidence
PENDING — خروجی واقعی اجرا پس از IMPLEMENT ثبت می‌شود.

---
