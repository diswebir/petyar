# Test Data — داده‌های آزمایشی

## 1. اصول
- هیچ داده واقعی مشتری/حیوان در تست‌ها استفاده نمی‌شود.
- داده‌ها با Factory/Seeder آزمایشی (فقط محیط تست) ساخته می‌شوند.
- داده نمایشی در بسته نهایی اجباری نیست (قاعده ۱۹ Master Prompt).

## 2. مجموعه‌های داده پایه (Fixtures)

| نام | محتوا | کاربرد |
|---|---|---|
| `roles_permissions` | ۳ نقش + مجوزهای PERMISSION_MATRIX | همه تست‌های دسترسی |
| `settings_default` | همه کلیدهای SettingsRegistry با پیش‌فرض | تست‌های رزرو/سقف/WL |
| `clinic_standard` | شنبه–پنجشنبه 09:00–12:00 و 16:00–20:00 | Availability/Booking |
| `doctor_dr30` | پزشک با duration=30، rest=10، برنامه 09:00–12:00 | TEST-BOOKING-002/AVAIL |
| `customer_with_pets` | مشتری با ۲ visited و ۱ unvisited | TEST-PET-001/CP-001 |
| `customer_at_unvisited_limit` | مشتری با ۳ حیوان unvisited | TEST-PET-001 |
| `appointments_mix` | نوبت‌هایی با همه وضعیت‌ها | Dashboard/Reports |
| `holidays_iran` | چند تعطیل رسمی و سالانه | Calendar/Availability |
| `insurance_mix` | بیمه‌های valid/expiring/expired | RPT-11 |

## 3. داده‌های مرزی تاریخ شمسی

| ورودی | توضیح | تست |
|---|---|---|
| 1403/12/30 | اسفند کبیسه | TEST-CALENDAR-001 |
| 1404/12/29 | آخرین روز سال غیرکبیسه | TEST-CALENDAR-001 |
| 1403/01/01 | آغاز سال | TEST-CALENDAR-001 |
| 1404/12/30 | تاریخ نامعتبر (غیرکبیسه) | TEST-CALENDAR-001 |
| 2026-01-01 00:30 Asia/Tehran | مرز نیمه‌شب | TEST-CALENDAR-002 |

## 4. داده‌های هم‌زمانی

- دو مشتری مجزا با حیوان مجاز، یک پزشک، یک اسلات آزاد (10:00)، اسکریپت دوپروسه‌ای.

## 5. داده‌های حجمی عملکرد

- ۱۰٬۰۰۰ مشتری، ۵٬۰۰۰ حیوان، ۵۰٬۰۰۰ نوبت با توزیع وضعیت واقع‌گرایانه (تولید با Seeder آزمایشی).

## 6. مدیریت داده تست

- هر تست دیتابیس را در تراکنش/RefreshDatabase ایزوله می‌کند.
- Seederها idempotent هستند.
