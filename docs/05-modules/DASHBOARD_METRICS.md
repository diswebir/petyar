# شاخص‌های داشبورد (Dashboard Metrics)

- **کد ماژول:** `Dashboard` (مصرف‌کننده Reporting/Booking/Medical)
- **فازها:** P15 (داشبورد مدیر)، P13 (داشبورد پزشک)، P14 (داشبورد مشتری)
- **ماژول مالک داده جدید:** ندارد؛ فقط خواندنی
- **وابستگی:** Reporting, Booking, Medical, Pet, Customer

## 1. اصول

1. همه شاخص‌ها از داده **واقعی** دیتابیس محاسبه می‌شوند؛ هیچ داده نمایشی/Mock نیست.
2. تفکیک «رزرو» (نوبت) از «مراجعه» (ویزیت تکمیل‌شده) در همه شاخص‌ها صریح است.
3. فیلترهای زمانی: امروز، دیروز، این هفته (شنبه تا جمعه شمسی)، این ماه شمسی، ۳ ماه اخیر، این سال شمسی، بازه سفارشی.
4. مرز بازه‌ها با زمان محلی `Asia/Tehran` و تبدیل شمسی استخراج و به UTC برای Query تبدیل می‌شود (A-16)؛ نیمه‌باز `[start, end)`.
5. همه اعداد برای بازه فیلتر انتخاب‌شده محاسبه و در کارت/نمودار با عنوان و بازه نمایش داده می‌شوند.

## 2. کاتالوگ شاخص‌های داشبورد مدیریت (۱۸ شاخص؛ حداقل ۸ کارت اصلی + تحلیلی)

| # | کلید | عنوان | تعریف دقیق | منبع | نمایش |
|---|---|---|---|---|---|
| 1 | total_customers | کل مشتریان | COUNT(customers) با status ∈ active/inactive (بدون archived) | customers | کارت |
| 2 | new_customers | مشتریان جدید | COUNT(customers WHERE created_at ∈ بازه) | customers | کارت |
| 3 | total_pets | کل حیوانات | COUNT(pets) فعال/غیربایگانی | pets | کارت |
| 4 | visited_pets | حیوانات ویزیت‌شده | COUNT(pets WHERE visit_status='visited') | pets | کارت |
| 5 | unvisited_pets | حیوانات ویزیت‌نشده | COUNT(pets WHERE visit_status='unvisited') | pets | کارت |
| 6 | total_appointments | کل نوبت‌ها (رزرو) | COUNT(appointments WHERE start_at ∈ بازه) همه وضعیت‌ها | appointments | کارت |
| 7 | completed_visits | مراجعات انجام‌شده | COUNT(visits WHERE visit_date ∈ بازه) | visits | کارت |
| 8 | pending_appointments | نوبت‌های در انتظار تأیید | COUNT(appointments WHERE status='pending' AND start_at ≥ now) | appointments | کارت |
| 9 | today_appointments | نوبت‌های امروز | COUNT(appointments WHERE appointment_date = امروز محلی AND status NOT IN (cancelled, rejected, expired)) | appointments | کارت |
| 10 | cancelled_appointments | لغو/ردشده در بازه | COUNT(status IN (cancelled, rejected)) | appointments | کارت/نمودار |
| 11 | no_show_rate | نرخ عدم حضور | no_show / (completed + no_show) در بازه (در صورت مخرج صفر → ۰) | appointments | کارت درصد |
| 12 | active_doctors | پزشکان فعال | COUNT(doctor_profiles WHERE is_active=1) | doctor_profiles | کارت |
| 13 | visits_trend | روند مراجعات | سری روزانه/هفتگی/ماهانه visits در بازه | visits | نمودار خطی |
| 14 | appointments_trend | روند نوبت‌ها (رزرو) | سری نوبت‌های ثبت‌شده در بازه | appointments | نمودار خطی (تفکیک‌شده) |
| 15 | pet_type_distribution | توزیع نوع حیوان | GROUP BY pet_type_id به تفکیک حیوانات | pets | نمودار دونات |
| 16 | top_doctors | پزشکان برتر | تعداد ویزیت/نوبت تکمیل‌شده به تفکیک پزشک در بازه | visits/appointments | نمودار میله / جدول |
| 17 | expiring_insurances | بیمه‌های در آستانه انقضا | COUNT(pet_insurances WHERE end_date BETWEEN today AND today+threshold AND end_date ≥ today) | pet_insurances | کارت هشدار + لینک گزارش |
| 18 | due_vaccinations | واکسن‌های سررسید نزدیک | COUNT(vaccination_records WHERE next_due_date BETWEEN today AND today+30) | vaccination_records | کارت هشدار + لینک |

## 3. داشبورد پزشک (داده Scope خود)

| کلید | عنوان | تعریف |
|---|---|---|
| today_appointments | نوبت‌های امروز من | نوبت‌های امروز پزشک جاری (غیر لغوشده) |
| pending_confirmations | در انتظار تأیید من | pending آینده پزشک جاری |
| week_visits | مراجعات این هفته | COUNT(visits WHERE doctor_id=جاری AND visit_date ∈ هفته شمسی) |
| month_visits | مراجعات این ماه | COUNT(...) ماه شمسی جاری |
| active_patients | بیماران فعال من | COUNT(pets متمایز با ویزیت در ۹۰ روز اخیر یا اختصاص فعال) |
| today_schedule | شیفت امروز | ساعات کاری امروز پزشک جاری |
| unread_notifications | اعلان‌های خوانده‌نشده | COUNT(notifications WHERE user_id=جاری AND read_at IS NULL) |

## 4. داشبورد مشتری (Scope خود)

| کلید | عنوان | تعریف |
|---|---|---|
| total_pets | تعداد حیوانات من | COUNT(pets WHERE customer_id=جاری AND status<>'archived') |
| visited_pets / unvisited_pets | ویزیت‌شده/ویزیت‌نشده | COUNT با visit_status؛ نمایش ظرفیت باقی‌مانده unvisited = max - unvisited |
| next_appointment | نزدیک‌ترین نوبت | اولین نوبت آینده (pending/confirmed) با تاریخ شمسی و پزشک |
| upcoming_appointments | نوبت‌های آینده | تا ۵ نوبت آینده |
| recent_visits | آخرین مراجعات | تا ۵ ویزیت اخیر حیوانات مشتری (خلاصه) |
| assigned_doctor | پزشک اختصاصی | نام پزشک فعال (در صورت وجود) |
| pending_insurances / due_vaccines | هشدارهای من | بیمه در آستانه انقضا و واکسن سررسید حیوانات مشتری |

## 5. Query مرجع و صحت

- هر شاخص یک متد در `DashboardService` با **Query مستند** دارد؛ تست‌های صحت شمارشی TEST-DASH-003..005 با داده Fixture دقیق (رزرو در برابر مراجعه) مقایسه می‌شوند.
- مرز بازه‌ها: «امروز» = `[00:00 امروز محلی، 00:00 فردا)`؛ «هفته شمسی» = شنبه 00:00 تا جمعه 24:00؛ «ماه شمسی» = ۱ تا پایان ماه شمسی.
- در «روند» نقاط خالی = ۰ (سری کامل تولید می‌شود).
- جدیدترین داده‌ها پس از Refresh؛ Cache فقط برای ۵ دقیقه اختیاری و فقط برای مجموع‌های سنگین (پیش‌فرض بدون Cache در MVP برای درستی؛ سنجش P19).
- خروجی نمودارها: `{labels: [...شمسی], datasets: [...]}` (ApexCharts).
- Empty State: بازه بدون داده → صفر/نمودار خالی با پیام «داده‌ای برای این بازه نیست» (TEST-DASH-007).

## 6. نمودارها

| نمودار | نوع | منبع | عنوان/محور |
|---|---|---|---|
| روند مراجعات | line | visits/روز یا هفته | تاریخ شمسی |
| روند نوبت‌ها | line | appointments.created_at | تاریخ شمسی |
| توزیع نوع حیوان | donut | pets.pet_type_id | نوع حیوان |
| پزشکان برتر | bar افقی | visits.doctor_id | نام پزشک |
| وضعیت نوبت‌ها | stacked bar (اختیاری) | appointments.status | وضعیت |

## 7. امنیت و عملکرد

- همه Queryها با Scope نقش؛ پزشک هرگز اعداد کلینیک را نمی‌بیند؛ مشتری فقط داده خود.
- Queryهای داشبورد از ایندکس‌های `INDEX_STRATEGY` استفاده می‌کنند؛ تست N+1 (TEST-QA-004) و زمان پاسخ (TEST-QA-003).
- هیچ شمارش «تقریبی» در MVP نیست (COUNT دقیق با ایندکس).

## 8. تست‌های مرتبط

TEST-DASH-001 (کاتالوگ کامل)، TEST-DASH-002 (تفکیک رزرو/مراجعه — سند)، TEST-DASH-003 (صحت شمارشی)، TEST-DASH-004 (مرز بازه‌ها)، TEST-DASH-005 (تفکیک رزرو/مراجعه — اجرایی)، TEST-DASH-006 (اعمال فیلتر)، TEST-DASH-007 (Empty/Skeleton)، TEST-DASH-008 (نمای تجمیعی)؛ TEST-DOC-010/011 (داشبورد پزشک)؛ TEST-CUS-001/002 (داشبورد مشتری).
