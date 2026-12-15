# Test Plan — P11-T019: مدیریت تغییر/لغو یک نمونه و کل مجموعه دوره‌ای

- **Task**: `P11-T019` — مدیریت تغییر/لغو یک نمونه و کل مجموعه دوره‌ای
- **Phase**: `P11` — Booking Engine
- **Requirements**: FR-017
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-RECUR-005

### Test ID
`TEST-RECUR-005`

### Related Task
`P11-T019`

### Related Requirement
FR-017

### Test Objective
لغو کل مجموعه آینده‌ها را لغو می‌کند

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
سری با 3 نمونه آینده

### When
cancelSeries

### Then
همه آینده‌ها cancelled و اسلات‌ها آزاد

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
