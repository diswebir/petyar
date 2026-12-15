# Test Plan — P13-T003: Drawer جزئیات نوبت و اقدام‌های وضعیت از تقویم

- **Task**: `P13-T003` — Drawer جزئیات نوبت و اقدام‌های وضعیت از تقویم
- **Phase**: `P13` — Doctor Panel
- **Requirements**: FR-016، FR-019
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-CAL-005

### Test ID
`TEST-CAL-005`

### Related Task
`P13-T003`

### Related Requirement
FR-016، FR-019

### Test Objective
تأیید نوبت از Drawer تقویم

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
نوبت pending

### When
کلیک تأیید

### Then
وضعیت به confirmed و برچسب به‌روز

### Expected Database State
appointments.status=confirmed

### Expected UI State
Toast موفقیت

### Test Type
UI (رابط کاربری)

### Execution Method
خودکار (PHPUnit Feature/Unit) در محیط تست؛ در حالت PLAN: اجرا نشده.

### Actual Result
PENDING

### Status
`NOT_RUN`

### Evidence
PENDING — خروجی واقعی اجرا پس از IMPLEMENT ثبت می‌شود.

---
