# دیکشنری داده (Data Dictionary) — پتیار (Petyar)

**شناسه سند:** `DOC-DB-003` | **نسخه:** `1.0` | **تاریخ:** `2026-12-15` (`1405/09/24`)  
**پوشش:** `42` جدول، `453` ستون

این سند فهرست جامع و قابل جست‌وجوی تمام ستون‌های پایگاه داده همراه با دامنه مقادیر و قواعد حساسیت/ممیزی است.

| جدول | ستون | نوع داده | Nullable | تعریف و دامنه مقدار | یادداشت دامنه / امنیت |
|---|---|---|---|---|---|
| `users` | `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | شناسه یکتای کاربر | PK |
| `users` | `full_name` | `VARCHAR(150)` | NO | نام و نام خانوادگی نمایشی | فارسی/لاتین |
| `users` | `mobile` | `VARCHAR(20)` | YES | شماره موبایل نرمال‌سازی‌شده (09XXXXXXXXX) | یکتا بین کاربران فعال |
| `users` | `username` | `VARCHAR(80)` | YES | نام کاربری (اختیاری) | یکتا بین کاربران فعال |
| `users` | `email` | `VARCHAR(190)` | YES | نشانی ایمیل (اختیاری) | — |
| `users` | `password` | `VARCHAR(255)` | NO | هش رمز عبور (Argon2id یا bcrypt) | هرگز در لاگ ثبت نشود |
| `users` | `is_active` | `TINYINT(1)` | NO | وضعیت فعال بودن حساب | 0 = مسدود/غیرفعال |
| `users` | `must_change_password` | `TINYINT(1)` | NO | الزام تغییر رمز در ورود بعدی | پس از Reset توسط مدیر |
| `users` | `last_login_at` | `DATETIME` | YES | زمان آخرین ورود موفق | UTC |
| `users` | `last_login_ip` | `VARCHAR(45)` | YES | IP آخرین ورود | IPv4/IPv6 |
| `users` | `remember_token` | `VARCHAR(100)` | YES | توکن به‌خاطرسپاری Laravel | اختیاری |
| `users` | `active_flag` | `TINYINT AS (IF(deleted_at IS NULL, 1, NULL)) STORED` | YES | پرچم کمکی یکتایی با Soft Delete | MySQL/MariaDB |
| `users` | `created_at` | `DATETIME` | NO | زمان ایجاد | UTC |
| `users` | `updated_at` | `DATETIME` | NO | زمان آخرین ویرایش | UTC |
| `users` | `deleted_at` | `DATETIME` | YES | زمان بایگانی منطقی | UTC |
| `roles` | `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | شناسه نقش | PK |
| `roles` | `slug` | `VARCHAR(60)` | NO | نام کلیدی نقش (admin/doctor/customer) | UNIQUE |
| `roles` | `name_fa` | `VARCHAR(100)` | NO | عنوان فارسی نقش | نمایش در UI |
| `roles` | `description` | `VARCHAR(255)` | YES | توضیح کوتاه نقش | — |
| `roles` | `is_system` | `TINYINT(1)` | NO | نشانگر نقش سیستمی غیرقابل حذف | 1 برای ۳ نقش اصلی |
| `roles` | `created_at` | `DATETIME` | NO | زمان ایجاد | UTC |
| `roles` | `updated_at` | `DATETIME` | NO | زمان ویرایش | UTC |
| `permissions` | `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | شناسه مجوز | PK |
| `permissions` | `slug` | `VARCHAR(100)` | NO | کلید یکتای مجوز (مثلاً appointments.approve) | UNIQUE |
| `permissions` | `module` | `VARCHAR(60)` | NO | نام ماژول مرتبط | برای دسته‌بندی در UI |
| `permissions` | `action` | `VARCHAR(40)` | NO | نوع عملیات (view/create/edit/delete/archive/approve/cancel/export/configure) | — |
| `permissions` | `name_fa` | `VARCHAR(120)` | NO | عنوان فارسی مجوز | — |
| `permissions` | `description` | `VARCHAR(255)` | YES | شرح اثر مجوز | — |
| `role_permission` | `role_id` | `BIGINT UNSIGNED` | NO | شناسه نقش | PK, FK |
| `role_permission` | `permission_id` | `BIGINT UNSIGNED` | NO | شناسه مجوز | PK, FK |
| `user_role` | `user_id` | `BIGINT UNSIGNED` | NO | شناسه کاربر | PK, FK |
| `user_role` | `role_id` | `BIGINT UNSIGNED` | NO | شناسه نقش | PK, FK |
| `user_role` | `assigned_at` | `DATETIME` | NO | زمان تخصیص | UTC |
| `sessions` | `id` | `VARCHAR(255)` | NO | شناسه نشست | PK |
| `sessions` | `user_id` | `BIGINT UNSIGNED` | YES | شناسه کاربر مالک نشست | NULL برای مهمان |
| `sessions` | `ip_address` | `VARCHAR(45)` | YES | IP کلاینت | IPv4/IPv6 |
| `sessions` | `user_agent` | `TEXT` | YES | اطلاعات مرورگر | — |
| `sessions` | `payload` | `LONGTEXT` | NO | داده سریال‌شده نشست | — |
| `sessions` | `last_activity` | `INT UNSIGNED` | NO | Unix timestamp آخرین فعالیت | برای انقضا |
| `login_attempts` | `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | شناسه ردیف | PK |
| `login_attempts` | `user_id` | `BIGINT UNSIGNED` | YES | کاربر متناظر در صورت یافت شدن | FK |
| `login_attempts` | `identifier` | `VARCHAR(120)` | NO | موبایل یا نام کاربری واردشده | نرمال‌سازی‌شده |
| `login_attempts` | `ip_address` | `VARCHAR(45)` | NO | IP درخواست‌دهنده | — |
| `login_attempts` | `was_successful` | `TINYINT(1)` | NO | موفقیت یا شکست | 1=موفق |
| `login_attempts` | `failure_reason` | `VARCHAR(60)` | YES | علت شکست (bad_password/inactive/locked/ip_blocked) | — |
| `login_attempts` | `attempted_at` | `DATETIME` | NO | زمان تلاش | UTC |
| `cache` | `key` | `VARCHAR(255)` | NO | کلید کش | PK |
| `cache` | `value` | `MEDIUMTEXT` | NO | مقدار سریال‌شده | — |
| `cache` | `expiration` | `INT UNSIGNED` | NO | Unix timestamp انقضا | — |
| `cache_locks` | `key` | `VARCHAR(255)` | NO | کلید قفل | PK |
| `cache_locks` | `owner` | `VARCHAR(255)` | NO | شناسه مالک قفل | — |
| `cache_locks` | `expiration` | `INT UNSIGNED` | NO | Unix timestamp انقضا | — |
| `customers` | `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | شناسه مشتری | PK |
| `customers` | `user_id` | `BIGINT UNSIGNED` | NO | حساب کاربری متناظر | FK, UNIQUE |
| `customers` | `customer_code` | `VARCHAR(30)` | NO | شناسه یکتای داخلی (CUS-1405-00001) | غیرقابل ویرایش |
| `customers` | `first_name` | `VARCHAR(80)` | NO | نام | — |
| `customers` | `last_name` | `VARCHAR(80)` | NO | نام خانوادگی | — |
| `customers` | `national_code` | `VARCHAR(15)` | YES | کد ملی (اختیاری) | اعتبارسنجی ۱۰ رقمی در صورت ورود |
| `customers` | `phone_secondary` | `VARCHAR(20)` | YES | تلفن ثابت یا شماره اضطراری | — |
| `customers` | `address` | `TEXT` | YES | نشانی پستی | — |
| `customers` | `emergency_contact_name` | `VARCHAR(120)` | YES | نام فرد تماس اضطراری | — |
| `customers` | `emergency_contact_phone` | `VARCHAR(20)` | YES | شماره تماس اضطراری | — |
| `customers` | `source` | `VARCHAR(60)` | YES | نحوه آشنایی با کلینیک | اختیاری |
| `customers` | `created_by` | `BIGINT UNSIGNED` | YES | کاربر ثبت‌کننده | FK |
| `customers` | `created_at` | `DATETIME` | NO | زمان ایجاد | UTC |
| `customers` | `updated_at` | `DATETIME` | NO | زمان ویرایش | UTC |
| `customers` | `deleted_at` | `DATETIME` | YES | زمان بایگانی | UTC |
| `customer_notes` | `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | شناسه یادداشت | PK |
| `customer_notes` | `customer_id` | `BIGINT UNSIGNED` | NO | مشتری مرتبط | FK |
| `customer_notes` | `author_user_id` | `BIGINT UNSIGNED` | NO | نویسنده یادداشت | FK |
| `customer_notes` | `body` | `TEXT` | NO | متن یادداشت مدیریتی | حداکثر ۵۰۰۰ کاراکتر |
| `customer_notes` | `visible_to_doctor` | `TINYINT(1)` | NO | آیا برای پزشک اختصاصی قابل مشاهده باشد؟ | 0 = فقط مدیر |
| `customer_notes` | `created_at` | `DATETIME` | NO | زمان ثبت | UTC |
| `customer_notes` | `updated_at` | `DATETIME` | NO | زمان ویرایش | UTC |
| `customer_notes` | `deleted_at` | `DATETIME` | YES | زمان حذف منطقی | UTC |
| `doctors` | `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | شناسه پزشک | PK |
| `doctors` | `user_id` | `BIGINT UNSIGNED` | NO | حساب کاربری پزشک | FK, UNIQUE |
| `doctors` | `doctor_code` | `VARCHAR(30)` | NO | کد داخلی پزشک (DOC-0001) | UNIQUE |
| `doctors` | `first_name` | `VARCHAR(80)` | NO | نام | — |
| `doctors` | `last_name` | `VARCHAR(80)` | NO | نام خانوادگی | — |
| `doctors` | `specialty` | `VARCHAR(120)` | NO | تخصص | — |
| `doctors` | `license_number` | `VARCHAR(60)` | YES | شماره نظام دامپزشکی | — |
| `doctors` | `bio` | `TEXT` | YES | معرفی کوتاه و سوابق حرفه‌ای | نمایش در صفحه رزرو |
| `doctors` | `avatar_file_id` | `BIGINT UNSIGNED` | YES | تصویر پروفایل پزشک | FK |
| `doctors` | `default_visit_duration_minutes` | `SMALLINT UNSIGNED` | NO | مدت استاندارد هر ویزیت (دقیقه) | اسنپ‌شات روی نوبت |
| `doctors` | `default_buffer_minutes` | `SMALLINT UNSIGNED` | NO | فاصله استراحت بین ویزیت‌ها (دقیقه) | اسنپ‌شات روی نوبت |
| `doctors` | `is_accepting_bookings` | `TINYINT(1)` | NO | پذیرش نوبت جدید فعال است؟ | — |
| `doctors` | `calendar_color` | `VARCHAR(7)` | NO | رنگ نمایشی در تقویم تجمیعی | HEX |
| `doctors` | `created_at` | `DATETIME` | NO | زمان ایجاد | UTC |
| `doctors` | `updated_at` | `DATETIME` | NO | زمان ویرایش | UTC |
| `doctors` | `deleted_at` | `DATETIME` | YES | زمان بایگانی | UTC |
| `doctor_customer_assignments` | `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | شناسه رکورد اختصاص | PK |
| `doctor_customer_assignments` | `customer_id` | `BIGINT UNSIGNED` | NO | مشتری | FK |
| `doctor_customer_assignments` | `doctor_id` | `BIGINT UNSIGNED` | NO | پزشک اصلی | FK |
| `doctor_customer_assignments` | `is_active` | `TINYINT(1)` | NO | آیا این اختصاص هم‌اکنون فعال است؟ | — |
| `doctor_customer_assignments` | `active_marker` | `TINYINT AS (IF(is_active = 1, 1, NULL)) STORED` | YES | تضمین تک پزشک فعال | UNIQUE با customer_id |
| `doctor_customer_assignments` | `reason` | `VARCHAR(255)` | YES | دلیل اختصاص یا تغییر پزشک | — |
| `doctor_customer_assignments` | `assigned_by` | `BIGINT UNSIGNED` | NO | مدیر اختصاص‌دهنده | FK |
| `doctor_customer_assignments` | `assigned_at` | `DATETIME` | NO | زمان شروع اختصاص | UTC |
| `doctor_customer_assignments` | `unassigned_by` | `BIGINT UNSIGNED` | YES | مدیر لغوکننده اختصاص | FK |
| `doctor_customer_assignments` | `unassigned_at` | `DATETIME` | YES | زمان پایان اختصاص | UTC |
| `pet_types` | `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | شناسه نوع حیوان | PK |
| `pet_types` | `name_fa` | `VARCHAR(80)` | NO | نام فارسی نوع | — |
| `pet_types` | `name_en` | `VARCHAR(80)` | YES | نام انگلیسی (اختیاری) | — |
| `pet_types` | `icon` | `VARCHAR(40)` | YES | نام آیکون Lucide | — |
| `pet_types` | `is_active` | `TINYINT(1)` | NO | قابل انتخاب در فرم جدید؟ | — |
| `pet_types` | `sort_order` | `SMALLINT UNSIGNED` | NO | ترتیب نمایش | — |
| `pet_types` | `active_flag` | `TINYINT AS (IF(deleted_at IS NULL, 1, NULL)) STORED` | YES | کمکی یکتایی | — |
| `pet_types` | `created_at` | `DATETIME` | NO | زمان ایجاد | UTC |
| `pet_types` | `updated_at` | `DATETIME` | NO | زمان ویرایش | UTC |
| `pet_types` | `deleted_at` | `DATETIME` | YES | زمان حذف منطقی | UTC |
| `pet_breeds` | `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | شناسه نژاد | PK |
| `pet_breeds` | `pet_type_id` | `BIGINT UNSIGNED` | NO | نوع حیوان والد | FK |
| `pet_breeds` | `name_fa` | `VARCHAR(100)` | NO | نام فارسی نژاد | — |
| `pet_breeds` | `name_en` | `VARCHAR(100)` | YES | نام انگلیسی (اختیاری) | — |
| `pet_breeds` | `is_active` | `TINYINT(1)` | NO | فعال؟ | — |
| `pet_breeds` | `sort_order` | `SMALLINT UNSIGNED` | NO | ترتیب نمایش | — |
| `pet_breeds` | `active_flag` | `TINYINT AS (IF(deleted_at IS NULL, 1, NULL)) STORED` | YES | کمکی یکتایی | — |
| `pet_breeds` | `created_at` | `DATETIME` | NO | زمان ایجاد | UTC |
| `pet_breeds` | `updated_at` | `DATETIME` | NO | زمان ویرایش | UTC |
| `pet_breeds` | `deleted_at` | `DATETIME` | YES | زمان حذف منطقی | UTC |
| `pets` | `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | شناسه حیوان | PK |
| `pets` | `customer_id` | `BIGINT UNSIGNED` | NO | مالک حیوان | FK |
| `pets` | `pet_code` | `VARCHAR(30)` | NO | شناسه یکتای حیوان (PET-1405-00001) | UNIQUE |
| `pets` | `name` | `VARCHAR(100)` | NO | نام حیوان | — |
| `pets` | `avatar_file_id` | `BIGINT UNSIGNED` | YES | تصویر حیوان (خصوصی) | FK |
| `pets` | `pet_type_id` | `BIGINT UNSIGNED` | NO | نوع حیوان | FK |
| `pets` | `species` | `VARCHAR(100)` | YES | گونه (اختیاری) | — |
| `pets` | `pet_breed_id` | `BIGINT UNSIGNED` | YES | نژاد حیوان (وابسته به نوع) | FK |
| `pets` | `gender` | `ENUM('male','female','unknown')` | NO | جنسیت | — |
| `pets` | `is_neutered` | `TINYINT(1)` | YES | وضعیت عقیم‌سازی | — |
| `pets` | `birth_date` | `DATE` | YES | تاریخ تولد (میلادی؛ سن پویا محاسبه می‌شود) | نباید آینده باشد |
| `pets` | `weight_kg` | `DECIMAL(6,2)` | YES | آخرین وزن ثبت‌شده (کیلوگرم) | — |
| `pets` | `color` | `VARCHAR(80)` | YES | رنگ / پوشش | — |
| `pets` | `microchip_number` | `VARCHAR(64)` | YES | شماره میکروچیپ | یکتا در صورت ورود |
| `pets` | `initial_allergies_summary` | `TEXT` | YES | خلاصه حساسیت‌های اعلامی هنگام ثبت | مکمل pet_allergies |
| `pets` | `notes` | `TEXT` | YES | توضیحات عمومی حیوان | — |
| `pets` | `visit_status` | `ENUM('unvisited','visited')` | NO | وضعیت ویزیت واقعی (BR-018) | تغییر فقط با تکمیل اولین ویزیت |
| `pets` | `first_visited_at` | `DATETIME` | YES | زمان اولین ویزیت تکمیل‌شده | UTC |
| `pets` | `created_by` | `BIGINT UNSIGNED` | YES | ثبت‌کننده | FK |
| `pets` | `active_flag` | `TINYINT AS (IF(deleted_at IS NULL, 1, NULL)) STORED` | YES | کمکی یکتایی | — |
| `pets` | `created_at` | `DATETIME` | NO | زمان ایجاد | UTC |
| `pets` | `updated_at` | `DATETIME` | NO | زمان ویرایش | UTC |
| `pets` | `deleted_at` | `DATETIME` | YES | زمان بایگانی | UTC |
| `uploaded_files` | `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | شناسه فایل | PK |
| `uploaded_files` | `uuid` | `CHAR(36)` | NO | شناسه یکتای URL دانلود | UNIQUE |
| `uploaded_files` | `disk` | `VARCHAR(30)` | NO | دیسک ذخیره‌سازی (private / public_branding) | — |
| `uploaded_files` | `relative_path` | `VARCHAR(500)` | NO | مسیر نسبی امن با نام UUID | بدون Path Traversal |
| `uploaded_files` | `original_name` | `VARCHAR(255)` | NO | نام اصلی فایل پاک‌سازی‌شده | — |
| `uploaded_files` | `mime_type` | `VARCHAR(100)` | NO | MIME واقعی تشخیص‌داده‌شده با fileinfo | — |
| `uploaded_files` | `extension` | `VARCHAR(16)` | NO | پسوند مجاز | — |
| `uploaded_files` | `size_bytes` | `BIGINT UNSIGNED` | NO | حجم فایل به بایت | — |
| `uploaded_files` | `checksum_sha256` | `CHAR(64)` | NO | هش SHA-256 فایل | بررسی تمامیت |
| `uploaded_files` | `category` | `VARCHAR(40)` | NO | دسته (pet_avatar/passport/insurance/medical/branding/other) | — |
| `uploaded_files` | `owner_type` | `VARCHAR(80)` | NO | نوع موجودیت مالک (Polymorphic) | برای Policy دانلود |
| `uploaded_files` | `owner_id` | `BIGINT UNSIGNED` | NO | شناسه موجودیت مالک | — |
| `uploaded_files` | `uploaded_by` | `BIGINT UNSIGNED` | YES | کاربر آپلودکننده | FK |
| `uploaded_files` | `created_at` | `DATETIME` | NO | زمان آپلود | UTC |
| `uploaded_files` | `deleted_at` | `DATETIME` | YES | زمان حذف منطقی | UTC |
| `pet_documents` | `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | شناسه مدرک | PK |
| `pet_documents` | `pet_id` | `BIGINT UNSIGNED` | NO | حیوان | FK |
| `pet_documents` | `visit_id` | `BIGINT UNSIGNED` | YES | ویزیت مرتبط (در صورت وجود) | FK |
| `pet_documents` | `file_id` | `BIGINT UNSIGNED` | NO | فایل آپلودشده | FK |
| `pet_documents` | `document_type` | `ENUM('passport','insurance','lab_result','imaging','prescription','vaccination_card','other')` | NO | نوع مدرک | — |
| `pet_documents` | `title` | `VARCHAR(150)` | NO | عنوان مدرک | — |
| `pet_documents` | `description` | `TEXT` | YES | توضیح | — |
| `pet_documents` | `is_visible_to_customer` | `TINYINT(1)` | NO | قابل مشاهده توسط مشتری؟ | — |
| `pet_documents` | `uploaded_by` | `BIGINT UNSIGNED` | YES | آپلودکننده | FK |
| `pet_documents` | `created_at` | `DATETIME` | NO | زمان ثبت | UTC |
| `pet_documents` | `deleted_at` | `DATETIME` | YES | زمان حذف منطقی | UTC |
| `pet_passports` | `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | شناسه رکورد شناسنامه | PK |
| `pet_passports` | `pet_id` | `BIGINT UNSIGNED` | NO | حیوان | FK |
| `pet_passports` | `passport_number` | `VARCHAR(64)` | NO | شماره شناسنامه | یکتا بین فعال‌ها |
| `pet_passports` | `issued_date` | `DATE` | YES | تاریخ صدور (میلادی) | — |
| `pet_passports` | `issuing_authority` | `VARCHAR(150)` | YES | مرجع صادرکننده | — |
| `pet_passports` | `document_file_id` | `BIGINT UNSIGNED` | YES | تصویر/فایل شناسنامه | FK |
| `pet_passports` | `notes` | `TEXT` | YES | توضیحات | — |
| `pet_passports` | `active_flag` | `TINYINT AS (IF(deleted_at IS NULL, 1, NULL)) STORED` | YES | کمکی یکتایی | — |
| `pet_passports` | `created_at` | `DATETIME` | NO | زمان ایجاد | UTC |
| `pet_passports` | `updated_at` | `DATETIME` | NO | زمان ویرایش | UTC |
| `pet_passports` | `deleted_at` | `DATETIME` | YES | زمان حذف منطقی | UTC |
| `insurance_records` | `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | شناسه بیمه | PK |
| `insurance_records` | `pet_id` | `BIGINT UNSIGNED` | NO | حیوان | FK |
| `insurance_records` | `policy_number` | `VARCHAR(80)` | NO | شماره بیمه‌نامه | — |
| `insurance_records` | `provider_name` | `VARCHAR(150)` | NO | نام شرکت بیمه | — |
| `insurance_records` | `coverage_type` | `VARCHAR(100)` | NO | نوع بیمه / پوشش | — |
| `insurance_records` | `start_date` | `DATE` | NO | تاریخ شروع اعتبار (میلادی) | — |
| `insurance_records` | `end_date` | `DATE` | NO | تاریخ پایان اعتبار (میلادی) | >= start_date |
| `insurance_records` | `document_file_id` | `BIGINT UNSIGNED` | YES | فایل بیمه‌نامه | FK |
| `insurance_records` | `notes` | `TEXT` | YES | توضیحات | — |
| `insurance_records` | `created_at` | `DATETIME` | NO | زمان ایجاد | UTC |
| `insurance_records` | `updated_at` | `DATETIME` | NO | زمان ویرایش | UTC |
| `insurance_records` | `deleted_at` | `DATETIME` | YES | زمان حذف منطقی | UTC |
| `clinic_schedules` | `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | شناسه شیفت کلینیک | PK |
| `clinic_schedules` | `day_of_week` | `TINYINT UNSIGNED` | NO | روز هفته (0=شنبه، 1=یکشنبه، ...، 6=جمعه) | استاندارد شمسی |
| `clinic_schedules` | `shift_label` | `VARCHAR(60)` | YES | عنوان شیفت (صبح/عصر) | — |
| `clinic_schedules` | `start_time` | `TIME` | NO | ساعت شروع | Asia/Tehran |
| `clinic_schedules` | `end_time` | `TIME` | NO | ساعت پایان | Asia/Tehran |
| `clinic_schedules` | `is_active` | `TINYINT(1)` | NO | فعال؟ | — |
| `clinic_schedules` | `created_at` | `DATETIME` | NO | زمان ایجاد | UTC |
| `clinic_schedules` | `updated_at` | `DATETIME` | NO | زمان ویرایش | UTC |
| `holidays_and_exceptions` | `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | شناسه استثنا/تعطیلی | PK |
| `holidays_and_exceptions` | `exception_date` | `DATE` | NO | تاریخ میلادی استثنا | — |
| `holidays_and_exceptions` | `exception_type` | `ENUM('official_holiday','custom_holiday','emergency_closure','special_hours')` | NO | نوع تعطیلی یا ساعت ویژه | — |
| `holidays_and_exceptions` | `title` | `VARCHAR(150)` | NO | عنوان/مناسبت | — |
| `holidays_and_exceptions` | `start_time` | `TIME` | YES | شروع (فقط برای special_hours یا تعطیلی بخشی از روز) | Asia/Tehran |
| `holidays_and_exceptions` | `end_time` | `TIME` | YES | پایان (فقط برای special_hours) | Asia/Tehran |
| `holidays_and_exceptions` | `notes` | `VARCHAR(255)` | YES | توضیحات | — |
| `holidays_and_exceptions` | `created_by` | `BIGINT UNSIGNED` | YES | ثبت‌کننده | FK |
| `holidays_and_exceptions` | `created_at` | `DATETIME` | NO | زمان ثبت | UTC |
| `doctor_schedules` | `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | شناسه شیفت پزشک | PK |
| `doctor_schedules` | `doctor_id` | `BIGINT UNSIGNED` | NO | پزشک | FK |
| `doctor_schedules` | `day_of_week` | `TINYINT UNSIGNED` | NO | روز هفته (0=شنبه تا 6=جمعه) | — |
| `doctor_schedules` | `shift_label` | `VARCHAR(60)` | YES | عنوان شیفت | — |
| `doctor_schedules` | `start_time` | `TIME` | NO | ساعت شروع | Asia/Tehran |
| `doctor_schedules` | `end_time` | `TIME` | NO | ساعت پایان | Asia/Tehran |
| `doctor_schedules` | `break_start_time` | `TIME` | YES | شروع استراحت میان‌روز (اختیاری) | — |
| `doctor_schedules` | `break_end_time` | `TIME` | YES | پایان استراحت میان‌روز (اختیاری) | — |
| `doctor_schedules` | `is_active` | `TINYINT(1)` | NO | فعال؟ | — |
| `doctor_schedules` | `approval_status` | `ENUM('approved','pending','rejected')` | NO | وضعیت تأیید (در صورت فعال بودن تنظیم نیاز به تأیید) | — |
| `doctor_schedules` | `created_at` | `DATETIME` | NO | زمان ایجاد | UTC |
| `doctor_schedules` | `updated_at` | `DATETIME` | NO | زمان ویرایش | UTC |
| `doctor_leaves_and_exceptions` | `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | شناسه مرخصی/استثنا | PK |
| `doctor_leaves_and_exceptions` | `doctor_id` | `BIGINT UNSIGNED` | NO | پزشک | FK |
| `doctor_leaves_and_exceptions` | `exception_type` | `ENUM('full_day_leave','partial_leave','custom_shift')` | NO | نوع استثنا | — |
| `doctor_leaves_and_exceptions` | `start_date` | `DATE` | NO | تاریخ شروع (میلادی) | — |
| `doctor_leaves_and_exceptions` | `end_date` | `DATE` | NO | تاریخ پایان (میلادی) | — |
| `doctor_leaves_and_exceptions` | `start_time` | `TIME` | YES | ساعت شروع (برای مرخصی ساعتی یا شیفت سفارشی) | — |
| `doctor_leaves_and_exceptions` | `end_time` | `TIME` | YES | ساعت پایان | — |
| `doctor_leaves_and_exceptions` | `reason` | `VARCHAR(255)` | YES | توضیح/دلیل | — |
| `doctor_leaves_and_exceptions` | `approval_status` | `ENUM('approved','pending','rejected')` | NO | وضعیت تأیید | — |
| `doctor_leaves_and_exceptions` | `approved_by` | `BIGINT UNSIGNED` | YES | تأییدکننده | FK |
| `doctor_leaves_and_exceptions` | `created_at` | `DATETIME` | NO | زمان ثبت | UTC |
| `doctor_booking_locks` | `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | شناسه قفل | PK |
| `doctor_booking_locks` | `doctor_id` | `BIGINT UNSIGNED` | NO | پزشک | FK |
| `doctor_booking_locks` | `lock_date` | `DATE` | NO | تاریخ میلادی روز نوبت | UNIQUE با doctor_id |
| `doctor_booking_locks` | `created_at` | `DATETIME` | NO | زمان ایجاد | UTC |
| `visit_types` | `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | شناسه نوع مراجعه | PK |
| `visit_types` | `name_fa` | `VARCHAR(100)` | NO | عنوان فارسی نوع مراجعه | — |
| `visit_types` | `duration_override_minutes` | `SMALLINT UNSIGNED` | YES | مدت پیش‌فرض اختصاصی (در صورت NULL از تنظیم پزشک) | — |
| `visit_types` | `buffer_override_minutes` | `SMALLINT UNSIGNED` | YES | Buffer اختصاصی (اختیاری) | — |
| `visit_types` | `is_clinical` | `TINYINT(1)` | NO | آیا مراجعه پزشکی است؟ (اثر بر تغییر وضعیت به Visited) | 1=بله |
| `visit_types` | `allow_customer_booking` | `TINYINT(1)` | NO | قابل انتخاب توسط مشتری؟ | — |
| `visit_types` | `is_active` | `TINYINT(1)` | NO | فعال؟ | — |
| `visit_types` | `color` | `VARCHAR(7)` | NO | رنگ برچسب | HEX |
| `visit_types` | `sort_order` | `SMALLINT UNSIGNED` | NO | ترتیب نمایش | — |
| `visit_types` | `active_flag` | `TINYINT AS (IF(deleted_at IS NULL, 1, NULL)) STORED` | YES | کمکی یکتایی | — |
| `visit_types` | `created_at` | `DATETIME` | NO | زمان ایجاد | UTC |
| `visit_types` | `deleted_at` | `DATETIME` | YES | زمان حذف منطقی | UTC |
| `recurring_appointment_series` | `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | شناسه سری دوره‌ای | PK |
| `recurring_appointment_series` | `customer_id` | `BIGINT UNSIGNED` | NO | مشتری | FK |
| `recurring_appointment_series` | `pet_id` | `BIGINT UNSIGNED` | NO | حیوان | FK |
| `recurring_appointment_series` | `doctor_id` | `BIGINT UNSIGNED` | NO | پزشک | FK |
| `recurring_appointment_series` | `visit_type_id` | `BIGINT UNSIGNED` | NO | نوع مراجعه | FK |
| `recurring_appointment_series` | `series_mode` | `ENUM('confirmed_booking','reminder_only')` | NO | تفاوت رزرو قطعی با یادآوری بدون اشغال اسلات | — |
| `recurring_appointment_series` | `recurrence_type` | `ENUM('weekly','every_n_weeks','monthly_jalali','every_n_months_jalali','yearly_jalali','custom_days')` | NO | الگوی تکرار (ماهانه/سالانه شمسی) | ASM-013 |
| `recurring_appointment_series` | `interval_value` | `SMALLINT UNSIGNED` | NO | ضریب تکرار (مثلاً هر ۲ ماه یا هر ۴۵ روز) | — |
| `recurring_appointment_series` | `anchor_jalali_day` | `TINYINT UNSIGNED` | YES | روز مبنای شمسی (1..31) | برای جلوگیری از رانش ماه |
| `recurring_appointment_series` | `start_date` | `DATE` | NO | تاریخ شروع سری (میلادی) | — |
| `recurring_appointment_series` | `end_date` | `DATE` | YES | تاریخ پایان سری (اختیاری) | — |
| `recurring_appointment_series` | `max_occurrences` | `SMALLINT UNSIGNED` | YES | حداکثر تعداد تکرار (اختیاری؛ سقف ۵۲) | — |
| `recurring_appointment_series` | `preferred_start_time` | `TIME` | NO | ساعت شروع ترجیحی | Asia/Tehran |
| `recurring_appointment_series` | `conflict_policy` | `ENUM('skip','shift_next_available','fail_series')` | NO | سیاست برخورد با تعطیلی/تداخل | — |
| `recurring_appointment_series` | `max_shift_days` | `TINYINT UNSIGNED` | NO | حداکثر روز جابه‌جایی در حالت shift | — |
| `recurring_appointment_series` | `status` | `ENUM('active','paused','completed','cancelled')` | NO | وضعیت سری | — |
| `recurring_appointment_series` | `notes` | `TEXT` | YES | توضیحات سری | — |
| `recurring_appointment_series` | `created_by` | `BIGINT UNSIGNED` | NO | ایجادکننده | FK |
| `recurring_appointment_series` | `created_at` | `DATETIME` | NO | زمان ایجاد | UTC |
| `recurring_appointment_series` | `updated_at` | `DATETIME` | NO | زمان ویرایش | UTC |
| `recurring_appointment_series` | `deleted_at` | `DATETIME` | YES | زمان حذف منطقی | UTC |
| `appointments` | `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | شناسه نوبت | PK |
| `appointments` | `appointment_code` | `VARCHAR(30)` | NO | کد یکتای نوبت (APT-1405-000001) | UNIQUE |
| `appointments` | `customer_id` | `BIGINT UNSIGNED` | NO | مشتری | FK |
| `appointments` | `pet_id` | `BIGINT UNSIGNED` | NO | حیوان | FK |
| `appointments` | `doctor_id` | `BIGINT UNSIGNED` | NO | پزشک | FK |
| `appointments` | `visit_type_id` | `BIGINT UNSIGNED` | NO | نوع مراجعه | FK |
| `appointments` | `recurring_series_id` | `BIGINT UNSIGNED` | YES | سری دوره‌ای والد (در صورت وجود) | FK |
| `appointments` | `is_reminder_only` | `TINYINT(1)` | NO | فقط یادآوری است و اسلات اشغال نمی‌کند؟ | — |
| `appointments` | `appointment_date` | `DATE` | NO | تاریخ نوبت (میلادی بدون ساعت) | ADR-007 |
| `appointments` | `start_time` | `TIME` | NO | ساعت شروع | Asia/Tehran |
| `appointments` | `end_time` | `TIME` | NO | ساعت پایان ویزیت (اسنپ‌شات) | Asia/Tehran |
| `appointments` | `duration_minutes` | `SMALLINT UNSIGNED` | NO | مدت مؤثر ویزیت هنگام ثبت (دقیقه) | اسنپ‌شات |
| `appointments` | `buffer_minutes` | `SMALLINT UNSIGNED` | NO | Buffer مؤثر هنگام ثبت (دقیقه) | اسنپ‌شات |
| `appointments` | `blocked_until` | `TIME` | NO | پایان بازه قفل‌شده (end_time + buffer) | برای بررسی تداخل |
| `appointments` | `status` | `ENUM('pending','confirmed','in_progress','completed','cancelled','rejected','no_show','expired')` | NO | وضعیت فعلی نوبت (۸ حالت) | State Machine |
| `appointments` | `source` | `ENUM('customer_panel','doctor_panel','admin_panel','recurring')` | NO | منبع ایجاد نوبت | — |
| `appointments` | `customer_notes` | `TEXT` | YES | توضیحات مشتری هنگام رزرو | — |
| `appointments` | `internal_notes` | `TEXT` | YES | یادداشت داخلی کلینیک (مخفی از مشتری) | — |
| `appointments` | `cancellation_reason` | `VARCHAR(500)` | YES | دلیل لغو یا رد | اجباری برای پزشک/مدیر |
| `appointments` | `cancelled_by` | `BIGINT UNSIGNED` | YES | کاربر لغو/ردکننده | FK |
| `appointments` | `cancelled_by_role` | `VARCHAR(30)` | YES | نقش لغوکننده (برای سقف لغو مشتری) | — |
| `appointments` | `expires_at` | `DATETIME` | YES | زمان انقضای خودکار وضعیت pending | UTC |
| `appointments` | `created_by` | `BIGINT UNSIGNED` | NO | کاربر ثبت‌کننده | FK |
| `appointments` | `created_at` | `DATETIME` | NO | زمان ایجاد | UTC |
| `appointments` | `updated_at` | `DATETIME` | NO | زمان آخرین تغییر | UTC |
| `appointment_status_history` | `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | شناسه تاریخچه | PK |
| `appointment_status_history` | `appointment_id` | `BIGINT UNSIGNED` | NO | نوبت | FK |
| `appointment_status_history` | `from_status` | `VARCHAR(30)` | YES | وضعیت مبدأ (NULL در ایجاد اولیه) | — |
| `appointment_status_history` | `to_status` | `VARCHAR(30)` | NO | وضعیت مقصد | — |
| `appointment_status_history` | `changed_by` | `BIGINT UNSIGNED` | YES | کاربر تغییر‌دهنده (NULL در Cron سیستم) | FK |
| `appointment_status_history` | `changed_by_role` | `VARCHAR(30)` | NO | نقش تغییر‌دهنده | — |
| `appointment_status_history` | `reason` | `VARCHAR(500)` | YES | توضیح/دلیل تغییر | — |
| `appointment_status_history` | `changed_at` | `DATETIME` | NO | زمان تغییر | UTC |
| `visits` | `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | شناسه ویزیت | PK |
| `visits` | `appointment_id` | `BIGINT UNSIGNED` | YES | نوبت مرتبط | FK, UNIQUE |
| `visits` | `pet_id` | `BIGINT UNSIGNED` | NO | حیوان | FK |
| `visits` | `customer_id` | `BIGINT UNSIGNED` | NO | مشتری | FK |
| `visits` | `doctor_id` | `BIGINT UNSIGNED` | NO | پزشک معالج | FK |
| `visits` | `visited_at` | `DATETIME` | NO | زمان انجام/تکمیل ویزیت | UTC |
| `visits` | `weight_kg` | `DECIMAL(6,2)` | YES | وزن اندازه‌گیری‌شده در ویزیت | — |
| `visits` | `temperature_c` | `DECIMAL(4,1)` | YES | دمای بدن (سانتی‌گراد) | — |
| `visits` | `chief_complaint` | `TEXT` | NO | شکایت اصلی / علت مراجعه | — |
| `visits` | `examination_summary` | `TEXT` | YES | خلاصه معاینه (قابل نمایش به مشتری) | — |
| `visits` | `actions_taken` | `TEXT` | NO | اقدامات انجام‌شده | — |
| `visits` | `recommendations` | `TEXT` | YES | توصیه‌ها و مراقبت‌های خانگی | — |
| `visits` | `internal_doctor_note` | `TEXT` | YES | یادداشت داخلی پزشک (مخفی از مشتری و لاگ) | محرمانه |
| `visits` | `next_visit_date` | `DATE` | YES | تاریخ پیشنهادی مراجعه بعدی (میلادی) | — |
| `visits` | `recorded_by` | `BIGINT UNSIGNED` | NO | کاربر ثبت‌کننده | FK |
| `visits` | `amended_at` | `DATETIME` | YES | زمان آخرین اصلاح ثبت‌شده | UTC |
| `visits` | `amendment_reason` | `VARCHAR(500)` | YES | دلیل اصلاح | — |
| `visits` | `created_at` | `DATETIME` | NO | زمان ثبت | UTC |
| `visits` | `updated_at` | `DATETIME` | NO | زمان بروزرسانی | UTC |
| `medical_records` | `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | شناسه سرپرونده | PK |
| `medical_records` | `pet_id` | `BIGINT UNSIGNED` | NO | حیوان | FK, UNIQUE |
| `medical_records` | `blood_type` | `VARCHAR(30)` | YES | گروه خونی (در صورت دانستن) | — |
| `medical_records` | `chronic_summary` | `TEXT` | YES | خلاصه شرایط مزمن/هشدار بالینی | — |
| `medical_records` | `created_at` | `DATETIME` | NO | زمان ایجاد | UTC |
| `medical_records` | `updated_at` | `DATETIME` | NO | زمان ویرایش | UTC |
| `medical_record_entries` | `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | شناسه ورودی | PK |
| `medical_record_entries` | `medical_record_id` | `BIGINT UNSIGNED` | NO | سرپرونده پزشکی | FK |
| `medical_record_entries` | `visit_id` | `BIGINT UNSIGNED` | YES | ویزیت مرتبط | FK |
| `medical_record_entries` | `doctor_id` | `BIGINT UNSIGNED` | NO | پزشک مسئول | FK |
| `medical_record_entries` | `entry_type` | `ENUM('clinical_note','procedure','follow_up','prescription_summary','lab_note','amendment')` | NO | نوع ورودی | — |
| `medical_record_entries` | `title` | `VARCHAR(200)` | NO | عنوان ورودی | — |
| `medical_record_entries` | `content` | `TEXT` | NO | شرح ورودی | هرگز در لاگ ثبت نشود |
| `medical_record_entries` | `is_internal_note` | `TINYINT(1)` | NO | یادداشت داخلی (مخفی از مشتری)؟ | BR-036 |
| `medical_record_entries` | `recorded_by` | `BIGINT UNSIGNED` | NO | ثبت‌کننده | FK |
| `medical_record_entries` | `created_at` | `DATETIME` | NO | زمان ثبت | UTC |
| `medical_record_entries` | `updated_at` | `DATETIME` | NO | زمان ویرایش | UTC |
| `pet_diseases` | `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | شناسه بیماری | PK |
| `pet_diseases` | `pet_id` | `BIGINT UNSIGNED` | NO | حیوان | FK |
| `pet_diseases` | `visit_id` | `BIGINT UNSIGNED` | YES | ویزیت مرتبط | FK |
| `pet_diseases` | `doctor_id` | `BIGINT UNSIGNED` | NO | پزشک تشخیص‌دهنده | FK |
| `pet_diseases` | `disease_name` | `VARCHAR(180)` | NO | نام بیماری / تشخیص | قابل تجمیع در گزارش |
| `pet_diseases` | `severity` | `ENUM('mild','moderate','severe')` | NO | شدت | — |
| `pet_diseases` | `status` | `ENUM('active','chronic','resolved')` | NO | وضعیت فعلی | — |
| `pet_diseases` | `diagnosed_date` | `DATE` | NO | تاریخ تشخیص (میلادی) | — |
| `pet_diseases` | `resolved_date` | `DATE` | YES | تاریخ بهبود (میلادی) | — |
| `pet_diseases` | `notes` | `TEXT` | YES | توضیحات | — |
| `pet_diseases` | `is_visible_to_customer` | `TINYINT(1)` | NO | قابل مشاهده برای مشتری؟ | — |
| `pet_diseases` | `recorded_by` | `BIGINT UNSIGNED` | NO | ثبت‌کننده | FK |
| `pet_diseases` | `created_at` | `DATETIME` | NO | زمان ثبت | UTC |
| `pet_diseases` | `updated_at` | `DATETIME` | NO | زمان ویرایش | UTC |
| `pet_allergies` | `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | شناسه حساسیت | PK |
| `pet_allergies` | `pet_id` | `BIGINT UNSIGNED` | NO | حیوان | FK |
| `pet_allergies` | `visit_id` | `BIGINT UNSIGNED` | YES | ویزیت مرتبط | FK |
| `pet_allergies` | `doctor_id` | `BIGINT UNSIGNED` | YES | پزشک تأییدکننده | FK |
| `pet_allergies` | `allergen` | `VARCHAR(150)` | NO | عامل حساسیت‌زا | — |
| `pet_allergies` | `allergy_type` | `ENUM('drug','food','environmental','other')` | NO | دسته حساسیت | — |
| `pet_allergies` | `severity` | `ENUM('mild','moderate','severe','life_threatening')` | NO | شدت واکنش | — |
| `pet_allergies` | `reaction` | `VARCHAR(255)` | YES | علائم/واکنش | — |
| `pet_allergies` | `is_active` | `TINYINT(1)` | NO | فعال؟ | — |
| `pet_allergies` | `recorded_by` | `BIGINT UNSIGNED` | NO | ثبت‌کننده | FK |
| `pet_allergies` | `created_at` | `DATETIME` | NO | زمان ثبت | UTC |
| `pet_allergies` | `updated_at` | `DATETIME` | NO | زمان ویرایش | UTC |
| `vaccination_records` | `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | شناسه واکسن | PK |
| `vaccination_records` | `pet_id` | `BIGINT UNSIGNED` | NO | حیوان | FK |
| `vaccination_records` | `visit_id` | `BIGINT UNSIGNED` | YES | ویزیت مرتبط | FK |
| `vaccination_records` | `doctor_id` | `BIGINT UNSIGNED` | NO | پزشک تزریق‌کننده | FK |
| `vaccination_records` | `vaccine_name` | `VARCHAR(150)` | NO | نام واکسن | — |
| `vaccination_records` | `batch_number` | `VARCHAR(80)` | YES | شماره سری ساخت (Batch/Lot) | — |
| `vaccination_records` | `manufacturer` | `VARCHAR(120)` | YES | شرکت سازنده | — |
| `vaccination_records` | `administered_date` | `DATE` | NO | تاریخ تزریق (میلادی) | — |
| `vaccination_records` | `next_due_date` | `DATE` | YES | تاریخ دوز یادآور بعدی (میلادی) | — |
| `vaccination_records` | `notes` | `TEXT` | YES | توضیحات | — |
| `vaccination_records` | `recorded_by` | `BIGINT UNSIGNED` | NO | ثبت‌کننده | FK |
| `vaccination_records` | `created_at` | `DATETIME` | NO | زمان ثبت | UTC |
| `settings` | `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | شناسه تنظیم | PK |
| `settings` | `setting_group` | `VARCHAR(50)` | NO | دسته تنظیمات (یکی از ۱۹ دسته) | — |
| `settings` | `setting_key` | `VARCHAR(100)` | NO | کلید یکتا (مثلاً pet.max_unvisited_per_customer) | UNIQUE |
| `settings` | `setting_value` | `LONGTEXT` | YES | مقدار (رشته/JSON یا رمزنگاری‌شده) | — |
| `settings` | `value_type` | `ENUM('string','integer','boolean','json','color','file','encrypted')` | NO | نوع داده برای تبدیل و اعتبارسنجی | — |
| `settings` | `is_public` | `TINYINT(1)` | NO | قابل بارگذاری در صفحه ورود (مثل لوگو/رنگ برند)؟ | — |
| `settings` | `is_encrypted` | `TINYINT(1)` | NO | آیا مقدار با APP_KEY رمزنگاری شده است؟ | برای توکن تلگرام/بله |
| `settings` | `description_fa` | `VARCHAR(255)` | YES | توضیح فارسی تنظیم | — |
| `settings` | `updated_by` | `BIGINT UNSIGNED` | YES | آخرین ویرایش‌کننده | FK |
| `settings` | `updated_at` | `DATETIME` | NO | زمان آخرین تغییر | UTC |
| `activity_logs` | `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | شناسه لاگ | PK |
| `activity_logs` | `channel` | `ENUM('system','activity','auth','error','booking','backup')` | NO | کانال لاگ (۶ نوع از ۷ نوع) | ADR-012 |
| `activity_logs` | `level` | `ENUM('info','warning','error','critical')` | NO | سطح اهمیت | — |
| `activity_logs` | `module` | `VARCHAR(60)` | NO | نام ماژول | — |
| `activity_logs` | `action` | `VARCHAR(80)` | NO | نوع عملیات/رویداد (مثلاً appointment.confirmed) | — |
| `activity_logs` | `status` | `ENUM('success','failed','denied')` | NO | وضعیت عملیات | — |
| `activity_logs` | `actor_user_id` | `BIGINT UNSIGNED` | YES | کاربر انجام‌دهنده (NULL برای سیستم) | FK |
| `activity_logs` | `actor_role` | `VARCHAR(30)` | NO | نقش انجام‌دهنده در لحظه رویداد | — |
| `activity_logs` | `subject_type` | `VARCHAR(80)` | YES | نوع رکورد مرتبط | — |
| `activity_logs` | `subject_id` | `BIGINT UNSIGNED` | YES | شناسه رکورد مرتبط | — |
| `activity_logs` | `message` | `VARCHAR(500)` | NO | شرح فارسی خلاصه و عاری از داده حساس | — |
| `activity_logs` | `context` | `JSON` | YES | متادیتای پاک‌سازی‌شده توسط Sanitizer | بدون رمز/توکن/متن پزشکی |
| `activity_logs` | `ip_address` | `VARCHAR(45)` | YES | IP درخواست | — |
| `activity_logs` | `user_agent` | `VARCHAR(255)` | YES | مرورگر خلاصه‌شده | — |
| `activity_logs` | `correlation_id` | `VARCHAR(36)` | YES | شناسه ردیابی درخواست/خطا | — |
| `activity_logs` | `created_at` | `DATETIME` | NO | زمان ثبت | UTC |
| `audit_logs` | `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | شناسه ممیزی | PK |
| `audit_logs` | `auditable_type` | `VARCHAR(80)` | NO | نوع موجودیت تغییریافته | — |
| `audit_logs` | `auditable_id` | `BIGINT UNSIGNED` | NO | شناسه موجودیت | — |
| `audit_logs` | `event` | `ENUM('created','updated','amended','archived','restored','permission_changed','setting_changed')` | NO | نوع رویداد ممیزی | — |
| `audit_logs` | `actor_user_id` | `BIGINT UNSIGNED` | YES | کاربر تغییر‌دهنده | FK |
| `audit_logs` | `actor_role` | `VARCHAR(30)` | NO | نقش تغییر‌دهنده | — |
| `audit_logs` | `old_values` | `JSON` | YES | مقادیر قبلی (پاک‌سازی‌شده) | — |
| `audit_logs` | `new_values` | `JSON` | YES | مقادیر جدید (پاک‌سازی‌شده) | — |
| `audit_logs` | `reason` | `VARCHAR(500)` | YES | دلیل تغییر (در صورت الزام) | — |
| `audit_logs` | `ip_address` | `VARCHAR(45)` | YES | IP درخواست | — |
| `audit_logs` | `correlation_id` | `VARCHAR(36)` | YES | شناسه ردیابی | — |
| `audit_logs` | `created_at` | `DATETIME` | NO | زمان ثبت | UTC |
| `backup_records` | `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | شناسه بکاپ | PK |
| `backup_records` | `file_name` | `VARCHAR(255)` | NO | نام فایل بکاپ (.zip یا .enc) | — |
| `backup_records` | `relative_path` | `VARCHAR(500)` | NO | مسیر نسبی در storage/app/backups | — |
| `backup_records` | `trigger_type` | `ENUM('manual','scheduled','pre_restore')` | NO | نحوه اجرا | — |
| `backup_records` | `includes_database` | `TINYINT(1)` | NO | شامل دیتابیس؟ | — |
| `backup_records` | `includes_files` | `TINYINT(1)` | NO | شامل فایل‌های آپلودشده/تصاویر/مدارک؟ | — |
| `backup_records` | `includes_settings` | `TINYINT(1)` | NO | شامل تنظیمات کلیدی؟ | — |
| `backup_records` | `is_encrypted` | `TINYINT(1)` | NO | آیا فایل با AES-256-GCM رمزنگاری شده؟ | — |
| `backup_records` | `size_bytes` | `BIGINT UNSIGNED` | YES | حجم فایل به بایت | — |
| `backup_records` | `checksum_sha256` | `CHAR(64)` | YES | هش SHA-256 فایل | — |
| `backup_records` | `status` | `ENUM('running','completed','failed','pruned')` | NO | وضعیت اجرا | — |
| `backup_records` | `error_message` | `TEXT` | YES | شرح خطا در صورت شکست | بدون داده حساس |
| `backup_records` | `triggered_by` | `BIGINT UNSIGNED` | YES | مدیر اجراکننده (NULL برای Cron) | FK |
| `backup_records` | `started_at` | `DATETIME` | NO | زمان شروع | UTC |
| `backup_records` | `completed_at` | `DATETIME` | YES | زمان پایان | UTC |
| `backup_records` | `deleted_at` | `DATETIME` | YES | زمان حذف منطقی | UTC |
| `backup_deliveries` | `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | شناسه ارسال | PK |
| `backup_deliveries` | `backup_record_id` | `BIGINT UNSIGNED` | NO | رکورد بکاپ | FK |
| `backup_deliveries` | `channel` | `ENUM('telegram','bale')` | NO | پیام‌رسان مقصد | — |
| `backup_deliveries` | `destination_masked` | `VARCHAR(80)` | NO | شناسه مقصد ماسک‌شده (مثلاً -100***89) | بدون توکن |
| `backup_deliveries` | `status` | `ENUM('pending','sent','failed','skipped_size_limit')` | NO | وضعیت ارسال | — |
| `backup_deliveries` | `encrypted_size_bytes` | `BIGINT UNSIGNED` | YES | حجم فایل رمزنگاری‌شده ارسالی | — |
| `backup_deliveries` | `remote_message_id` | `VARCHAR(80)` | YES | شناسه پیام برگشتی از پیام‌رسان | — |
| `backup_deliveries` | `error_message` | `VARCHAR(500)` | YES | خطای خلاصه در صورت شکست | بدون توکن |
| `backup_deliveries` | `attempted_at` | `DATETIME` | NO | زمان تلاش ارسال | UTC |
| `backup_deliveries` | `created_at` | `DATETIME` | NO | زمان ایجاد | UTC |
| `notifications` | `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | NO | شناسه اعلان | PK |
| `notifications` | `user_id` | `BIGINT UNSIGNED` | NO | کاربر گیرنده | FK |
| `notifications` | `type` | `VARCHAR(60)` | NO | نوع رویداد (appointment_confirmed/backup_failed/...) | — |
| `notifications` | `title` | `VARCHAR(150)` | NO | عنوان فارسی اعلان | — |
| `notifications` | `body` | `VARCHAR(500)` | NO | متن خلاصه اعلان | — |
| `notifications` | `action_url` | `VARCHAR(255)` | YES | مسیر نسبی هدایت با کلیک | — |
| `notifications` | `severity` | `ENUM('info','success','warning','danger')` | NO | سطح ظاهری | — |
| `notifications` | `read_at` | `DATETIME` | YES | زمان خوانده شدن | UTC |
| `notifications` | `created_at` | `DATETIME` | NO | زمان ایجاد | UTC |
| `migrations` | `id` | `INT UNSIGNED AUTO_INCREMENT` | NO | شناسه | PK |
| `migrations` | `migration` | `VARCHAR(255)` | NO | نام فایل Migration | — |
| `migrations` | `batch` | `INT` | NO | شماره دسته اجرا | — |
