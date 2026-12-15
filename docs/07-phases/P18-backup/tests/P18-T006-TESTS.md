# Test Plan — P18-T006: تنظیمات بکاپ و UI مدیریت بکاپ (دستی/تاریخچه/سلامت)

- **Task**: `P18-T006` — تنظیمات بکاپ و UI مدیریت بکاپ (دستی/تاریخچه/سلامت)
- **Phase**: `P18` — Backup & Integrations
- **Requirements**: FR-027
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-BACKUP-005

### Test ID
`TEST-BACKUP-005`

### Related Task
`P18-T006`

### Related Requirement
FR-027

### Test Objective
اجرای بکاپ دستی از UI

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
admin

### When
POST /admin/backups/run

### Then
بکاپ ساخته و در تاریخچه نمایش

### Expected Database State
—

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
