# Test Plan — P12-T002: جداول diseases, allergies و vaccinations با مدل‌ها

- **Task**: `P12-T002` — جداول diseases, allergies و vaccinations با مدل‌ها
- **Phase**: `P12` — Medical Records
- **Requirements**: FR-003
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-MED-002

### Test ID
`TEST-MED-002`

### Related Task
`P12-T002`

### Related Requirement
FR-003

### Test Objective
ثبت بیماری/حساسیت/واکسن برای حیوان

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
حیوان و ویزیت

### When
ایجاد رکوردهای سه جدول

### Then
ذخیره صحیح با روابط

### Expected Database State
—

### Expected UI State
—

### Test Type
Database (دیتابیس)

### Execution Method
خودکار (PHPUnit Feature/Unit) در محیط تست؛ در حالت PLAN: اجرا نشده.

### Actual Result
PENDING

### Status
`NOT_RUN`

### Evidence
PENDING — خروجی واقعی اجرا پس از IMPLEMENT ثبت می‌شود.

---
