# Test Plan — P11-T017: RecurringBookingService: تولید تاریخ‌ها بر مبنای تقویم شمسی

- **Task**: `P11-T017` — RecurringBookingService: تولید تاریخ‌ها بر مبنای تقویم شمسی
- **Phase**: `P11` — Booking Engine
- **Requirements**: FR-017
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-RECUR-002

### Test ID
`TEST-RECUR-002`

### Related Task
`P11-T017`

### Related Requirement
FR-017

### Test Objective
تولید تاریخ‌های ماهانه شمسی

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
شروع 1404/01/31، فرکانس monthly، 3 رخداد

### When
تولید

### Then
1404/01/31، 1404/02/31؟ (اردیبهشت 31 روز دارد)… رخدادهای نامعتبر رد شوند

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

## TEST-RECUR-003

### Test ID
`TEST-RECUR-003`

### Related Task
`P11-T017`

### Related Requirement
FR-017

### Test Objective
تولید هفتگی با end_date

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
هفتگی 4 هفته

### When
تولید

### Then
دقیقاً رخدادهای داخل بازه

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
