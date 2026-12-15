# Test Plan — P13-T009: پروفایل پزشک و تغییر رمز

- **Task**: `P13-T009` — پروفایل پزشک و تغییر رمز
- **Phase**: `P13` — Doctor Panel
- **Requirements**: FR-006
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-AUTH-008

### Test ID
`TEST-AUTH-008`

### Related Task
`P13-T009`

### Related Requirement
FR-006

### Test Objective
تغییر رمز توسط پزشک

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
پزشک وارد

### When
POST تغییر رمز

### Then
رمز جدید معتبر و ورود با آن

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
