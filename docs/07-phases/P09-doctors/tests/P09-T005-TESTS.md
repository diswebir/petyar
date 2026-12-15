# Test Plan — P09-T005: DoctorAccessService: دامنه دسترسی پزشک به مشتریان و حیوانات مجاز

- **Task**: `P09-T005` — DoctorAccessService: دامنه دسترسی پزشک به مشتریان و حیوانات مجاز
- **Phase**: `P09` — Doctor Management
- **Requirements**: FR-007، NFR-05
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-PERM-001

### Test ID
`TEST-PERM-001`

### Related Task
`P09-T005`

### Related Requirement
FR-007، NFR-05

### Test Objective
عدم دسترسی پزشک به پرونده خارج از دامنه

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
پزشک A و حیوان مشتری پزشک B

### When
درخواست پرونده

### Then
403/404

### Expected Database State
بدون تغییر داده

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
