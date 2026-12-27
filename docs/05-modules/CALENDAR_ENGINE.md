# طراحی موتور تقویم و زمان‌بندی (`MOD-07` — Calendar & Scheduling Engine)

**شناسه سند:** `DOC-MOD-007` | **نیازمندی‌ها:** `FR-010`, `FR-011`, `FR-012`, `FR-019`, `FR-020` | **فاز:** `P10`, `P13`, `P15` | **جداول مالک:** `clinic_schedules`, `holidays_and_exceptions`, `doctor_schedules`, `doctor_leaves_and_exceptions`

## ۱. سرویس تقویم شمسی (`JalaliDateService`)
- مبتنی بر `morilog/jalali` (Backend) و `jalaali-js` (Frontend) با منطقه زمانی پیش‌فرض `Asia/Tehran`.
- نگاشت روز هفته: `0 = شنبه`، `1 = یکشنبه`، `2 = دوشنبه`، `3 = سه‌شنبه`، `4 = چهارشنبه`، `5 = پنج‌شنبه`، `6 = جمعه`.
- پشتیبانی از سال کبیسه شمسی (مثلاً `1403/12/30` ↔ `2025-03-20`؛ `1405/12/29` ↔ `2027-03-20`؛ رد کردن `1405/12/30` به‌عنوان تاریخ نامعتبر).
- تبدیل ارقام فارسی/عربی ورودی (`۰۱۲۳۴۵۶۷۸۹` / `٠١٢٣٤٥٦٧٨٩`) به لاتین پیش از اعتبارسنجی.
- تابع `addJalaliMonthsClamped(jy, jm, anchorDay, months)` برای رزروهای دوره‌ای بدون رانش تاریخ.
- تابع `resolvePresetRange(preset, nowTehran)` برای ۷ فیلتر زمانی داشبورد: `today`, `yesterday`, `this_week` (شنبه تا امروز/جمعه), `this_month` (یکم تا آخر ماه شمسی جاری), `last_3_months` (سه ماه شمسی اخیر), `this_year` (یکم فروردین تا امروز), `custom`.

## ۲. الگوریتم موتور محاسبه زمان‌های آزاد (`AvailabilityEngine`)
ورودی: `(doctorId, dateGregorian, visitTypeId?, forCustomer = true)`.
خروجی: آرایه `SlotDTO(startTime, endTime, blockedUntil, status: available|booked|past|outside_notice)`.

```text
1. بازه‌های باز کلینیک (clinicIntervals) برای date:
   - بررسی holidays_and_exceptions برای date:
     * اگر official_holiday / custom_holiday / emergency_closure تمام‌روز (start_time NULL): return [] (تعطیل).
     * اگر special_hours وجود دارد: clinicIntervals = آن بازه‌ها.
     * وگرنه: شیفت‌های فعال clinic_schedules برای day_of_week(date).
     * اگر تعطیلی بخشی از روز وجود دارد: کسر از clinicIntervals.
2. بازه‌های کاری پزشک (doctorIntervals) برای date:
   - بررسی وضعیت فعال بودن پزشک و is_accepting_bookings (برای مشتری).
   - بررسی doctor_leaves_and_exceptions (تأییدشده) شامل date:
     * اگر full_day_leave: return [].
     * اگر custom_shift: doctorIntervals = آن بازه.
     * وگرنه: شیفت‌های فعال و تأییدشده doctor_schedules برای day_of_week(date).
     * کسر break_start_time..break_end_time (استراحت میان‌روز) و partial_leave.
3. اشتراک (effectiveIntervals) = intersect(clinicIntervals, doctorIntervals).
4. تعیین duration و buffer مؤثر (از visitType override یا پیش‌فرض پزشک). step = duration + buffer.
5. واکشی بازه‌های اشغال‌شده (occupied):
   - نوبت‌های همان پزشک و تاریخ با is_reminder_only=0 و status IN (pending[غیرمنقضی], confirmed, in_progress)
   - هر کدام: [start_time, blocked_until).
6. برای هر [segStart, segEnd] در effectiveIntervals:
   - cursor = segStart
   - تا زمانی که cursor + duration <= segEnd:
       candEnd = cursor + duration
       candBlockedUntil = candEnd + buffer
       * اگر تداخلی با هیچ بازه occupied ندارد (NOT (occ.start < candBlockedUntil AND cursor < occ.blocked_until)):
           - اگر forCustomer و (cursor < now + min_notice یا date > today + max_advance): قابل رزرو نیست (حذف یا برچسب).
           - وگرنه: افزودن به لیست اسلات‌های آزاد.
       * cursor = cursor + step
7. بازگشت لیست مرتب‌شده.
```
**تست مثال مرجع:** `seg = [09:00, 12:00]`, `duration = 30`, `buffer = 10` → `step = 40`:
- `09:00 - 09:30` (قفل تا `09:40`)
- `09:40 - 10:10` (قفل تا `10:20`)
- `10:20 - 10:50` (قفل تا `11:00`)
- `11:00 - 11:30` (قفل تا `11:40`)
- بعد: `11:40 + 30 = 12:10 > 12:00` → توقف!

## ۳. تقویم اختصاصی و تجمیعی (`FR-019`)
- **نمای روزانه:** محور زمانی عمودی (بازه‌های ۳۰/۱۵ دقیقه‌ای)، نمایش شیفت، استراحت، نوبت‌ها با رنگ/آیکون/وضعیت و اسلات‌های آزاد قابل کلیک برای ثبت نوبت.
- **نمای هفتگی:** ۷ ستون شنبه تا جمعه با سربرگ تاریخ شمسی و نشانگر تعطیلی.
- **نمای ماهانه:** شبکه ماه شمسی (۵ یا ۶ ردیف) با تعداد نوبت‌ها، نشانگر تعطیلی/مرخصی و کلیک برای رفتن به نمای روزانه.
- **نمای تجمیعی مدیر:** امکان انتخاب «همه پزشکان» (ستون‌های مجزا در نمای روزانه یا رنگ `doctor.calendar_color` در نمای هفتگی/ماهانه) یا فیلتر تک‌پزشک، فیلتر وضعیت و جست‌وجوی مشتری.
