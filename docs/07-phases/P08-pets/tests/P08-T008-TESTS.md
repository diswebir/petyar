# Test Plan — P08-T008: پیاده‌سازی فیلد وضعیت ویزیت و Guard گذار یک‌طرفه

- **Task**: `P08-T008` — پیاده‌سازی فیلد وضعیت ویزیت و Guard گذار یک‌طرفه
- **Phase**: `P08` — Pet Management
- **Requirements**: FR-023
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-PET-011

### Test ID
`TEST-PET-011`

### Related Task
`P08-T008`

### Related Requirement
FR-023

### Test Objective
عدم امکان بازگشت وضعیت Visited به Unvisited

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
حیوان visited

### When
تلاش تغییر به unvisited

### Then
استثنا/رد

### Expected Database State
وضعیت visited بماند

### Expected UI State
—

### Test Type
Unit (واحد)

### Execution Method
خودکار (PHPUnit Feature/Unit) در محیط تست؛ در حالت PLAN: اجرا نشده.

### Actual Result
PENDING

### Status
`NOT_RUN`

### Evidence
PENDING — خروجی واقعی اجرا پس از IMPLEMENT ثبت می‌شود.

---
