# Test Plan — P20-T002: Web Installer- Step1 Welcome + Step2 Environment Check

- **Task**: `P20-T002` — Web Installer- Step1 Welcome + Step2 Environment Check
- **Phase**: `P20` — Installer & Production Release
- **Requirements**: NFR-01، NFR-02
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-INSTALL-003

### Test ID
`TEST-INSTALL-003`

### Related Task
`P20-T002`

### Related Requirement
NFR-01، NFR-02

### Test Objective
بررسی محیط و توقف در نبود پیش‌نیاز

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
محیط با افزونه ناقص (شبیه‌سازی)

### When
اجرای Step2

### Then
گزارش پیش‌نیاز ناقص و جلوگیری از ادامه

### Expected Database State
—

### Expected UI State
پیام فارسی

### Test Type
Installation (نصب)

### Execution Method
خودکار (PHPUnit Feature/Unit) در محیط تست؛ در حالت PLAN: اجرا نشده.

### Actual Result
PENDING

### Status
`NOT_RUN`

### Evidence
PENDING — خروجی واقعی اجرا پس از IMPLEMENT ثبت می‌شود.

---
