# Test Plan — P07-T003: فهرست مشتریان با جست‌وجو، فیلتر پیشرفته و صفحه‌بندی

- **Task**: `P07-T003` — فهرست مشتریان با جست‌وجو، فیلتر پیشرفته و صفحه‌بندی
- **Phase**: `P07` — Customer Management
- **Requirements**: FR-001
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-CUST-004

### Test ID
`TEST-CUST-004`

### Related Task
`P07-T003`

### Related Requirement
FR-001

### Test Objective
جست‌وجو و فیلتر ترکیبی مشتریان

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
چند مشتری با ویژگی‌های متفاوت

### When
GET /admin/customers?q=...&status=...

### Then
نتیجه مطابق فیلترها

### Expected Database State
—

### Expected UI State
جدول فیلترشده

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
