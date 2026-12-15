# Phase Test Plan — P11: Booking Engine

## خلاصه
- تعداد تست طراحی‌شده: **32**
- وضعیت‌ها: PASSED=0، NOT_RUN=32

## تست‌های این فاز
| Test ID | Task | نوع | هدف | وضعیت |
|---|---|---|---|---|
| `TEST-BOOKING-003` | `P11-T001` | Database (دیتابیس) | ایجاد نوبت و ثبت تاریخچه وضعیت | `NOT_RUN` |
| `TEST-BOOKING-004` | `P11-T002` | Database (دیتابیس) | قید یکتایی اسلات مانع درج تکراری می‌شود | `NOT_RUN` |
| `TEST-BOOKING-002` | `P11-T003` | Unit (واحد) | بررسی زمان استراحت بین دو ویزیت و سیاست شبکه اسلات | `NOT_RUN` |
| `TEST-BOOKING-005` | `P11-T003` | Unit (واحد) | محاسبه صحیح بازه مؤثر با استراحت | `NOT_RUN` |
| `TEST-BOOKING-015` | `P11-T003` | Unit (واحد) | تغییر تنظیمات مدت/استراحت بر نوبت‌های قبلی اثر ندارد (Snapshot) | `NOT_RUN` |
| `TEST-BOOKING-006` | `P11-T004` | Concurrency (هم‌زمانی) | صف‌شدن تراکنش‌های هم‌زمان برای یک پزشک | `NOT_RUN` |
| `TEST-BOOKING-007` | `P11-T005` | Feature (فیچر) | ایجاد موفق نوبت و ثبت Snapshot | `NOT_RUN` |
| `TEST-BOOKING-008` | `P11-T005` | Feature (فیچر) | رد نوبت روی اسلات اشغال‌شده | `NOT_RUN` |
| `TEST-BOOKING-009` | `P11-T005` | Feature (فیچر) | رد نوبت برای حیوان متعلق به مشتری دیگر | `NOT_RUN` |
| `TEST-BOOKING-001` | `P11-T006` | Concurrency (هم‌زمانی) | جلوگیری از رزرو هم‌زمان یک زمان | `NOT_RUN` |
| `TEST-BOOKING-017` | `P11-T007` | Feature (فیچر) | جابه‌جایی موفق نوبت | `NOT_RUN` |
| `TEST-BOOKING-018` | `P11-T007` | Feature (فیچر) | شکست جابه‌جایی در صورت اشغال بودن اسلات جدید و بازگشت | `NOT_RUN` |
| `TEST-BOOKING-012` | `P11-T008` | Feature (فیچر) | وضعیت اولیه نوبت بر اساس نقش ثبت‌کننده | `NOT_RUN` |
| `TEST-BOOKING-010` | `P11-T009` | Unit (واحد) | گذارهای مجاز و نامعتبر وضعیت | `NOT_RUN` |
| `TEST-BOOKING-011` | `P11-T010` | Feature (فیچر) | آزادسازی ظرفیت پس از لغو | `NOT_RUN` |
| `TEST-BOOKING-014` | `P11-T011` | Feature (فیچر) | اعمال سقف روزانه/هفتگی/فعال مشتری | `NOT_RUN` |
| `TEST-BOOKING-019` | `P11-T011` | Unit (واحد) | لغو نوبت از شمارش محدودیت کم می‌کند | `NOT_RUN` |
| `TEST-BOOKING-020` | `P11-T012` | Validation (اعتبارسنجی) | رد نوبت زودتر از حداقل فاصله | `NOT_RUN` |
| `TEST-BOOKING-021` | `P11-T012` | Validation (اعتبارسنجی) | رد نوبت فراتر از حداکثر افق | `NOT_RUN` |
| `TEST-BOOKING-022` | `P11-T013` | Feature (فیچر) | تأیید نوبت توسط پزشک | `NOT_RUN` |
| `TEST-BOOKING-023` | `P11-T013` | Feature (فیچر) | رد نوبت با دلیل و آزادسازی | `NOT_RUN` |
| `TEST-BOOKING-016` | `P11-T014` | Feature (فیچر) | سیاست لغو مشتری پس از cutoff | `NOT_RUN` |
| `TEST-BOOKING-024` | `P11-T015` | Feature (فیچر) | شروع و تکمیل نوبت | `NOT_RUN` |
| `TEST-BOOKING-025` | `P11-T015` | Feature (فیچر) | ثبت عدم حضور پس از زمان نوبت | `NOT_RUN` |
| `TEST-RECUR-001` | `P11-T016` | Database (دیتابیس) | ایجاد برنامه دوره‌ای و خواندن آن | `NOT_RUN` |
| `TEST-RECUR-002` | `P11-T017` | Unit (واحد) | تولید تاریخ‌های ماهانه شمسی | `NOT_RUN` |
| `TEST-RECUR-003` | `P11-T017` | Unit (واحد) | تولید هفتگی با end_date | `NOT_RUN` |
| `TEST-RECUR-004` | `P11-T018` | Feature (فیچر) | ایجاد سری دوره‌ای با رد نمونه‌های برخورددار | `NOT_RUN` |
| `TEST-RECUR-005` | `P11-T019` | Feature (فیچر) | لغو کل مجموعه آینده‌ها را لغو می‌کند | `NOT_RUN` |
| `TEST-BOOKING-013` | `P11-T020` | Feature (فیچر) | انقضای نوبت Pending پس از مهلت | `NOT_RUN` |
| `TEST-LOG-001B` | `P11-T021` | Feature (فیچر) | ثبت رویداد و تاریخچه برای هر گذار وضعیت نوبت | `NOT_RUN` |
| `TEST-BOOKING-026` | `P11-T022` | Regression (بازگشتی) | اجرای همه تست‌های Booking پس از تکمیل فاز | `NOT_RUN` |

## رویه اجرا
- تست‌های خودکار (Unit/Feature/Integration/Concurrency) در `tests/` پروژه با PHPUnit اجرا می‌شوند.
- تست‌های UI/E2E با Playwright در محیط توسعه.
- چک‌لیست‌های مستند (ManualChecklist) با شواهد فایل/اسکرین‌شات/خروجی دستور ثبت می‌شوند.
- هیچ تستی بدون شواهد PASSED اعلام نمی‌شود؛ در غیر این صورت `NOT_RUN` یا `BLOCKED` ثبت می‌گردد.

## تست‌های اجباری مرتبط
- `TEST-BOOKING-001`
- `TEST-BOOKING-002`
