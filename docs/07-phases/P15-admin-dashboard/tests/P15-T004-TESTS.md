# Test Plan — P15-T004: صفحه داشبورد مدیریت با StatCardها، نمودارها و جدول‌ها

- **Task**: `P15-T004` — صفحه داشبورد مدیریت با StatCardها، نمودارها و جدول‌ها
- **Phase**: `P15` — Admin Dashboard
- **Requirements**: FR-004
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-DASH-005

### Test ID
`TEST-DASH-005`

### Related Task
`P15-T004`

### Related Requirement
FR-004

### Test Objective
به‌روزرسانی شاخص‌ها با تغییر فیلتر بازه

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
admin با داده در بازه‌های مختلف

### When
GET داشبورد با بازه‌های مختلف

### Then
اعداد متناسب با بازه

### Expected Database State
—

### Expected UI State
کارت‌ها/نمودار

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
