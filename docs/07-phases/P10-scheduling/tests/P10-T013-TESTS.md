# Test Plan — P10-T013: حالت‌های مرزی Availability (تعطیلات، مرخصی، Snapshot، منقضی، تغییر تنظیمات)

- **Task**: `P10-T013` — حالت‌های مرزی Availability (تعطیلات، مرخصی، Snapshot، منقضی، تغییر تنظیمات)
- **Phase**: `P10` — Calendar & Scheduling (Jalali + Availability Engine)
- **Requirements**: FR-012، FR-013
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-AVAIL-005

### Test ID
`TEST-AVAIL-005`

### Related Task
`P10-T013`

### Related Requirement
FR-012، FR-013

### Test Objective
آزادسازی اسلات پس از لغو/رد/انقضا

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
نوبت cancelled در 09:00

### When
slots()

### Then
اسلات 09:00 دوباره آزاد باشد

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

## TEST-AVAIL-006

### Test ID
`TEST-AVAIL-006`

### Related Task
`P10-T013`

### Related Requirement
FR-012، FR-013

### Test Objective
تغییر duration/rest تأثیری بر نوبت قبلی ندارد (Snapshot)

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
نوبت موجود با Snapshot 30/10؛ تنظیم جدید 20/5

### When
slots() و بازه اشغال

### Then
بازه اشغال نوبت قبلی از Snapshot خوانده شود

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

## TEST-AVAIL-007

### Test ID
`TEST-AVAIL-007`

### Related Task
`P10-T013`

### Related Requirement
FR-012، FR-013

### Test Objective
روز تعطیل رسمی خروجی خالی دارد

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
holiday برای تاریخ

### When
slots()

### Then
آرایه خالی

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
