# ماژول پزشکان (Doctor Module)

- **کد ماژول:** `Doctor`
- **فازها:** P09، تکمیل برنامه کاری/مرخصی در P10
- **مالکیت داده:** `doctor_profiles` (+ `users` نقش doctor)، `doctor_schedules`, `doctor_leaves`
- **وابستگی:** Auth, Settings, Customer (doctor_assignments)

## 1. هدف و دامنه

- ایجاد/ویرایش/غیرفعال‌سازی حساب پزشک و پروفایل حرفه‌ای (FR-006).
- تنظیمات پیش‌فرض پزشک: مدت ویزیت، استراحت (buffer)، ظرفیت، اعتبار رزرو (FR-018).
- برنامه کاری هفتگی (چند بازه در روز) و مرخصی‌ها — ورودی Availability Engine (FR-011).
- پروفایل خود پزشک (ویرایش فیلدهای مجاز + تغییر رمز).

**خارج از دامنه:** حقوق/قرارداد، تخصص‌های چندگانه (در ۱.۰ یک تخصص اصلی + متن آزاد).

## 2. موجودیت‌ها و قواعد

| موجودیت | قواعد |
|---|---|
| doctor_profiles | `user_id` یکتا؛ `specialty`؛ `medical_council_number`؛ `bio`؛ `default_visit_duration_min` (5..120، پیش‌فرض از تنظیمات)؛ `default_buffer_min` (0..60)؛ `max_daily_appointments` (nullable)؛ `is_active` |
| doctor_schedules | `doctor_id`, `day_of_week` (0=شنبه..6=جمعه — قرارداد داخلی)، `start_time`, `end_time`, `is_active`؛ بازه‌ها باید درون ساعات کلینیک همان روز باشند و هم‌پوشانی نداشته باشند |
| doctor_leaves | `doctor_id`, `start_at`, `end_at`, `status` (approved/pending/cancelled), `reason`, `created_by`؛ `end_at ≥ start_at` |

## 3. Service API

```php
DoctorService::list(): array
DoctorService::create(DoctorInput $in, User $actor): DoctorProfile // ساخت User(role=doctor) + Profile در یک تراکنش
DoctorService::update(int $id, DoctorInput $in): DoctorProfile
DoctorService::deactivate(int $id, string $reason): void           // مسدود در صورت نوبت آینده فعال
DoctorService::updateSelf(User $doctor, DoctorSelfInput $in): DoctorProfile
DoctorScheduleService::get(int $doctorId): WeeklySchedule
DoctorScheduleService::save(int $doctorId, WeeklySchedule $s): void
DoctorLeaveService::add(int $doctorId, LeaveInput $in): DoctorLeave
DoctorLeaveService::cancel(int $leaveId): void
```

## 4. قواعد دامنه

- ایجاد پزشک: نام کاربری/موبایل یکتا؛ رمز موقت یا دعوت به تعیین رمز (پیاده‌سازی: رمز موقت تولیدشده + `must_change_password=1`، نمایش یک‌بار در UI)؛ حساب با نقش `doctor`.
- مدت/استراحت پیش‌فرض پزشک اگر NULL/خالی باشد از تنظیمات `booking.*` خوانده می‌شود؛ پس از تغییر، فقط نوبت‌های آینده‌ی جدید تحت تأثیر قرار می‌گیرند (نوبت‌های موجود اسنپ‌شات خود را دارند).
- غیرفعال‌سازی پزشک دارای نوبت `pending/confirmed/in_progress` آینده: **مسدود** مگر پس از جابه‌جایی/لغو؛ پیام فارسی با فهرست نوبت‌ها.
- تغییر برنامه کاری یا ثبت مرخصی، نوبت‌های موجود را لغو نمی‌کند؛ فقط Availability آینده تغییر می‌کند و با نوبت‌های موجود تداخل ایجاد نمی‌شود (اما اگر بازه کاری حذف شود، اسلات‌های قبلی که نوبت دارند همچنان در تقویم نمایش داده می‌شوند).
- برنامه پزشک نباید از ساعات کلینیک خارج شود؛ در صورت نیاز به بازه خارج از کلینیک → خطا با ارجاع به تنظیم کلینیک.
- `max_daily_appointments` = 0 یا NULL یعنی بدون سقف.
- پزشک فقط برنامه/مرخصی خود را می‌بیند و ویرایش می‌کند (`doctors.manage_own_schedule`, `doctors.manage_own_leaves`).

## 5. Validation

| فیلد | قاعده |
|---|---|
| first_name / last_name | الزامی، 2..60 |
| mobile | یکتا `^09\d{9}$` |
| username | یکتا، `^[a-z][a-z0-9._]{2,29}$` (لاتین) |
| specialty | الزامی 2..100 |
| medical_council_number | اختیاری، ≤ 50 |
| default_visit_duration_min | 5..120 (صعودی به گام ۵ توصیه) |
| default_buffer_min | 0..60 |
| schedule | هر روز: بازه‌های غیرهم‌پوشان، `start<end`، درون کلینیک |
| leave | `end_at ≥ start_at`، عدم هم‌پوشانی با مرخصی دیگر |

## 6. رویدادها

`doctor.created`, `doctor.updated`, `doctor.deactivated`, `doctor.schedule_changed`, `doctor.leave_added`, `doctor.leave_cancelled`.

## 7. صفحات مرتبط

ADM-DOC-001..006، DOC-SCHED-001/002، DOC-PROF-001، ADM-SCHED-001/002.

## 8. تست‌های طراحی‌شده

TEST-DOC-001 (ایجاد/پروفایل)، TEST-DOC-002 (یکتایی/اعتبارسنجی)، TEST-DOC-003 (لیست/فیلتر)، TEST-DOC-004 (غیرفعال‌سازی/اثر)، TEST-DOC-005 (ویرایش/تاریخچه)، TEST-DOC-006 (Scope بیماران)، TEST-DOC-007 (دسترسی غیرمجاز نوبت دیگران)، TEST-DOC-008 (پرونده مجاز)، TEST-DOC-009 (ویرایش خود)، TEST-DOC-010 (داشبورد)، TEST-DOC-011 (سمت/هشدارهای قابل اقدام)، TEST-DOC-012 (تأیید/رد)، TEST-DOC-013 (لغو/NoShow)، TEST-DOC-014 (شروع/تکمیل)، TEST-DOC-015 (فرم ویزیت)، TEST-DOC-016 (واکسن/مراجعه بعدی)، TEST-DOC-017 (چاپ/خلاصه)، TEST-DOC-018 (برنامه خود)، TEST-DOC-019 (مرخصی خود)، TEST-DOC-020 (جست‌وجوی بیماران Scope)، TEST-DOC-021 (تعداد/مرخصی)، TEST-DOC-022 (امنیت Scope در API).
بازه‌های برنامه/مرخصی: TEST-SCHED-003..007 (در `06-testing/MASTER_TEST_PLAN.md` نگاشت دقیق است).

## 9. وابستگی و ریسک

- وابسته به منطق Availability در P10؛ در P09 فقط ساختار و Validation ذخیره می‌شود.
- R-09 (ناسازگاری اسنپ‌شات مدت ویزیت) با مستندسازی در `DATABASE_RULES`.
