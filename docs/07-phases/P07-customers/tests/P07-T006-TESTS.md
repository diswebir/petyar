# Test Plan — P07-T006: بایگانی/غیرفعال‌سازی مشتری و اثرات آن

- **Task**: `P07-T006` — بایگانی/غیرفعال‌سازی مشتری و اثرات آن
- **Phase**: `P07` — Customer Management
- **Requirements**: FR-001، BR-01
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-CUST-006

### Test ID
`TEST-CUST-006`

### Related Task
`P07-T006`

### Related Requirement
FR-001، BR-01

### Test Objective
اثر بایگانی مشتری بر ورود و رزرو

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
مشتری بایگانی‌شده

### When
تلاش ورود/رزرو

### Then
رد با پیام مناسب

### Expected Database State
مشتری بایگانی‌شده

### Expected UI State
پیام خطا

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
