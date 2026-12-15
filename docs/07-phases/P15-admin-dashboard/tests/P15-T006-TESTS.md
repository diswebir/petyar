# Test Plan — P15-T006: گزارش عملکرد سریع پزشکان در داشبورد و دسترسی‌های سریع

- **Task**: `P15-T006` — گزارش عملکرد سریع پزشکان در داشبورد و دسترسی‌های سریع
- **Phase**: `P15` — Admin Dashboard
- **Requirements**: FR-004
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-DASH-006

### Test ID
`TEST-DASH-006`

### Related Task
`P15-T006`

### Related Requirement
FR-004

### Test Objective
جدول عملکرد پزشکان در داشبورد

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
چند پزشک با نوبت

### When
محاسبه

### Then
تعداد مراجعه/نوبت هر پزشک

### Expected Database State
—

### Expected UI State
جدول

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
