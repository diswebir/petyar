# Test Plan — P09-T006: تاریخچه اختصاص پزشک و قواعد تغییر پزشک

- **Task**: `P09-T006` — تاریخچه اختصاص پزشک و قواعد تغییر پزشک
- **Phase**: `P09` — Doctor Management
- **Requirements**: FR-007
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-DOCTOR-006

### Test ID
`TEST-DOCTOR-006`

### Related Task
`P09-T006`

### Related Requirement
FR-007

### Test Objective
اثر تغییر پزشک بر دسترسی

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
مشتری با پزشک A دارای پرونده

### When
تغییر به پزشک B

### Then
پزشک B دسترسی کامل؛ A فقط سوابق تاریخی خواندنی

### Expected Database State
—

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
