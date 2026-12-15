# ماژول گزارش‌گیری (Reporting Module)

- **کد ماژول:** `Reporting`
- **فازها:** P17، مصرف در P15 (داشبورد)
- **مالکیت داده:** فقط خواندنی از جداول دامنه (بدون جدول مالکیتی جدید)
- **وابستگی:** Booking, Medical, Pet, Customer, Monitoring, Backup, Auth

## 1. هدف و دامنه

- ۱۷ گزارش استاندارد در ۶ دسته (FR-026) با فیلتر بازه شمسی، صفحه‌بندی، مرتب‌سازی امن، خروجی CSV/Excel/PDF/چاپ.
- Scope نقش: مدیر همه، پزشک فقط داده خود (گزارش‌های غیرمجاز پنهان)، مشتری فقط خلاصه/سوابق پنل خود.
- همه گزارش‌ها از QueryBuilder با Prepared Statements و بدون SQL داینامیک غیرامن؛ نام ستون مرتب‌سازی از **allowlist**.

## 2. کاتالوگ ۱۷ گزارش

| کلید | عنوان | دسته | فیلترها | ستون‌های کلیدی | نقش |
|---|---|---|---|---|---|
| daily_visits | مراجعات روزانه | مراجعات | تاریخ/بازه، پزشک | تاریخ، تعداد ویزیت، تعداد بیمار جدید/تکراری | Admin, Doctor(self) |
| weekly_visits | مراجعات هفتگی | مراجعات | بازه | هفته، تعداد | Admin, Doctor(self) |
| monthly_visits | مراجعات ماهانه | مراجعات | بازه | ماه شمسی، تعداد، رشد | Admin, Doctor(self) |
| doctor_performance | عملکرد پزشکان | پزشکان | بازه | پزشک، تعداد ویزیت/نوبت، نرخ تکمیل، نرخ لغو | Admin |
| doctor_schedule_summary | خلاصه برنامه پزشک | پزشکان | بازه، پزشک | روز، شیفت، اسلات آزاد/رزرو | Admin |
| appointment_status | وضعیت نوبت‌ها | رزروها | بازه، وضعیت، پزشک | وضعیت، تعداد، سهم | Admin |
| cancellation_reasons | دلایل لغو/رد | رزروها | بازه | دلیل (دسته)، تعداد | Admin |
| no_show_report | عدم حضور | رزروها | بازه، پزشک | مشتری، تعداد، نرخ | Admin |
| recurring_appointments | نوبت‌های دوره‌ای | رزروها | بازه | مجموعه، تکرار، رخداد موفق/لغو | Admin, Doctor(self) |
| pet_visit_status | وضعیت ویزیت حیوانات | حیوانات | وضعیت، نوع | مشتری، حیوان، unvisited/visited، اولین ویزیت | Admin |
| pet_type_distribution | توزیع نوع حیوان | حیوانات | بازه | نوع، تعداد، سهم | Admin |
| pets_added | حیوانات جدید | حیوانات | بازه | تاریخ، تعداد | Admin |
| customers_summary | خلاصه مشتریان | مشتریان | بازه، پزشک | مشتری جدید/فعال/بایگانی، تعداد حیوان | Admin |
| insurance_expiry | بیمه‌های در آستانه انقضا/منقضی | بیمه | بازه، وضعیت | مشتری، حیوان، بیمه‌گر، انقضا، وضعیت | Admin |
| vaccination_due | سررسید واکسن | حیوانات | بازه | حیوان، واکسن، سررسید | Admin, Doctor(self Scope) |
| user_activity | فعالیت کاربران | فعالیت | بازه، نقش، کاربر | کاربر، رویداد، تعداد، آخرین فعالیت | Admin |
| backup_status | وضعیت پشتیبان‌گیری | پشتیبان‌گیری | بازه | نوع، وضعیت، حجم، زمان، سلامت | Admin |

> **تصمیم مهندسی (نیازمند تأیید در بازبینی PLAN):** فهرست ۱۷ گزارش پیشنهادی است؛ افزودن/حذف گزارش = به‌روزرسانی Registry و تست. (Q-15 سؤال باز درباره نقش پذیرش است، نه فهرست گزارش‌ها.)

## 3. Service API

```php
ReportRegistry::get(string $key): ReportDefinition // throws NotFound
ReportService::run(string $key, ReportFilter $f, User $actor, int $page): ReportResult
ReportExporter::csv(ReportResult $r): StreamedFile       // BOM UTF-8
ReportExporter::xlsx(ReportResult $r): StreamedFile      // Spreadsheet/SimpleXLSX-compatible (بدون وابستگی سنگین)
ReportExporter::pdf(ReportResult $r, string $template): StreamedFile // mPDF (ADR-008، Q-10)
ReportService::printView(string $key, ReportFilter $f, User $actor): Response
```

`ReportDefinition`: key، title، category، requiredPermission، filterSchema، columns (label, field, sortable, type)، defaultSort، queryBuilder callable.

## 4. قواعد دامنه

1. هر گزارش `requiredPermission` دارد (`reports.view` پایه + Scope داخلی برای doctor).
2. بازه پیش‌فرض: ۳۰ روز اخیر؛ حداکثر بازه: ۷۳۱ روز (۲ سال شمسی)؛ در غیر این صورت خطای اعتبارسنجی فارسی.
3. `limit` صفحه‌بندی پیش‌فرض ۲۵ (گزینه ۲۵/۵۰/۱۰۰)؛ خروجی حداکثر ۱۰٬۰۰۰ ردیف در هر فایل، با پیام در صورت فراتر رفتن (پیشنهاد محدودتر کردن بازه).
4. خروجی‌ها و دانلودها در `activity_logs` با action `report.export` و پارامترها (بدون داده حساس) ثبت می‌شوند.
5. CSV با BOM UTF-8 و جداکننده `,`؛ اعداد و تاریخ‌ها به فارسی نمایش داده می‌شوند (به‌صورت متن)؛ PDF فارسی راست‌به‌چپ با فونت Vazirmatn (mPDF font embedding) — در صورت نبود mPDF در محیط، خطای واضح.
6. امنیت: نام ستون مرتب‌سازی از allowlist؛ مقادیر فیلتر Prepared؛ حذف HTML در خروجی متنی؛ جلوگیری از CSV Injection (پیشوند `'` برای مقادیر شروع‌شده با `= + - @`).
7. اعداد باید دقیقاً با Query مرجع و تفکیک «رزرو» از «مراجعه» (نوبت vs ویزیت تکمیل‌شده) سازگار باشند (TEST-DASH-002/005).

## 5. رویدادها

`report.viewed`, `report.exported`.

## 6. صفحات مرتبط

ADM-REP-001/002/003، DOC-REP-001، ADM-DASH-001 (مصرف‌کننده شاخص‌های تحلیلی).

## 7. تست‌های طراحی‌شده

TEST-REP-001 (فیلتر/صفحه‌بندی)، TEST-REP-002 (امنیت مرتب‌سازی/ورودی)، TEST-REP-003 (دسترسی نقش)، TEST-REP-004..007 (صحت گزارش‌های مراجعات/پزشکان/بیمه/فعالیت/بکاپ)، TEST-REP-008 (CSV فارسی)، TEST-REP-009 (PDF فارسی)، TEST-REP-010 (Audit خروجی/Scope)، پشتوانه اعداد: TEST-DASH-001..005.

## 8. ریسک‌ها و تصمیم‌های باز

- R-12 (حجم گزارش/Timeout در هاست مشترک): محدودیت بازه/ردیف و ایندکس‌های `INDEX_STRATEGY`.
- R-13 (فونت فارسی PDF): mPDF با embed فونت؛ تست TEST-REP-009.
- Q-10 (انتخاب فریم‌ورک/وابستگی PDF — ADR-008).
