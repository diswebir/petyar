# Test Plan — P14-T008: نوبت‌های من و لغو نوبت با سیاست لغو

- **Task**: `P14-T008` — نوبت‌های من و لغو نوبت با سیاست لغو
- **Phase**: `P14` — Customer Panel
- **Requirements**: FR-016
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-CP-008

### Test ID
`TEST-CP-008`

### Related Task
`P14-T008`

### Related Requirement
FR-016

### Test Objective
لغو نوبت توسط مشتری تا قبل از cutoff

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
نوبت آینده

### When
POST لغو

### Then
status=cancelled و اسلات آزاد

### Expected Database State
—

### Expected UI State
پیام موفقیت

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
