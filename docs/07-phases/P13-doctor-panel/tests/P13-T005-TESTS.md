# Test Plan — P13-T005: ثبت نوبت از تقویم پزشک با انتخاب اسلات آزاد

- **Task**: `P13-T005` — ثبت نوبت از تقویم پزشک با انتخاب اسلات آزاد
- **Phase**: `P13` — Doctor Panel
- **Requirements**: FR-014، FR-019
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-CAL-007

### Test ID
`TEST-CAL-007`

### Related Task
`P13-T005`

### Related Requirement
FR-014، FR-019

### Test Objective
ثبت نوبت از پنل پزشک

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
پزشک و اسلات آزاد

### When
POST نوبت

### Then
ثبت با source=doctor و وضعیت confirmed

### Expected Database State
appointments ردیف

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
