# Test Plan — P08-T006: UI فهرست و پروفایل حیوانات (Admin)

- **Task**: `P08-T006` — UI فهرست و پروفایل حیوانات (Admin)
- **Phase**: `P08` — Pet Management
- **Requirements**: FR-002
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-PET-010

### Test ID
`TEST-PET-010`

### Related Task
`P08-T006`

### Related Requirement
FR-002

### Test Objective
فهرست حیوانات با فیلتر وضعیت ویزیت

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
چند حیوان با وضعیت متفاوت

### When
GET /admin/pets?visited=unvisited

### Then
فقط حیوانات ویزیت‌نشده

### Expected Database State
—

### Expected UI State
جدول فیلترشده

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
