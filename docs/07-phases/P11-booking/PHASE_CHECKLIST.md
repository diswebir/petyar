# Phase Checklist — P11: Booking Engine

## چک‌لیست تسک‌ها
- [ ] `P11-T001` — جداول appointment_types, appointments, appointment_status_histories و مدل‌ها (`NOT_STARTED`)
- [ ] `P11-T002` — جدول appointment_slots با قید یکتایی مؤثر (doctor_id, slot_start) (`NOT_STARTED`)
- [ ] `P11-T003` — سیاست شبکه اسلات و محاسبه بازه مؤثر نوبت (رفع ابهام TEST-BOOKING-002) (`NOT_STARTED`)
- [ ] `P11-T004` — استراتژی قفل تراکنشی: SELECT FOR UPDATE روی ردیف پزشک/روز (`NOT_STARTED`)
- [ ] `P11-T005` — BookingService::create با تراکنش، قفل، بررسی تداخل، Snapshot و آزادسازی (`NOT_STARTED`)
- [ ] `P11-T006` — تست هم‌زمانی واقعی TEST-BOOKING-001 (دو درخواست موازی) (`NOT_STARTED`)
- [ ] `P11-T007` — BookingService::reschedule (جابه‌جایی نوبت با حفظ قوانین) (`NOT_STARTED`)
- [ ] `P11-T008` — قوانین ثبت نوبت توسط نقش‌ها (مشتری/پزشک/مدیر) و وضعیت اولیه (`NOT_STARTED`)
- [ ] `P11-T009` — State Machine نوبت: تعریف گذارهای مجاز و نگهبان‌ها (`NOT_STARTED`)
- [ ] `P11-T010` — پیاده‌سازی آزادسازی ظرفیت هنگام گذارهای آزادکننده (cancel/reject/expire/no_show) (`NOT_STARTED`)
- [ ] `P11-T011` — پیاده‌سازی BookingLimitGuard (سقف روزانه/هفتگی/فعال مشتری) (`NOT_STARTED`)
- [ ] `P11-T012` — اعمال محدودیت‌های زمانی: حداقل فاصله تا نوبت و حداکثر افق رزرو (`NOT_STARTED`)
- [ ] `P11-T013` — تأیید و رد نوبت توسط پزشک/مدیر (Confirm/Reject) (`NOT_STARTED`)
- [ ] `P11-T014` — لغو نوبت توسط مشتری با سیاست لغو و ثبت دلیل (`NOT_STARTED`)
- [ ] `P11-T015` — شروع، تکمیل و عدم حضور نوبت (start/complete/no_show) (`NOT_STARTED`)
- [ ] `P11-T016` — جدول recurring_schedules و مدل برنامه دوره‌ای (`NOT_STARTED`)
- [ ] `P11-T017` — RecurringBookingService: تولید تاریخ‌ها بر مبنای تقویم شمسی (`NOT_STARTED`)
- [ ] `P11-T018` — ایجاد رخدادهای دوره‌ای با اعمال قوانین ضدتداخل/تعطیلات/محدودیت (`NOT_STARTED`)
- [ ] `P11-T019` — مدیریت تغییر/لغو یک نمونه و کل مجموعه دوره‌ای (`NOT_STARTED`)
- [ ] `P11-T020` — سرویس انقضای نوبت‌های Pending (BookingExpiryService) و اتصال به زمان‌بندی (`NOT_STARTED`)
- [ ] `P11-T021` — ثبت رویدادهای Booking Log و تاریخچه وضعیت (`NOT_STARTED`)
- [ ] `P11-T022` — تست‌های یکپارچه فاز Booking و بازبینی اجباری TEST-BOOKING-001/002 (`NOT_STARTED`)

## چک‌لیست کیفیت فاز
- [ ] همه وابستگی‌ها پیش از شروع تیک خورده‌اند
- [ ] تست‌های اجباری فاز PASS شده‌اند
- [ ] بازبینی کیفیت (Quality Gates) هر تسک ثبت شده است
- [ ] مستندات و Traceability به‌روز شده است
- [ ] PROJECT_STATE.md و HANDOFF.md به‌روز شده‌اند
- [ ] گزارش پایان فاز (`PHASE_COMPLETION_REPORT.md`) تکمیل شده است
