# Test Plan — P13-T007: پرونده حیوان مجاز در پنل پزشک + ثبت ویزیت از پرونده

- **Task**: `P13-T007` — پرونده حیوان مجاز در پنل پزشک + ثبت ویزیت از پرونده
- **Phase**: `P13` — Doctor Panel
- **Requirements**: FR-003، FR-019
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-CAL-009

### Test ID
`TEST-CAL-009`

### Related Task
`P13-T007`

### Related Requirement
FR-003، FR-019

### Test Objective
عدم دسترسی پزشک به پرونده غیرمجاز از پنل

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
حیوان خارج از دامنه

### When
GET /doctor/pets/{id}

### Then
403/404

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
