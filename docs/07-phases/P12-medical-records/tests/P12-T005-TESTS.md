# Test Plan — P12-T005: VisitCompletionService: تکمیل ویزیت، همگام‌سازی نوبت و تغییر وضعیت حیوان

- **Task**: `P12-T005` — VisitCompletionService: تکمیل ویزیت، همگام‌سازی نوبت و تغییر وضعیت حیوان
- **Phase**: `P12` — Medical Records
- **Requirements**: FR-003، FR-016، FR-023
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-MED-006

### Test ID
`TEST-MED-006`

### Related Task
`P12-T005`

### Related Requirement
FR-003، FR-016، FR-023

### Test Objective
تکمیل ویزیت و همگام‌سازی با نوبت

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
نوبت confirmed/in_progress

### When
completeVisit

### Then
visit=completed، appointment=completed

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

## TEST-MED-007

### Test ID
`TEST-MED-007`

### Related Task
`P12-T005`

### Related Requirement
FR-003، FR-016، FR-023

### Test Objective
ثبت لاگ تکمیل ویزیت بدون متن پرونده

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
ویزیت با متن حساس

### When
completeVisit

### Then
ActivityLog بدون متن پزشکی

### Expected Database State
activity_logs بدون متن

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
