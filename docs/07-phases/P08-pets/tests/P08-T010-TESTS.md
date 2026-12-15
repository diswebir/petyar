# Test Plan — P08-T010: گذار خودکار به Visited در اولین ویزیت تکمیل‌شده

- **Task**: `P08-T010` — گذار خودکار به Visited در اولین ویزیت تکمیل‌شده
- **Phase**: `P08` — Pet Management
- **Requirements**: FR-023
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-PET-002

### Test ID
`TEST-PET-002`

### Related Task
`P08-T010`

### Related Requirement
FR-023

### Test Objective
تکمیل اولین ویزیت → Visited و آزادسازی ظرفیت

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
حیوان unvisited با نوبت تأییدشده

### When
پزشک ویزیت را تکمیل می‌کند

### Then
visit_status=visited و canAddUnvisited=true

### Expected Database State
pets.visit_status=visited, first_visited_at پر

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
