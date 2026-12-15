# ADM-15: مدیریت رزروهای دوره‌ای

## 1. Page ID
`ADM-15`

## 2. Page Name
مدیریت رزروهای دوره‌ای

## 3. Purpose
ایجاد، پیش‌نمایش برخوردها و مدیریت سری‌های رزرو دوره‌ای و یادآوری‌های تکرارشونده.

## 4. Target Role
Admin

## 5. Route
`GET /admin/appointments/recurring`

## 6. Layout
`layouts/app`

## 7. Components
`x-table`, `x-modal` (ویزارد ۲مرحله‌ای: تنظیم الگو → پیش‌نمایش تاریخ‌ها), `x-jalali-picker`, `x-badge`, `x-confirm-modal`

## 8. User Flow
مشاهده سری‌های فعال/لغوشده → «ایجاد سری جدید» → انتخاب حالت (رزرو قطعی/فقط یادآوری)، الگوی ۶گانه، سیاست برخورد (`skip`/`shift`/`fail`) → پیش‌نمایش → تأیید و ساخت.

## 9. Data Source
`recurring_appointment_series`, `appointments`, `RecurringBookingService`.

## 10. Required Permissions
`recurring_bookings.*`.

## 11. Actions
ایجاد، پیش‌نمایش، توقف/ادامه، ویرایش/لغو تک‌رخداد یا کل آینده.

## 12. Validation Rules
`interval_value >= 1`؛ `max_occurrences <= 52`؛ حداقل یکی از `end_date` یا `max_occurrences` الزامی.

## 13. Loading State
Spinner هنگام محاسبه پیش‌نمایش.

## 14. Empty State
Empty State («هنوز برنامه دوره‌ای ثبت نشده»).

## 15. Error State
در حالت `fail_series`، نمایش دقیق لیست تاریخ‌های دارای تداخل/تعطیلی.

## 16. Responsive Behavior
کارت‌محور در موبایل.

## 17. Acceptance Criteria
تکرار ماهانه/سالانه بر مبنای شمسی با حفظ `anchor_jalali_day`؛ تفکیک واضح «یادآوری» از «رزرو قطعی».

## 18. UI Test Cases
`UI-ADM-15-A`: پیش‌نمایش سری ماهانه در ۳۱ فروردین تا اسفند. `UI-ADM-15-B`: لغو کل رخدادهای آینده بدون تغییر گذشته.
