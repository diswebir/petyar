# Test Plan — P13-T002: تقویم اختصاصی پزشک: رندر نماهای روز/هفته/ماه

- **Task**: `P13-T002` — تقویم اختصاصی پزشک: رندر نماهای روز/هفته/ماه
- **Phase**: `P13` — Doctor Panel
- **Requirements**: FR-019
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-CAL-004

### Test ID
`TEST-CAL-004`

### Related Task
`P13-T002`

### Related Requirement
FR-019

### Test Objective
نمایش نوبت‌ها در تقویم با برچسب وضعیت

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
نوبت‌های چندوضعیتی

### When
باز کردن تقویم پزشک

### Then
هر رویداد برچسب/آیکون/رنگ وضعیت دارد

### Expected Database State
—

### Expected UI State
رویدادها در جای درست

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
