# Test Plan — P15-T003: نمودار روند مراجعات و بیشترین‌ها (نوع حیوان/حیوان/پزشک)

- **Task**: `P15-T003` — نمودار روند مراجعات و بیشترین‌ها (نوع حیوان/حیوان/پزشک)
- **Phase**: `P15` — Admin Dashboard
- **Requirements**: FR-004
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-DASH-004

### Test ID
`TEST-DASH-004`

### Related Task
`P15-T003`

### Related Requirement
FR-004

### Test Objective
تولید سری داده نمودار روند

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
نوبت‌های completed در چند روز

### When
فراخوانی سرویس نمودار

### Then
سری روزانه درست

### Expected Database State
—

### Expected UI State
نمودار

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
