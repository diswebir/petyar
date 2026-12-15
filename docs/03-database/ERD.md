# ERD — نمودار موجودیت-رابطه

## 1. نمودار متنی کلی (Mermaid)

```mermaid
erDiagram
    ROLES ||--o{ USERS : has
    ROLES ||--o{ ROLE_PERMISSIONS : grants
    PERMISSIONS ||--o{ ROLE_PERMISSIONS : in
    USERS |o--|| DOCTORS : profile
    USERS |o--|| CUSTOMERS : profile
    CUSTOMERS ||--o{ DOCTOR_ASSIGNMENTS : assigned
    DOCTORS ||--o{ DOCTOR_ASSIGNMENTS : serves
    CUSTOMERS ||--o{ PETS : owns
    PET_TYPES ||--o{ PET_BREEDS : has
    PET_TYPES ||--o{ PETS : classifies
    PET_BREEDS |o--o{ PETS : refines
    PETS ||--o{ PET_DOCUMENTS : has
    PETS ||--o{ INSURANCE_RECORDS : insured_by
    PETS ||--o{ VISITS : has
    PETS ||--o{ DISEASES : has
    PETS ||--o{ ALLERGIES : has
    PETS ||--o{ VACCINATIONS : has
    VISITS ||--o{ MEDICAL_RECORD_ENTRIES : contains
    DOCTORS ||--o{ VISITS : attends
    APPOINTMENT_TYPES ||--o{ APPOINTMENTS : types
    CUSTOMERS ||--o{ APPOINTMENTS : books
    PETS ||--o{ APPOINTMENTS : for
    DOCTORS ||--o{ APPOINTMENTS : with
    APPOINTMENTS ||--o{ APPOINTMENT_STATUS_HISTORIES : tracks
    APPOINTMENTS ||--o| APPOINTMENT_SLOTS : locks
    APPOINTMENTS |o--o| VISITS : results_in
    RECURRING_SCHEDULES ||--o{ APPOINTMENTS : generates
    DOCTORS ||--o{ DOCTOR_SCHEDULES : works
    DOCTORS ||--o{ DOCTOR_LEAVES : takes
    CLINIC_HOURS }o--|| CLINIC : defines
    HOLIDAYS }o--|| CLINIC : closes
    SETTINGS }o--|| CLINIC : configures
    USERS ||--o{ ACTIVITY_LOGS : performs
    BACKUP_RECORDS ||--o{ ACTIVITY_LOGS : logged
    USERS ||--o{ NOTIFICATIONS : receives
    UPLOADED_FILES ||--o{ PET_DOCUMENTS : stores
```

## 2. نمودار رابطه‌ای متنی (سطح جدول)

```
USERS ──< DOCTORS (user_id)            USERS ──< CUSTOMERS (user_id)
ROLES 1──< USERS.role_id               ROLES >──< PERMISSIONS (role_permissions)

CUSTOMERS 1──< PETS
CUSTOMERS 1──< DOCTOR_ASSIGNMENTS >──1 DOCTORS     (تاریخچه اختصاص)
CUSTOMERS 1──< APPOINTMENTS
CUSTOMERS 1──< RECURRING_SCHEDULES

PET_TYPES 1──< PET_BREEDS
PET_TYPES 1──< PETS   ;  PET_BREEDS 0..1──< PETS

PETS 1──< PET_DOCUMENTS
PETS 1──< INSURANCE_RECORDS
PETS 1──< VISITS        (ویزیت/مراجعه)
PETS 1──< MEDICAL_RECORD_ENTRIES
PETS 1──< DISEASES ; PETS 1──< ALLERGIES ; PETS 1──< VACCINATIONS

APPOINTMENT_TYPES 1──< APPOINTMENTS
APPOINTMENTS 0..1──1 APPOINTMENT_SLOTS (قید یکتایی پزشک+زمان)
APPOINTMENTS 1──< APPOINTMENT_STATUS_HISTORIES
APPOINTMENTS 0..1──0..1 VISITS
RECURRING_SCHEDULES 0..1──< APPOINTMENTS

DOCTORS 1──< DOCTOR_SCHEDULES
DOCTORS 1──< DOCTOR_LEAVES

CLINIC_HOURS (روز×بازه)          HOLIDAYS (تاریخ)
SCHEDULE_EXCEPTIONS (CLINIC|DOCTOR)

USERS 1──< ACTIVITY_LOGS
USERS 1──< NOTIFICATIONS
BACKUP_RECORDS                           SCHEDULE_RUNS
UPLOADED_FILES >── PET_DOCUMENTS/BRAND/AVATARS
CHANGE_HISTORIES   (subject_type, subject_id)
MEDICAL_RECORD_REVISIONS (subject_type, subject_id)
ERROR_LOGS
SETTINGS
LOGIN_ATTEMPTS ; SESSIONS ; PASSWORD_RESET_TOKENS ; JOBS
```

## 3. موجودیت‌های اصلی و نقش آن‌ها

| حوزه | موجودیت‌ها |
|---|---|
| هویت و دسترسی | users, roles, permissions, role_permissions, sessions, login_attempts, password_reset_tokens |
| مشتری و پزشک | customers, doctors, doctor_assignments |
| حیوان | pet_types, pet_breeds, pets, pet_documents, insurance_records |
| رزرو | appointment_types, appointments, appointment_slots, appointment_status_histories, recurring_schedules |
| زمان‌بندی | clinic_hours, doctor_schedules, doctor_leaves, holidays, schedule_exceptions |
| پرونده پزشکی | visits, medical_record_entries, diseases, allergies, vaccinations, medical_record_revisions |
| پیکربندی و نمایش | settings, notifications, uploaded_files, change_histories |
| مانیتورینگ | activity_logs, error_logs, schedule_runs |
| پشتیبان | backup_records |
| زیرساخت | jobs |

## 4. نکات طراحی رابطه‌ها

- `customers.user_id` و `doctors.user_id` اختیاری‌اند (مشتری ممکن است حساب ورود نداشته باشد؛ پزشک برای ورود باید حساب داشته باشد، پس برای پزشک عملاً الزامی است).
- `appointments` بر پایه زمان `starts_at`/`ends_at` (DATETIME میلادی) ذخیره می‌شود و به `appointment_slots` قفل یکتایی دارد.
- `visits` از `appointments` مستقل است ولی می‌تواند به آن ارجاع دهد (ویزیت بدون نوبت نیز ممکن است).
- ارتباط‌های چندریختی (polymorphic) فقط در `activity_logs.subject`, `change_histories.subject`, `medical_record_revisions.subject`, `uploaded_files.owner`, `notifications` استفاده می‌شود و مستند شده است.
