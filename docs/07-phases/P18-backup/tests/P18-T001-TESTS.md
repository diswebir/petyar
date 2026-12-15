# Test Plan — P18-T001: جداول backup_records و schedule_runs و مدل‌ها

- **Task**: `P18-T001` — جداول backup_records و schedule_runs و مدل‌ها
- **Phase**: `P18` — Backup & Integrations
- **Requirements**: FR-027
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-BACKUP-000

### Test ID
`TEST-BACKUP-000`

### Related Task
`P18-T001`

### Related Requirement
FR-027

### Test Objective
ایجاد رکورد بکاپ و اجرای زمان‌بندی

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
داده معتبر

### When
ایجاد BackupRecord/ScheduleRun

### Then
ذخیره صحیح

### Expected Database State
—

### Expected UI State
—

### Test Type
Database (دیتابیس)

### Execution Method
خودکار (PHPUnit Feature/Unit) در محیط تست؛ در حالت PLAN: اجرا نشده.

### Actual Result
PENDING

### Status
`NOT_RUN`

### Evidence
PENDING — خروجی واقعی اجرا پس از IMPLEMENT ثبت می‌شود.

---
