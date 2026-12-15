# Test Plan — P16-T002: ثبت خطاهای سیستمی (error_logs) و Handler سراسری

- **Task**: `P16-T002` — ثبت خطاهای سیستمی (error_logs) و Handler سراسری
- **Phase**: `P16` — Monitoring & Audit
- **Requirements**: FR-005، NFR-09
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-LOG-004

### Test ID
`TEST-LOG-004`

### Related Task
`P16-T002`

### Related Requirement
FR-005، NFR-09

### Test Objective
ثبت خطای سیستمی و ماسک داده حساس

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
استثنای غیرمنتظره با context حساس

### When
اجرای Request

### Then
رکورد error_logs بدون داده حساس

### Expected Database State
—

### Expected UI State
صفحه خطای عمومی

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
