# Booking Engine — موتور رزرواسیون (FR-012..FR-019)

## 1. مسئولیت‌ها
- Availability Engine (پیش‌نمایش اسلات‌ها) — جزئیات در CALENDAR_ENGINE.
- ایجاد نوبت (مشتری/پزشک/مدیر)، تغییر، تأیید، رد، لغو، شروع، تکمیل، عدم حضور، انقضا.
- State Machine، محدودیت‌ها، رزرو دوره‌ای، جلوگیری از تداخل و هم‌زمانی.
- Snapshot مدت و استراحت در هر نوبت.

## 2. مدل داده مرتبط
`appointments`, `appointment_slots`, `appointment_status_histories`, `appointment_types`, `recurring_schedules`. (DATABASE_SCHEMA)

## 3. State Machine

```
pending ──confirm──▶ confirmed ──start──▶ in_progress ──complete──▶ completed
  │  │                 │  │                    │
  │  │                 │  └──cancel────────────┼──▶ cancelled
  │  ├─reject──▶ rejected                      │
  │  ├─cancel──▶ cancelled                     └─(admin cancel)→ cancelled
  │  └─(expiry)─▶ expired
  │
confirmed ──(time passed, no-show)──▶ no_show
```

| گذار | نقش | شرط | ظرفیت | رویداد لاگ |
|---|---|---|---|---|
| pending→confirmed | doctor/admin | آینده | حفظ اشغال | booking.confirmed |
| pending→rejected | doctor/admin | — | آزاد | booking.rejected |
| pending→cancelled | customer/admin | قبل از شروع، سیاست لغو | آزاد | booking.cancelled |
| pending→expired | system | `now > created_at + pending_expiry` | آزاد | booking.expired |
| confirmed→in_progress | doctor/admin | زمان نزدیک/گذشته | حفظ | booking.started |
| confirmed→cancelled | customer (قبل شروع/سیاست), doctor, admin | — | آزاد | booking.cancelled |
| confirmed→no_show | doctor/admin | پس از زمان شروع | آزاد | booking.no_show |
| in_progress→completed | doctor/admin | — | تکمیل (وضعیت حیوان) | booking.completed |
| in_progress→cancelled | admin | استثنا | آزاد | booking.cancelled |

گذار نامعتبر → `InvalidStateTransitionException` (پیام فارسی).

## 4. Book a slot — الگوریتم ضدهم‌زمانی (FR-013)

```
DB::transaction:                                  // اتمیک
  lock = SELECT * FROM doctors WHERE id = :doctor FOR UPDATE   // یا جدول booking_locks(doctor_id, date)
  assert doctor active
  compute slot = [t, t+duration], effective=[t, t+duration+rest] // duration/rest از Snapshot فعلی پزشک/تنظیمات
  validate slot ∈ AvailabilityEngine(doctor, date)              // شبکه اسلات
  check overlap with active appointments (doctor)               // بازه‌ای راه دوم
  BookingLimitGuard.check(customer, date)                       // FR-018
  INSERT appointment (status pending/confirmed, snapshot)
  INSERT appointment_slots(doctor_id, slot_start=t, slot_end=t+duration+rest, appointment_id)
     └─ UNIQUE(doctor_id, slot_start) → خطای 1062 = تداخل هم‌زمان
  INSERT appointment_status_histories(null→status)
  ActivityLogger.booking.created
COMMIT
```

- خطای `UNIQUE` یا هم‌پوشانی → rollback + `SlotUnavailableException` → پیام «این زمان دیگر آزاد نیست» + بازخوانی اسلات‌ها در UI.
- آزادسازی: گذار به `cancelled/rejected/expired/no_show` ردیف `appointment_slots` مربوطه را در همان تراکنش حذف می‌کند.
- قفل ردیف پزشک تا پایان تراکنش مانع درج هم‌زمان دو نوبت می‌شود؛ قید UNIQUE لایه دوم است.
- تست هم‌زمانی واقعی (TEST-BOOKING-001): دو اتصال/دو پروسه موازی؛ فقط یکی موفق.

## 5. محدودیت‌های رزرو (BookingLimitGuard) — FR-018

| محدودیت | محاسبه | وضعیت‌های شمرده‌شده |
|---|---|---|
| روزانه مشتری | `COUNT(appointments WHERE customer_id=? AND DATE(starts_at)=:date AND status IN ('pending','confirmed'))` | فعال |
| هفتگی مشتری | `COUNT(... breadth هفته شمسی/میلادی ... status IN ('pending','confirmed'))` | فعال |
| فعال کلی | `COUNT(... status IN ('pending','confirmed') AND starts_at >= now)` | فعال |
| حداقل فاصله | `starts_at >= now + min_lead_time_minutes` | — |
| افق رزرو | `starts_at <= now + max_advance_days` | — |
| لغو مشتری | `now <= starts_at - cancel_cutoff_minutes` | — |
| انقضای Pending | `created_at + pending_expiry_minutes` | — |

چه زمانی شمرده می‌شود: همه نوبت‌های فعال (`pending, confirmed`) در بازه؛ `completed/in_progress` در محدودیت‌های آینده شمرده نمی‌شوند چون گذشته‌اند (در روز/هفته ممکن است شامل شوند؛ قاعده: `starts_at >= now` برای «فعال» و روز/هفته با شمارش نوبت‌های «فعال + در حال انجام»، نه `completed` گذشته). جزئیات نهایی در P11-T020.

## 6. رزرو دوره‌ای (FR-017)

- `RecurringBookingService::preview()` و `::create()`.
- تولید تاریخ‌ها بر مبنای **تقویم شمسی**: هفتگی (روز هفته شمسی ثابت)، ماهانه (روز ماه شمسی ثابت؛ در ماه‌های کوتاه: سیاست «آخرین روز ماه» یا «رد» → پیش‌فرض رد اگر روز وجود نداشته باشد)، سالانه (ماه/روز شمسی)، every_n_weeks، every_n_months.
- پایان: `end_date` یا `occurrences_limit`.
- هر نمونه از طریق همان `BookingService` (با همه قوانین و ضدتداخل) ساخته می‌شود؛ در صورت برخورد با تعطیلات/نوبت پرشده یا محدودیت → نمونه **رد** و در خلاصه برنامه ثبت می‌شود (A-16).
- نمونه‌ها نوبت‌های مستقل با `recurring_schedule_id` هستند.
- تغییر یک نمونه = ویرایش همان نوبت؛ تغییر آینده‌ها = به‌روزرسانی برنامه و نمونه‌های `starts_at > now`؛ لغو نمونه یا کل مجموعه (لغو برنامه → لغو نمونه‌های آینده).

## 7. سرویس‌ها
- `AvailabilityEngine`
- `BookingService` (create, reschedule, cancel, confirm, reject, start, complete, markNoShow)
- `AppointmentStateMachine`
- `BookingLimitGuard`
- `RecurringBookingService`
- `BookingExpiryService`
- `BookingPresenter` (برچسب/رنگ/متن فارسی)

## 8. تست‌های کلیدی
- TEST-BOOKING-001 (اجباری، هم‌زمانی).
- TEST-BOOKING-002 (اجباری، استراحت بین ویزیت‌ها — با ADR-014).
- TEST-BOOKING-010..016 (وضعیت‌ها، آزادسازی، محدودیت‌ها، Snapshot، لغو).
- TEST-RECUR-001..004.
- TEST-AVAIL-001..004.
