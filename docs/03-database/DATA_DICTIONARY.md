# Data Dictionary — فرهنگ داده

این سند مفهوم‌ها، مقادیر مجاز (Enums)، قواعد محاسباتی و نگاشت‌ها را تعریف می‌کند تا در کد و مستندات یکسان به‌کار روند.

## 1. Enumهای کلیدی

| دامنه | مقادیر | توضیح |
|---|---|---|
| `roles.key` | `admin`, `doctor`, `customer` | نقش‌های سیستمی |
| `pets.visit_status` | `unvisited`, `visited` | وضعیت ویزیت حیوان (FR-023) |
| `pets.gender` | `male`, `female`, `unknown` | جنسیت |
| `appointments.status` | `pending, confirmed, in_progress, completed, cancelled, rejected, no_show, expired` | وضعیت نوبت (FR-015) |
| `appointments.source` | `customer, doctor, admin` | ثبت‌کننده |
| `recurring_schedules.frequency` | `weekly, monthly, yearly, every_n_weeks, every_n_months` | نوع تکرار |
| `recurring_schedules.status` | `active, paused, cancelled, completed` | وضعیت برنامه دوره‌ای |
| `holidays.type` | `official, custom, emergency` | نوع تعطیلی |
| `doctor_leaves.type` | `leave, off_day, conference, other` | نوع مرخصی |
| `visits.status` | `draft, completed` | وضعیت ویزیت |
| `medical_record_entries.entry_type` | `note, procedure, recommendation, observation, other` | نوع ورودی پرونده |
| `diseases.status` | `active, chronic, resolved` | وضعیت بیماری |
| `activity_logs.category` | `activity, authentication, audit, system, error, booking, backup` | دسته لاگ |
| `activity_logs.status` | `success, failure` | نتیجه عملیات |
| `backup_records.type` | `manual, daily, weekly, monthly` | نوع بکاپ |
| `backup_records.status` | `pending, running, completed, failed` | وضعیت بکاپ |
| `settings.value_type` | `string, int, bool, json, secret` | نوع مقدار تنظیم |

## 2. قواعد محاسباتی

| مفهوم | فرمول/قاعده | محل |
|---|---|---|
| سن حیوان | از `birth_date` تا امروز؛ نمایش سال/ماه | Presenter (ذخیره نمی‌شود) |
| بازه اشغال نوبت | `[starts_at, ends_at + rest_gap_minutes)` | AvailabilityEngine |
| گام اسلات | `visit_duration_minutes + rest_gap_minutes` | AvailabilityEngine |
| اعتبار بیمه | `VALID` اگر `today ≤ end_date`؛ `EXPIRING_SOON` اگر `end_date - today ≤ 30` (تنظیم)؛ در غیر این صورت `EXPIRED` | InsurancePresenter |
| اعتبار نوبت Pending | `created_at + pending_expiry_minutes` | BookingExpiryService |
| محدودیت حیوان ویزیت‌نشده | `COUNT(pets WHERE customer_id=? AND visit_status='unvisited' AND deleted_at IS NULL) < max_unvisited_pets` | PetVisitStatusService |
| فعال بودن نوبت (اشغال ظرفیت) | `status IN ('pending','confirmed','in_progress','completed')` | BookingLimitGuard |
| نوبت در انتظار | `status='pending'` | Dashboard |
| مراجعه انجام‌شده | `status='completed'` یا `visits.status='completed'` | Dashboard/Report |

## 3. نگاشت تاریخ و زمان

| ورودی کاربر | ذخیره | نمایش |
|---|---|---|
| تاریخ شمسی (۱۴۰۳/۱۲/۳۰) | `DATE` میلادی (2025-03-20) | شمسی با ارقام فارسی |
| ساعت + تاریخ | `DATETIME` میلادی (Asia/Tehran) | شمسی + HH:MM |
| بازه گزارش | تبدیل به میلادی در مرز روز Asia/Tehran | شمسی |

- هفته: شنبه=0 ... جمعه=6 (`day_of_week`).
- سال کبیسه شمسی: با کتابخانه تبدیل بررسی می‌شود؛ تست مرزی اجباری (TEST-CALENDAR-001).

## 4. نگاشت رویدادهای لاگ

| رویداد | دسته | توضیح | فیلدهای حساس ممنوع |
|---|---|---|---|
| `auth.login.success` | authentication | ورود موفق | password |
| `auth.login.failed` | authentication | ورود ناموفق | password |
| `auth.logout` | activity | خروج | — |
| `customer.created/updated/archived` | activity/audit | تغییر مشتری | — |
| `pet.created/updated/deleted` | activity | تغییر حیوان | — |
| `pet.visit_status.changed` | activity | Unvisited→Visited | — |
| `booking.created/confirmed/rejected/cancelled/completed/expired/no_show` | booking | چرخه نوبت | — |
| `medical.visit.completed` | activity | تکمیل ویزیت | متن کامل پرونده (فقط شناسه) |
| `settings.updated` | audit | تغییر تنظیمات | مقادیر secret |
| `permission.updated` | audit | تغییر دسترسی | — |
| `backup.started/completed/failed/sent` | backup | عملیات بکاپ | کلید رمز و توکن |
| `system.error` | error/system | خطای سیستمی | context حساس |

## 5. تنظیمات کلیدی (نمونه فرهنگ تنظیمات)

| کلید | گروه | نوع | پیش‌فرض | توضیح |
|---|---|---|---|---|
| `general.app_name` | general | string | پت‌یار | نام سامانه |
| `clinic.name` | clinic | string | — | نام مجموعه |
| `clinic.phone`, `clinic.address` | clinic | string | — | اطلاعات تماس |
| `booking.default_visit_duration` | booking | int | 30 | دقیقه |
| `booking.default_rest_gap` | booking | int | 10 | دقیقه |
| `booking.max_daily_per_customer` | booking | int | 3 | FR-018 |
| `booking.max_weekly_per_customer` | booking | int | 10 | FR-018 |
| `booking.max_active_per_customer` | booking | int | 15 | FR-018 |
| `booking.min_lead_time_minutes` | booking | int | 60 | FR-018 |
| `booking.max_advance_days` | booking | int | 60 | FR-018 |
| `booking.cancel_cutoff_minutes` | booking | int | 120 | FR-018 |
| `booking.pending_expiry_minutes` | booking | int | 60 | FR-018 |
| `booking.allow_other_doctor_visit` | booking | bool | true | FR-007 |
| `pet.max_unvisited_pets` | pet | int | 3 | FR-023 |
| `pet.allowed_image_mimes` | file_upload | json | jpg,png,webp | NFR-08 |
| `pet.max_image_kb` | file_upload | int | 2048 | Q-07 |
| `calendar.timezone` | calendar | string | Asia/Tehran | FR-020 |
| `calendar.first_day_of_week` | calendar | int | 0 (شنبه) | FR-020 |
| `insurance.expiring_soon_days` | report | int | 30 | FR-025 |
| `security.max_login_attempts` | security | int | 5 | A-17 |
| `security.lockout_minutes` | security | int | 15 | A-17 |
| `security.session_lifetime_minutes` | security | int | 120 | NFR-04 |
| `logging.retention_days` | logging | int | 180 | FR-005 |
| `backup.schedule_enabled` | backup | bool | false | FR-027 |
| `backup.frequency` | backup | string | daily | FR-027 |
| `backup.run_hour` | backup | int | 2 | FR-027 |
| `backup.keep_copies` | backup | int | 7 | FR-027 |
| `backup.include_files` | backup | bool | true | FR-027 |
| `backup.encrypt` | backup | bool | true | FR-027 |
| `integration.telegram.enabled` | integration | bool | false | FR-027 |
| `integration.telegram.bot_token` | integration | secret | — | ماسک‌شده |
| `integration.telegram.chat_id` | integration | string | — | — |
| `integration.bale.enabled` | integration | bool | false | FR-027 |
| `integration.bale.bot_token` | integration | secret | — | ماسک‌شده |
| `integration.bale.chat_id` | integration | string | — | — |
| `appearance.primary_color`, `secondary_color` | appearance | string | #0E7490, #F59E0B | FR-009 |
| `white_label.logo_path`, `favicon_path`, `login_image_path` | white_label | string | — | FR-009 |
| `white_label.footer_text` | white_label | string | — | FR-009 |
| `report.primary_color` | report | string | — | FR-009 |

> فهرست کامل نهایی تنظیمات در تسک P06-T001 (`SettingsRegistry`) قطعی و در `docs/05-modules/SETTINGS_MODULE.md` مستند می‌شود.

## 6. قواعد نام‌گذاری شناسه‌ها

- `customer_code` / `doctor_code`: پیش‌وند + شماره ترتیبی (مثل `C-0001`).
- `permissions.key`: `resource.action` با حروف کوچک و نقطه.
- `activity_logs.event`: `domain.action` با نقطه.
- `settings.key`: `group.key` با نقطه.
