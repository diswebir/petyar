# Test Plan — P06-T003: صفحه تنظیمات گروه‌بندی‌شده (Admin)

- **Task**: `P06-T003` — صفحه تنظیمات گروه‌بندی‌شده (Admin)
- **Phase**: `P06` — Core Settings & White Label (+ Activity Log Base)
- **Requirements**: FR-008
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-SET-004

### Test ID
`TEST-SET-004`

### Related Task
`P06-T003`

### Related Requirement
FR-008

### Test Objective
ذخیره تنظیم از طریق UI و اثر آن

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
کاربر admin

### When
POST /admin/settings/booking با مقدار جدید

### Then
ذخیره، لاگ تنظیمات و تغییر رفتار

### Expected Database State
settings به‌روز و activity_logs رکورد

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
