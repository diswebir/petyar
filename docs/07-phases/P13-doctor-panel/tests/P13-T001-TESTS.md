# Test Plan — P13-T001: Layout و منوی پنل پزشک + داشبورد پزشک

- **Task**: `P13-T001` — Layout و منوی پنل پزشک + داشبورد پزشک
- **Phase**: `P13` — Doctor Panel
- **Requirements**: FR-006
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-CAL-003

### Test ID
`TEST-CAL-003`

### Related Task
`P13-T001`

### Related Requirement
FR-006

### Test Objective
نمایش داشبورد پزشک با داده اسکوپ‌شده

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
دو پزشک با نوبت

### When
GET /doctor/dashboard

### Then
فقط نوبت‌های پزشک جاری در شمارش

### Expected Database State
—

### Expected UI State
کارت‌ها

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
