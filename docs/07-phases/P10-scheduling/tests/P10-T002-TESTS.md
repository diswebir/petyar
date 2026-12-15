# Test Plan — P10-T002: ساخت کامپوننت DatePicker شمسی (Alpine) و API تبدیل کلاینت

- **Task**: `P10-T002` — ساخت کامپوننت DatePicker شمسی (Alpine) و API تبدیل کلاینت
- **Phase**: `P10` — Calendar & Scheduling (Jalali + Availability Engine)
- **Requirements**: FR-020
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-UI-002

### Test ID
`TEST-UI-002`

### Related Task
`P10-T002`

### Related Requirement
FR-020

### Test Objective
انتخاب تاریخ شمسی و تولید مقدار میلادی

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
فرم با DatePicker

### When
انتخاب 1404/09/24

### Then
input میلادی 2025-12-15 را بگیرد

### Expected Database State
—

### Expected UI State
نمایش 1404/09/24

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

## TEST-UI-003

### Test ID
`TEST-UI-003`

### Related Task
`P10-T002`

### Related Requirement
FR-020

### Test Objective
غیرفعال بودن تاریخ‌های خارج از بازه مجاز

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
min=امروز، max=+60 روز

### When
باز کردن تقویم

### Then
روزهای خارج از بازه قابل انتخاب نباشند

### Expected Database State
—

### Expected UI State
—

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
