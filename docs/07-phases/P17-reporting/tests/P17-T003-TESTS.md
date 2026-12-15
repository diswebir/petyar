# Test Plan — P17-T003: گزارش‌های مراجعات و رزروها: روزانه/هفتگی/ماهانه/سالانه، تعداد رزرو، لغو، عدم حضور

- **Task**: `P17-T003` — گزارش‌های مراجعات و رزروها: روزانه/هفتگی/ماهانه/سالانه، تعداد رزرو، لغو، عدم حضور
- **Phase**: `P17` — Reporting Engine
- **Requirements**: FR-026
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-RPT-004

### Test ID
`TEST-RPT-004`

### Related Task
`P17-T003`

### Related Requirement
FR-026

### Test Objective
صحت گزارش مراجعات و تفکیک رزرو/مراجعه

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
داده نمونه

### When
اجرای گزارش

### Then
اعداد مطابق شمارش مستقیم

### Expected Database State
—

### Expected UI State
جدول/نمودار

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
