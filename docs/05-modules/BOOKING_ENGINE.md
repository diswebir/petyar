# موتور رزرو (Booking Engine Module)

- **کد ماژول:** `Booking`
- **فازها:** P11 (هسته)، P14 (UI مشتری)، P13 (UI پزشک)، P15 (تقویم مدیر)، P19 (تست هم‌زمانی)
- **مالکیت داده:** `appointments`, `appointment_history`, `recurring_appointments`, `slot_locks`
- **وابستگی:** Calendar (Availability), Pet, Customer, Doctor, Auth

## 1. هدف و دامنه

- ایجاد نوبت برای مشتری/پزشک/مدیر با **جلوگیری قاطع از رزرو دوباره هم‌زمان** (FR-013؛ TEST-BOOKING-001).
- ماشین حالت نوبت (FR-015) و ثبت کامل تاریخچه.
- رزرو دوره‌ای روی تقویم شمسی (FR-017؛ ADR-007).
- محدودیت‌های رزرو (FR-018): سقف روزانه، حداقل فاصله تا نوبت، حداکثر بازه آینده، مهلت لغو مشتری، انقضای Pending.
- رزرو سریع/دستی در پنل‌ها و لغو/NoShow.

## 2. State Machine نوبت

| وضعیت | توضیح | انتقال‌های مجاز |
|---|---|---|
| pending | ثبت‌شده توسط مشتری، در انتظار تأیید | confirmed, rejected, cancelled, expired |
| confirmed | تأییدشده | in_progress, cancelled, no_show |
| in_progress | ویزیت در حال انجام | completed |
| completed | ویزیت انجام شد | (پایانی) |
| cancelled | لغو با دلیل | (پایانی) |
| rejected | رد با دلیل | (پایانی) |
| no_show | عدم حضور | (پایانی) |
| expired | منقضی بدون تأیید | (پایانی) |

- قانون: هیچ انتقال از وضعیت پایانی مجاز نیست؛ انتقال دستی به `completed` از پنل مدیریت/پزشک فقط از طریق `VisitService::complete` (و در صورت نبود ویزیت، خطا)؛ انتقال نامعتبر → `InvalidStatusTransitionException` (HTTP 422).
- `active_flag` (generated) فقط برای pending/confirmed/in_progress مقدار 1 دارد → آزادسازی ظرفیت به‌صورت خودکار.
- هر انتقال: `UPDATE appointments SET status=:new WHERE id=:id AND status=:expected` (Optimistic lock) + درج `appointment_history` (from, to, by, role, reason, at) در یک تراکنش.

## 3. ضدتداخل (ADR-006)

```php
DB::transaction(function () use ($in) {
    // 1) سریال‌سازی روز پزشک
    SlotLock::acquireForDay($in->doctorId, $in->date); // INSERT IGNORE + SELECT ... FOR UPDATE
    // 2) محاسبه مجدد اسنپ‌شات و بررسی هم‌پوشانی
    $snapshot = $this->snapshotFrom($in); // duration_min, buffer_min از پزشک/تنظیمات
    assertNoOverlap($in->doctorId, $in->date, $in->startAt, $snapshot->effectiveEnd); // throws SlotUnavailableException
    // 3) درج نوبت
    $appt = AppointmentRepository::insert([... 'active_flag' => auto ...]);
    AppointmentHistory::record($appt, 'created', $actor);
    return $appt;
});
```
- قید `UNIQUE(doctor_id, start_at, active_flag)` پشتیبان نهایی؛ خطای 23000 → `SlotUnavailableException`.
- Retry حداکثر ۲ بار در Deadlock (1213).
- در لغو: `status → cancelled` → `active_flag=NULL` → اسلات فوراً آزاد.

## 4. Service API

```php
BookingService::createByCustomer(int $customerId, BookingInput $in): Appointment // pending
BookingService::createByDoctor(User $doctor, BookingInput $in): Appointment      // confirmed
BookingService::createByAdmin(BookingInput $in): Appointment                    // confirmed
BookingService::confirm(int $id, User $actor): void
BookingService::reject(int $id, string $reason, User $actor): void
BookingService::cancel(int $id, string $reason, User $actor): void
BookingService::start(int $id, User $doctor): void
BookingService::markNoShow(int $id, User $actor): void
BookingService::expirePending(): int // Cron
BookingService::previewRecurring(RecurringInput $in): RecurringPreview
RecurringBookingService::create(RecurringInput $in, User $actor): RecurringResult
RecurringBookingService::cancelSet(int $recurringId, string $reason): int
RecurringBookingService::cancelOccurrence(int $appointmentId, string $reason): void
BookingLimits::assertCanBook(int $customerId, DateTimeImmutable $start): void // LimitExceededException
```

## 5. قواعد دامنه

1. **شناسه‌ها:** `code` یکتا با الگو `AP-YYYYMMDD-NNNN` (YYYYMMDD میلادی) تولید در تراکنش.
2. **اسنپ‌شات:** `duration_min`, `buffer_min` در لحظه رزرو ذخیره؛ `end_at = start_at + duration_min`; `effective_end_at = end_at + buffer_min`; تغییر تنظیمات آینده روی نوبت موجود اثر ندارد.
3. **اعتبار اسلات:** `start_at` باید یکی از اسلات‌های `AvailabilityEngine` باشد (گام صحیح، درون شیفت پزشک/کلینیک، نه تعطیل، نه مرخصی، نه گذشته). برای رزروهای مدیر/پزشک، اسلات خارج از Availability فقط با هشدار و ثبت Audit مجاز است (پارامتر تنظیمات `booking.allow_manual_override` پیش‌فرض خاموش — تصمیم مهندسی، در `SETTINGS_MODULE`).
4. **محدودیت‌ها:** سقف نوبت فعال در روز برای مشتری (پیش‌فرض ۲)، حداقل فاصله تا زمان نوبت (پیش‌فرض ۶۰ دقیقه برای مشتری)، حداکثر روز آینده (پیش‌فرض ۶۰)، مهلت لغو مشتری (پیش‌فرض ۱۲۰ دقیقه قبل)، مهلت انقضای Pending (پیش‌فرض ۳۰ دقیقه؛ Cron). نوبت‌های لغوشده/ردشده/منقضی/NoShow در شمارش سقف لحاظ نمی‌شوند.
5. **ویزیت حیوان:** نوبت باید برای حیوان متعلق به همان مشتری باشد؛ پزشک/مدیر می‌تواند برای هر مشتری مجاز (Scope) نوبت بسازد.
6. **رزرو دوره‌ای (ADR-007):** الگو با تکرار هفتگی/هر n هفته/ماهانه (روز ثابت شمسی)/هر n ماه/سالانه؛ تولید رخدادها در بازه `end_date` یا `max_occurrences` (حداکثر ۲۴)؛ هر رخداد از همان مسیر `BookingService` عبور می‌کند؛ سیاست برخورد: `shift` (جابه‌جایی به اسلات آزاد بعدی همان روز، حداکثر جست‌وجو)، `skip` یا `fail`؛ نتیجه به‌صورت گزارش `{created, skipped, shifted, failed[]}`. لغو یک رخداد مجموعه را لغو نمی‌کند؛ لغو مجموعه رخدادهای آینده pending/confirmed را لغو می‌کند.
7. **لغو/رد:** دلیل الزامی برای پزشک/مدیر؛ مشتری حداکثر تا مهلت (`cancel_reason` اختیاری با مقدار پیش‌فرض «لغو توسط مشتری»).
8. **NoShow:** فقط پس از زمان شروع نوبت و برای وضعیت confirmed.
9. **انقضا:** Cron `cron/expire.php` نوبت‌های pending با `created_at + expire_minutes < now` را `expired` می‌کند (idempotent).

## 6. رویدادها

`booking.created`, `booking.confirmed`, `booking.rejected`, `booking.cancelled`, `booking.started`, `booking.completed` (از VisitService), `booking.no_show`, `booking.expired`, `booking.recurring_created`, `booking.recurring_cancelled`.

## 7. Validation

| فیلد | قاعده |
|---|---|
| pet_id | الزامی؛ مالکیت/Scope؛ حیوان active |
| doctor_id | الزامی؛ پزشک active |
| start_at | ISO میلادی؛ برابر اسلات معتبر؛ ≥ اکنون + حداقل فاصله (مشتری) |
| visit_type | از فهرست تنظیمات `appointments.visit_types` (معاینه/واکسن/جراحی/... ) |
| notes | اختیاری ≤ 500 |
| recurring.frequency | در allowlist؛ end_date آینده؛ ساعت در روز معتبر |
| reason (لغو/رد) | الزامی ≥ ۳ کاراکتر |

## 8. صفحات مرتبط

CUS-BOOK-001، CUS-APPT-001/002، DOC-APPT-001/002/003، DOC-CAL-001، ADM-BOOK-001..004، ADM-CAL-001، ADM-DASH-001.

## 9. تست‌های طراحی‌شده

**P11:** TEST-BOOK-001..021، **TEST-BOOKING-001** (CONCURRENCY — دو درخواست هم‌زمان فقط یک نوبت)، TEST-BOOKING-002..005 (Availability/فاصله استراحت/گام/حذف، P10)، TEST-REC-001..005، **P14:** TEST-CUS-009..014 (جریان رزرو/لغو UI)، **P13:** TEST-DOC-012..014.

## 10. ریسک‌ها و تصمیم‌های باز

- R-01 (Double-booking): سه لایه (SlotLock روز + بازخوانی هم‌پوشانی + UNIQUE) + تست هم‌زمانی واقعی.
- R-02 (تفاوت MySQL/MariaDB در قید جزئی): قید generated-column پایه.
- پیش‌فرض‌های بازه/حداقل فاصله/سقف روزانه (۸.۳) در تنظیمات قابل تغییرند (A-14/Q-07 برای نسخه PHP/DB نه این مقادیر).
- Q-12 (سیاست برخورد رخداد دوره‌ای: shift پیش‌فرض — A-12).
