# Test Plan — P18-T002: BackupService: Dump دیتابیس سازگار با هاست + آرشیو فایل‌ها + Manifest + Checksum

- **Task**: `P18-T002` — BackupService: Dump دیتابیس سازگار با هاست + آرشیو فایل‌ها + Manifest + Checksum
- **Phase**: `P18` — Backup & Integrations
- **Requirements**: FR-027
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-BACKUP-001

### Test ID
`TEST-BACKUP-001`

### Related Task
`P18-T002`

### Related Requirement
FR-027

### Test Objective
تولید بکاپ دستی سالم

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
دیتابیس با داده

### When
BackupService::run(manual)

### Then
فایل ZIP سالم با manifest و checksum

### Expected Database State
backup_records status=completed

### Expected UI State
پیام موفقیت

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

## TEST-BACKUP-002

### Test ID
`TEST-BACKUP-002`

### Related Task
`P18-T002`

### Related Requirement
FR-027

### Test Objective
اعتبارسنجی سلامت بکاپ با checksum

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
فایل بکاپ

### When
بررسی checksum

### Then
مقدار مطابق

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
