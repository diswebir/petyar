# DATABASE SCHEMA — طرح جداول

نسخه: 1.0 (PLAN) — تاریخ: 2026-12-15  
> این سند مشخصات طراحی جداول را در PLAN ثبت می‌کند. DDL اجرایی در مایگریشن‌های فاز P04 به بعد نوشته می‌شود. قواعد کلی: `DATABASE_RULES.md` — ایندکس‌ها: `INDEX_STRATEGY.md` — مایگریشن: `MIGRATION_STRATEGY.md`.

قواعد عمومی همه جداول: موتور InnoDB، مجموعه‌کاراکتر `utf8mb4` / collation `utf8mb4_unicode_ci`، PK `id BIGINT UNSIGNED AUTO_INCREMENT`، `created_at DATETIME NOT NULL` (UTC)، `updated_at DATETIME NULL` (UTC؛ در جداول append-only فقط `created_at`). همه ستون‌های لحظه‌ای (`*_at`) **UTC** هستند؛ `DATE`ها میلادی با معنای روز محلی `Asia/Tehran`؛ `TIME`ها محلی (A-16، `DATABASE_RULES.md` §1).

---

## A. Identity & Access

### A1. `roles`
هدف: نقش‌های سیستم (admin, doctor, customer).
| ستون | نوع | Null | Default | توضیح |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | N | AI | PK |
| name | VARCHAR(32) | N | — | یکتا (admin/doctor/customer) |
| title_fa | VARCHAR(64) | N | — | عنوان فارسی |
| is_system | TINYINT(1) | N | 1 | نقش سیستمی قابل حذف نیست |
| created_at | DATETIME | N | — | |
قیود: `UNIQUE(name)`. روابط: 1:N با `users`، 1:N با `role_permissions`. حذف: RESTRICT.

### A2. `permissions`
هدف: مجوزهای اتمیک (`customers.view` و ...).
| ستون | نوع | Null | Default | توضیح |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | N | AI | PK |
| key | VARCHAR(80) | N | — | یکتا |
| module | VARCHAR(40) | N | — | ماژول مالک |
| description_fa | VARCHAR(160) | N | — | توضیح فارسی |
| created_at | DATETIME | N | — | |
قیود: `UNIQUE(key)`. روابط: 1:N با `role_permissions`.

### A3. `role_permissions`
هدف: اتصال نقش-مجوز.
| ستون | نوع | Null | Default | توضیح |
|---|---|---|---|---|
| role_id | BIGINT UNSIGNED | N | — | FK roles.id |
| permission_id | BIGINT UNSIGNED | N | — | FK permissions.id |
| created_at | DATETIME | N | — | |
قیود: `PRIMARY KEY(role_id, permission_id)`. حذف: CASCADE (برای هر دو FK).

### A4. `users`
هدف: حساب‌های ورود (مدیر، پزشک، مشتری).
| ستون | نوع | Null | Default | توضیح |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | N | AI | PK |
| role_id | BIGINT UNSIGNED | N | — | FK roles.id |
| username | VARCHAR(50) | N | — | یکتا |
| mobile | VARCHAR(15) | Y | NULL | یکتا در صورت وجود؛ فرمت 09xxxxxxxxx |
| email | VARCHAR(120) | Y | NULL | یکتا در صورت وجود |
| full_name | VARCHAR(120) | N | — | نام کامل |
| password_hash | VARCHAR(255) | N | — | Argon2id/bcrypt |
| status | ENUM('active','inactive','locked') | N | 'active' | وضعیت حساب |
| failed_attempts | TINYINT UNSIGNED | N | 0 | شمارش ناموفق |
| locked_until | DATETIME | Y | NULL | قفل موقت |
| last_login_at | DATETIME | Y | NULL | |
| must_change_password | TINYINT(1) | N | 0 | برای حساب‌های ساخته‌شده توسط مدیر |
| created_by | BIGINT UNSIGNED | Y | NULL | FK users.id |
| created_at | DATETIME | N | — | |
| updated_at | DATETIME | Y | NULL | |
قیود: `UNIQUE(username)`, `UNIQUE(mobile)`, `UNIQUE(email)`. حذف: RESTRICT (فقط غیرفعال‌سازی). ایندکس: `(role_id, status)`.

### A5. `doctor_profiles`
هدف: اطلاعات حرفه‌ای پزشک.
| ستون | نوع | Null | Default | توضیح |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | N | AI | PK |
| user_id | BIGINT UNSIGNED | N | — | FK users.id، یکتا |
| specialty | VARCHAR(120) | Y | NULL | تخصص |
| license_no | VARCHAR(60) | Y | NULL | شماره پروانه |
| bio | TEXT | Y | NULL | بیوگرافی |
| default_visit_duration_min | SMALLINT UNSIGNED | N | 30 | ۵..۱۲۰ |
| default_buffer_min | SMALLINT UNSIGNED | N | 10 | ۰..۶۰ |
| lunch_break_start | TIME | Y | NULL | استراحت میان‌روز (اختیاری) |
| lunch_break_end | TIME | Y | NULL | |
| is_active | TINYINT(1) | N | 1 | فعال برای رزرو |
| created_at / updated_at | DATETIME | | | |
قیود: `UNIQUE(user_id)`, `CHECK(default_visit_duration_min BETWEEN 5 AND 120)`, `CHECK(default_buffer_min BETWEEN 0 AND 60)`. حذف: RESTRICT.

---

## B. CRM

### B1. `customers`
هدف: پرونده مشتری.
| ستون | نوع | Null | Default | توضیح |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | N | AI | PK |
| customer_code | VARCHAR(20) | N | — | کد یکتای داخلی (غیرقابل تغییر) |
| full_name | VARCHAR(120) | N | — | |
| mobile | VARCHAR(15) | N | — | |
| phone | VARCHAR(20) | Y | NULL | تلفن ثابت |
| email | VARCHAR(120) | Y | NULL | |
| gender | ENUM('male','female','other') | Y | NULL | |
| birth_date | DATE | Y | NULL | میلادی |
| address | VARCHAR(255) | Y | NULL | |
| notes | TEXT | Y | NULL | توضیحات مدیریتی |
| status | ENUM('active','inactive','archived') | N | 'active' | |
| archived_at | DATETIME | Y | NULL | |
| mobile_active | VARCHAR(15) GENERATED ALWAYS AS (IF(status <> 'archived', mobile, NULL)) STORED | Y | — | برای UNIQUE جزئی |
| created_by | BIGINT UNSIGNED | Y | NULL | FK users.id |
| created_at / updated_at | DATETIME | | | |
قیود: `UNIQUE(customer_code)`, `UNIQUE(mobile_active)` (در MariaDB با ستون تولیدشده/Persistent؛ در MySQL 8 با UNIQUE روی ستون تولیدشده). ایندکس: `(status)`, `(full_name)`, `(mobile)`. حذف: RESTRICT.

### B2. `customer_history`
هدف: تاریخچه تغییرات فیلدهای مشتری.
| ستون | نوع | Null | Default | توضیح |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | N | AI | PK |
| customer_id | BIGINT UNSIGNED | N | — | FK customers.id |
| changed_by | BIGINT UNSIGNED | N | — | FK users.id |
| field_name | VARCHAR(60) | N | — | نام فیلد |
| old_value | TEXT | Y | NULL | مقدار قبلی (ماسک‌شده در صورت حساس) |
| new_value | TEXT | Y | NULL | مقدار جدید |
| created_at | DATETIME | N | — | |
حذف: CASCADE (با حذف سخت مشتری که رخ نمی‌دهد). ایندکس: `(customer_id, created_at)`.

### B3. `doctor_assignments`
هدف: اختصاص و تاریخچه پزشک اصلی مشتری.
| ستون | نوع | Null | Default | توضیح |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | N | AI | PK |
| customer_id | BIGINT UNSIGNED | N | — | FK customers.id |
| doctor_id | BIGINT UNSIGNED | N | — | FK doctor_profiles.id |
| is_primary | TINYINT(1) | N | 1 | پزشک اصلی |
| assigned_by | BIGINT UNSIGNED | N | — | FK users.id |
| assigned_at | DATETIME | N | — | |
| unassigned_at | DATETIME | Y | NULL | پایان انتساب |
| active_primary_key | VARCHAR(40) GENERATED ALWAYS AS (IF(is_primary=1 AND unassigned_at IS NULL, CONCAT(customer_id,':',doctor_id), NULL)) STORED | Y | — | یکتایی پزشک اصلی فعال |
| created_at / updated_at | DATETIME | | | |
قیود: `UNIQUE(active_primary_key)`, ایندکس `(customer_id, unassigned_at)`, `(doctor_id, unassigned_at)`. حذف: RESTRICT.

---

## C. Pets

### C1. `pet_types`
| ستون | نوع | Null | Default | توضیح |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | N | AI | PK |
| name | VARCHAR(60) | N | — | یکتا (سگ، گربه، ...) |
| slug | VARCHAR(60) | N | — | یکتا |
| is_active | TINYINT(1) | N | 1 | |
| sort_order | SMALLINT | N | 0 | |
| created_at / updated_at | DATETIME | | | |
قیود: `UNIQUE(name)`, `UNIQUE(slug)`.

### C2. `species`
| ستون | نوع | Null | Default | توضیح |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | N | AI | PK |
| pet_type_id | BIGINT UNSIGNED | N | — | FK pet_types.id |
| name | VARCHAR(60) | N | — | یکتا در نوع |
| is_active | TINYINT(1) | N | 1 | |
| created_at / updated_at | DATETIME | | | |
قیود: `UNIQUE(pet_type_id, name)`. حذف: RESTRICT.

### C3. `breeds`
| ستون | نوع | Null | Default | توضیح |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | N | AI | PK |
| species_id | BIGINT UNSIGNED | N | — | FK species.id |
| name | VARCHAR(80) | N | — | یکتا در گونه |
| is_active | TINYINT(1) | N | 1 | |
| created_at / updated_at | DATETIME | | | |
قیود: `UNIQUE(species_id, name)`. حذف: RESTRICT.

### C4. `pets`
| ستون | نوع | Null | Default | توضیح |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | N | AI | PK |
| pet_code | VARCHAR(20) | N | — | کد یکتا |
| customer_id | BIGINT UNSIGNED | N | — | FK customers.id |
| name | VARCHAR(60) | N | — | |
| pet_type_id | BIGINT UNSIGNED | N | — | FK pet_types.id |
| species_id | BIGINT UNSIGNED | Y | NULL | FK species.id |
| breed_id | BIGINT UNSIGNED | Y | NULL | FK breeds.id |
| gender | ENUM('male','female','unknown') | N | 'unknown' | |
| birth_date | DATE | Y | NULL | میلادی |
| weight_kg | DECIMAL(5,2) | Y | NULL | 0.01..500 |
| color | VARCHAR(60) | Y | NULL | |
| microchip_no | VARCHAR(40) | Y | NULL | |
| passport_no | VARCHAR(40) | Y | NULL | شماره شناسنامه (خلاصه؛ جدول شناسنامه جزئیات دارد) |
| allergies_summary | VARCHAR(255) | Y | NULL | خلاصه؛ جزئیات در pet_allergies |
| notes | TEXT | Y | NULL | |
| visit_status | ENUM('unvisited','visited') | N | 'unvisited' | فقط توسط PetVisitStatusService |
| first_visit_at | DATETIME | Y | NULL | |
| status | ENUM('active','archived') | N | 'active' | |
| created_by | BIGINT UNSIGNED | Y | NULL | FK users.id |
| created_at / updated_at | DATETIME | | | |
قیود: `UNIQUE(pet_code)`, `CHECK(weight_kg IS NULL OR (weight_kg > 0 AND weight_kg <= 500))`, `CHECK(birth_date IS NULL OR birth_date <= CURRENT_DATE)` (اعتبارسنجی سرویس + CHECK در صورت پشتیبانی). ایندکس: `(customer_id, visit_status)`, `(pet_type_id)`, `(species_id)`, `(breed_id)`, `(created_at)`. حذف: RESTRICT (از customer).

### C5. `pet_photos`
| ستون | نوع | Null | Default | توضیح |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | N | AI | PK |
| pet_id | BIGINT UNSIGNED | N | — | FK pets.id |
| file_id | BIGINT UNSIGNED | N | — | FK uploaded_files.id |
| is_primary | TINYINT(1) | N | 0 | |
| created_at | DATETIME | N | — | |
حذف: CASCADE (از pet). ایندکس: `(pet_id, is_primary)`.

### C6. `pet_identities`
| ستون | نوع | Null | Default | توضیح |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | N | AI | PK |
| pet_id | BIGINT UNSIGNED | N | — | FK pets.id، یکتا |
| passport_no | VARCHAR(40) | N | — | |
| issue_date | DATE | Y | NULL | |
| document_file_id | BIGINT UNSIGNED | Y | NULL | FK uploaded_files.id |
| notes | TEXT | Y | NULL | |
| created_at / updated_at | DATETIME | | | |
قیود: `UNIQUE(pet_id)`. حذف: CASCADE.

### C7. `pet_insurances`
| ستون | نوع | Null | Default | توضیح |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | N | AI | PK |
| pet_id | BIGINT UNSIGNED | N | — | FK pets.id |
| policy_no | VARCHAR(60) | N | — | |
| company | VARCHAR(120) | N | — | |
| insurance_type | VARCHAR(80) | Y | NULL | |
| start_date | DATE | N | — | |
| end_date | DATE | N | — | >= start_date |
| notes | TEXT | Y | NULL | |
| file_id | BIGINT UNSIGNED | Y | NULL | FK uploaded_files.id |
| created_at / updated_at | DATETIME | | | |
قیود: `CHECK(end_date >= start_date)`, ایندکس `(pet_id, end_date)`, `(end_date)`. حذف: CASCADE. وضعیت اعتبار محاسبه می‌شود (نه ستون ذخیره‌شده).

### C8. `pet_allergies` (کمکی)
| ستون | نوع | Null | Default | توضیح |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | N | AI | PK |
| pet_id | BIGINT UNSIGNED | N | — | FK pets.id |
| allergen | VARCHAR(120) | N | — | |
| severity | ENUM('mild','moderate','severe') | N | 'mild' | |
| notes | TEXT | Y | NULL | |
| recorded_by | BIGINT UNSIGNED | N | — | FK users.id |
| created_at | DATETIME | N | — | |
حذف: CASCADE از pet. ایندکس `(pet_id)`.

---

## D. Scheduling

### D1. `clinic_schedules`
| ستون | نوع | Null | Default | توضیح |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | N | AI | PK |
| day_of_week | TINYINT UNSIGNED | N | — | 0=شنبه ... 6=جمعه |
| label | VARCHAR(40) | Y | NULL | صبح/عصر |
| start_time | TIME | N | — | |
| end_time | TIME | N | — | |
| is_active | TINYINT(1) | N | 1 | |
| created_at / updated_at | DATETIME | | | |
قیود: `CHECK(day_of_week BETWEEN 0 AND 6)`, `CHECK(start_time < end_time)`. ایندکس `(day_of_week, is_active)`. عدم هم‌پوشانی در سرویس کنترل می‌شود.

### D2. `doctor_schedules`
| ستون | نوع | Null | Default | توضیح |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | N | AI | PK |
| doctor_id | BIGINT UNSIGNED | N | — | FK doctor_profiles.id |
| day_of_week | TINYINT UNSIGNED | N | — | 0..6 |
| start_time | TIME | N | — | |
| end_time | TIME | N | — | |
| is_active | TINYINT(1) | N | 1 | |
| created_at / updated_at | DATETIME | | | |
قیود: `CHECK(day_of_week BETWEEN 0 AND 6)`, `CHECK(start_time < end_time)`, ایندکس `(doctor_id, day_of_week, is_active)`. حذف: CASCADE از doctor_profile.

### D3. `doctor_leaves`
| ستون | نوع | Null | Default | توضیح |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | N | AI | PK |
| doctor_id | BIGINT UNSIGNED | N | — | FK doctor_profiles.id |
| start_at | DATETIME | N | — | |
| end_at | DATETIME | N | — | >= start_at |
| reason | VARCHAR(255) | Y | NULL | |
| status | ENUM('approved','pending','cancelled') | N | 'approved' | |
| created_by | BIGINT UNSIGNED | N | — | FK users.id |
| created_at / updated_at | DATETIME | | | |
قیود: `CHECK(end_at >= start_at)`, ایندکس `(doctor_id, start_at, end_at)`. حذف: CASCADE.

### D4. `holidays`
| ستون | نوع | Null | Default | توضیح |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | N | AI | PK |
| holiday_date | DATE | N | — | میلادی |
| title | VARCHAR(120) | N | — | |
| type | ENUM('official','custom','emergency') | N | 'custom' | |
| is_closed | TINYINT(1) | N | 1 | بستن کلینیک آن روز |
| created_by | BIGINT UNSIGNED | Y | NULL | FK users.id |
| created_at / updated_at | DATETIME | | | |
قیود: `UNIQUE(holiday_date)` (یک رکورد مؤثر برای هر روز)، ایندکس `(holiday_date, is_closed)`.

---

## E. Booking

### E1. `recurring_appointments`
| ستون | نوع | Null | Default | توضیح |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | N | AI | PK |
| customer_id | BIGINT UNSIGNED | N | — | FK customers.id |
| pet_id | BIGINT UNSIGNED | N | — | FK pets.id |
| doctor_id | BIGINT UNSIGNED | N | — | FK doctor_profiles.id |
| frequency | ENUM('weekly','monthly','yearly','every_n_weeks','every_n_months','custom') | N | — | |
| interval_count | SMALLINT UNSIGNED | N | 1 | برای every_n_* |
| start_date | DATE | N | — | شمسی مبنا |
| start_time | TIME | N | — | |
| end_date | DATE | Y | NULL | |
| max_occurrences | SMALLINT UNSIGNED | Y | NULL | ≤ 24 |
| visit_type | VARCHAR(60) | Y | NULL | |
| notes | TEXT | Y | NULL | |
| conflict_policy | ENUM('shift','skip','fail') | N | 'shift' | سیاست برخورد (A-12) |
| status | ENUM('active','paused','cancelled') | N | 'active' | |
| created_by | BIGINT UNSIGNED | N | — | FK users.id |
| created_at / updated_at | DATETIME | | | |
قیود: `CHECK(max_occurrences IS NULL OR max_occurrences BETWEEN 1 AND 24)`, ایندکس `(customer_id)`, `(doctor_id, status)`.

### E2. `appointments`
| ستون | نوع | Null | Default | توضیح |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | N | AI | PK |
| code | VARCHAR(24) | N | — | کد یکتای نوبت |
| customer_id | BIGINT UNSIGNED | N | — | FK customers.id |
| pet_id | BIGINT UNSIGNED | N | — | FK pets.id |
| doctor_id | BIGINT UNSIGNED | N | — | FK doctor_profiles.id |
| appointment_date | DATE | N | — | میلادی؛ **تاریخ محلی `Asia/Tehran` روز نوبت** (برابر `DATE(CONVERT_TZ(start_at, '+00:00', '+03:30'))`؛ محاسبه در Service؛ برای ایندکس‌گذاری و تقویم روزانه) |
| start_at | DATETIME | N | — | میلادی |
| end_at | DATETIME | N | — | start + duration |
| duration_min | SMALLINT UNSIGNED | N | — | اسنپ‌شات |
| buffer_min | SMALLINT UNSIGNED | N | — | اسنپ‌شات |
| effective_end_at | DATETIME | N | — | end_at + buffer |
| visit_type | VARCHAR(60) | Y | NULL | نوع مراجعه |
| status | ENUM('pending','confirmed','in_progress','completed','cancelled','rejected','no_show','expired') | N | 'pending' | |
| notes | TEXT | Y | NULL | |
| created_by | BIGINT UNSIGNED | Y | NULL | FK users.id (اگر ثبت توسط کاربر) |
| created_by_role | ENUM('admin','doctor','customer') | N | — | ثبت‌کننده |
| cancelled_by | BIGINT UNSIGNED | Y | NULL | FK users.id |
| cancelled_at | DATETIME | Y | NULL | |
| cancel_reason | VARCHAR(255) | Y | NULL | |
| recurring_id | BIGINT UNSIGNED | Y | NULL | FK recurring_appointments.id |
| active_flag | TINYINT GENERATED ALWAYS AS (IF(status IN ('pending','confirmed','in_progress'), 1, NULL)) STORED | Y | — | برای قید یکتایی فعال |
| created_at / updated_at | DATETIME | | | |
قیود: `UNIQUE(code)`, `UNIQUE(doctor_id, start_at, active_flag)` (نام `uq_appointments_active_slot`), `CHECK(start_at < end_at)`, `CHECK(end_at <= effective_end_at)`؛ قاعده `appointment_date = تاریخ محلی Asia/Tehranِ start_at` در Service اعمال می‌شود و CHECK ندارد (توابع منطقه‌زمانی در CHECK قابل اتکا نیستند؛ تست TEST-BOOK-007).  
ایندکس‌ها: `(doctor_id, appointment_date, status)`, `(customer_id, start_at)`, `(status, start_at)`, `(pet_id, start_at)`, `(recurring_id)`.  
حذف: RESTRICT از customer/pet/doctor.

> **نکته فنی مهم (ADR-006):** قید `UNIQUE(doctor_id, start_at, active_flag)` فقط هم‌زمانی با **شروع یکسان** را در سطح DB می‌گیرد؛ هم‌پوشانی با `start_at` متفاوت (مثلاً نوبت بلندتر یا buffer) توسط **قفل تراکنشی روز** و بازخوانی هم‌پوشانی در `BookingService` تضمین می‌شود. با فعال بودن قفل روز و بررسی `[start_at, effective_end_at)` این ترکیب دو لایه کامل است.

### E3. `appointment_history`
| ستون | نوع | Null | Default | توضیح |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | N | AI | PK |
| appointment_id | BIGINT UNSIGNED | N | — | FK appointments.id |
| from_status | ENUM(همان) | Y | NULL | برای ایجاد اولیه NULL |
| to_status | ENUM(همان) | N | — | |
| changed_by | BIGINT UNSIGNED | Y | NULL | FK users.id (NULL برای سیستم) |
| changed_by_role | ENUM('admin','doctor','customer','system') | N | — | |
| reason | VARCHAR(255) | Y | NULL | |
| created_at | DATETIME | N | — | |
حذف: CASCADE. ایندکس `(appointment_id, created_at)`.

### E4. `slot_locks` (قفل فنی)
| ستون | نوع | Null | Default | توضیح |
|---|---|---|---|---|
| doctor_id | BIGINT UNSIGNED | N | — | FK doctor_profiles.id |
| lock_date | DATE | N | — | |
| created_at | DATETIME | N | — | |
قیود: `PRIMARY KEY(doctor_id, lock_date)`. استفاده: `INSERT ... ON DUPLICATE KEY UPDATE doctor_id=doctor_id` سپس `SELECT ... FOR UPDATE` در ابتدای تراکنش رزرو. حذف: CASCADE از doctor.

---

## F. Medical

### F1. `medical_records`
| ستون | نوع | Null | Default | توضیح |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | N | AI | PK |
| pet_id | BIGINT UNSIGNED | N | — | FK pets.id، یکتا |
| created_at | DATETIME | N | — | |
قیود: `UNIQUE(pet_id)`. حذف: RESTRICT.

### F2. `visits`
| ستون | نوع | Null | Default | توضیح |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | N | AI | PK |
| appointment_id | BIGINT UNSIGNED | Y | NULL | FK appointments.id، یکتا |
| pet_id | BIGINT UNSIGNED | N | — | FK pets.id |
| doctor_id | BIGINT UNSIGNED | N | — | FK doctor_profiles.id |
| visit_date | DATETIME | N | — | |
| chief_complaint | TEXT | Y | NULL | |
| diagnosis_summary | TEXT | Y | NULL | |
| treatment_summary | TEXT | Y | NULL | |
| next_visit_date | DATE | Y | NULL | |
| is_direct | TINYINT(1) | N | 0 | ثبت بدون نوبت (در صورت مجاز بودن) |
| recorded_by | BIGINT UNSIGNED | N | — | FK users.id |
| created_at | DATETIME | N | — | (append-only؛ بدون updated_at) |
قیود: `UNIQUE(appointment_id)` (چند NULL مجاز است)، ایندکس `(pet_id, visit_date)`, `(doctor_id, visit_date)`. حذف: RESTRICT.

### F3. `medical_entries`
| ستون | نوع | Null | Default | توضیح |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | N | AI | PK |
| medical_record_id | BIGINT UNSIGNED | N | — | FK medical_records.id |
| visit_id | BIGINT UNSIGNED | Y | NULL | FK visits.id |
| type | ENUM('note','disease','allergy','vaccination','procedure','recommendation','measurement') | N | — | |
| title | VARCHAR(160) | Y | NULL | |
| body | TEXT | Y | NULL | |
| data_json | JSON | Y | NULL | داده ساخت‌یافته (دوز، وزن، ...) |
| is_internal | TINYINT(1) | N | 0 | یادداشت داخلی پزشک (پنهان از مشتری) |
| recorded_by | BIGINT UNSIGNED | N | — | FK users.id |
| recorded_at | DATETIME | N | — | |
قیود: ایندکس `(medical_record_id, recorded_at)`, `(visit_id)`, `(type)`. حذف: RESTRICT (append-only).

### F4. `diseases`
| ستون | نوع | Null | Default | توضیح |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | N | AI | PK |
| name | VARCHAR(120) | N | — | |
| species_id | BIGINT UNSIGNED | Y | NULL | FK species.id (اختیاری) |
| is_active | TINYINT(1) | N | 1 | |
| created_at / updated_at | DATETIME | | | |
قیود: `UNIQUE(name, species_id)`.

### F5. `vaccination_records`
| ستون | نوع | Null | Default | توضیح |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | N | AI | PK |
| pet_id | BIGINT UNSIGNED | N | — | FK pets.id |
| visit_id | BIGINT UNSIGNED | Y | NULL | FK visits.id |
| vaccine_name | VARCHAR(120) | N | — | |
| dose_no | TINYINT UNSIGNED | Y | NULL | |
| administered_at | DATE | N | — | |
| next_due_date | DATE | Y | NULL | |
| batch_no | VARCHAR(60) | Y | NULL | |
| recorded_by | BIGINT UNSIGNED | N | — | FK users.id |
| created_at | DATETIME | N | — | |
قیود: `CHECK(administered_at <= CURRENT_DATE)` (سرویس + CHECK)، ایندکس `(pet_id, administered_at)`, `(next_due_date)`. حذف: RESTRICT از pet.

### F6. `pet_documents`
| ستون | نوع | Null | Default | توضیح |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | N | AI | PK |
| pet_id | BIGINT UNSIGNED | N | — | FK pets.id |
| visit_id | BIGINT UNSIGNED | Y | NULL | FK visits.id |
| file_id | BIGINT UNSIGNED | N | — | FK uploaded_files.id |
| title | VARCHAR(160) | N | — | |
| doc_type | ENUM('lab','imaging','prescription','certificate','insurance','other') | N | 'other' | |
| is_public_to_customer | TINYINT(1) | N | 0 | نمایش به مشتری |
| uploaded_by | BIGINT UNSIGNED | N | — | FK users.id |
| created_at | DATETIME | N | — | |
ایندکس `(pet_id, created_at)`. حذف: RESTRICT.

---

## G. Settings, Files, Audit, Backup, Infra

### G1. `settings`
| ستون | نوع | Null | Default | توضیح |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | N | AI | PK |
| group_key | VARCHAR(60) | N | — | دسته (general, booking, ...) |
| key | VARCHAR(100) | N | — | یکتا |
| value_json | JSON | Y | NULL | مقدار (با نوع) |
| type | ENUM('string','int','bool','json','time','color','enum','text') | N | 'string' | |
| updated_by | BIGINT UNSIGNED | Y | NULL | FK users.id |
| updated_at | DATETIME | Y | NULL | |
| created_at | DATETIME | N | — | |
قیود: `UNIQUE(key)`, ایندکس `(group_key)`.

### G2. `uploaded_files`
| ستون | نوع | Null | Default | توضیح |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | N | AI | PK |
| disk_path | VARCHAR(255) | N | — | مسیر نسبی در storage |
| original_name | VARCHAR(160) | Y | NULL | نام اصلی (فقط نمایش/لاگ) |
| mime_type | VARCHAR(100) | N | — | MIME واقعی |
| size_bytes | BIGINT UNSIGNED | N | — | |
| sha256 | CHAR(64) | N | — | |
| context | VARCHAR(40) | N | — | pets, documents, brand, ... |
| uploaded_by | BIGINT UNSIGNED | Y | NULL | FK users.id |
| created_at | DATETIME | N | — | |
ایندکس `(context)`, `(sha256)`.

### G3. `activity_logs`
| ستون | نوع | Null | Default | توضیح |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | N | AI | PK |
| category | ENUM('activity','auth','audit','booking','system') | N | 'activity' | دسته گزارش |
| actor_id | BIGINT UNSIGNED | Y | NULL | FK users.id |
| actor_role | ENUM('admin','doctor','customer','system','guest') | N | 'system' | |
| module | VARCHAR(40) | N | — | ماژول |
| action | VARCHAR(80) | N | — | نوع رویداد (event_type) |
| entity_type | VARCHAR(40) | Y | NULL | |
| entity_id | BIGINT UNSIGNED | Y | NULL | |
| status | ENUM('success','failure','denied') | N | 'success' | |
| ip | VARCHAR(45) | Y | NULL | |
| user_agent | VARCHAR(255) | Y | NULL | |
| meta_json | JSON | Y | NULL | اطلاعات غیرحساس |
| created_at | DATETIME | N | — | |
ایندکس‌ها: `(category, created_at)`, `(module, created_at)`, `(actor_id, created_at)`, `(entity_type, entity_id)`, `(action, created_at)`.

### G4. `error_logs`
| ستون | نوع | Null | Default | توضیح |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | N | AI | PK |
| correlation_id | CHAR(12) | N | — | شناسه همبستگی نمایشی |
| level | ENUM('warning','error','critical') | N | 'error' | |
| message | VARCHAR(500) | N | — | بدون اطلاعات حساس |
| context_json | JSON | Y | NULL | ماسک‌شده |
| file | VARCHAR(255) | Y | NULL | مسیر نسبی |
| line | INT UNSIGNED | Y | NULL | |
| url | VARCHAR(255) | Y | NULL | |
| actor_id | BIGINT UNSIGNED | Y | NULL | |
| created_at | DATETIME | N | — | |
ایندکس `(level, created_at)`, `(correlation_id)`.

### G5. `backup_records`
| ستون | نوع | Null | Default | توضیح |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | N | AI | PK |
| type | ENUM('manual','daily','weekly','monthly') | N | 'manual' | |
| status | ENUM('pending','running','completed','failed','deleted') | N | 'pending' | |
| parts_json | JSON | Y | NULL | db, uploads, settings |
| file_path | VARCHAR(255) | Y | NULL | مسیر نسبی در storage/backups |
| size_bytes | BIGINT UNSIGNED | Y | NULL | |
| sha256 | CHAR(64) | Y | NULL | |
| is_encrypted | TINYINT(1) | N | 0 | |
| started_at | DATETIME | Y | NULL | |
| finished_at | DATETIME | Y | NULL | |
| error_message | VARCHAR(255) | Y | NULL | |
| created_by | BIGINT UNSIGNED | Y | NULL | NULL برای Cron |
| created_at | DATETIME | N | — | |
ایندکس `(status, created_at)`, `(type, created_at)`.

### G6. `backup_logs`
| ستون | نوع | Null | Default | توضیح |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | N | AI | PK |
| backup_id | BIGINT UNSIGNED | Y | NULL | FK backup_records.id |
| provider | ENUM('local','telegram','bale') | N | 'local' | |
| action | ENUM('create','upload','delete','restore','purge','verify') | N | — | |
| status | ENUM('success','failed') | N | — | |
| message | VARCHAR(255) | Y | NULL | بدون توکن |
| created_at | DATETIME | N | — | |
حذف: CASCADE از backup_record. ایندکس `(backup_id, created_at)`.

### G7. `migrations`
| ستون | نوع | Null | Default | توضیح |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | N | AI | PK |
| migration | VARCHAR(160) | N | — | نام فایل/کلاس یکتا |
| batch | INT UNSIGNED | N | 1 | |
| executed_at | DATETIME | N | — | |

### G8. `notifications` (اختیاری/پایه)
| ستون | نوع | Null | Default | توضیح |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | N | AI | PK |
| user_id | BIGINT UNSIGNED | N | — | FK users.id (گیرنده) |
| type | VARCHAR(60) | N | — | appointment_reminder, vaccine_due, insurance_due, ... |
| title | VARCHAR(160) | N | — | |
| body | VARCHAR(500) | Y | NULL | |
| read_at | DATETIME | Y | NULL | |
| created_at | DATETIME | N | — | |
ایندکس `(user_id, read_at)`. حذف: CASCADE از user (در عمل کاربر حذف نمی‌شود).

---

## نماها / دسته‌های لاگ

- `auth_logs` = ردیف‌های `activity_logs` با `category='auth'`
- `booking_logs` = ردیف‌های `activity_logs` با `category='booking'`
- `audit_logs` = ردیف‌های `activity_logs` با `category='audit'`
- `system_logs` = ردیف‌های `activity_logs` با `category='system'` + `error_logs`

> به‌جای جدول‌های جداگانه برای هر نوع لاگ، از یک جدول `activity_logs` با `category` و ایندکس ترکیبی استفاده می‌شود تا از افزونگی و پیچیدگی Query جلوگیری شود (مستند در `DATABASE_RULES.md`).
