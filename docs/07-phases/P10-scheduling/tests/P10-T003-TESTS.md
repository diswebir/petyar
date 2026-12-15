# Test Plan — P10-T003: Helperهای نمایش فارسی تاریخ/عدد و انتخاب اولین روز هفته

- **Task**: `P10-T003` — Helperهای نمایش فارسی تاریخ/عدد و انتخاب اولین روز هفته
- **Phase**: `P10` — Calendar & Scheduling (Jalali + Availability Engine)
- **Requirements**: FR-020، NFR-13
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-UI-004

### Test ID
`TEST-UI-004`

### Related Task
`P10-T003`

### Related Requirement
FR-020، NFR-13

### Test Objective
خروجی نمایش تاریخ فارسی با ارقام فارسی

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
تاریخ میلادی 2025-12-15

### When
DateDisplay::full

### Then
«۲۴ آذر ۱۴۰۴» (یا معادل صحیح)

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
