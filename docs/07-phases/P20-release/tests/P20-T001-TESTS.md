# Test Plan — P20-T001: InstallationManager: وضعیت نصب، قفل و مراحل مجاز

- **Task**: `P20-T001` — InstallationManager: وضعیت نصب، قفل و مراحل مجاز
- **Phase**: `P20` — Installer & Production Release
- **Requirements**: NFR-21
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-INSTALL-002

### Test ID
`TEST-INSTALL-002`

### Related Task
`P20-T001`

### Related Requirement
NFR-21

### Test Objective
قفل شدن Installer پس از نصب

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
نصب‌شده

### When
GET /install

### Then
پاسخ مسدود/ریدایرکت به ورود

### Expected Database State
—

### Expected UI State
پیام «نصب انجام شده»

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
