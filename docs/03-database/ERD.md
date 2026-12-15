# نمودار موجودیت-رابطه (ERD) — پتیار (Petyar)

**شناسه سند:** `DOC-DB-001` | **نسخه:** `1.0` | **تاریخ:** `2026-12-15` (`1405/09/24`)  
**موتور:** InnoDB | **Charset:** `utf8mb4` | **Collation:** `utf8mb4_unicode_ci` | **تعداد کل جداول:** `42` (`41` جدول برنامه + `migrations`)

## ۱. نمودار ERD هسته (Auth، CRM، Doctors، Pets)
```mermaid
erDiagram
    users ||--o{ user_role : has
    roles ||--o{ user_role : assigned_to
    roles ||--o{ role_permission : grants
    permissions ||--o{ role_permission : granted_by
    users ||--o{ sessions : owns
    users ||--o{ login_attempts : tracks

    users ||--o| customers : profile
    users ||--o| doctors : profile
    customers ||--o{ customer_notes : has
    customers ||--o{ doctor_customer_assignments : assigned
    doctors ||--o{ doctor_customer_assignments : handles

    pet_types ||--o{ pet_breeds : contains
    pet_types ||--o{ pets : classifies
    pet_breeds ||--o{ pets : specifies
    customers ||--o{ pets : owns
    uploaded_files ||--o{ pets : avatar

    pets ||--o| pet_passports : has
    pets ||--o{ insurance_records : covered_by
    pets ||--o{ pet_documents : attaches
    uploaded_files ||--o{ pet_documents : stores
```

## ۲. نمودار ERD زمان‌بندی، رزرواسیون و پرونده پزشکی
```mermaid
erDiagram
    doctors ||--o{ doctor_schedules : defines
    doctors ||--o{ doctor_leaves_and_exceptions : takes
    doctors ||--o{ doctor_booking_locks : serializes

    visit_types ||--o{ appointments : categorizes
    recurring_appointment_series ||--o{ appointments : generates
    customers ||--o{ appointments : books
    pets ||--o{ appointments : for_pet
    doctors ||--o{ appointments : attends
    appointments ||--o{ appointment_status_history : logs

    appointments ||--o| visits : produces
    pets ||--|| medical_records : owns
    medical_records ||--o{ medical_record_entries : contains
    visits ||--o{ medical_record_entries : links
    pets ||--o{ pet_diseases : diagnosed_with
    pets ||--o{ pet_allergies : suffers_from
    pets ||--o{ vaccination_records : receives
```

## ۳. جداول سیستمی، تنظیمات، مانیتورینگ و بکاپ
```mermaid
erDiagram
    users ||--o{ activity_logs : actor
    users ||--o{ audit_logs : actor
    users ||--o{ notifications : recipient
    users ||--o{ backup_records : triggered_by
    backup_records ||--o{ backup_deliveries : sent_via
```
جداول مستقل زیرساخت و تنظیمات: `clinic_schedules`، `holidays_and_exceptions`، `settings`، `cache`، `cache_locks`، `migrations`.

## ۴. فهرست ۴۲ جدول به تفکیک دامنه
| دامنه | تعداد | جداول |
|---|---|---|
| احراز هویت و RBAC | 7 | `users`, `roles`, `permissions`, `role_permission`, `user_role`, `sessions`, `login_attempts` |
| زیرساخت Laravel | 3 | `cache`, `cache_locks`, `migrations` |
| مشتریان و پزشکان | 4 | `customers`, `customer_notes`, `doctors`, `doctor_customer_assignments` |
| حیوانات، مدارک و بیمه | 7 | `pet_types`, `pet_breeds`, `pets`, `uploaded_files`, `pet_documents`, `pet_passports`, `insurance_records` |
| تقویم و زمان‌بندی | 4 | `clinic_schedules`, `holidays_and_exceptions`, `doctor_schedules`, `doctor_leaves_and_exceptions` |
| رزرواسیون | 5 | `doctor_booking_locks`, `visit_types`, `recurring_appointment_series`, `appointments`, `appointment_status_history` |
| پرونده پزشکی | 6 | `visits`, `medical_records`, `medical_record_entries`, `pet_diseases`, `pet_allergies`, `vaccination_records` |
| تنظیمات، مانیتورینگ، بکاپ، اعلان | 6 | `settings`, `activity_logs`, `audit_logs`, `backup_records`, `backup_deliveries`, `notifications` |
