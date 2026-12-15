# Test Plan — P06-T004: Helper/Facade تنظیمات و رویداد SettingsUpdated

- **Task**: `P06-T004` — Helper/Facade تنظیمات و رویداد SettingsUpdated
- **Phase**: `P06` — Core Settings & White Label (+ Activity Log Base)
- **Requirements**: FR-008
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-SET-005

### Test ID
`TEST-SET-005`

### Related Task
`P06-T004`

### Related Requirement
FR-008

### Test Objective
انتشار رویداد و تازه‌سازی Cache پس از تغییر تنظیم

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
تنظیم ذخیره‌شده

### When
فراخوانی Settings::set

### Then
رویداد SettingsUpdated منتشر و مقدار جدید خوانده شود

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
