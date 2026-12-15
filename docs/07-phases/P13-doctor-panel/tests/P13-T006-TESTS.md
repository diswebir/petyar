# Test Plan — P13-T006: بیماران من: فهرست مشتریان/حیوانات مجاز پزشک

- **Task**: `P13-T006` — بیماران من: فهرست مشتریان/حیوانات مجاز پزشک
- **Phase**: `P13` — Doctor Panel
- **Requirements**: FR-006، FR-007
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-CAL-008

### Test ID
`TEST-CAL-008`

### Related Task
`P13-T006`

### Related Requirement
FR-006، FR-007

### Test Objective
محدود بودن فهرست بیماران به دامنه مجاز

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
پزشک با مشتریان اختصاصی و غیر

### When
GET /doctor/patients

### Then
فقط بیماران مجاز در فهرست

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
