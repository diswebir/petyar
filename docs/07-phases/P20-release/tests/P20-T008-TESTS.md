# Test Plan — P20-T008: ساخت بسته ZIP نهایی (Veterinary-Management-v1.0.0-cPanel.zip) و تست نصب پاک

- **Task**: `P20-T008` — ساخت بسته ZIP نهایی (Veterinary-Management-v1.0.0-cPanel.zip) و تست نصب پاک
- **Phase**: `P20` — Installer & Production Release
- **Requirements**: NFR-02
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-INSTALL-007

### Test ID
`TEST-INSTALL-007`

### Related Task
`P20-T008`

### Related Requirement
NFR-02

### Test Objective
نصب موفق از بسته ZIP روی محیط پاک

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
بسته ZIP نهایی

### When
استخراج + اجرای Installer

### Then
نصب کامل و ورود مدیر

### Expected Database State
—

### Expected UI State
—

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

## TEST-RELEASE-002

### Test ID
`TEST-RELEASE-002`

### Related Task
`P20-T008`

### Related Requirement
NFR-02

### Test Objective
بازبینی فهرست فایل‌های انتشار و checksum

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
بسته ساخته‌شده

### When
محاسبه checksum و فهرست

### Then
فایل‌ها مطابق RELEASE_NOTES و بدون فایل ممنوع

### Expected Database State
—

### Expected UI State
—

### Test Type
Manual Checklist (چک‌لیست مستند)

### Execution Method
خودکار (PHPUnit Feature/Unit) در محیط تست؛ در حالت PLAN: اجرا نشده.

### Actual Result
PENDING

### Status
`NOT_RUN`

### Evidence
PENDING — خروجی واقعی اجرا پس از IMPLEMENT ثبت می‌شود.

---
