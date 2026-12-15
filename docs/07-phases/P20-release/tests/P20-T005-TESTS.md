# Test Plan — P20-T005: Web Installer - Step5 Admin Account + Step6 Initial Settings

- **Task**: `P20-T005` — Web Installer - Step5 Admin Account + Step6 Initial Settings
- **Phase**: `P20` — Installer & Production Release
- **Requirements**: NFR-21
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-INSTALL-006

### Test ID
`TEST-INSTALL-006`

### Related Task
`P20-T005`

### Related Requirement
NFR-21

### Test Objective
ایجاد مدیر اولیه با اعتبارسنجی رمز

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
فرم مدیر

### When
ارسال رمز ضعیف/قوی

### Then
ضعیف رد؛ قوی مدیر ساخته شود

### Expected Database State
users ردیف admin

### Expected UI State
پیام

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
