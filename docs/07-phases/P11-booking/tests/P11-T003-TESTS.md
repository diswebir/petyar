# Test Plan — P11-T003: سیاست شبکه اسلات و محاسبه بازه مؤثر نوبت (رفع ابهام TEST-BOOKING-002)

- **Task**: `P11-T003` — سیاست شبکه اسلات و محاسبه بازه مؤثر نوبت (رفع ابهام TEST-BOOKING-002)
- **Phase**: `P11` — Booking Engine
- **Requirements**: FR-012، FR-013
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-BOOKING-002

### Test ID
`TEST-BOOKING-002`

### Related Task
`P11-T003`

### Related Requirement
FR-012، FR-013

### Test Objective
بررسی زمان استراحت بین دو ویزیت و سیاست شبکه اسلات

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
شروع 09:00، duration=30، rest=10، اسلات 09:00-09:30 اشغال؛ تنظیم allow_off_grid_requests=false

### When
درخواست‌های 10:30 و 10:40 بررسی شوند؛ سپس با allow_off_grid_requests=true دوباره

### Then
پیش‌فرض: هر دو رد (10:30 داخل اشغال نیست ولی خارج شبکه؛ 10:40 خارج شبکه) مگر off-grid=true که 10:40 (اسلات آزاد پس از 10:20) پذیرفته شود؛ 10:30 در هر دو حالت رد

### Expected Database State
—

### Expected UI State
پیام «این زمان آزاد نیست»

### Test Type
Unit (واحد)

### Execution Method
خودکار (PHPUnit Unit) — وابسته به تأیید Q-21

### Actual Result
PENDING

### Status
`NOT_RUN`

### Evidence
PENDING — خروجی واقعی اجرا پس از IMPLEMENT ثبت می‌شود.

---

## TEST-BOOKING-005

### Test ID
`TEST-BOOKING-005`

### Related Task
`P11-T003`

### Related Requirement
FR-012، FR-013

### Test Objective
محاسبه صحیح بازه مؤثر با استراحت

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
duration=30، rest=10

### When
effectiveRange(10:00)

### Then
[10:00, 10:40)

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

## TEST-BOOKING-015

### Test ID
`TEST-BOOKING-015`

### Related Task
`P11-T003`

### Related Requirement
FR-012، FR-013

### Test Objective
تغییر تنظیمات مدت/استراحت بر نوبت‌های قبلی اثر ندارد (Snapshot)

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
نوبت قبلی با visit_duration=30/rest=10

### When
تغییر تنظیمات پیش‌فرض به 20/5 و محاسبه بازه اشغال نوبت قبلی

### Then
بازه اشغال از ستون‌های Snapshot خوانده شود، نه تنظیمات جدید

### Expected Database State
appointments.visit_duration_minutes/rest_gap_minutes بدون تغییر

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
