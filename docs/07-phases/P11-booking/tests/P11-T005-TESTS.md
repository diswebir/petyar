# Test Plan — P11-T005: BookingService::create با تراکنش، قفل، بررسی تداخل، Snapshot و آزادسازی

- **Task**: `P11-T005` — BookingService::create با تراکنش، قفل، بررسی تداخل، Snapshot و آزادسازی
- **Phase**: `P11` — Booking Engine
- **Requirements**: FR-013، FR-014
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-BOOKING-007

### Test ID
`TEST-BOOKING-007`

### Related Task
`P11-T005`

### Related Requirement
FR-013، FR-014

### Test Objective
ایجاد موفق نوبت و ثبت Snapshot

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
مشتری/حیوان/پزشک و اسلات آزاد

### When
BookingService::create

### Then
نوبت با status pending/confirmed و snapshot درست + slot + history

### Expected Database State
appointments+appointment_slots+histories

### Expected UI State
پیام موفقیت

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

## TEST-BOOKING-008

### Test ID
`TEST-BOOKING-008`

### Related Task
`P11-T005`

### Related Requirement
FR-013، FR-014

### Test Objective
رد نوبت روی اسلات اشغال‌شده

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
نوبت موجود روی اسلات

### When
درخواست دوم برای همان اسلات

### Then
SlotUnavailableException و پیام «این زمان دیگر آزاد نیست»

### Expected Database State
فقط یک نوبت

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

## TEST-BOOKING-009

### Test ID
`TEST-BOOKING-009`

### Related Task
`P11-T005`

### Related Requirement
FR-013، FR-014

### Test Objective
رد نوبت برای حیوان متعلق به مشتری دیگر

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
حیوان مشتری B

### When
درخواست با customer A

### Then
خطای دسترسی/اعتبارسنجی

### Expected Database State
—

### Expected UI State
—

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
