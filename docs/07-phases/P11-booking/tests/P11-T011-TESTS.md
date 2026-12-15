# Test Plan — P11-T011: پیاده‌سازی BookingLimitGuard (سقف روزانه/هفتگی/فعال مشتری)

- **Task**: `P11-T011` — پیاده‌سازی BookingLimitGuard (سقف روزانه/هفتگی/فعال مشتری)
- **Phase**: `P11` — Booking Engine
- **Requirements**: FR-018
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-BOOKING-014

### Test ID
`TEST-BOOKING-014`

### Related Task
`P11-T011`

### Related Requirement
FR-018

### Test Objective
اعمال سقف روزانه/هفتگی/فعال مشتری

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
مشتری به سقف روزانه رسیده

### When
درخواست نوبت جدید همان روز

### Then
رد با پیام «سقف نوبت روزانه»

### Expected Database State
نوبت جدید ساخته نشود

### Expected UI State
پیام خطا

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

## TEST-BOOKING-019

### Test ID
`TEST-BOOKING-019`

### Related Task
`P11-T011`

### Related Requirement
FR-018

### Test Objective
لغو نوبت از شمارش محدودیت کم می‌کند

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
مشتری در سقف

### When
لغو یک نوبت و درخواست جدید

### Then
درخواست مجاز شود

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
