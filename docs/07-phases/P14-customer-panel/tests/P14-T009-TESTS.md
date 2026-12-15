# Test Plan — P14-T009: مراجعات دوره‌ای مشتری (مشاهده/لغو)

- **Task**: `P14-T009` — مراجعات دوره‌ای مشتری (مشاهده/لغو)
- **Phase**: `P14` — Customer Panel
- **Requirements**: FR-017
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-CP-009

### Test ID
`TEST-CP-009`

### Related Task
`P14-T009`

### Related Requirement
FR-017

### Test Objective
لغو نمونه دوره‌ای توسط مشتری

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
برنامه دوره‌ای مشتری

### When
POST لغو نمونه

### Then
نوبت نمونه cancelled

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
