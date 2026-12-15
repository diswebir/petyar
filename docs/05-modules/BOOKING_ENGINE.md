# طراحی موتور رزرواسیون (`MOD-06` — Booking Engine)

**شناسه سند:** `DOC-MOD-006` | **نیازمندی‌ها:** `FR-013`..`FR-018` | **فاز:** `P11` | **جداول مالک:** `doctor_booking_locks`, `visit_types`, `recurring_appointment_series`, `appointments`, `appointment_status_history`

## ۱. پروتکل ضد هم‌زمانی و Double Booking (`ADR-006`, `FR-013`)
هنگام هر درخواست ثبت نوبت یا تغییر زمان (`BookingService::book`):
```text
DB::transaction (retries = 3 on SQLSTATE 40001):
  1. اعتبارسنجی پایه: فعال بودن پزشک/مشتری/حیوان، تعلق حیوان به مشتری، اجازه رزرو با پزشک.
  2. قفل ردیف مشتری (SELECT id FROM customers WHERE id=? FOR UPDATE) -> بررسی سقف‌های روزانه/هفتگی/فعال.
  3. بررسی محدودیت زمانی (min_notice_minutes، max_advance_days) مگر با مجوز override.
  4. تضمین وجود ردیف قفل: INSERT IGNORE INTO doctor_booking_locks (doctor_id, lock_date) VALUES (?, ?).
  5. قفل قطعی روز پزشک: SELECT id FROM doctor_booking_locks WHERE doctor_id=? AND lock_date=? FOR UPDATE.
  6. انقضای تنبل (Lazy Expiry): نوبت‌های pending همان پزشک/روز که expires_at <= now() هستند -> expired.
  7. محاسبه مدت و Buffer مؤثر (از visit_type override در صورت وجود، وگرنه تنظیم پزشک):
     end_time = start_time + duration_minutes
     blocked_until = end_time + buffer_minutes
  8. بررسی تعلق [start_time, end_time] به بازه کاری معتبر پزشک و کلینیک (AvailabilityEngine::isIntervalBookable).
  9. بررسی تداخل پزشک:
     EXISTS appointments WHERE doctor_id=? AND appointment_date=?
       AND is_reminder_only=0
       AND status IN ('pending','confirmed','in_progress')
       AND start_time < :new_blocked_until AND :new_start_time < blocked_until
     -> در صورت وجود: throw SlotUnavailableException (HTTP 409).
 10. بررسی تداخل حیوان (BR-034): عدم وجود نوبت فعال هم‌پوشان برای همان pet_id در همان تاریخ.
 11. تعیین وضعیت اولیه:
     - مشتری: pending (مگر booking.auto_confirm_customer_bookings=true -> confirmed)
     - پزشک/مدیر: confirmed (یا pending در صورت انتخاب)
 12. محاسبه expires_at برای pending: min(now + pending_expiry_hours, start_datetime_utc - 2h).
 13. درج appointments + درج اولین ردیف appointment_status_history (NULL -> initial_status).
 14. ثبت در activity_logs (channel='booking') و ایجاد اعلان.
```

## ۲. ماشین وضعیت نوبت (State Machine — `FR-015`)
| وضعیت مبدأ | وضعیت مقصد | نقش مجاز | شرط | اثر بر ظرفیت | اثر بر گزارش |
|---|---|---|---|---|---|
| `pending` | `confirmed` | Admin, Doctor (خود) | نوبت منقضی نباشد | اشغال باقی می‌ماند | شمارش در تأییدشده |
| `pending` | `rejected` | Admin, Doctor (خود) | `reason` اجباری | **آزادسازی فوری** | شمارش در ردشده |
| `pending` | `cancelled` | Admin, Doctor, Customer (خود) | دلیل برای دکتر/مدیر؛ مهلت برای مشتری | **آزادسازی فوری** | شمارش در لغوشده |
| `pending` | `expired` | System (Cron/Lazy) | `now >= expires_at` | **آزادسازی فوری** | شمارش در منقضی |
| `confirmed` | `in_progress` | Admin, Doctor (خود) | روز نوبت | اشغال باقی می‌ماند | در حال انجام |
| `confirmed` | `completed` | Admin, Doctor (خود) | ثبت `visits` (BR-037) | پایان (تاریخی) | **+۱ مراجعه انجام‌شده** (+تغییر حیوان به Visited) |
| `confirmed` | `cancelled` | Admin, Doctor, Customer (خود) | دلیل برای دکتر/مدیر؛ مهلت برای مشتری | **آزادسازی فوری** | شمارش در لغوشده |
| `confirmed` | `no_show` | Admin, Doctor (خود) | گذشتن زمان شروع نوبت | پایان (تاریخی) | شمارش در عدم حضور |
| `in_progress` | `completed` | Admin, Doctor (خود) | ثبت `visits` (BR-037) | پایان (تاریخی) | **+۱ مراجعه انجام‌شده** |
| `in_progress` | `cancelled` | Admin, Doctor (خود) | دلیل اجباری | **آزادسازی فوری** | شمارش در لغوشده |

> وضعیت‌های نهایی (`completed`, `cancelled`, `rejected`, `no_show`, `expired`) **Terminal** هستند و هیچ گذار خروجی ندارند. هر گذار خارج از جدول بالا `InvalidStatusTransitionException` (`422`) پرتاب می‌کند.

## ۳. رزروهای دوره‌ای (`FR-017`)
- الگوها: `weekly`، `every_n_weeks`، `monthly_jalali`، `every_n_months_jalali`، `yearly_jalali`، `custom_days`.
- حفظ `anchor_jalali_day` برای جلوگیری از رانش (مثلاً شروع ۳۱ فروردین → ۳۱ اردیبهشت → ... → ۳۰ مهر → ... → ۲۹ اسفند ۱۴۰۵ → ۳۱ فروردین ۱۴۰۶).
- سقف تعداد رخداد در هر سری: `max_occurrences <= 52` (یا `end_date <= start_date + 2 years`).
- حالت `reminder_only`: رکورد با `is_reminder_only=1` می‌سازد که اسلات اشغال نمی‌کند و در داشبورد مشتری/پزشک به‌عنوان «یادآوری دوره‌ای» نمایش داده می‌شود.
- سیاست برخورد (`skip`, `shift_next_available`, `fail_series`): پیش از ثبت نهایی، متد `previewSeries()` تمام تاریخ‌های پیشنهادی، تاریخ‌های ردشده و جابه‌جاشده را به کاربر نشان می‌دهد.
- ویرایش/لغو: `single` (فقط این رخداد و قطع ارتباط با سری در صورت تغییر ساعت)، `this_and_future` (رخدادهای آینده `pending`/`confirmed`)، `all_future`.
