# Test Plan — P08-T011: بیمه حیوان: جدول، CRUD و محاسبه اعتبار

- **Task**: `P08-T011` — بیمه حیوان: جدول، CRUD و محاسبه اعتبار
- **Phase**: `P08` — Pet Management
- **Requirements**: FR-025
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-INS-001

### Test ID
`TEST-INS-001`

### Related Task
`P08-T011`

### Related Requirement
FR-025

### Test Objective
محاسبه وضعیت اعتبار بیمه

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
بیمه با end_date گذشته/نزدیک/آینده

### When
محاسبه validity

### Then
EXPIRED/EXPIRING_SOON/VALID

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

## TEST-INS-002

### Test ID
`TEST-INS-002`

### Related Task
`P08-T011`

### Related Requirement
FR-025

### Test Objective
گزارش بیمه‌های نزدیک انقضا

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
چند بیمه

### When
فراخوانی گزارش

### Then
بیمه‌های در بازه expiring_soon_days

### Expected Database State
—

### Expected UI State
جدول گزارش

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
