# Test Plan — P04-T002: پیکربندی محیط، زمان و زبان فارسی

- **Task**: `P04-T002` — پیکربندی محیط، زمان و زبان فارسی
- **Phase**: `P04` — Project Foundation & Installation Proof
- **Requirements**: NFR-13، FR-020
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-ENV-002

### Test ID
`TEST-ENV-002`

### Related Task
`P04-T002`

### Related Requirement
NFR-13، FR-020

### Test Objective
صحت تنظیم locale/timezone برنامه

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
پیکربندی اعمال‌شده

### When
خواندن config در تست

### Then
locale=fa، timezone=Asia/Tehran

### Expected Database State
—

### Expected UI State
—

### Test Type
Unit (واحد)

### Execution Method
خودکار (PHPUnit Feature/Unit) در محیط تست؛ در حالت PLAN: اجرا نشده.

### Actual Result
PENDING

### Status
`NOT_RUN`

### Evidence
PENDING — خروجی واقعی اجرا پس از IMPLEMENT ثبت می‌شود.

---
