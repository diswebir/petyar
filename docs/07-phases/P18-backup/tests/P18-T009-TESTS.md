# Test Plan — P18-T009: UI تنظیمات پیام‌رسان با تست اتصال و نمایش وضعیت آخرین ارسال + ماسک

- **Task**: `P18-T009` — UI تنظیمات پیام‌رسان با تست اتصال و نمایش وضعیت آخرین ارسال + ماسک
- **Phase**: `P18` — Backup & Integrations
- **Requirements**: FR-027
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-NOTIFY-003

### Test ID
`TEST-NOTIFY-003`

### Related Task
`P18-T009`

### Related Requirement
FR-027

### Test Objective
ماسک توکن و تست اتصال در UI

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
admin

### When
ذخیره و تست

### Then
توکن کامل در HTML نمایش داده نشود

### Expected Database State
—

### Expected UI State
فرم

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
