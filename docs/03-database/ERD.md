# ERD — نمودار موجودیت-رابطه

نسخه: 1.0 (PLAN) — تاریخ: 2026-12-15  
مرجع کامل ستون‌ها: `DATABASE_SCHEMA.md` — قوانین یکپارچگی: `DATABASE_RULES.md`

## 1. گروه‌بندی موجودیتی

| گروه | جداول |
|---|---|
| Identity & Access | `roles`, `permissions`, `role_permissions`, `users`, `doctor_profiles` |
| CRM | `customers`, `customer_history`, `doctor_assignments` |
| Pets | `pet_types`, `species`, `breeds`, `pets`, `pet_photos`, `pet_identities`, `pet_insurances` |
| Scheduling | `clinic_schedules`, `doctor_schedules`, `doctor_leaves`, `holidays` |
| Booking | `appointments`, `appointment_history`, `recurring_appointments` (+ `slot_locks` قفل فنی) |
| Medical | `medical_records`, `visits`, `medical_entries`, `diseases`, `vaccination_records`, `pet_documents`, `pet_allergies` |
| Settings & Files | `settings`, `uploaded_files` |
| Audit & Backup | `activity_logs`, `error_logs`, `backup_records`, `backup_logs` |
| Infrastructure | `migrations`, `notifications` (اختیاری) |

**جداول اصلی دامنه: ۲۹** — `roles, permissions, role_permissions, users, doctor_profiles, customers, customer_history, doctor_assignments, pet_types, species, breeds, pets, pet_photos, pet_identities, pet_insurances, clinic_schedules, doctor_schedules, doctor_leaves, holidays, appointments, appointment_history, recurring_appointments, medical_records, visits, medical_entries, diseases, vaccination_records, pet_documents, settings`  
**جداول کمکی/زیرساخت: ۹** — `migrations, slot_locks, uploaded_files, activity_logs, error_logs, backup_records, backup_logs, pet_allergies, notifications`  
**نماها (Views): ۲** — `auth_logs` (activity_logs با category='auth')، `booking_logs` (category='booking')

## 2. ERD اصلی

```mermaid
erDiagram
  roles ||--o{ users : "دارد"
  roles ||--o{ role_permissions : ""
  permissions ||--o{ role_permissions : ""
  users ||--o| doctor_profiles : "پروفایل پزشک"
  users ||--o{ customers : "created_by"
  users ||--o{ activity_logs : "actor"

  customers ||--o{ pets : "دارد"
  customers ||--o{ customer_history : "تاریخچه"
  customers ||--o{ doctor_assignments : "اختصاص پزشک"
  doctor_profiles ||--o{ doctor_assignments : "پزشک"
  doctor_profiles ||--o{ doctor_schedules : "برنامه"
  doctor_profiles ||--o{ doctor_leaves : "مرخصی"
  doctor_profiles ||--o{ appointments : "پزشک"
  doctor_profiles ||--o{ visits : "ویزیت"

  pet_types ||--o{ species : "گونه"
  species ||--o{ breeds : "نژاد"
  pet_types ||--o{ pets : ""
  species ||--o{ pets : ""
  breeds ||--o{ pets : ""
  customers ||--o{ pets : ""
  pets ||--o{ pet_photos : ""
  pets ||--o| pet_identities : "شناسنامه"
  pets ||--o{ pet_insurances : "بیمه"
  pets ||--o| medical_records : "پرونده"
  pets ||--o{ visits : ""
  pets ||--o{ vaccination_records : ""
  pets ||--o{ pet_documents : ""
  pets ||--o{ pet_allergies : ""

  medical_records ||--o{ medical_entries : ""
  visits ||--o{ medical_entries : ""
  diseases ||--o{ medical_entries : "نوع بیماری"
  appointments ||--o| visits : "ویزیت نوبت"
  appointments ||--o{ appointment_history : ""
  recurring_appointments ||--o{ appointments : "رخدادها"

  uploaded_files ||--o{ pet_photos : ""
  uploaded_files ||--o{ pet_identities : ""
  uploaded_files ||--o{ pet_insurances : ""
  uploaded_files ||--o{ pet_documents : ""

  backup_records ||--o{ backup_logs : ""
```

## 3. روابط و کاردینالیتی (خلاصه)

| رابطه | نوع | قاعده حذف / به‌روزرسانی |
|---|---|---|
| users (1) — doctor_profiles (0..1) | 1:1 | RESTRICT (پزشک دارای پرونده حذف نمی‌شود؛ غیرفعال‌سازی) |
| customers (1) — pets (0..N) | 1:N | RESTRICT (حذف مشتری ممنوع؛ بایگانی) |
| customers (1) — doctor_assignments (0..N) | 1:N | CASCADE روی حذف سخت (که رخ نمی‌دهد)؛ عملاً RESTRICT |
| doctor_profiles (1) — appointments (0..N) | 1:N | RESTRICT |
| doctor_profiles (1) — doctor_schedules (0..N) | 1:N | CASCADE (برنامه با حذف پروفایل) |
| doctor_profiles (1) — doctor_leaves (0..N) | 1:N | CASCADE |
| pet_types (1) — species (0..N) | 1:N | RESTRICT |
| species (1) — breeds (0..N) | 1:N | RESTRICT |
| pets (1) — pet_photos (0..N) | 1:N | CASCADE |
| pets (1) — pet_identities (0..1) | 1:1 | CASCADE |
| pets (1) — pet_insurances (0..N) | 1:N | CASCADE |
| pets (1) — medical_records (1) | 1:1 | RESTRICT (پرونده با حذف حیوان حذف نمی‌شود؛ حیوان حذف سخت ندارد) |
| medical_records (1) — medical_entries (0..N) | 1:N | RESTRICT (append-only) |
| appointments (1) — visits (0..1) | 1:1 (اختیاری) | SET NULL ممنوع → RESTRICT؛ نوبت تکمیل‌شده ویزیت دارد |
| appointments (0..N) — recurring_appointments (0..1) | N:1 | SET NULL (با حذف مجموعه، سابقه نوبت حفظ می‌شود) |
| appointments (1) — appointment_history (0..N) | 1:N | CASCADE |
| uploaded_files (1) — pet_photos/pet_identities/pet_insurances/pet_documents | 1:N | RESTRICT (فایل دارای ارجاع حذف نمی‌شود) |
| backup_records (1) — backup_logs (0..N) | 1:N | CASCADE |

## 4. کلیدهای اصلی و خارجی — قواعد کلی

- همه PKها `BIGINT UNSIGNED AUTO_INCREMENT` با نام `id` هستند (ADR-005).
- همه FKها هم‌نام ستون مرجع با پسوند `_id` و ایندکس صریح دارند.
- `doctor_id` در همه جداول به `doctor_profiles.id` اشاره می‌کند (نه `users.id`).
- `uploaded_by/created_by/changed_by/actor_id/recorded_by` به `users.id` اشاره دارند.
- حذف فیزیکی (Hard Delete) در موجودیت‌های دارای سابقه پزشکی/مالی/قانونی ممنوع است؛ به‌جای آن `status`/`archived_at` (Soft Archive) استفاده می‌شود.
- تاریخ‌ها: لحظه‌ها `DATETIME` میلادی (UTC در لایه سرویس)؛ تاریخ‌های بدون ساعت `DATE` میلادی؛ زمان‌های روز (برنامه‌ها) `TIME`.

## 5. قیدهای یکتایی کلیدی

| نام | جدول | ستون‌ها | هدف |
|---|---|---|---|
| `uq_users_mobile` | users | mobile | یکتایی موبایل |
| `uq_users_username` | users | username | یکتایی نام کاربری |
| `uq_users_email` | users | email | یکتایی ایمیل |
| `uq_customers_code` | customers | customer_code | کد یکتا مشتری |
| `uq_customers_mobile_active` | customers | mobile_active (ستون تولیدشده) | یکتایی موبایل در مشتریان غیربایگانی‌شده |
| `uq_pets_code` | pets | pet_code | کد یکتا حیوان |
| `uq_assign_active_primary` | doctor_assignments | active_primary_key (تولیدشده) | حداکثر یک پزشک اصلی فعال |
| `uq_pet_identity_pet` | pet_identities | pet_id | یک شناسنامه به ازای حیوان |
| `uq_medical_record_pet` | medical_records | pet_id | یک پرونده به ازای حیوان |
| `uq_visit_appointment` | visits | appointment_id | یک ویزیت به ازای نوبت |
| `uq_appointments_code` | appointments | code | کد یکتای نوبت |
| `uq_appointments_active_slot` | appointments | doctor_id, start_at, active_flag | جلوگیری از دو نوبت فعال با شروع یکسان (لایه ۲ ضدتداخل) |
| `uq_holidays_date` | holidays | holiday_date | یک رکورد مؤثر برای هر روز |
| `uq_settings_key` | settings | key | یکتایی کلید تنظیمات |
| `uq_permissions_key` | permissions | key | یکتایی کلید مجوز |
| `uq_roles_name` | roles | name | یکتایی نقش |

## 6. ایندکس‌های کلیدی (خلاصه — تفصیل در `INDEX_STRATEGY.md`)

- `appointments (doctor_id, appointment_date, status)` — کوئری تقویم/availability/تداخل
- `appointments (status, start_at)` — انقضا و یادآوری/داشبورد
- `appointments (customer_id, start_at)` — نوبت‌های مشتری
- `pets (customer_id, visit_status)` — شمارش ویزیت‌نشده‌ها
- `pets (pet_type_id)`, `pets (species_id)` — گزارش به تفکیک نوع
- `visits (pet_id, visit_date)`, `visits (doctor_id, visit_date)` — پرونده و عملکرد
- `activity_logs (category, created_at)`, `(module, created_at)`, `(actor_id, created_at)`, `(entity_type, entity_id)`
- `backup_records (created_at, status)`

## 7. نمودار جریان داده ویزیت (برای اطمینان از یکپارچگی)

```text
appointments (status: confirmed)
   └─ VisitService::complete (transaction)
        1) INSERT visits(appointment_id, pet_id, doctor_id, ...)
        2) INSERT medical_entries (چند رکورد: diagnosis/note/recommendation/...)
        3) INSERT vaccination_records (در صورت وجود)
        4) UPDATE appointments SET status='completed'
        5) INSERT appointment_history (confirmed → completed)
        6) UPDATE pets SET visit_status='visited', first_visit_at = MIN(existing, now)  [فقط اگر unvisited]
        7) INSERT activity_logs (AppointmentCompleted)
        8) COMMIT
```

## 8. نکات تصمیم‌های داده

- `active_flag` و `mobile_active` و `active_primary_key` **ستون‌های تولیدشده (Generated)** هستند و در INSERT/UPDATE مستقیم توسط کد نوشته نمی‌شوند (مستند در `DATABASE_RULES.md`).
- ذخیره `duration_min`/`buffer_min`/`effective_end_at` در نوبت، اسنپ‌شات تغییرناپذیر رفتار رزرو است (BR-18).
- `visit_status` روی حیوان یک فیلد **denormalized کنترل‌شده** است (به‌جای شمارش هر بار روی visits) و فقط توسط `PetVisitStatusService` تغییر می‌کند.
