# Test Plan — P12-T007: نمایش پرونده پزشکی (Timeline) و تاریخچه اصلاحات برای پزشک/مدیر

- **Task**: `P12-T007` — نمایش پرونده پزشکی (Timeline) و تاریخچه اصلاحات برای پزشک/مدیر
- **Phase**: `P12` — Medical Records
- **Requirements**: FR-003
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-MED-009

### Test ID
`TEST-MED-009`

### Related Task
`P12-T007`

### Related Requirement
FR-003

### Test Objective
نمایش پرونده پزشکی حیوان مجاز

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
پزشک مجاز

### When
GET پرونده

### Then
Timeline شامل ویزیت‌ها و اقلام

### Expected Database State
—

### Expected UI State
صفحه پرونده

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
