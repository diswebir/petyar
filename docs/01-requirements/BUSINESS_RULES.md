# BUSINESS RULES — قوانین تجاری کلیدی

هر قانون شناسه `BR-xx`، شرح، منبع FR، ماژول مالک و نحوه اعمال دارد. قوانین در کد متمرکزند و بین UI و Backend تکرار نمی‌شوند؛ Backend منبع نهایی اعتبارسنجی است.

## ۱. مشتریان و پزشکان

| ID | قانون | FR | ماژول مالک | اعمال |
|---|---|---|---|---|
| BR-01 | هر مشتری یک `customer_code` یکتا و غیرقابل تغییر دارد که در ایجاد تولید می‌شود | FR-001 | Customers | Service + UNIQUE DB |
| BR-02 | مشتری دارای پرونده پزشکی هرگز حذف فیزیکی نمی‌شود؛ فقط `inactive`/`archived` | FR-001 | Customers | Service + قید FK |
| BR-03 | موبایل مشتری در میان مشتریان غیربایگانی‌شده یکتا است | FR-001 | Customers | Validator + UNIQUE جزئی |
| BR-04 | هر مشتری حداکثر یک پزشک اصلی فعال دارد؛ تغییر پزشک در `doctor_assignments` تاریخچه می‌سازد | FR-007 | Customers/Doctors | Service + قید یکتایی فعال |
| BR-05 | پس از تغییر پزشک، پزشک جدید دسترسی کامل به پرونده دارد؛ پزشک قبلی فقط دسترسی خواندنی سوابق تاریخی دارد و ویرایش ممنوع است (A-13) | FR-007 | Doctors | Policy + Scope |
| BR-06 | پزشک به مشتری غیراختصاصی دسترسی ندارد مگر با مراجعه/ارجاع ثبت‌شده (دسترسی موردی) که Audit می‌شود | FR-007 | Doctors | Policy + Audit |
| BR-07 | حساب پزشک دارای نوبت آینده بدون تعیین تکلیف (انتقال/لغو) غیرفعال نمی‌شود | FR-006 | Doctors | Service |

## ۲. حیوانات و پرونده پزشکی

| ID | قانون | FR | ماژول مالک | اعمال |
|---|---|---|---|---|
| BR-08 | حیوان جدید همیشه `unvisited` است و فقط تکمیل اولین ویزیت معتبر آن را `visited` می‌کند | FR-023 | Pets | PetVisitStatusService |
| BR-09 | ثبت یا تأیید نوبت وضعیت ویزیت حیوان را تغییر نمی‌دهد | FR-023 | Pets/Booking | Service + تست TEST-PET-008 |
| BR-10 | سقف حیوانات `unvisited` هر مشتری از تنظیمات خوانده می‌شود (پیش‌فرض ۳)؛ با رسیدن به سقف، ایجاد حیوان جدید رد می‌شود؛ تکمیل ویزیت یکی از آن‌ها یک ظرفیت آزاد می‌کند | FR-023 | Pets | PetService.create |
| BR-11 | سن حیوان ذخیره نمی‌شود و از `birth_date` و تاریخ مرجع محاسبه می‌گردد | FR-002 | Pets | DTO/ViewHelper |
| BR-12 | پرونده پزشکی append-only است: ثبت ویزیت جدید داده قبلی را بازنویسی نمی‌کند؛ اصلاحات با رکورد اصلاحی/تاریخچه ثبت می‌شود | FR-003 | Medical | Service + قواعد DB |
| BR-13 | تکمیل ویزیت یک نوبت idempotent است و ویزیت دوم برای همان نوبت نمی‌سازد | FR-003/FR-015 | Medical | UNIQUE(appointment_id) |
| BR-14 | حداکثر یک نوع/گونه/نژاد با نام یکسان در سطح خودش؛ نوع/گونه دارای ارجاع حذف نمی‌شود و فقط غیرفعال می‌شود | FR-002 | Pets | TaxonomyService |
| BR-15 | وضعیت اعتبار بیمه از تاریخ‌ها محاسبه می‌شود (`active`/`expiring_soon`/`expired`) و آستانه هشدار قابل تنظیم است | FR-025 | Pets | InsuranceService |

## ۳. زمان‌بندی و رزرو

| ID | قانون | FR | ماژول مالک | اعمال |
|---|---|---|---|---|
| BR-16 | محاسبه اسلات‌ها فقط در Availability Engine سمت سرور انجام می‌شود؛ Frontend صرفاً نمایش می‌دهد | FR-012 | Booking | AvailabilityEngine |
| BR-17 | گام اسلات‌ها: شروع اسلات بعدی = پایان اسلات قبلی + buffer؛ مثال 09:00→09:40→10:20 برای ویزیت ۳۰ و buffer ۱۰ | FR-012 | Booking | SlotGenerator + TEST-BOOKING-002/003 |
| BR-18 | مدت ویزیت و buffer مؤثر در خود رکورد نوبت (`duration_min`, `buffer_min`, `effective_end_at`) ذخیره می‌شود؛ تغییر تنظیمات آینده نوبت‌های قبلی را تغییر نمی‌دهد | FR-012 | Booking | BookingService |
| BR-19 | بررسی تداخل کل بازه `[start_at, effective_end_at)` را پوشش می‌دهد؛ هم‌پوشانی حتی با `start_at` متفاوت رد می‌شود | FR-013 | Booking | ConflictChecker |
| BR-20 | نقاط زمانی فعال برای تداخل: وضعیت‌های `pending`, `confirmed`, `in_progress`؛ وضعیت‌های `cancelled`, `rejected`, `no_show`, `expired` ظرفیت را آزاد می‌کنند | FR-013/FR-015 | Booking | ConflictChecker + StateMachine |
| BR-21 | فقط یک نوبت فعال برای هر `(doctor_id, start_at)` مجاز است (قید یکتایی/قید نهایی) و رزرو هم‌زمان با قفل تراکنشی سریال می‌شود؛ درخواست بازنده `SlotUnavailable` می‌گیرد | FR-013 | Booking | Transaction + Lock + UNIQUE |
| BR-22 | ورود به `completed` فقط از مسیر تکمیل ویزیت انجام می‌شود؛ سایر انتقال‌ها فقط مطابق ماتریس State Machine و نقش مجاز | FR-015 | Booking | AppointmentStatusMachine |
| BR-23 | دلیل لغو/رد برای پزشک و مدیر الزامی است؛ مشتری می‌تواند لغو کند ولی پس از مهلت لغو تنظیم‌شده مجاز نیست | FR-016 | Booking | AppointmentService |
| BR-24 | آزادسازی ظرفیت پس از لغو/رد/انقضای Pending بلافاصله در Availability قابل رزرو است | FR-016 | Booking | Cache Invalidation + Query |
| BR-25 | نوبت Pending پس از مدت اعتبار تنظیم‌شده به `expired` منتقل و ظرفیت آزاد می‌شود (Cron + lazy expiry) | FR-018 | Booking | AppointmentExpiryService |
| BR-26 | محدودیت‌های رزرو (روزانه/هفتگی/فعال/حداقل فاصله/حداکثر آینده) سمت سرور و بر اساس وضعیت‌های فعال اعمال می‌شوند | FR-018 | Booking | BookingLimitService |
| BR-27 | رزرو دوره‌ای بر مبنای تقویم شمسی است (هفتگی/ماهانه/سالانه/هر n هفته/هر n ماه/سفارشی) و هر رخداد از مسیر تراکنشی BookingService ثبت می‌شود | FR-017 | Booking | RecurringBookingService |
| BR-28 | برخورد رخداد دوره‌ای با تعطیلی/نوبت پرشده طبق سیاست تنظیم‌شده (پیش‌فرض A-12: جابه‌جایی به نزدیک‌ترین اسلات آزاد + گزارش رخدادهای ردشده) است و هرگز قوانین ضدتداخل را نقض نمی‌کند | FR-017 | Booking | RecurrenceCalculator + Service |
| BR-29 | لغو مجموعه فقط رخدادهای آینده را تحت تأثیر قرار می‌دهد؛ رخدادهای Completed/گذشته دست‌نخورده می‌مانند | FR-017 | Booking | RecurringBookingService |
| BR-30 | پزشک فقط تقویم و نوبت‌های خودش را می‌بیند؛ مدیر همه پزشکان را جداگانه و تجمیعی | FR-019 | Booking/Doctors | Policy + Scope |
| BR-31 | ساعات کاری پزشک باید درون ساعات کلینیک باشد؛ بازه خارج از کلینیک در سرویس برش می‌خورد یا رد می‌شود (فلگ در DoctorScheduleService) | FR-011 | Scheduling | DoctorScheduleService |
| BR-32 | روز تعطیل (`is_closed`) غیرقابل رزرو است؛ استثنای تقویمی می‌تواند روز را باز یا بسته کند | FR-010 | Scheduling | HolidayService |
| BR-33 | بازه‌های کاری یک روز کلینیک هم‌پوشانی ندارند و `start < end` | FR-010 | Scheduling | ClinicScheduleService |

## ۴. دسترسی، امنیت و داده

| ID | قانون | FR | ماژول مالک | اعمال |
|---|---|---|---|---|
| BR-34 | دسترسی پیش‌فرض `Deny` است؛ فقط Allow صریح در PERMISSION_MATRIX اجازه می‌دهد | بند ۷.۴ | Auth | Authorizer |
| BR-35 | مشتری فقط داده‌های متعلق به خود را می‌بیند/تغییر می‌دهد؛ پزشک فقط داده‌های مجاز خود | بند ۷ | Auth/Policies | Policy + Scope |
| BR-36 | اطلاعات حساس (رمز، توکن، کلید، متن پزشکی) هرگز در لاگ/خطا/مستندات/بسته ذخیره یا نمایش داده نمی‌شود | FR-005 | Audit | ActivityLogger Masking |
| BR-37 | پس از نصب موفق، نصب‌کننده قفل است و نصب روی دیتابیس دارای داده بدون تأیید صریح مجاز نیست | FR-029 | Installer | InstallerLock |
| BR-38 | بکاپ حاوی داده حساس پیش از ارسال بیرونی رمزگذاری می‌شود و کلید بازیابی هرگز همراه آن ارسال نمی‌شود | FR-027 | Backup | BackupEncryptor |
| BR-39 | بازیابی فقط با مجوز `backup.restore` و تأیید صریح انجام می‌شود و پیش از آن بکاپ ایمنی ساخته می‌شود | FR-027 | Backup | RestoreService |
| BR-40 | تغییر تنظیمات و مجوزها و هر عملیات حساس دیگر در Activity/Audit Log ثبت می‌شود | FR-005 | Audit | EventCatalog + Middleware |
| BR-41 | زمان‌بندی خودکار (بکاپ/انقضا/پاک‌سازی) باید با Cron واقعی باشد؛ اجرای وابسته به بازدید کاربر معادل Cron اعلام نمی‌شود | FR-027 | Backup | Cron scripts + مستند |
| BR-42 | هر صفحه/عملیات فقط برای نقش‌های مجاز قابل دسترسی است و کنترل در Backend اعمال می‌شود (UI فقط تجربه کاربری را ساده می‌کند) | بند ۷.۴ | Auth | Middleware + Policy |

## ۵. فرمت تاریخ

| ID | قانون | FR | ماژول مالک | اعمال |
|---|---|---|---|---|
| BR-43 | همه تاریخ‌های نمایشی شمسی و ذخیره‌سازی میلادی است؛ منطقه زمانی Asia/Tehran؛ مرز ماه/سال شمسی (A-14) | FR-020 | Core | JalaliDate + TimeRangeResolver |
| BR-44 | تاریخ‌های بدون ساعت به‌صورت `DATE` و لحظه‌ها به‌صورت UTC `DATETIME` ذخیره می‌شوند | FR-020 | Core | Schema |
| BR-45 | تبدیل تاریخ نباید باعث جابه‌جایی روز شود؛ ورودی شمسی نامعتبر رد می‌شود | FR-020 | Core | JalaliDate + تست‌های مرزی |

## ماتریس اثر تغییر وضعیت نوبت بر ظرفیت و گزارش‌ها

| وضعیت مقصد | مبدأ مجاز | نقش مجاز | اثر بر ظرفیت | اثر بر شاخص‌ها |
|---|---|---|---|---|
| Confirmed | Pending | Doctor, Admin | اشغال | appointments_confirmed |
| Rejected | Pending | Doctor, Admin | آزاد | cancelled/rejected |
| Cancelled | Pending, Confirmed, InProgress | Customer(با مهلت)، Doctor، Admin | آزاد | cancelled |
| InProgress | Confirmed | Doctor, Admin | اشغال | — |
| Completed | InProgress, Confirmed | Doctor, Admin (از مسیر VisitService) | پایان‌یافته | completed_visits |
| NoShow | Confirmed | Doctor, Admin (پس از زمان نوبت) | آزاد | no_shows |
| Expired | Pending | System (Cron/lazy) | آزاد | cancelled/expired |
