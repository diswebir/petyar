# موتور تقویم و دسترس‌پذیری (Calendar & Availability Engine)

- **کد ماژول:** `Calendar`
- **فازها:** P10 (هسته)، P11 (مصرف رزرو)، P13/P14/P15 (نماهای تقویم)
- **مالکیت داده:** `clinic_schedules`, `doctor_schedules`, `doctor_leaves`, `holidays`
- **وابستگی:** Doctor, Settings, JalaliDate (Core)

## 1. هدف و دامنه

- محاسبه اسلات‌های آزاد بر اساس: ساعات کلینیک + برنامه پزشک − مرخصی − تعطیلات − نوبت‌های فعال − زمان گذشته (FR-011).
- الگوریتم: `visit_duration` + `rest_between_visits` (مثال ۳۰/۱۰: 09:00–09:30، 09:40–10:10، 10:20–10:50).
- داده تقویم سه نمای روز/هفته/ماه برای پزشک، مدیر و مشتری با داده شمسی (FR-019).
- تبدیل شمسی↔میلادی مرکزی و مستقل (Core `JalaliDate`, ADR-004).

## 2. الگوریتم Availability

```php
AvailabilityEngine::slots(int $doctorId, LocalDate $date): array<Slot>
// 1) اگر تعطیلات is_closed → []
// 2) بازه‌های کلینیک همان روز (clinic_schedules)
// 3) کلید بازه‌های پزشک همان روز (doctor_schedules) با کلینیک → بازه‌های مؤثر با هم‌پوشانی
// 4) حذف بازه‌های مرخصی (doctor_leaves) و استثناهای اضطراری
// 5) گام‌گذاری: t = shift_start; while (t + duration <= shift_end):
//       if (t + duration + buffer <= next blocked) and t >= now: emit slot(t, t+duration)
//       t = t + duration + buffer
//    (buffer پس از آخرین اسلات لازم نیست)
// 6) حذف اسلات‌های برخوردکننده با نوبت‌های فعال: start < appt.effective_end && appt.start < slot.end
// 7) حذف اسلات‌های گذشته نسبت به اکنون + min_lead
AvailabilityEngine::availableDoctors(LocalDate $date, ?int $preferred = null): array
CalendarService::day(int $doctorId, LocalDate $date, ?User $viewer): DayView
CalendarService::week(int $doctorId, LocalDate $anchor): WeekView
CalendarService::month(int $doctorId, LocalDate $anchor): MonthView
CalendarService::aggregate(LocalDate $anchor, string $view): AggregateView // Admin
```

**نکته:** Duration/buffer پزشک بر تنظیمات عمومی اولویت دارد؛ `rest_between_visits` عمومی است (`doctor_profiles.default_buffer_min` اگر NULL باشد از تنظیمات).

## 3. قواعد شمسی

- ماه‌های شمسی ۱..۱۲ (فروردین..اسفند)؛ سال کبیسه شمسی (الگوریتم jdf)؛ شروع هفته = شنبه.
- تبدیل با کلاس `JalaliDate` (بدون وابستگی خارجی؛ پیاده‌سازی استاندارد الگوریتمی); تست‌ها: TEST-CALENDAR-001..003 (مرزها، ۱۳۹۹/۱۲/۳۰، ۱۴۰۳/۱۲/۳۰ کبیسه، ۱۴۰۴/۰۱/۰۱).
- ورودی UI تاریخ شمسی؛ ارسال به سرور **میلادی** ISO (`YYYY-MM-DD`)؛ نمایش از سرور با تبدیل مرکزی.
- پرس‌وجوی تقویم هفته‌ای که ماه شمسی را قطع می‌کند: بازه با میلادی (`start_at`, `end_at`) و برچسب شمسی روی روزها.

## 4. قواعد دامنه

1. روزهای هفته قرارداد داخلی: `0=شنبه, 1=یکشنبه, 2=دوشنبه, 3=سه‌شنبه, 4=چهارشنبه, 5=پنجشنبه, 6=جمعه`. نقشه تبدیل به `date('w')` (PHP: 0=Sunday..6=Saturday) در `JalaliDate::dayOfWeek()` متمرکز است.
2. اسلات هرگز از بازه‌های مؤثر بیرون نمی‌زند؛ اگر بازه کوچک‌تر از duration باشد اسلاتی تولید نمی‌شود.
3. «یک‌روز کامل بسته» = تعطیلات با `is_closed=1`؛ «تعطیلات با ساعات محدود» = رکوردی که با `closed_from/closed_to` بازه اضطراری را می‌بندد (جدول `holidays` ستون‌های بازه اختیاری) → حذف همان بازه از روز.
4. مرخصی نیم‌روز پشتیبانی می‌شود (`start_at/end_at` با ساعت).
5. Availability برای مشتری فقط پزشکان active و (در صورت تنظیم `booking.customer_can_choose_doctor=0`) پزشک اختصاصی را برمی‌گرداند — تنظیم `booking.customer_can_choose_doctor`).
6. تغییر تنظیمات/برنامه/مرخصی: کش Availability برای روزهای آینده ابطال می‌شود (`cache:availability:{doctor}:{date}`)؛ اسلات‌ها با نوبت موجود همیشه بر اساس نوبت‌ها بازخوانی می‌شوند (Cache فقط برای اسلات‌های خالی و کوتاه‌مدت اختیاری؛ پیش‌فرض بدون کش برای سادگی و درستی).
7. API اسلات‌ها: `GET /api/slots?doctor_id=&date=YYYY-MM-DD` → `{data:[{start_at, end_at, label}]}`؛ نیازمند نشست و مجوز `appointments.create`؛ اعتبارسنجی تاریخ؛ نرخ‌محدود.

## 5. نمونه محاسبه (مرجع تست)

ورودی: شیفت ۰۹:۰۰–۱۳:۰۰، duration=۳۰، buffer=۱۰، بدون نوبت:
اسلات‌ها: ۰۹:۰۰–۰۹:۳۰، ۰۹:۴۰–۱۰:۱۰، ۱۰:۲۰–۱۰:۵۰، ۱۱:۰۰–۱۱:۳۰، ۱۱:۴۰–۱۲:۱۰، ۱۲:۲۰–۱۲:۵۰.
اگر نوبت ۰۹:۴۰–۱۰:۱۰ (effective ۱۰:۲۰) فعال باشد، گام‌ها همان ثابت می‌مانند و اسلات ۰۹:۴۰ حذف می‌شود؛ اسلات ۰۹:۰۰–۰۹:۳۰ (effective ۰۹:۴۰) آزاد است چون پایان مؤثر آن ≤ شروع نوبت بعدی است.

## 6. رویدادها

`schedule.clinic_updated`, `schedule.doctor_updated`, `schedule.leave_added`, `schedule.holiday_changed` (همگی باعث ابطال کش).

## 7. صفحات مرتبط

ADM-CAL-001، DOC-CAL-001، ADM-SCHED-001/002، ADM-DOC-005/006، DOC-SCHED-001/002، CUS-BOOK-001 (انتخاب اسلات).

## 8. تست‌های طراحی‌شده

TEST-CALENDAR-001..005 (تبدیل/معتبرسازی شمسی/فرمت/UI DatePicker)، TEST-SCHED-001..007 (کلینیک/پزشک/مرخصی/تعطیل/استثنا)، TEST-BOOKING-002...005 (فاصله استراحت، گام‌گذاری، حذف اسلات‌ها، گذشته)، TEST-CUS-012 (Endpoint اسلات).

## 9. ریسک‌ها

- R-07 (شمسی/کبیسه): تست‌های مرزی + تبدیل متمرکز.
- R-08 (منطقه زمانی): ذخیره UTC (A-16) و تبدیل به `Asia/Tehran` برای همه مقایسه‌ها/نمایش؛ محاسبه مرز روز/هفته/ماه شمسی با `DateTimeZone('Asia/Tehran')`.
- R-03 (اختلاف ساعت سرور هاست): نصب‌کننده `date_default_timezone_set('Asia/Tehran')` را در bootstrap اعمال می‌کند و بررسی محیط هشدار می‌دهد.
