# Test Plan — P11-T006: تست هم‌زمانی واقعی TEST-BOOKING-001 (دو درخواست موازی)

- **Task**: `P11-T006` — تست هم‌زمانی واقعی TEST-BOOKING-001 (دو درخواست موازی)
- **Phase**: `P11` — Booking Engine
- **Requirements**: FR-013
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-BOOKING-001

### Test ID
`TEST-BOOKING-001`

### Related Task
`P11-T006`

### Related Requirement
FR-013

### Test Objective
جلوگیری از رزرو هم‌زمان یک زمان

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
پزشک در 10:00 اسلات آزاد دارد

### When
دو مشتری به‌صورت هم‌زمان درخواست رزرو همان اسلات می‌فرستند

### Then
فقط یک نوبت فعال ساخته شود؛ دومی پیام عدم دسترسی به زمان بگیرد

### Expected Database State
یک ردیف appointments فعال و یک slot؛ بدون رکورد یتیم

### Expected UI State
مشتری دوم پیام «این زمان دیگر آزاد نیست»

### Test Type
Concurrency (هم‌زمانی)

### Execution Method
خودکار (تست هم‌زمانی دوپروسه‌ای) — در PLAN: NOT_RUN

### Actual Result
PENDING

### Status
`NOT_RUN`

### Evidence
PENDING

---
