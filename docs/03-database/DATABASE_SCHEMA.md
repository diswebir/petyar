# Database Schema — اسکیمای دیتابیس

مشخصات: MySQL 8 / MariaDB 10.6+، موتور **InnoDB**، مجموعه‌کاراکتر `utf8mb4` / `utf8mb4_unicode_ci`.
همه جدول‌ها `id BIGINT UNSIGNED AUTO_INCREMENT` دارند مگر ذکر شود. همه زمان‌ها `DATETIME` میلادی (Asia/Tehran برای محاسبات روزانه، ISO UTC برای تبدیل) و تاریخ‌های بدون ساعت `DATE` هستند. حذف نرم (`deleted_at`) در موجودیت‌های اصلی اعمال می‌شود.

> نمادها: `U`=UNIQUE، `IDX`=INDEX، `FK`=FOREIGN KEY، `NN`=NOT NULL.

## A. هویت و دسترسی

### users
| ستون | نوع | قید |
|---|---|---|
| id | BIGINT UNSIGNED | PK |
| username | VARCHAR(60) | NN, U |
| mobile | VARCHAR(20) | NULL, U |
| email | VARCHAR(190) | NULL, U |
| password | VARCHAR(255) | NN (Hash) |
| role_id | BIGINT UNSIGNED | NN, FK→roles.id (RESTRICT) |
| is_active | TINYINT(1) | NN default 1 |
| must_change_password | TINYINT(1) | NN default 0 |
| failed_login_attempts | SMALLINT UNSIGNED | NN default 0 |
| locked_until | DATETIME | NULL |
| last_login_at | DATETIME | NULL |
| password_changed_at | DATETIME | NULL |
| remember_token | VARCHAR(100) | NULL |
| created_at, updated_at | DATETIME | NN |
| deleted_at | DATETIME | NULL, IDX |

### roles
| id | PK | | key | VARCHAR(40) | NN, U (admin/doctor/customer) | | name | VARCHAR(80) | NN | | is_system | TINYINT(1) | NN default 1 | | description | VARCHAR(255) | NULL | | created_at, updated_at |

### permissions
| id | PK | | key | VARCHAR(80) | NN, U (مثل `customer.view`) | | group_key | VARCHAR(40) | NN, IDX | | description | VARCHAR(255) | NULL | | created_at, updated_at |

### role_permissions
| role_id BIGINT UNSIGNED | PK(ord1), FK→roles.id CASCADE | | permission_id BIGINT UNSIGNED | PK(ord2), FK→permissions.id CASCADE |

### sessions (درایور دیتابیس)
`id VARCHAR(255) PK`, `user_id BIGINT UNSIGNED NULL IDX`, `ip_address VARCHAR(45) NULL`, `user_agent TEXT NULL`, `payload MEDIUMTEXT NN`, `last_activity INT NN IDX`.

### login_attempts
`id`, `identifier VARCHAR(120) NN IDX`, `ip_address VARCHAR(45) NN IDX`, `success TINYINT(1) NN`, `user_id BIGINT UNSIGNED NULL FK→users.id SET NULL`, `created_at DATETIME NN IDX`.

### password_reset_tokens
`identifier VARCHAR(120) PK`, `token VARCHAR(255) NN`, `created_at DATETIME NULL`.

## B. مشتری و پزشک

### customers
| ستون | نوع | قید |
|---|---|---|
| id | BIGINT UNSIGNED | PK |
| user_id | BIGINT UNSIGNED | NULL, U, FK→users.id SET NULL |
| customer_code | VARCHAR(20) | NN, U |
| first_name | VARCHAR(100) | NN |
| last_name | VARCHAR(100) | NN |
| mobile | VARCHAR(20) | NN, U (در ردیف‌های حذف‌نشده) |
| phone | VARCHAR(20) | NULL |
| email | VARCHAR(190) | NULL |
| national_code | VARCHAR(20) | NULL |
| gender | ENUM('male','female','other') | NULL |
| birth_date | DATE | NULL |
| address | VARCHAR(500) | NULL |
| manager_notes | TEXT | NULL |
| is_active | TINYINT(1) | NN default 1, IDX |
| created_by | BIGINT UNSIGNED | NULL, FK→users.id SET NULL |
| created_at, updated_at | DATETIME | NN |
| deleted_at, archived_at | DATETIME | NULL, IDX |

### doctors
| ستون | نوع | قید |
|---|---|---|
| id | PK | |
| user_id | BIGINT UNSIGNED | NN, U, FK→users.id RESTRICT |
| doctor_code | VARCHAR(20) | NN, U |
| first_name, last_name | VARCHAR(100) | NN |
| mobile | VARCHAR(20) | NULL |
| specialty | VARCHAR(120) | NULL |
| license_number | VARCHAR(60) | NULL, U |
| bio | TEXT | NULL |
| avatar_path | VARCHAR(255) | NULL |
| visit_duration_minutes | SMALLINT UNSIGNED | NULL (NULL=استفاده از پیش‌فرض تنظیمات) |
| rest_gap_minutes | SMALLINT UNSIGNED | NULL |
| is_active | TINYINT(1) | NN default 1, IDX |
| created_at, updated_at | DATETIME | NN |
| deleted_at | DATETIME | NULL, IDX |

### doctor_assignments
| ستون | نوع | قید |
|---|---|---|
| id | PK | |
| customer_id | BIGINT UNSIGNED | NN, FK→customers.id CASCADE, IDX |
| doctor_id | BIGINT UNSIGNED | NN, FK→doctors.id RESTRICT, IDX |
| is_primary | TINYINT(1) | NN default 1 |
| assigned_by | BIGINT UNSIGNED | NULL, FK→users.id SET NULL |
| reason | VARCHAR(255) | NULL |
| started_at | DATETIME | NN |
| ended_at | DATETIME | NULL (NULL=فعال) |
| created_at, updated_at | DATETIME | NN |

قید یکتایی مؤثر: حداکثر یک ردیف فعال با `is_primary=1` و `ended_at IS NULL` برای هر مشتری (در سطح سرویس + قید `active_primary_key` اختیاری).

## C. حیوان

### pet_types
`id`, `name VARCHAR(80) NN U`, `slug VARCHAR(80) NN U`, `species VARCHAR(80) NULL`, `icon VARCHAR(40) NULL`, `is_active TINYINT(1) NN default 1`, `sort_order SMALLINT UNSIGNED NN default 0`, `created_at, updated_at`.

### pet_breeds
`id`, `pet_type_id BIGINT UNSIGNED NN FK→pet_types.id CASCADE IDX`, `name VARCHAR(100) NN`, `is_active TINYINT(1) NN default 1`, `sort_order SMALLINT UNSIGNED NN default 0`, `created_at, updated_at`. U(`pet_type_id`, `name`).

### pets
| ستون | نوع | قید |
|---|---|---|
| id | PK | |
| customer_id | BIGINT UNSIGNED | NN, FK→customers.id RESTRICT, IDX |
| pet_type_id | BIGINT UNSIGNED | NN, FK→pet_types.id RESTRICT, IDX |
| pet_breed_id | BIGINT UNSIGNED | NULL, FK→pet_breeds.id SET NULL, IDX |
| name | VARCHAR(100) | NN |
| species | VARCHAR(80) | NULL |
| gender | ENUM('male','female','unknown') | NN default 'unknown' |
| birth_date | DATE | NULL |
| weight_kg | DECIMAL(6,2) | NULL |
| color | VARCHAR(60) | NULL |
| microchip_number | VARCHAR(40) | NULL, U |
| identity_number | VARCHAR(60) | NULL (شماره شناسنامه) |
| identity_issued_at | DATE | NULL |
| photo_path | VARCHAR(255) | NULL |
| notes | TEXT | NULL |
| visit_status | ENUM('unvisited','visited') | NN default 'unvisited', IDX |
| first_visited_at | DATETIME | NULL |
| is_active | TINYINT(1) | NN default 1 |
| created_by | BIGINT UNSIGNED | NULL, FK→users.id SET NULL |
| created_at, updated_at | DATETIME | NN |
| deleted_at | DATETIME | NULL, IDX |

### pet_documents
`id`, `pet_id BIGINT UNSIGNED NN FK→pets.id CASCADE IDX`, `uploaded_file_id BIGINT UNSIGNED NN FK→uploaded_files.id RESTRICT`, `document_type VARCHAR(40) NN`, `title VARCHAR(150) NULL`, `notes VARCHAR(500) NULL`, `uploaded_by BIGINT UNSIGNED NULL FK→users.id SET NULL`, `created_at, updated_at`, `deleted_at NULL`.

### insurance_records
`id`, `pet_id BIGINT UNSIGNED NN FK→pets.id CASCADE IDX`, `insurer_name VARCHAR(150) NN`, `policy_number VARCHAR(80) NN`, `insurance_type VARCHAR(80) NULL`, `start_date DATE NN`, `end_date DATE NN`, `notes VARCHAR(500) NULL`, `document_id BIGINT UNSIGNED NULL FK→pet_documents.id SET NULL`, `created_by BIGINT UNSIGNED NULL FK→users.id SET NULL`, `created_at, updated_at`, `deleted_at NULL`.
وضعیت اعتبار محاسبه‌ای است: `VALID` (today≤end)، `EXPIRING_SOON` (تا ۳۰ روز آینده، قابل تنظیم)، `EXPIRED`. IDX(`end_date`).

## D. رزرو و زمان‌بندی

### appointment_types
`id`, `name VARCHAR(80) NN U`, `default_duration_minutes SMALLINT UNSIGNED NULL`, `color VARCHAR(20) NULL`, `is_active TINYINT(1) NN default 1`, `sort_order SMALLINT UNSIGNED NN default 0`, `created_at, updated_at`.

### appointments
| ستون | نوع | قید |
|---|---|---|
| id | BIGINT UNSIGNED | PK |
| customer_id | BIGINT UNSIGNED | NN, FK→customers.id RESTRICT, IDX |
| pet_id | BIGINT UNSIGNED | NN, FK→pets.id RESTRICT, IDX |
| doctor_id | BIGINT UNSIGNED | NN, FK→doctors.id RESTRICT, IDX |
| appointment_type_id | BIGINT UNSIGNED | NULL, FK→appointment_types.id SET NULL |
| starts_at | DATETIME | NN |
| ends_at | DATETIME | NN |
| visit_duration_minutes | SMALLINT UNSIGNED | NN (Snapshot) |
| rest_gap_minutes | SMALLINT UNSIGNED | NN default 0 (Snapshot) |
| status | ENUM('pending','confirmed','in_progress','completed','cancelled','rejected','no_show','expired') | NN default 'pending', IDX |
| source | ENUM('customer','doctor','admin') | NN |
| notes | VARCHAR(1000) | NULL |
| cancellation_reason | VARCHAR(500) | NULL |
| cancelled_by | BIGINT UNSIGNED | NULL, FK→users.id SET NULL |
| cancelled_at | DATETIME | NULL |
| confirmed_at | DATETIME | NULL |
| started_at | DATETIME | NULL |
| completed_at | DATETIME | NULL |
| recurring_schedule_id | BIGINT UNSIGNED | NULL, FK→recurring_schedules.id SET NULL, IDX |
| created_by | BIGINT UNSIGNED | NULL, FK→users.id SET NULL |
| created_at, updated_at | DATETIME | NN |
| deleted_at | DATETIME | NULL, IDX |

IDX ترکیبی: (`doctor_id`,`starts_at`)، (`customer_id`,`starts_at`)، (`pet_id`,`starts_at`)، (`status`,`starts_at`)، (`starts_at`).

### appointment_slots (قفل یکتایی مؤثر برای جلوگیری از Double Booking)
| ستون | نوع | قید |
|---|---|---|
| id | PK | |
| doctor_id | BIGINT UNSIGNED | NN, FK→doctors.id CASCADE |
| slot_start | DATETIME | NN |
| slot_end | DATETIME | NN (شامل استراحت) |
| appointment_id | BIGINT UNSIGNED | NN, U, FK→appointments.id CASCADE |

**U(`doctor_id`, `slot_start`)** — ستون کلیدی جلوگیری از تداخل. ردیف هنگام فعال‌شدن نوبت درج و هنگام لغو/رد/انقضا/عدم‌حضور حذف می‌شود (داخل همان تراکنش).

> نکته: تداخل «بازه‌ای» علاوه بر قید شروع، در Service با بررسی هم‌پوشانی `[start, end+rest)` کنترل می‌شود؛ قید یکتایی لایه دوم ایمنی برای هم‌زمانی است. برای اسلات‌های دارای هم‌پوشانی جزئی، `slot_start` باید روی شبکه اسلات (گام مؤثر) هم‌تراز شود یا از جدول قفل ردیف پزشک/روز (`booking_lock`) استفاده شود. تصمیم نهایی در تسک P11-T004 با تست هم‌زمانی تثبیت می‌شود.

### appointment_status_histories
`id`, `appointment_id BIGINT UNSIGNED NN FK→appointments.id CASCADE IDX`, `from_status VARCHAR(20) NULL`, `to_status VARCHAR(20) NN`, `changed_by BIGINT UNSIGNED NULL FK→users.id SET NULL`, `reason VARCHAR(500) NULL`, `created_at DATETIME NN`.

### recurring_schedules
| ستون | نوع | قید |
|---|---|---|
| id | PK | |
| customer_id | BIGINT UNSIGNED | NN, FK→customers.id CASCADE, IDX |
| pet_id | BIGINT UNSIGNED | NN, FK→pets.id CASCADE |
| doctor_id | BIGINT UNSIGNED | NN, FK→doctors.id RESTRICT |
| appointment_type_id | BIGINT UNSIGNED | NULL, FK→appointment_types.id SET NULL |
| frequency | ENUM('weekly','monthly','yearly','every_n_weeks','every_n_months') | NN |
| interval_value | SMALLINT UNSIGNED | NULL (برای every_n_*) |
| day_of_week | TINYINT UNSIGNED | NULL (0=شنبه..6=جمعه) |
| day_of_month | TINYINT UNSIGNED | NULL (روز ماه شمسی) |
| jalali_month | TINYINT UNSIGNED | NULL (برای سالانه) |
| time_of_day | TIME | NN |
| duration_minutes | SMALLINT UNSIGNED | NN |
| start_date | DATE | NN (شمسی-مبنا ذخیره میلادی) |
| end_date | DATE | NULL |
| occurrences_limit | SMALLINT UNSIGNED | NULL |
| occurrences_created | SMALLINT UNSIGNED | NN default 0 |
| status | ENUM('active','paused','cancelled','completed') | NN default 'active', IDX |
| notes | VARCHAR(500) | NULL |
| created_by | BIGINT UNSIGNED | NULL, FK→users.id SET NULL |
| created_at, updated_at, deleted_at | DATETIME | |

## E. زمان‌بندی کلینیک و پزشک

### clinic_hours
`id`, `day_of_week TINYINT UNSIGNED NN (0=شنبه..6=جمعه)`, `start_time TIME NN`, `end_time TIME NN`, `shift_label VARCHAR(40) NULL` (صبح/عصر), `is_active TINYINT(1) NN default 1`, `created_at, updated_at`. IDX(`day_of_week`). قید منطقی: `start_time < end_time`، عدم هم‌پوشانی بازه‌ها در هر روز.

### doctor_schedules
`id`, `doctor_id BIGINT UNSIGNED NN FK→doctors.id CASCADE IDX`, `day_of_week TINYINT UNSIGNED NN`, `start_time TIME NN`, `end_time TIME NN`, `is_active TINYINT(1) NN default 1`, `effective_from DATE NULL`, `effective_to DATE NULL`, `created_at, updated_at`. IDX(`doctor_id`,`day_of_week`).

### doctor_leaves
`id`, `doctor_id BIGINT UNSIGNED NN FK→doctors.id CASCADE IDX`, `starts_at DATETIME NN`, `ends_at DATETIME NN`, `type ENUM('leave','off_day','conference','other') NN default 'leave'`, `reason VARCHAR(255) NULL`, `created_by BIGINT UNSIGNED NULL FK→users.id SET NULL`, `created_at, updated_at`. IDX(`doctor_id`,`starts_at`,`ends_at`).

### holidays
`id`, `date DATE NN`, `name VARCHAR(120) NN`, `type ENUM('official','custom','emergency') NN default 'official'`, `is_recurring_annually TINYINT(1) NN default 0`, `description VARCHAR(255) NULL`, `created_by BIGINT UNSIGNED NULL FK→users.id SET NULL`, `created_at, updated_at`. U(`date`,`type`).

### schedule_exceptions
`id`, `scope ENUM('clinic','doctor') NN`, `scope_id BIGINT UNSIGNED NULL` (doctor_id اگر doctor), `date DATE NN IDX`, `is_closed TINYINT(1) NN default 1`, `start_time TIME NULL`, `end_time TIME NULL`, `reason VARCHAR(255) NULL`, `created_by BIGINT UNSIGNED NULL FK→users.id SET NULL`, `created_at, updated_at`. IDX(`scope`,`scope_id`,`date`).

## F. پرونده پزشکی

### visits
| ستون | نوع | قید |
|---|---|---|
| id | PK | |
| pet_id | BIGINT UNSIGNED | NN, FK→pets.id RESTRICT, IDX |
| doctor_id | BIGINT UNSIGNED | NN, FK→doctors.id RESTRICT, IDX |
| appointment_id | BIGINT UNSIGNED | NULL, U, FK→appointments.id SET NULL |
| visit_date | DATETIME | NN, IDX |
| chief_complaint | TEXT | NULL |
| diagnosis_summary | TEXT | NULL |
| notes | TEXT | NULL |
| recommendations | TEXT | NULL |
| next_visit_date | DATE | NULL |
| status | ENUM('draft','completed') | NN default 'draft', IDX |
| completed_at | DATETIME | NULL |
| created_by | BIGINT UNSIGNED | NULL, FK→users.id SET NULL |
| created_at, updated_at | DATETIME | NN |
| deleted_at | DATETIME | NULL |

### medical_record_entries (ورودی‌های عمومی پرونده)
`id`, `pet_id BIGINT UNSIGNED NN FK→pets.id CASCADE IDX`, `visit_id BIGINT UNSIGNED NULL FK→visits.id SET NULL IDX`, `doctor_id BIGINT UNSIGNED NULL FK→doctors.id SET NULL`, `entry_type ENUM('note','procedure','recommendation','observation','other') NN`, `title VARCHAR(150) NULL`, `body TEXT NN`, `recorded_at DATETIME NN`, `created_by BIGINT UNSIGNED NULL FK→users.id SET NULL`, `created_at, updated_at`, `deleted_at NULL`.

### diseases
`id`, `pet_id BIGINT UNSIGNED NN FK→pets.id CASCADE IDX`, `visit_id BIGINT UNSIGNED NULL FK→visits.id SET NULL`, `doctor_id BIGINT UNSIGNED NULL FK→doctors.id SET NULL`, `name VARCHAR(150) NN`, `diagnosed_at DATE NN`, `status ENUM('active','chronic','resolved') NN default 'active'`, `severity ENUM('mild','moderate','severe') NULL`, `notes TEXT NULL`, `resolved_at DATE NULL`, `created_by BIGINT UNSIGNED NULL FK→users.id SET NULL`, `created_at, updated_at`, `deleted_at NULL`.

### allergies
`id`, `pet_id BIGINT UNSIGNED NN FK→pets.id CASCADE IDX`, `visit_id BIGINT UNSIGNED NULL FK→visits.id SET NULL`, `doctor_id BIGINT UNSIGNED NULL FK→doctors.id SET NULL`, `allergen VARCHAR(150) NN`, `reaction VARCHAR(255) NULL`, `severity ENUM('mild','moderate','severe') NULL`, `noted_at DATE NN`, `notes TEXT NULL`, `created_by BIGINT UNSIGNED NULL FK→users.id SET NULL`, `created_at, updated_at`, `deleted_at NULL`.

### vaccinations
`id`, `pet_id BIGINT UNSIGNED NN FK→pets.id CASCADE IDX`, `visit_id BIGINT UNSIGNED NULL FK→visits.id SET NULL`, `doctor_id BIGINT UNSIGNED NULL FK→doctors.id SET NULL`, `vaccine_name VARCHAR(150) NN`, `administered_at DATE NN`, `next_due_date DATE NULL IDX`, `batch_number VARCHAR(80) NULL`, `notes TEXT NULL`, `created_by BIGINT UNSIGNED NULL FK→users.id SET NULL`, `created_at, updated_at`, `deleted_at NULL`.

### medical_record_revisions
`id`, `subject_type VARCHAR(60) NN` (کلاس/جدول هدف)، `subject_id BIGINT UNSIGNED NN`, `changed_by BIGINT UNSIGNED NULL FK→users.id SET NULL`, `changed_fields JSON NN`, `previous_values JSON NULL`, `reason VARCHAR(500) NULL`, `created_at DATETIME NN`. IDX(`subject_type`,`subject_id`).

## G. پیکربندی، فایل، اعلان، تغییرات

### settings
`id`, `group_key VARCHAR(60) NN IDX`, `key VARCHAR(120) NN U`, `value TEXT NULL`, `value_type ENUM('string','int','bool','json','secret') NN default 'string'`, `is_encrypted TINYINT(1) NN default 0`, `updated_by BIGINT UNSIGNED NULL FK→users.id SET NULL`, `created_at, updated_at`.

### uploaded_files
`id`, `owner_type VARCHAR(60) NULL`, `owner_id BIGINT UNSIGNED NULL`, `disk VARCHAR(30) NN default 'private'`, `path VARCHAR(500) NN`, `original_name VARCHAR(255) NN`, `mime VARCHAR(120) NN`, `size_bytes BIGINT UNSIGNED NN`, `checksum_sha256 CHAR(64) NULL`, `uploaded_by BIGINT UNSIGNED NULL FK→users.id SET NULL`, `created_at, updated_at`, `deleted_at NULL`. IDX(`owner_type`,`owner_id`).

### change_histories
`id`, `subject_type VARCHAR(60) NN`, `subject_id BIGINT UNSIGNED NN`, `changed_by BIGINT UNSIGNED NULL FK→users.id SET NULL`, `changed_fields JSON NN`, `previous_values JSON NULL`, `created_at DATETIME NN`. IDX(`subject_type`,`subject_id`).

### notifications
`id`, `user_id BIGINT UNSIGNED NN FK→users.id CASCADE IDX`, `type VARCHAR(60) NN`, `title VARCHAR(200) NN`, `body VARCHAR(1000) NULL`, `data JSON NULL`, `read_at DATETIME NULL`, `created_at, updated_at`.

## H. مانیتورینگ و پشتیبان

### activity_logs
| ستون | نوع | قید |
|---|---|---|
| id | BIGINT UNSIGNED | PK |
| category | ENUM('activity','authentication','audit','system','error','booking','backup') | NN, IDX |
| event | VARCHAR(100) | NN, IDX (مثل `booking.confirmed`) |
| module | VARCHAR(40) | NN, IDX |
| actor_id | BIGINT UNSIGNED | NULL, FK→users.id SET NULL, IDX |
| actor_role | VARCHAR(20) | NULL |
| subject_type | VARCHAR(60) | NULL |
| subject_id | BIGINT UNSIGNED | NULL, IDX |
| description | VARCHAR(500) | NULL |
| old_values | JSON | NULL |
| new_values | JSON | NULL |
| ip_address | VARCHAR(45) | NULL |
| user_agent | VARCHAR(255) | NULL |
| status | ENUM('success','failure') | NN default 'success' |
| created_at | DATETIME | NN, IDX |

IDX(`category`,`created_at`)، (`actor_id`,`created_at`)، (`subject_type`,`subject_id`).

### error_logs
`id`, `level VARCHAR(20) NN`, `message VARCHAR(500) NN`, `exception_class VARCHAR(190) NULL`, `file VARCHAR(255) NULL`, `line INT UNSIGNED NULL`, `context JSON NULL (ماسک‌شده)`, `user_id BIGINT UNSIGNED NULL FK→users.id SET NULL`, `url VARCHAR(500) NULL`, `ip_address VARCHAR(45) NULL`, `created_at DATETIME NN IDX`.

### backup_records
`id`, `filename VARCHAR(255) NN U`, `disk_path VARCHAR(500) NN`, `type ENUM('manual','daily','weekly','monthly') NN`, `includes_files TINYINT(1) NN default 0`, `size_bytes BIGINT UNSIGNED NULL`, `checksum_sha256 CHAR(64) NULL`, `is_encrypted TINYINT(1) NN default 0`, `encryption_algo VARCHAR(30) NULL`, `status ENUM('pending','running','completed','failed') NN default 'pending', IDX`, `error_message VARCHAR(500) NULL`, `remote_target VARCHAR(30) NULL` (telegram/bale), `remote_status ENUM('not_sent','sent','failed') NN default 'not_sent'`, `remote_sent_at DATETIME NULL`, `restored_at DATETIME NULL`, `restored_by BIGINT UNSIGNED NULL FK→users.id SET NULL`, `created_by BIGINT UNSIGNED NULL FK→users.id SET NULL`, `started_at DATETIME NULL`, `finished_at DATETIME NULL`, `created_at, updated_at`.

### schedule_runs
`id`, `job_key VARCHAR(80) NN IDX`, `status ENUM('running','completed','failed') NN`, `summary VARCHAR(500) NULL`, `started_at DATETIME NN`, `finished_at DATETIME NULL`, `created_at`.

### jobs (Laravel database queue — اختیاری)
`id BIGINT UNSIGNED PK`, `queue VARCHAR(255) NN IDX`, `payload LONGTEXT NN`, `attempts TINYINT UNSIGNED NN`, `reserved_at INT UNSIGNED NULL`, `available_at INT UNSIGNED NN`, `created_at INT UNSIGNED NN`.
