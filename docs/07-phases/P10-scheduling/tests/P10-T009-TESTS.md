# Test Plan — P10-T009: CalendarPresenter: API رویدادهای تقویم (روز/هفته/ماه) برای پزشک و مدیر

- **Task**: `P10-T009` — CalendarPresenter: API رویدادهای تقویم (روز/هفته/ماه) برای پزشک و مدیر
- **Phase**: `P10` — Calendar & Scheduling (Jalali + Availability Engine)
- **Requirements**: FR-019
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-CAL-001

### Test ID
`TEST-CAL-001`

### Related Task
`P10-T009`

### Related Requirement
FR-019

### Test Objective
خروجی داده تقویم برای پزشک فقط نوبت‌های خودش

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
دو پزشک با نوبت

### When
GET داده تقویم پزشک A

### Then
فقط نوبت‌های A در خروجی

### Expected Database State
—

### Expected UI State
JSON معتبر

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

## TEST-CAL-002

### Test ID
`TEST-CAL-002`

### Related Task
`P10-T009`

### Related Requirement
FR-019

### Test Objective
خروجی تجمیعی مدیر شامل همه پزشکان

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
چند پزشک

### When
GET داده تقویم مدیر

### Then
همه نوبت‌ها با شناسه پزشک

### Expected Database State
—

### Expected UI State
JSON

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
