# Test Plan — P09-T004: غیرفعال‌سازی پزشک و اثرات (ورود ممنوع، عدم نوبت جدید، هشدار نوبت‌های آینده)

- **Task**: `P09-T004` — غیرفعال‌سازی پزشک و اثرات (ورود ممنوع، عدم نوبت جدید، هشدار نوبت‌های آینده)
- **Phase**: `P09` — Doctor Management
- **Requirements**: FR-006، BR-24
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-DOCTOR-005

### Test ID
`TEST-DOCTOR-005`

### Related Task
`P09-T004`

### Related Requirement
FR-006، BR-24

### Test Objective
اثر غیرفعال‌سازی پزشک

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
پزشک فعال با نوبت آینده

### When
غیرفعال‌سازی

### Then
ورود و نوبت جدید رد، هشدار نوبت‌های آینده

### Expected Database State
پزشک is_active=0

### Expected UI State
پیام هشدار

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
