# Test Plan — P18-T005: BackupRestoreService و بازیابی امن با تأیید و مجوز

- **Task**: `P18-T005` — BackupRestoreService و بازیابی امن با تأیید و مجوز
- **Phase**: `P18` — Backup & Integrations
- **Requirements**: FR-027، NFR-14
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-RESTORE-001

### Test ID
`TEST-RESTORE-001`

### Related Task
`P18-T005`

### Related Requirement
FR-027، NFR-14

### Test Objective
بازیابی موفق یک نسخه پشتیبان (اجباری پیش از انتشار)

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
بکاپ سالم از دیتابیس با داده مشخص

### When
بازیابی روی دیتابیس خالی/آزمایشی انجام می‌شود

### Then
همه داده‌های مورد انتظار (کاربران/مشتریان/حیوانات/نوبت‌ها/تنظیمات) بازگردند و سامانه قابل استفاده باشد

### Expected Database State
داده‌ها مطابق بکاپ

### Expected UI State
ورود مدیر و مشاهده داده

### Test Type
Restore (بازیابی)

### Execution Method
خودکار (Feature/Integration روی دیتابیس واقعی تست) — در PLAN: NOT_RUN

### Actual Result
PENDING

### Status
`NOT_RUN`

### Evidence
PENDING — خروجی واقعی اجرا پس از IMPLEMENT ثبت می‌شود.

---

## TEST-RESTORE-002

### Test ID
`TEST-RESTORE-002`

### Related Task
`P18-T005`

### Related Requirement
FR-027، NFR-14

### Test Objective
عدم امکان بازیابی بدون مجوز

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
کاربر doctor

### When
فراخوانی restore

### Then
403

### Expected Database State
—

### Expected UI State
—

### Test Type
Permission (دسترسی)

### Execution Method
خودکار (PHPUnit Feature/Unit) در محیط تست؛ در حالت PLAN: اجرا نشده.

### Actual Result
PENDING

### Status
`NOT_RUN`

### Evidence
PENDING — خروجی واقعی اجرا پس از IMPLEMENT ثبت می‌شود.

---
