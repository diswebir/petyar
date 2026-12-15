# Test Plan — P07-T005: اختصاص پزشک به مشتری با تاریخچه

- **Task**: `P07-T005` — اختصاص پزشک به مشتری با تاریخچه
- **Phase**: `P07` — Customer Management
- **Requirements**: FR-007
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-DOCTOR-004

### Test ID
`TEST-DOCTOR-004`

### Related Task
`P07-T005`

### Related Requirement
FR-007

### Test Objective
تغییر پزشک مشتری و ثبت تاریخچه

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
مشتری با پزشک A

### When
اختصاص پزشک B

### Then
ردیف A بسته و ردیف B فعال شود

### Expected Database State
doctor_assignments دو ردیف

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
