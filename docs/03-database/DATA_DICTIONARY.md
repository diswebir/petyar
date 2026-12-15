# DATA DICTIONARY — دیکشنری داده

نسخه: 1.0 (PLAN) — تاریخ: 2026-12-15

> این سند معنا، مقادیر مجاز، منبع نوشتن و قواعد هر ستون حساس/کلیدی را ثبت می‌کند. نوع دقیق ستون‌ها در `DATABASE_SCHEMA.md` آمده است.

## 1. مقادیر مجاز ENUMها

| جدول.ستون | مقادیر مجاز | مقدار پیش‌فرض | توضیح |
|---|---|---|---|
| users.status | active, inactive, locked | active | locked توسط سیستم قفل موقت |
| users.role_id | نگاشت به roles.name ∈ {admin, doctor, customer} | — | نقش‌های سیستمی |
| customers.status | active, inactive, archived | active | archived = بایگانی نرم |
| customers.gender | male, female, other | NULL | |
| pets.gender | male, female, unknown | unknown | |
| pets.visit_status | unvisited, visited | unvisited | فقط با اولین ویزیت معتبر به visited |
| pets.status | active, archived | active | |
| pet_allergies.severity | mild, moderate, severe | mild | |
| pet_insurances (محاسبه‌شده) | active, expiring_soon, expired | — | ستون نیست؛ خروجی `InsuranceService::status` |
| doctor_leaves.status | approved, pending, cancelled | approved | |
| holidays.type | official, custom, emergency | custom | |
| holidays.is_closed | 0,1 | 1 | بستن کلینیک |
| recurring_appointments.frequency | weekly, monthly, yearly, every_n_weeks, every_n_months, custom | — | مبنای شمسی (ADR-007) |
| recurring_appointments.conflict_policy | shift, skip, fail | shift | A-12 |
| recurring_appointments.status | active, paused, cancelled | active | |
| appointments.status | pending, confirmed, in_progress, completed, cancelled, rejected, no_show, expired | pending | State Machine |
| appointments.created_by_role | admin, doctor, customer | — | ثبت‌کننده |
| appointment_history.changed_by_role | admin, doctor, customer, system | — | |
| medical_entries.type | note, disease, allergy, vaccination, procedure, recommendation, measurement | — | |
| pet_documents.doc_type | lab, imaging, prescription, certificate, insurance, other | other | |
| settings.type | string, int, bool, json, time, color, enum, text | string | |
| activity_logs.category | activity, auth, audit, booking, system | activity | دسته گزارش |
| activity_logs.actor_role | admin, doctor, customer, system, guest | system | guest برای تلاش ورود ناموفق |
| activity_logs.status | success, failure, denied | success | |
| error_logs.level | warning, error, critical | error | |
| backup_records.type | manual, daily, weekly, monthly | manual | |
| backup_records.status | pending, running, completed, failed, deleted | pending | |
| backup_logs.provider | local, telegram, bale | local | |
| backup_logs.action | create, upload, delete, restore, purge, verify | — | |
| backup_logs.status | success, failed | — | |

## 2. ستون‌های کلیدی و معنای آن‌ها

### Customers
| ستون | معنا | منبع نوشتن | قواعد |
|---|---|---|---|
| customer_code | شناسه نمایشی یکتای مشتری (مثلاً `C-000123`) | CustomerService | غیرقابل تغییر پس از ایجاد |
| mobile | موبایل ۱۱ رقمی ایرانی | فرم | یکتا در غیربایگانی‌ها (mobile_active) |
| notes | توضیحات مدیریتی | فرم ادمین | فقط ادمین |
| status | وضعیت مشتری | Service | archived مانع رزرو جدید |
| mobile_active | ستون تولیدشده یکتایی جزئی | DB | دستی نوشته نمی‌شود |

### Pets
| ستون | معنا | منبع نوشتن | قواعد |
|---|---|---|---|
| pet_code | کد نمایشی یکتا (مثلاً `P-000456`) | PetService | |
| pet_type_id / species_id / breed_id | طبقه‌بندی وابسته | فرم | breed متعلق به species و species متعلق به type |
| birth_date | تاریخ تولد میلادی | DatePicker شمسی → میلادی | <= امروز؛ سن محاسبه‌شده ذخیره نمی‌شود |
| weight_kg | وزن کیلوگرم | فرم | 0.01..500 |
| allergy_summary | خلاصه حساسیت‌ها | سرویس | جزئیات در pet_allergies |
| visit_status | وضعیت ویزیت | PetVisitStatusService فقط | never مستقیم از فرم |
| first_visit_at | زمان اولین ویزیت معتبر | VisitService | یک‌بار پر می‌شود |

### Appointments
| ستون | معنا | منبع نوشتن | قواعد |
|---|---|---|---|
| code | کد نوبت (مثلاً `AP-20261215-0007`) | BookingService | یکتا |
| appointment_date | تاریخ میلادی نوبت به تقویم محلی | Service | برابر DATE(start_at در Asia/Tehran) |
| start_at / end_at | بازه ویزیت | Service | start < end |
| duration_min / buffer_min | اسنپ‌شات مدت و استراحت لحظه رزرو | Service | تغییر تنظیمات آینده اثر ندارد |
| effective_end_at | end_at + buffer | Service | مبنای بررسی تداخل |
| status | وضعیت نوبت | StateMachine | فقط انتقال‌های مجاز |
| active_flag | ستون تولیدشده برای قید یکتایی فعال | DB | pending/confirmed/in_progress → 1 else NULL |
| recurring_id | مجموعه دوره‌ای مبدأ | Service | NULL برای نوبت تک |
| cancel_reason | دلیل لغو/رد | فرم | برای پزشک/مدیر الزامی |

### Medical
| ستون | معنا | منبع نوشتن | قواعد |
|---|---|---|---|
| visits.appointment_id | نوبت مرتبط | VisitService | یکتا؛ NULL در ثبت مستقیم (اگر مجاز) |
| visits.next_visit_date | تاریخ مراجعه بعدی | فرم ویزیت | در آینده |
| medical_entries.is_internal | یادداشت داخلی پزشک | فرم | برای مشتری نمایش داده نمی‌شود |
| medical_entries.data_json | داده ساخت‌یافته (دوز، وزن، ...) | فرم | بدون اطلاعات حساس هویتی غیرضروری |
| vaccination_records.next_due_date | سررسید واکسن | فرم | مبنای اعلان/گزارش |

### Settings
| ستون | معنا | منبع نوشتن | قواعد |
|---|---|---|---|
| group_key | دسته تنظیمات (۱۹ دسته FR-008) | Registry | ثابت تعریف‌شده |
| key | کلید یکتا | Registry | فقط کلیدهای ثبت‌شده پذیرفته می‌شوند |
| value_json | مقدار با نوع | SettingsService | اعتبارسنجی نوع/محدوده |
| type | نوع داده برای پارس و اعتبارسنجی | Registry | |

### Audit / Backup
| ستون | معنا | منبع نوشتن | قواعد |
|---|---|---|---|
| activity_logs.action | نوع رویداد از EventCatalog | Logger | فقط مقادیر استاندارد |
| activity_logs.meta_json | اطلاعات غیرحساس | Logger | هرگز رمز/توکن/متن پزشکی |
| backup_records.sha256 | چک‌سام فایل بکاپ | BackupService | برای بررسی سلامت/بازیابی |
| backup_records.file_path | مسیر نسبی در storage/backups | BackupService | خارج از وب‌روت |
| backup_logs.message | پیام بدون توکن | Sender | |

## 3. قواعد داده زمانی

| نوع داده | ذخیره‌سازی | نمایش | مثال |
|---|---|---|---|
| لحظه رویداد (نوبت، ویزیت، ثبت) | `DATETIME` میلادی **UTC** | شمسی + ساعت (`Asia/Tehran`) | نوبت ۱۰:۳۰ تهران = ذخیره `2026-12-15 07:00:00` UTC |
| تاریخ بدون ساعت (تولد، تعطیل، انقضا) | `DATE` میلادی | شمسی بدون ساعت | `birth_date` |
| ساعت روز (برنامه کاری) | `TIME` | `HH:MM` فارسی | `09:00:00` |
| فاصله‌ها (مدت ویزیت) | `SMALLINT` دقیقه | «۳۰ دقیقه» | `duration_min` |

- تبدیل شمسی↔میلادی فقط با `JalaliDate` و در لایه سرویس/Helper؛ هرگز در SQL یا JS محاسبه نهایی نمی‌شود (JS فقط نمایش/انتخاب و ارسال میلادی).
- **لحظه‌ها UTC و نمایش/محاسبه با `Asia/Tehran`:** مطابق A-16 و BR-44، همه لحظه‌ها (نوبت، ویزیت، ثبت، ورود) به‌صورت **UTC** در `DATETIME` ذخیره می‌شوند؛ در لایه سرویس با `DateTimeImmutable(..., new DateTimeZone('UTC'))` ساخته و در مرز نمایش/ورودی به `Asia/Tehran` تبدیل می‌شوند. تاریخ‌های بدون ساعت (`DATE`) میلادی در تقویم محلی `Asia/Tehran` معنا دارند (مثلاً `appointment_date` = تاریخ محلی روز نوبت که هم‌زمان با `DATE(start_at_utc AT TIME ZONE Asia/Tehran)` است؛ محاسبه در سرویس با تبدیل زمانی). `TIME`ها (ساعات کاری) ساعت محلی‌اند. ذخیره‌سازی UTC به‌صورت `DATE_FORMAT(NOW(), ...)` یا تابع `UTC_TIMESTAMP()` در DB انجام می‌شود؛ در PHP `gmdate('Y-m-d H:i:s')`. (جزئیات در `DATABASE_RULES.md`.)

## 4. قواعد داده مشتق‌شده (ممنوعیت ذخیره غیرضروری)

| مقدار | نحوه محاسبه | محل |
|---|---|---|
| سن حیوان | از `birth_date` و امروز | `PetAge` Helper / DTO |
| وضعیت اعتبار بیمه | از `end_date` و امروز + آستانه | `InsuranceService::status` |
| روزهای باقی‌مانده تا سررسید واکسن | از `next_due_date` | گزارش/اعلان |
| تعداد حیوانات ویزیت‌شده/نشده | از `visit_status` (فیلد denormalized کنترل‌شده) | Query با ایندکس |
| تعداد نوبت‌های فعال | از `status` | Query |
| وضعیت قفل حساب | از `locked_until` و اکنون | AuthService |

## 5. دیدگاه محرمانگی داده

| داده | حساسیت | قواعد دسترسی/نمایش |
|---|---|---|
| `users.password_hash` | بسیار بالا | فقط AuthService؛ هرگز در لاگ/خروجی/مستند |
| `activity_logs` | متوسط | فقط Admin (monitoring.view)؛ meta ماسک‌شده |
| `medical_entries.body` | بالا | پزشک مجاز/مدیر؛ مشتری فقط بخش‌های عمومی‌شده (is_internal=0) |
| `pet_documents` | بالا | Endpoint با Policy؛ ثبت دانلود |
| `settings` حاوی توکن | بالا | ماسک در UI؛ فقط Admin |
| `backup_records.file_path` | بالا | فقط Admin؛ فایل خارج از وب‌روت |
