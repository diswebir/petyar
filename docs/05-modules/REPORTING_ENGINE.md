# طراحی موتور گزارش‌گیری و داشبورد (`MOD-08` — Reporting & Dashboard Engine)

**شناسه سند:** `DOC-MOD-008` | **نیازمندی‌ها:** `FR-004`, `FR-021`, `FR-026` | **فاز:** `P15`, `P17` | **جداول مالک:** ندارد (Read-Only)

## ۱. فرمول ۱۸ شاخص داشبورد مدیریت (`FR-004`)
تمام فیلترهای زمانی ۷گانه (`today`, `yesterday`, `this_week`, `this_month`, `last_3_months`, `this_year`, `custom`) بر مبنای تاریخ شمسی (`Asia/Tehran`) به بازه میلادی `[startDate, endDate]` تبدیل می‌شوند.

| # | نام شاخص | منبع داده | فرمول دقیق | بازه |
|---|---|---|---|---|
| 1 | تعداد مشتریان | `customers` | `COUNT(*)` WHERE `deleted_at IS NULL` | کل (یا جدید در بازه به‌عنوان زیرعدد) |
| 2 | تعداد حیوانات | `pets` | `COUNT(*)` WHERE `deleted_at IS NULL` (با تفکیک `visited`/`unvisited`) | کل |
| 3 | تعداد پزشکان فعال | `doctors` JOIN `users` | `COUNT(*)` WHERE `doctors.deleted_at IS NULL AND users.is_active=1` | لحظه‌ای |
| 4 | مراجعین امروز | `visits` | `COUNT(DISTINCT customer_id)` WHERE `DATE(visited_at_tehran) = today` | امروز |
| 5 | مراجعین هفته | `visits` | `COUNT(DISTINCT customer_id)` در هفته شمسی جاری | هفته جاری |
| 6 | مراجعین ماه | `visits` | `COUNT(DISTINCT customer_id)` در ماه شمسی جاری | ماه جاری |
| 7 | نوبت‌های امروز | `appointments` | `COUNT(*)` WHERE `is_reminder_only=0 AND appointment_date = today AND status NOT IN ('cancelled','rejected','expired')` | امروز |
| 8 | نوبت‌های آینده | `appointments` | `COUNT(*)` WHERE `is_reminder_only=0 AND appointment_date > today AND status IN ('pending','confirmed')` | آینده |
| 9 | نوبت‌های در انتظار تأیید | `appointments` | `COUNT(*)` WHERE `is_reminder_only=0 AND status='pending'` | بازه انتخابی |
| 10 | نوبت‌های تأییدشده | `appointments` | `COUNT(*)` WHERE `is_reminder_only=0 AND status='confirmed'` | بازه انتخابی |
| 11 | نوبت‌های لغوشده | `appointments` | `COUNT(*)` WHERE `is_reminder_only=0 AND status='cancelled'` | بازه انتخابی |
| 12 | مراجعات انجام‌شده | `appointments` | `COUNT(*)` WHERE `is_reminder_only=0 AND status='completed'` (معادل `COUNT(visits)`) | بازه انتخابی |
| 13 | تعداد عدم حضورها | `appointments` | `COUNT(*)` WHERE `is_reminder_only=0 AND status='no_show'` | بازه انتخابی |
| 14 | بیشترین مراجعه به تفکیک نوع حیوان | `visits` JOIN `pets` JOIN `pet_types` | `GROUP BY pet_type_id ORDER BY COUNT(*) DESC` | بازه انتخابی |
| 15 | حیوانات دارای بیشترین مراجعه | `visits` JOIN `pets` | `GROUP BY pet_id ORDER BY COUNT(*) DESC LIMIT 10` | بازه انتخابی |
| 16 | پزشکان دارای بیشترین مراجعه | `visits` JOIN `doctors` | `GROUP BY doctor_id ORDER BY COUNT(*) DESC LIMIT 10` | بازه انتخابی |
| 17 | گزارش عملکرد پزشکان | `appointments`, `visits` | برای هر پزشک: کل رزرو، تکمیل‌شده، لغوشده، عدم حضور، نرخ تکمیل (`completed / (completed+no_show+cancelled)`) | بازه انتخابی |
| 18 | نمودار روند مراجعات | `appointments` | سری زمانی (روزانه برای ≤۳۱ روز، هفتگی برای ≤۱۲۰ روز، ماهانه شمسی برای >۱۲۰ روز) با دو خط مجزا: **رزروها** و **مراجعات انجام‌شده** | بازه انتخابی |

## ۲. فهرست ۱۷ گزارش موتور گزارش‌گیری (`FR-026`)
| کد | عنوان گزارش | فیلترهای اصلی | نمودار | خروجی‌ها |
|---|---|---|---|---|
| `RPT-01` | گزارش مشتریان | تاریخ ثبت، پزشک اختصاصی، وضعیت، جست‌وجو | ستونی ثبت ماهانه | CSV, XLSX, PDF, Print |
| `RPT-02` | گزارش حیوانات | نوع، نژاد، وضعیت ویزیت، مالک، تاریخ ثبت | دایره‌ای نوع و وضعیت ویزیت | CSV, XLSX, PDF, Print |
| `RPT-03` | گزارش مراجعات | بازه، پزشک، نوع مراجعه، نوع حیوان | خطی روند | CSV, XLSX, PDF, Print |
| `RPT-04` | گزارش روزانه | تاریخ شمسی | ستونی ساعتی | CSV, XLSX, PDF, Print |
| `RPT-05` | گزارش هفتگی | هفته شمسی (شنبه تا جمعه) | ستونی روزهای هفته | CSV, XLSX, PDF, Print |
| `RPT-06` | گزارش ماهانه | ماه و سال شمسی | خطی روزهای ماه | CSV, XLSX, PDF, Print |
| `RPT-07` | گزارش سالانه | سال شمسی | ستونی ۱۲ ماه شمسی | CSV, XLSX, PDF, Print |
| `RPT-08` | گزارش پزشکان | تخصص، وضعیت فعالیت | — | CSV, XLSX, PDF, Print |
| `RPT-09` | گزارش عملکرد پزشکان | بازه، پزشک، مقایسه نرخ تکمیل/عدم حضور/لغو | ستونی گروهی | CSV, XLSX, PDF, Print |
| `RPT-10` | گزارش تعداد رزروها | بازه، وضعیت، منبع رزرو، پزشک | دایره‌ای وضعیت‌ها | CSV, XLSX, PDF, Print |
| `RPT-11` | گزارش لغو نوبت‌ها | بازه، نقش لغوکننده، پزشک، دلیل | ستونی علت/نقش | CSV, XLSX, PDF, Print |
| `RPT-12` | گزارش عدم حضور | بازه، پزشک، مشتری | خطی روند | CSV, XLSX, PDF, Print |
| `RPT-13` | گزارش بیماری‌های ثبت‌شده | بازه، نام بیماری، شدت، وضعیت، نوع حیوان | افقی پرتکرارترین بیماری‌ها | CSV, XLSX, PDF, Print |
| `RPT-14` | گزارش مراجعات بر اساس نوع حیوان | بازه، نوع حیوان | دایره‌ای / ستونی | CSV, XLSX, PDF, Print |
| `RPT-15` | گزارش بیمه | وضعیت (معتبر/نزدیک به انقضا/منقضی)، شرکت بیمه، بازه انقضا | دایره‌ای وضعیت اعتبار | CSV, XLSX, PDF, Print |
| `RPT-16` | گزارش فعالیت کاربران | بازه، کانال، نقش، کاربر، وضعیت | ستونی کانال‌ها | CSV, XLSX, PDF, Print |
| `RPT-17` | گزارش پشتیبان‌گیری | بازه، نوع اجرا، وضعیت، وضعیت ارسال پیام‌رسان | — | CSV, XLSX, PDF, Print |

## ۳. استاندارد خروجی‌ها (Exporters)
- **CSV:** `StreamedResponse` با UTF-8 BOM (`\xEF\xBB\xBF`)؛ پیشوند `'` برای سلول‌های شروع‌شونده با `=`, `+`, `-`, `@`, `\t`, `\r` (جلوگیری از CSV Injection).
- **Excel (XLSX):** `OpenSpout` جریانی با مصرف حافظه ثابت و هدر فارسی.
- **PDF:** `mPDF` با `mode => 'utf-8'`, `default_font => 'vazirmatn'`, سربرگ White Label (لوگو و نام کلینیک)، تاریخ تولید شمسی و شماره‌صفحه. سقف پیشنهادی `2000` ردیف برای PDF (در حجم بالاتر، پیشنهاد استفاده از XLSX/CSV برای جلوگیری از Timeout).
- **چاپ:** قالب `layouts/print.blade.php` با `@media print` و حذف Sidebar/Header.
