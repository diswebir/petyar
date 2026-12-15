# Test Plan — P15-T005: تقویم تجمیعی مدیر (همه پزشکان / تک‌پزشک)

- **Task**: `P15-T005` — تقویم تجمیعی مدیر (همه پزشکان / تک‌پزشک)
- **Phase**: `P15` — Admin Dashboard
- **Requirements**: FR-019
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-CAL-011

### Test ID
`TEST-CAL-011`

### Related Task
`P15-T005`

### Related Requirement
FR-019

### Test Objective
نمایش تجمیعی تقویم مدیر

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
چند پزشک

### When
GET /admin/calendar

### Then
همه رویدادها با شناسه پزشک

### Expected Database State
—

### Expected UI State
تقویم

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
