# Test Plan — P06-T009: Audit Hooks پایه و اتصال ActivityLogger به رویدادهای Auth/تغییرات

- **Task**: `P06-T009` — Audit Hooks پایه و اتصال ActivityLogger به رویدادهای Auth/تغییرات
- **Phase**: `P06` — Core Settings & White Label (+ Activity Log Base)
- **Requirements**: FR-005
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-LOG-001

### Test ID
`TEST-LOG-001`

### Related Task
`P06-T009`

### Related Requirement
FR-005

### Test Objective
ثبت رویداد ورود/خروج و تغییر تنظیمات

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
کاربر admin

### When
ورود، تغییر تنظیم، خروج

### Then
رکوردهای مربوطه با event مناسب

### Expected Database State
activity_logs

### Expected UI State
—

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
