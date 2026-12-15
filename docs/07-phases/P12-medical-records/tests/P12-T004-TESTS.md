# Test Plan — P12-T004: MedicalRecordService: ثبت ویزیت Draft و ورودی‌های پرونده

- **Task**: `P12-T004` — MedicalRecordService: ثبت ویزیت Draft و ورودی‌های پرونده
- **Phase**: `P12` — Medical Records
- **Requirements**: FR-003
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-MED-004

### Test ID
`TEST-MED-004`

### Related Task
`P12-T004`

### Related Requirement
FR-003

### Test Objective
ثبت ویزیت Draft و افزودن بیماری

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
پزشک مجاز و حیوان

### When
MedicalRecordService::addVisit/addDisease

### Then
ذخیره با وضعیت draft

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

## TEST-MED-005

### Test ID
`TEST-MED-005`

### Related Task
`P12-T004`

### Related Requirement
FR-003

### Test Objective
پزشک غیرمجاز نمی‌تواند ویزیت ثبت کند

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
پزشک خارج از دامنه

### When
addVisit

### Then
خطای دسترسی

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
