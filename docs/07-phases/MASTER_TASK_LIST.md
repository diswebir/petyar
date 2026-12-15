# Master Task List — فهرست کامل تسک‌های اتمیک

- تعداد کل فازها: **21**
- تعداد کل تسک‌ها: **190**
- تعداد کل تست‌های طراحی‌شده: **240**
- وضعیت همه تسک‌های فازهای اجرایی (P04–P20): `NOT_STARTED` (پس از تأیید PLAN و ورود به IMPLEMENT به‌روزرسانی می‌شود)
- فازهای P00–P03 در PLAN تکمیل شده‌اند (`COMPLETED`).

> این فایل به‌صورت خودکار از فایل‌های `tasks/*.md` تولید شده و باید پس از هر تغییر وضعیت تسک بازتولید/به‌روزرسانی شود.

## P00 — Discovery & Requirements Analysis

- تسک‌ها: 6 | تست‌ها: 6 | وابسته به: —

| Task ID | عنوان | اولویت | وضعیت | تست‌ها |
|---|---|---|---|---|
| `P00-T001` | تحلیل کامل Master Prompt و استخراج نیازمندی‌ها | HIGH | `COMPLETED` | `TEST-DOC-001` |
| `P00-T002` | تحلیل محدودیت‌های هاست اشتراکی cPanel | HIGH | `COMPLETED` | `TEST-DOC-002` |
| `P00-T003` | استخراج ابهامات و ثبت سؤالات باز | HIGH | `COMPLETED` | `TEST-DOC-003` |
| `P00-T004` | ثبت فرضیات پیشنهادی و مرجع به‌روزرسانی | MEDIUM | `COMPLETED` | `TEST-DOC-004` |
| `P00-T005` | تحلیل ریسک‌ها و ثبت راهبرد کاهش | MEDIUM | `COMPLETED` | `TEST-DOC-005` |
| `P00-T006` | تثبیت محدوده و خارج از محدوده و معیارهای موفقیت | MEDIUM | `COMPLETED` | `TEST-DOC-006` |

## P01 — Product & System Architecture

- تسک‌ها: 7 | تست‌ها: 7 | وابسته به: P00

| Task ID | عنوان | اولویت | وضعیت | تست‌ها |
|---|---|---|---|---|
| `P01-T001` | مقایسه معماری‌ها و انتخاب Modular Monolith | HIGH | `COMPLETED` | `TEST-DOC-007` |
| `P01-T002` | انتخاب پشته فناوری و مستندسازی محدودیت‌ها | HIGH | `COMPLETED` | `TEST-DOC-008` |
| `P01-T003` | طراحی معماری ماژول‌ها و رویدادها | HIGH | `COMPLETED` | `TEST-DOC-009` |
| `P01-T004` | طراحی ساختار پروژه و قواعد نام‌گذاری | MEDIUM | `COMPLETED` | `TEST-DOC-010` |
| `P01-T005` | طراحی ماتریس نقش‌ها و مجوزها (RBAC) | CRITICAL | `COMPLETED` | `TEST-DOC-011` |
| `P01-T006` | طراحی مدیریت خطا و ثبت استثناهای دامنه | MEDIUM | `COMPLETED` | `TEST-DOC-012` |
| `P01-T007` | ثبت ADRها و تصمیم‌های معماری | MEDIUM | `COMPLETED` | `TEST-DOC-013` |

## P02 — Database Design

- تسک‌ها: 7 | تست‌ها: 7 | وابسته به: P01

| Task ID | عنوان | اولویت | وضعیت | تست‌ها |
|---|---|---|---|---|
| `P02-T001` | طراحی ERD و روابط موجودیت‌ها | HIGH | `COMPLETED` | `TEST-DOC-014` |
| `P02-T002` | طراحی اسکیمای جداول (Columns/Keys/Constraints) | HIGH | `COMPLETED` | `TEST-DOC-015` |
| `P02-T003` | تدوین فرهنگ داده، Enumها و قواعد محاسباتی | MEDIUM | `COMPLETED` | `TEST-DOC-016` |
| `P02-T004` | تعریف قوانین یکپارچگی، حذف نرم، بایگانی و Audit | HIGH | `COMPLETED` | `TEST-DOC-017` |
| `P02-T005` | طراحی استراتژی ایندکس‌گذاری | MEDIUM | `COMPLETED` | `TEST-DOC-018` |
| `P02-T006` | طراحی استراتژی Migration و ترتیب پایه | MEDIUM | `COMPLETED` | `TEST-DOC-019` |
| `P02-T007` | بازبینی نهایی مدل داده در برابر همه FRها | HIGH | `COMPLETED` | `TEST-DOC-020` |

## P03 — UI/UX & Design System

- تسک‌ها: 10 | تست‌ها: 10 | وابسته به: P01

| Task ID | عنوان | اولویت | وضعیت | تست‌ها |
|---|---|---|---|---|
| `P03-T001` | طراحی پایه‌های Design System (اصول/توکن/گرید) | MEDIUM | `COMPLETED` | `TEST-DOC-021` |
| `P03-T002` | تعریف سیستم رنگ و تایپوگرافی فارسی | MEDIUM | `COMPLETED` | `TEST-DOC-022` |
| `P03-T003` | تعریف کتابخانه کامپوننت‌ها | MEDIUM | `COMPLETED` | `TEST-DOC-023` |
| `P03-T004` | طراحی Sitemap سه پنل و صفحات عمومی | MEDIUM | `COMPLETED` | `TEST-DOC-024` |
| `P03-T005` | تدوین User Flows سه پنل و نصب | MEDIUM | `COMPLETED` | `TEST-DOC-025` |
| `P03-T006` | تعریف قواعد Responsive و دسترس‌پذیری | MEDIUM | `COMPLETED` | `TEST-DOC-026` |
| `P03-T007` | مستندسازی صفحات پنل مدیریت | MEDIUM | `COMPLETED` | `TEST-DOC-027` |
| `P03-T008` | مستندسازی صفحات پنل پزشک | MEDIUM | `COMPLETED` | `TEST-DOC-028` |
| `P03-T009` | مستندسازی صفحات پنل مشتری | MEDIUM | `COMPLETED` | `TEST-DOC-029` |
| `P03-T010` | تعریف تست‌های رابط کاربری سه پنل | LOW | `COMPLETED` | `TEST-DOC-030` |

## P04 — Project Foundation & Installation Proof

- تسک‌ها: 8 | تست‌ها: 8 | وابسته به: P01، P02

| Task ID | عنوان | اولویت | وضعیت | تست‌ها |
|---|---|---|---|---|
| `P04-T001` | ایجاد اسکلت Laravel و ساختار پوشه‌ها | CRITICAL | `NOT_STARTED` | `TEST-ENV-001` |
| `P04-T002` | پیکربندی محیط، زمان و زبان فارسی | HIGH | `NOT_STARTED` | `TEST-ENV-002` |
| `P04-T003` | پیاده‌سازی ماژول Core (ServiceProvider، Helpers، بارگذار ماژول) | HIGH | `NOT_STARTED` | `TEST-ENV-003` |
| `P04-T004` | ساخت Layout پایه فارسی/RTL و دارایی‌های پیش‌ساخته | HIGH | `NOT_STARTED` | `TEST-UI-001` |
| `P04-T005` | مدیریت خطا و صفحات سفارشی 403/404/419/429/500 | MEDIUM | `NOT_STARTED` | `TEST-ERR-001` |
| `P04-T006` | راه‌اندازی محیط تست (PHPUnit/Pest) و پایگاه تست دیتابیس | HIGH | `NOT_STARTED` | `TEST-ENV-004` |
| `P04-T007` | Health-check و اثبات اجرای بدون SSH (Bootstrap) | HIGH | `NOT_STARTED` | `TEST-ENV-005` |
| `P04-T008` | استاندارد کدنویسی، Lint و اسکریپت‌های توسعه | LOW | `NOT_STARTED` | `TEST-QA-001` |

## P05 — Authentication & Authorization

- تسک‌ها: 8 | تست‌ها: 14 | وابسته به: P04

| Task ID | عنوان | اولویت | وضعیت | تست‌ها |
|---|---|---|---|---|
| `P05-T001` | Migration و مدل‌های هویت (users, roles, permissions, role_permissions, sessions, login_attempts) | CRITICAL | `NOT_STARTED` | `TEST-AUTH-000` |
| `P05-T002` | صفحه و فرایند ورود (نام‌کاربری یا موبایل + رمز) با محدودیت تلاش | CRITICAL | `NOT_STARTED` | `TEST-AUTH-001`، `TEST-AUTH-002`، `TEST-AUTH-003` |
| `P05-T003` | خروج، هدایت بر اساس نقش و مدیریت نشست | HIGH | `NOT_STARTED` | `TEST-AUTH-004`، `TEST-AUTH-005` |
| `P05-T004` | Middleware نقش و کاربر فعال (EnsureRole, EnsureUserActive) | HIGH | `NOT_STARTED` | `TEST-PERM-004B` |
| `P05-T005` | پیاده‌سازی RBAC: ثبت مجوزها، Middleware `can:` و Gateها | CRITICAL | `NOT_STARTED` | `TEST-PERM-000`، `TEST-PERM-003` |
| `P05-T006` | امنیت حساب: تغییر رمز، must_change_password و قفل حساب | MEDIUM | `NOT_STARTED` | `TEST-AUTH-006`، `TEST-AUTH-007` |
| `P05-T007` | Scope مالکیت داده و Policyهای پایه | CRITICAL | `NOT_STARTED` | `TEST-PERM-002`، `TEST-PERM-004` |
| `P05-T008` | مدیریت کاربران و نقش‌ها (Admin) و تست‌های احراز/مجوز | HIGH | `NOT_STARTED` | `TEST-PERM-005` |

## P06 — Core Settings & White Label

- تسک‌ها: 9 | تست‌ها: 10 | وابسته به: P05

| Task ID | عنوان | اولویت | وضعیت | تست‌ها |
|---|---|---|---|---|
| `P06-T001` | جدول settings و ثبت‌نام (Registry) همه تنظیمات | CRITICAL | `NOT_STARTED` | `TEST-SET-001` |
| `P06-T002` | SettingsRepository: Cache، اعتبارسنجی و رمزنگاری Secret | HIGH | `NOT_STARTED` | `TEST-SET-002`، `TEST-SET-003` |
| `P06-T003` | صفحه تنظیمات گروه‌بندی‌شده (Admin) | HIGH | `NOT_STARTED` | `TEST-SET-004` |
| `P06-T004` | Helper/Facade تنظیمات و رویداد SettingsUpdated | MEDIUM | `NOT_STARTED` | `TEST-SET-005` |
| `P06-T005` | تنظیمات White Label (نام برند، لوگو، فاوآیکون، تصویر ورود، رنگ‌ها، فوتر) | HIGH | `NOT_STARTED` | `TEST-WL-001` |
| `P06-T006` | آپلود و اعتبارسنجی دارایی‌های برند (لوگو/فاوآیکون/تصویر ورود) | MEDIUM | `NOT_STARTED` | `TEST-WL-002` |
| `P06-T007` | اعمال White Label در همه پنل‌ها و گزارش چاپی + تست‌های WL | MEDIUM | `NOT_STARTED` | `TEST-WL-003` |
| `P06-T008` | زیرساخت Activity Log: جدول و ActivityLogger | HIGH | `NOT_STARTED` | `TEST-LOG-002` |
| `P06-T009` | Audit Hooks پایه و اتصال ActivityLogger به رویدادهای Auth/تغییرات | MEDIUM | `NOT_STARTED` | `TEST-LOG-001` |

## P07 — Customer Management

- تسک‌ها: 7 | تست‌ها: 8 | وابسته به: P06

| Task ID | عنوان | اولویت | وضعیت | تست‌ها |
|---|---|---|---|---|
| `P07-T001` | جدول customers، مدل و تولیدکننده کد مشتری | CRITICAL | `NOT_STARTED` | `TEST-CUST-001` |
| `P07-T002` | CustomerService: CRUD و اعتبارسنجی (یکتایی موبایل) | CRITICAL | `NOT_STARTED` | `TEST-CUST-002`، `TEST-CUST-003` |
| `P07-T003` | فهرست مشتریان با جست‌وجو، فیلتر پیشرفته و صفحه‌بندی | HIGH | `NOT_STARTED` | `TEST-CUST-004` |
| `P07-T004` | صفحه پروفایل مشتری با Tabs (حیوانات/نوبت‌ها/مراجعات/توضیحات/تاریخچه) | HIGH | `NOT_STARTED` | `TEST-CUST-005` |
| `P07-T005` | اختصاص پزشک به مشتری با تاریخچه | HIGH | `NOT_STARTED` | `TEST-DOCTOR-004` |
| `P07-T006` | بایگانی/غیرفعال‌سازی مشتری و اثرات آن | HIGH | `NOT_STARTED` | `TEST-CUST-006` |
| `P07-T007` | تاریخچه تغییرات مشتری و تست‌های اختصاصی فاز | MEDIUM | `NOT_STARTED` | `TEST-CUST-007` |

## P08 — Pet Management

- تسک‌ها: 12 | تست‌ها: 13 | وابسته به: P07

| Task ID | عنوان | اولویت | وضعیت | تست‌ها |
|---|---|---|---|---|
| `P08-T001` | جداول و CRUD انواع حیوانات و نژادها | HIGH | `NOT_STARTED` | `TEST-PET-003` |
| `P08-T002` | جدول pets، مدل و روابط | CRITICAL | `NOT_STARTED` | `TEST-PET-004` |
| `P08-T003` | PetService: ایجاد/ویرایش با اعتبارسنجی کامل | CRITICAL | `NOT_STARTED` | `TEST-PET-007` |
| `P08-T004` | محاسبه سن و نمایش آن در Presenter | LOW | `NOT_STARTED` | `TEST-PET-008` |
| `P08-T005` | آپلود امن تصویر حیوان با پیش‌نمایش | HIGH | `NOT_STARTED` | `TEST-PET-009` |
| `P08-T006` | UI فهرست و پروفایل حیوانات (Admin) | MEDIUM | `NOT_STARTED` | `TEST-PET-010` |
| `P08-T007` | تنظیم سقف حیوانات ویزیت‌نشده و سرویس canAddUnvisited | CRITICAL | `NOT_STARTED` | `TEST-PET-001` |
| `P08-T008` | پیاده‌سازی فیلد وضعیت ویزیت و Guard گذار یک‌طرفه | CRITICAL | `NOT_STARTED` | `TEST-PET-011` |
| `P08-T009` | اعمال سقف ویزیت‌نشده در همه مسیرهای ایجاد حیوان | CRITICAL | `NOT_STARTED` | `TEST-PET-012` |
| `P08-T010` | گذار خودکار به Visited در اولین ویزیت تکمیل‌شده | CRITICAL | `NOT_STARTED` | `TEST-PET-002` |
| `P08-T011` | بیمه حیوان: جدول، CRUD و محاسبه اعتبار | HIGH | `NOT_STARTED` | `TEST-INS-001`، `TEST-INS-002` |
| `P08-T012` | شناسنامه و مدارک حیوان (pet_documents) و شواهد | MEDIUM | `NOT_STARTED` | `TEST-PET-013` |

## P09 — Doctor Management

- تسک‌ها: 6 | تست‌ها: 6 | وابسته به: P08

| Task ID | عنوان | اولویت | وضعیت | تست‌ها |
|---|---|---|---|---|
| `P09-T001` | جدول doctors و ایجاد همزمان حساب کاربری پزشک | CRITICAL | `NOT_STARTED` | `TEST-DOCTOR-001` |
| `P09-T002` | DoctorService: ویرایش پروفایل، تخصص و مدت ویزیت | HIGH | `NOT_STARTED` | `TEST-DOCTOR-002` |
| `P09-T003` | UI فهرست و پروفایل پزشکان (Admin) | MEDIUM | `NOT_STARTED` | `TEST-DOCTOR-003` |
| `P09-T004` | غیرفعال‌سازی پزشک و اثرات (ورود ممنوع، عدم نوبت جدید، هشدار نوبت‌های آینده) | HIGH | `NOT_STARTED` | `TEST-DOCTOR-005` |
| `P09-T005` | DoctorAccessService: دامنه دسترسی پزشک به مشتریان و حیوانات مجاز | CRITICAL | `NOT_STARTED` | `TEST-PERM-001` |
| `P09-T006` | تاریخچه اختصاص پزشک و قواعد تغییر پزشک | MEDIUM | `NOT_STARTED` | `TEST-DOCTOR-006` |

## P10 — Calendar & Scheduling

- تسک‌ها: 13 | تست‌ها: 29 | وابسته به: P09

| Task ID | عنوان | اولویت | وضعیت | تست‌ها |
|---|---|---|---|---|
| `P10-T001` | پیاده‌سازی JalaliDate (تبدیل شمسی↔میلادی) با تست‌های مرزی | CRITICAL | `NOT_STARTED` | `TEST-CALENDAR-001`، `TEST-CALENDAR-002`، `TEST-CALENDAR-003`، `TEST-CALENDAR-004`، `TEST-CALENDAR-005` |
| `P10-T002` | ساخت کامپوننت DatePicker شمسی (Alpine) و API تبدیل کلاینت | HIGH | `NOT_STARTED` | `TEST-UI-002`، `TEST-UI-003` |
| `P10-T003` | Helperهای نمایش فارسی تاریخ/عدد و انتخاب اولین روز هفته | MEDIUM | `NOT_STARTED` | `TEST-UI-004` |
| `P10-T004` | جدول clinic_hours و مدیریت ساعات کاری کلینیک | HIGH | `NOT_STARTED` | `TEST-SCHED-001`، `TEST-SCHED-002` |
| `P10-T005` | جدول holidays و مدیریت تعطیلات (رسمی/اختصاصی/اضطراری) | HIGH | `NOT_STARTED` | `TEST-SCHED-003`، `TEST-SCHED-004` |
| `P10-T006` | جدول schedule_exceptions (کلینیک/پزشک) و مدیریت استثناها | MEDIUM | `NOT_STARTED` | `TEST-SCHED-005` |
| `P10-T007` | جدول doctor_schedules و مدیریت برنامه کاری هفتگی پزشک | HIGH | `NOT_STARTED` | `TEST-SCHED-006`، `TEST-SCHED-007` |
| `P10-T008` | جدول doctor_leaves و مدیریت مرخصی/روز عدم فعالیت | HIGH | `NOT_STARTED` | `TEST-SCHED-008`، `TEST-SCHED-009` |
| `P10-T009` | CalendarPresenter: API رویدادهای تقویم (روز/هفته/ماه) برای پزشک و مدیر | MEDIUM | `NOT_STARTED` | `TEST-CAL-001`، `TEST-CAL-002` |
| `P10-T010` | پیاده‌سازی ClinicScheduleResolver (بازه‌های مؤثر کلینیک در یک روز) | HIGH | `NOT_STARTED` | `TEST-SCHED-010` |
| `P10-T011` | پیاده‌سازی DoctorScheduleResolver (اشتراک بازه‌های پزشک و کلینیک) | HIGH | `NOT_STARTED` | `TEST-SCHED-011`، `TEST-SCHED-012` |
| `P10-T012` | پیاده‌سازی AvailabilityEngine: تولید اسلات‌های شبکه‌ای | CRITICAL | `NOT_STARTED` | `TEST-AVAIL-001`، `TEST-AVAIL-002`، `TEST-AVAIL-003`، `TEST-AVAIL-004` |
| `P10-T013` | حالت‌های مرزی Availability (تعطیلات، مرخصی، Snapshot، منقضی، تغییر تنظیمات) | HIGH | `NOT_STARTED` | `TEST-AVAIL-005`، `TEST-AVAIL-006`، `TEST-AVAIL-007` |

## P11 — Booking Engine

- تسک‌ها: 22 | تست‌ها: 32 | وابسته به: P10، P08، P09

| Task ID | عنوان | اولویت | وضعیت | تست‌ها |
|---|---|---|---|---|
| `P11-T001` | جداول appointment_types, appointments, appointment_status_histories و مدل‌ها | CRITICAL | `NOT_STARTED` | `TEST-BOOKING-003` |
| `P11-T002` | جدول appointment_slots با قید یکتایی مؤثر (doctor_id, slot_start) | CRITICAL | `NOT_STARTED` | `TEST-BOOKING-004` |
| `P11-T003` | سیاست شبکه اسلات و محاسبه بازه مؤثر نوبت (رفع ابهام TEST-BOOKING-002) | CRITICAL | `NOT_STARTED` | `TEST-BOOKING-002`، `TEST-BOOKING-005`، `TEST-BOOKING-015` |
| `P11-T004` | استراتژی قفل تراکنشی: SELECT FOR UPDATE روی ردیف پزشک/روز | CRITICAL | `NOT_STARTED` | `TEST-BOOKING-006` |
| `P11-T005` | BookingService::create با تراکنش، قفل، بررسی تداخل، Snapshot و آزادسازی | CRITICAL | `NOT_STARTED` | `TEST-BOOKING-007`، `TEST-BOOKING-008`، `TEST-BOOKING-009` |
| `P11-T006` | تست هم‌زمانی واقعی TEST-BOOKING-001 (دو درخواست موازی) | CRITICAL | `NOT_STARTED` | `TEST-BOOKING-001` |
| `P11-T007` | BookingService::reschedule (جابه‌جایی نوبت با حفظ قوانین) | HIGH | `NOT_STARTED` | `TEST-BOOKING-017`، `TEST-BOOKING-018` |
| `P11-T008` | قوانین ثبت نوبت توسط نقش‌ها (مشتری/پزشک/مدیر) و وضعیت اولیه | HIGH | `NOT_STARTED` | `TEST-BOOKING-012` |
| `P11-T009` | State Machine نوبت: تعریف گذارهای مجاز و نگهبان‌ها | CRITICAL | `NOT_STARTED` | `TEST-BOOKING-010` |
| `P11-T010` | پیاده‌سازی آزادسازی ظرفیت هنگام گذارهای آزادکننده (cancel/reject/expire/no_show) | CRITICAL | `NOT_STARTED` | `TEST-BOOKING-011` |
| `P11-T011` | پیاده‌سازی BookingLimitGuard (سقف روزانه/هفتگی/فعال مشتری) | CRITICAL | `NOT_STARTED` | `TEST-BOOKING-014`، `TEST-BOOKING-019` |
| `P11-T012` | اعمال محدودیت‌های زمانی: حداقل فاصله تا نوبت و حداکثر افق رزرو | HIGH | `NOT_STARTED` | `TEST-BOOKING-020`، `TEST-BOOKING-021` |
| `P11-T013` | تأیید و رد نوبت توسط پزشک/مدیر (Confirm/Reject) | HIGH | `NOT_STARTED` | `TEST-BOOKING-022`، `TEST-BOOKING-023` |
| `P11-T014` | لغو نوبت توسط مشتری با سیاست لغو و ثبت دلیل | HIGH | `NOT_STARTED` | `TEST-BOOKING-016` |
| `P11-T015` | شروع، تکمیل و عدم حضور نوبت (start/complete/no_show) | HIGH | `NOT_STARTED` | `TEST-BOOKING-024`، `TEST-BOOKING-025` |
| `P11-T016` | جدول recurring_schedules و مدل برنامه دوره‌ای | HIGH | `NOT_STARTED` | `TEST-RECUR-001` |
| `P11-T017` | RecurringBookingService: تولید تاریخ‌ها بر مبنای تقویم شمسی | HIGH | `NOT_STARTED` | `TEST-RECUR-002`، `TEST-RECUR-003` |
| `P11-T018` | ایجاد رخدادهای دوره‌ای با اعمال قوانین ضدتداخل/تعطیلات/محدودیت | HIGH | `NOT_STARTED` | `TEST-RECUR-004` |
| `P11-T019` | مدیریت تغییر/لغو یک نمونه و کل مجموعه دوره‌ای | MEDIUM | `NOT_STARTED` | `TEST-RECUR-005` |
| `P11-T020` | سرویس انقضای نوبت‌های Pending (BookingExpiryService) و اتصال به زمان‌بندی | HIGH | `NOT_STARTED` | `TEST-BOOKING-013` |
| `P11-T021` | ثبت رویدادهای Booking Log و تاریخچه وضعیت | MEDIUM | `NOT_STARTED` | `TEST-LOG-001B` |
| `P11-T022` | تست‌های یکپارچه فاز Booking و بازبینی اجباری TEST-BOOKING-001/002 | CRITICAL | `NOT_STARTED` | `TEST-BOOKING-026` |

## P12 — Medical Records

- تسک‌ها: 8 | تست‌ها: 10 | وابسته به: P11

| Task ID | عنوان | اولویت | وضعیت | تست‌ها |
|---|---|---|---|---|
| `P12-T001` | جداول visits و medical_record_entries با مدل‌ها | CRITICAL | `NOT_STARTED` | `TEST-MED-001` |
| `P12-T002` | جداول diseases, allergies و vaccinations با مدل‌ها | HIGH | `NOT_STARTED` | `TEST-MED-002` |
| `P12-T003` | جدول medical_record_revisions (تاریخچه اصلاح) | HIGH | `NOT_STARTED` | `TEST-MED-003` |
| `P12-T004` | MedicalRecordService: ثبت ویزیت Draft و ورودی‌های پرونده | CRITICAL | `NOT_STARTED` | `TEST-MED-004`، `TEST-MED-005` |
| `P12-T005` | VisitCompletionService: تکمیل ویزیت، همگام‌سازی نوبت و تغییر وضعیت حیوان | CRITICAL | `NOT_STARTED` | `TEST-MED-006`، `TEST-MED-007` |
| `P12-T006` | UI پزشک: فرم ثبت/تکمیل ویزیت و افزودن اقلام پرونده | HIGH | `NOT_STARTED` | `TEST-MED-008` |
| `P12-T007` | نمایش پرونده پزشکی (Timeline) و تاریخچه اصلاحات برای پزشک/مدیر | MEDIUM | `NOT_STARTED` | `TEST-MED-009` |
| `P12-T008` | دسترسی مشتری به خلاصه سوابق مجاز حیوان خود | MEDIUM | `NOT_STARTED` | `TEST-MED-010` |

## P13 — Doctor Panel

- تسک‌ها: 10 | تست‌ها: 10 | وابسته به: P12

| Task ID | عنوان | اولویت | وضعیت | تست‌ها |
|---|---|---|---|---|
| `P13-T001` | Layout و منوی پنل پزشک + داشبورد پزشک | HIGH | `NOT_STARTED` | `TEST-CAL-003` |
| `P13-T002` | تقویم اختصاصی پزشک: رندر نماهای روز/هفته/ماه | CRITICAL | `NOT_STARTED` | `TEST-CAL-004` |
| `P13-T003` | Drawer جزئیات نوبت و اقدام‌های وضعیت از تقویم | HIGH | `NOT_STARTED` | `TEST-CAL-005` |
| `P13-T004` | فهرست نوبت‌های پزشک با فیلتر وضعیت/تاریخ و صفحه‌بندی | MEDIUM | `NOT_STARTED` | `TEST-CAL-006` |
| `P13-T005` | ثبت نوبت از تقویم پزشک با انتخاب اسلات آزاد | HIGH | `NOT_STARTED` | `TEST-CAL-007` |
| `P13-T006` | بیماران من: فهرست مشتریان/حیوانات مجاز پزشک | MEDIUM | `NOT_STARTED` | `TEST-CAL-008` |
| `P13-T007` | پرونده حیوان مجاز در پنل پزشک + ثبت ویزیت از پرونده | HIGH | `NOT_STARTED` | `TEST-CAL-009` |
| `P13-T008` | برنامه کاری و مرخصی پزشک از پنل شخصی | MEDIUM | `NOT_STARTED` | `TEST-SCHED-013` |
| `P13-T009` | پروفایل پزشک و تغییر رمز | LOW | `NOT_STARTED` | `TEST-AUTH-008` |
| `P13-T010` | تست‌های یکپارچه پنل پزشک و رگرسیون دسترسی | MEDIUM | `NOT_STARTED` | `TEST-CAL-010` |

## P14 — Customer Panel

- تسک‌ها: 10 | تست‌ها: 16 | وابسته به: P13

| Task ID | عنوان | اولویت | وضعیت | تست‌ها |
|---|---|---|---|---|
| `P14-T001` | Layout پنل مشتری و داشبورد مشتری | HIGH | `NOT_STARTED` | `TEST-CP-001` |
| `P14-T002` | حیوانات من: نمایش کارت‌محور با وضعیت ویزیت (رنگ+آیکون+متن) | HIGH | `NOT_STARTED` | `TEST-CP-002`، `TEST-CP-003` |
| `P14-T003` | پروفایل حیوان در پنل مشتری و سوابق مجاز | MEDIUM | `NOT_STARTED` | `TEST-CP-004` |
| `P14-T004` | اعمال سقف حیوانات ویزیت‌نشده در UI و Backend پنل مشتری | CRITICAL | `NOT_STARTED` | `TEST-PET-014` |
| `P14-T005` | Modal افزودن حیوان: UI، آپلود تصویر و پیش‌نمایش، تاریخ تولد شمسی | CRITICAL | `NOT_STARTED` | `TEST-PET-015` |
| `P14-T006` | اعتبارسنجی لحظه‌ای، Backend و رفت‌وبرگشت پس از ثبت حیوان | HIGH | `NOT_STARTED` | `TEST-PET-016`، `TEST-PET-017`، `TEST-PET-005`، `TEST-PET-006` |
| `P14-T007` | فرم رزرو نوبت مشتری با نمایش اسلات‌های آزاد سرور | CRITICAL | `NOT_STARTED` | `TEST-CP-005`، `TEST-CP-006`، `TEST-CP-007` |
| `P14-T008` | نوبت‌های من و لغو نوبت با سیاست لغو | HIGH | `NOT_STARTED` | `TEST-CP-008` |
| `P14-T009` | مراجعات دوره‌ای مشتری (مشاهده/لغو) | LOW | `NOT_STARTED` | `TEST-CP-009` |
| `P14-T010` | تست‌های یکپارچه پنل مشتری و رگرسیون Scope | MEDIUM | `NOT_STARTED` | `TEST-CP-010` |

## P15 — Admin Dashboard

- تسک‌ها: 7 | تست‌ها: 8 | وابسته به: P14

| Task ID | عنوان | اولویت | وضعیت | تست‌ها |
|---|---|---|---|---|
| `P15-T001` | DashboardMetricsService: تعریف و محاسبه شاخص‌ها با فرمول رسمی | CRITICAL | `NOT_STARTED` | `TEST-DASH-001`، `TEST-DASH-002` |
| `P15-T002` | فیلترهای زمانی داشبورد (امروز..سال/سفارشی) بر مبنای تقویم شمسی | HIGH | `NOT_STARTED` | `TEST-DASH-003` |
| `P15-T003` | نمودار روند مراجعات و بیشترین‌ها (نوع حیوان/حیوان/پزشک) | HIGH | `NOT_STARTED` | `TEST-DASH-004` |
| `P15-T004` | صفحه داشبورد مدیریت با StatCardها، نمودارها و جدول‌ها | HIGH | `NOT_STARTED` | `TEST-DASH-005` |
| `P15-T005` | تقویم تجمیعی مدیر (همه پزشکان / تک‌پزشک) | MEDIUM | `NOT_STARTED` | `TEST-CAL-011` |
| `P15-T006` | گزارش عملکرد سریع پزشکان در داشبورد و دسترسی‌های سریع | LOW | `NOT_STARTED` | `TEST-DASH-006` |
| `P15-T007` | بهینه‌سازی کوئری‌های داشبورد و تست‌های یکپارچه | MEDIUM | `NOT_STARTED` | `TEST-PERF-001` |

## P16 — Monitoring & Audit

- تسک‌ها: 7 | تست‌ها: 7 | وابسته به: P15

| Task ID | عنوان | اولویت | وضعیت | تست‌ها |
|---|---|---|---|---|
| `P16-T001` | تکمیل ثبت رویدادها در همه ماژول‌ها (Booking/Medical/Pet/Settings/Backup) | HIGH | `NOT_STARTED` | `TEST-LOG-003` |
| `P16-T002` | ثبت خطاهای سیستمی (error_logs) و Handler سراسری | HIGH | `NOT_STARTED` | `TEST-LOG-004` |
| `P16-T003` | صفحه لاگ‌ها با فیلترهای پیشرفته (دسته/رویداد/کاربر/نقش/ماژول/بازه/وضعیت/شناسه/جست‌وجو) | HIGH | `NOT_STARTED` | `TEST-LOG-005` |
| `P16-T004` | نماهای فعالیت مشتریان و پزشکان به‌صورت جداگانه | MEDIUM | `NOT_STARTED` | `TEST-LOG-006` |
| `P16-T005` | خروجی CSV از لاگ‌ها با اعمال دسترسی و ماسک | LOW | `NOT_STARTED` | `TEST-LOG-007` |
| `P16-T006` | سیاست نگهداری لاگ‌ها و پاکسازی زمان‌بندی‌شده | MEDIUM | `NOT_STARTED` | `TEST-LOG-008` |
| `P16-T007` | تست‌های یکپارچه مانیتورینگ و بازرسی عدم ذخیره داده حساس | MEDIUM | `NOT_STARTED` | `TEST-LOG-009` |

## P17 — Reporting Engine

- تسک‌ها: 8 | تست‌ها: 9 | وابسته به: P16

| Task ID | عنوان | اولویت | وضعیت | تست‌ها |
|---|---|---|---|---|
| `P17-T001` | ReportRegistry و زیرساخت تعریف گزارش‌ها (فیلتر/ستون/نمودار/مجوز) | HIGH | `NOT_STARTED` | `TEST-RPT-001` |
| `P17-T002` | گزارش‌های پایه: مشتریان، حیوانات، بیمه | HIGH | `NOT_STARTED` | `TEST-RPT-002`، `TEST-RPT-003` |
| `P17-T003` | گزارش‌های مراجعات و رزروها: روزانه/هفتگی/ماهانه/سالانه، تعداد رزرو، لغو، عدم حضور | HIGH | `NOT_STARTED` | `TEST-RPT-004` |
| `P17-T004` | گزارش‌های تخصصی: پزشکان، عملکرد، بیماری‌ها، نوع حیوان، فعالیت کاربران، پشتیبان‌گیری | MEDIUM | `NOT_STARTED` | `TEST-RPT-005` |
| `P17-T005` | خروجی CSV سازگار با فارسی و Excel | HIGH | `NOT_STARTED` | `TEST-RPT-006` |
| `P17-T006` | خروجی PDF فارسی/RTL و نسخه چاپ | HIGH | `NOT_STARTED` | `TEST-RPT-007` |
| `P17-T007` | صفحه گزارش‌ها (انتخاب، فیلتر، جدول/نمودار، صفحه‌بندی) | MEDIUM | `NOT_STARTED` | `TEST-RPT-008` |
| `P17-T008` | تست‌های یکپارچه گزارش‌گیری، دسترسی و محرمانگی | MEDIUM | `NOT_STARTED` | `TEST-RPT-009` |

## P18 — Backup & Integrations

- تسک‌ها: 10 | تست‌ها: 14 | وابسته به: P17

| Task ID | عنوان | اولویت | وضعیت | تست‌ها |
|---|---|---|---|---|
| `P18-T001` | جداول backup_records و schedule_runs و مدل‌ها | HIGH | `NOT_STARTED` | `TEST-BACKUP-000` |
| `P18-T002` | BackupService: Dump دیتابیس سازگار با هاست + آرشیو فایل‌ها + Manifest + Checksum | CRITICAL | `NOT_STARTED` | `TEST-BACKUP-001`، `TEST-BACKUP-002` |
| `P18-T003` | رمزنگاری بکاپ (AES-256-GCM) با کلید خارج از بکاپ | CRITICAL | `NOT_STARTED` | `TEST-BACKUP-003` |
| `P18-T004` | سیاست نگهداری: حذف نسخه‌های قدیمی طبق keep_copies | MEDIUM | `NOT_STARTED` | `TEST-BACKUP-004` |
| `P18-T005` | BackupRestoreService و بازیابی امن با تأیید و مجوز | CRITICAL | `NOT_STARTED` | `TEST-RESTORE-001`، `TEST-RESTORE-002` |
| `P18-T006` | تنظیمات بکاپ و UI مدیریت بکاپ (دستی/تاریخچه/سلامت) | HIGH | `NOT_STARTED` | `TEST-BACKUP-005` |
| `P18-T007` | زمان‌بندی خودکار: Cron endpoint امن + Scheduler Tasks (انقضا، بکاپ، پاکسازی لاگ) | HIGH | `NOT_STARTED` | `TEST-BACKUP-006`، `TEST-BACKUP-007` |
| `P18-T008` | RemoteSender: اتصال Telegram و Bale، تست اتصال و ارسال بکاپ رمزنگاری‌شده | HIGH | `NOT_STARTED` | `TEST-NOTIFY-001`، `TEST-NOTIFY-002` |
| `P18-T009` | UI تنظیمات پیام‌رسان با تست اتصال و نمایش وضعیت آخرین ارسال + ماسک | MEDIUM | `NOT_STARTED` | `TEST-NOTIFY-003` |
| `P18-T010` | مستندسازی Cron cPanel و تست‌های جامع بکاپ/بازیابی | MEDIUM | `NOT_STARTED` | `TEST-BACKUP-008` |

## P19 — Final QA & Optimization

- تسک‌ها: 6 | تست‌ها: 6 | وابسته به: P18

| Task ID | عنوان | اولویت | وضعیت | تست‌ها |
|---|---|---|---|---|
| `P19-T001` | تست End-to-End سناریوی کامل (مدیر→مشتری→حیوان→نوبت→ویزیت→گزارش) | CRITICAL | `NOT_STARTED` | `TEST-E2E-001` |
| `P19-T002` | تست هم‌زمانی رزرو مجدد (Regression TEST-BOOKING-001) و تست‌های تاریخ شمسی | CRITICAL | `NOT_STARTED` | `TEST-E2E-002` |
| `P19-T003` | تست‌های Responsive و UI سه پنل (موبایل/تبلت/دسکتاپ) | HIGH | `NOT_STARTED` | `TEST-UI-005` |
| `P19-T004` | تست‌های دسترسی و امنیت (Permission Matrix، Scope، CSRF، ورود) | CRITICAL | `NOT_STARTED` | `TEST-PERM-006` |
| `P19-T005` | تست عملکرد و بهینه‌سازی دیتابیس/کوئری‌ها | HIGH | `NOT_STARTED` | `TEST-PERF-002` |
| `P19-T006` | رگرسیون کامل، رفع اشکالات و به‌روزرسانی مستندات QA | CRITICAL | `NOT_STARTED` | `TEST-QA-002` |

## P20 — Installer & Production Release

- تسک‌ها: 9 | تست‌ها: 10 | وابسته به: P19

| Task ID | عنوان | اولویت | وضعیت | تست‌ها |
|---|---|---|---|---|
| `P20-T001` | InstallationManager: وضعیت نصب، قفل و مراحل مجاز | CRITICAL | `NOT_STARTED` | `TEST-INSTALL-002` |
| `P20-T002` | Web Installer- Step1 Welcome + Step2 Environment Check | CRITICAL | `NOT_STARTED` | `TEST-INSTALL-003` |
| `P20-T003` | Web Installer - Step3 Database Configuration + تست اتصال | CRITICAL | `NOT_STARTED` | `TEST-INSTALL-004` |
| `P20-T004` | Web Installer - Step4 Database Installation (Migration) + بررسی داده موجود | CRITICAL | `NOT_STARTED` | `TEST-INSTALL-005` |
| `P20-T005` | Web Installer - Step5 Admin Account + Step6 Initial Settings | CRITICAL | `NOT_STARTED` | `TEST-INSTALL-006` |
| `P20-T006` | Web Installer - Step7 Verification و Step8 Complete + قفل‌کردن نصب | CRITICAL | `NOT_STARTED` | `TEST-INSTALL-001` |
| `P20-T007` | آماده‌سازی Production: تنظیمات امن، حذف Debug و بهینه‌سازی config/route/view cache | HIGH | `NOT_STARTED` | `TEST-RELEASE-001` |
| `P20-T008` | ساخت بسته ZIP نهایی (Veterinary-Management-v1.0.0-cPanel.zip) و تست نصب پاک | CRITICAL | `NOT_STARTED` | `TEST-INSTALL-007`، `TEST-RELEASE-002` |
| `P20-T009` | مستندات نصب cPanel، به‌روزرسانی، عیب‌یابی و یادداشت انتشار | HIGH | `NOT_STARTED` | `TEST-RELEASE-003` |

