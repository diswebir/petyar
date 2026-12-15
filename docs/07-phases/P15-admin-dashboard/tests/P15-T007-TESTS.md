# Test Plan — P15-T007: بهینه‌سازی کوئری‌های داشبورد و تست‌های یکپارچه

- **Task**: `P15-T007` — بهینه‌سازی کوئری‌های داشبورد و تست‌های یکپارچه
- **Phase**: `P15` — Admin Dashboard
- **Requirements**: FR-004، NFR-10
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-PERF-001

### Test ID
`TEST-PERF-001`

### Related Task
`P15-T007`

### Related Requirement
FR-004، NFR-10

### Test Objective
زمان پاسخ داشبورد در حجم متعارف

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
داده ۱۰٬۰۰۰ مشتری/۵۰٬۰۰۰ نوبت (تولید آزمایشی)

### When
GET داشبورد

### Then
پاسخ < ۲ ثانیه

### Expected Database State
—

### Expected UI State
—

### Test Type
Performance (عملکرد)

### Execution Method
خودکار (PHPUnit Feature/Unit) در محیط تست؛ در حالت PLAN: اجرا نشده.

### Actual Result
PENDING

### Status
`NOT_RUN`

### Evidence
PENDING — خروجی واقعی اجرا پس از IMPLEMENT ثبت می‌شود.

---
