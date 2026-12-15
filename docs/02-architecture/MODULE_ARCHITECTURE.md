# معماری ماژول‌ها (Module Architecture)

**شناسه سند:** `DOC-ARC-003` | **نسخه:** `1.0` | **تاریخ:** `2026-12-15` (`1405/09/24`)

سامانه **پتیار** از **۱۲ ماژول** با مرزهای شفاف در قالب Modular Monolith تشکیل شده است. تمام ماژول‌ها زیر `app/Modules/<ModuleName>/` قرار می‌گیرند و ارتباط بین آن‌ها **منحصراً از طریق Service Contractها / Interfaceها** (و نه دسترسی مستقیم به جداول داخلی یکدیگر برای نوشتن) انجام می‌شود.

## ۱. جدول ۱۲ ماژول
| شناسه | نام ماژول | پوشه (`app/Modules/`) | سند تفصیلی | نیازمندی‌ها | جداول تحت مالکیت |
|---|---|---|---|---|---|
| `MOD-01` | Authentication & Authorization | `Auth` | `AUTHENTICATION.md` | `FR-028`, `FR-029` | `users`, `roles`, `permissions`, `role_permission`, `user_role`, `sessions`, `login_attempts` |
| `MOD-02` | Customer Management (CRM) | `Customers` | `CUSTOMER_MODULE.md` | `FR-001` | `customers`, `customer_notes` |
| `MOD-03` | Pet Management | `Pets` | `PET_MODULE.md` | `FR-002`, `FR-022`, `FR-023`, `FR-024`, `FR-025` | `pet_types`, `pet_breeds`, `pets`, `pet_documents`, `pet_passports`, `insurance_records` |
| `MOD-04` | Doctor Management | `Doctors` | `DOCTOR_MODULE.md` | `FR-006`, `FR-007` | `doctors`, `doctor_customer_assignments` |
| `MOD-05` | Medical Records | `Medical` | `MEDICAL_MODULE.md` | `FR-003` | `visits`, `medical_records`, `medical_record_entries`, `pet_diseases`, `pet_allergies`, `vaccination_records` |
| `MOD-06` | Booking Engine | `Booking` | `BOOKING_ENGINE.md` | `FR-013`..`FR-018` | `visit_types`, `doctor_booking_locks`, `recurring_appointment_series`, `appointments`, `appointment_status_history` |
| `MOD-07` | Calendar & Scheduling | `Scheduling` | `CALENDAR_ENGINE.md` | `FR-010`..`FR-012`, `FR-019`, `FR-020` | `clinic_schedules`, `holidays_and_exceptions`, `doctor_schedules`, `doctor_leaves_and_exceptions` |
| `MOD-08` | Reporting & Dashboards | `Reporting` | `REPORTING_ENGINE.md` | `FR-004`, `FR-021`, `FR-026` | ندارد (Read-Only روی ماژول‌ها) |
| `MOD-09` | Monitoring & Audit | `Monitoring` | `MONITORING_MODULE.md` | `FR-005` | `activity_logs`, `audit_logs` |
| `MOD-10` | Settings & White Label | `Settings` | `SETTINGS_MODULE.md` | `FR-008`, `FR-009` | `settings` |
| `MOD-11` | Backup & Integrations | `Backup` | `BACKUP_MODULE.md` | `FR-027` | `backup_records`, `backup_deliveries` |
| `MOD-12` | Core, Files, Notifications & Installer | `Core`, `Installer` | `CORE_AND_INSTALLER.md` | `FR-030`..`FR-033` | `uploaded_files`, `notifications`, `cache`, `cache_locks`, `migrations` |

## ۲. گراف وابستگی ماژول‌ها (بدون چرخه / Acyclic)
```mermaid
flowchart LR
    CORE[MOD-12 Core] --> SET[MOD-10 Settings]
    CORE --> MON[MOD-09 Monitoring]
    CORE --> AUTH[MOD-01 Auth]
    SET --> MON
    AUTH --> MON
    AUTH --> CUS[MOD-02 Customers]
    AUTH --> DOC[MOD-04 Doctors]
    CUS --> DOC
    CUS --> PET[MOD-03 Pets]
    DOC --> SCH[MOD-07 Scheduling]
    SET --> SCH
    SCH --> BOK[MOD-06 Booking]
    PET --> BOK
    CUS --> BOK
    DOC --> BOK
    BOK --> MED[MOD-05 Medical]
    PET --> MED
    DOC --> MED
    MED --> REP[MOD-08 Reporting]
    BOK --> REP
    PET --> REP
    CUS --> REP
    DOC --> REP
    MON --> REP
    BKP[MOD-11 Backup] --> REP
    SET --> BKP
    MON --> BKP
    CORE --> BKP
```

## ۳. قوانین ارتباط بین ماژول‌ها
1. **ممنوعیت وابستگی چرخه‌ای:** هیچ ماژول سطح پایین (مثلاً `Pets`) نباید مستقیماً `Medical` را فراخوانی کند؛ هنگام تکمیل ویزیت در `MOD-05`، سرویس `VisitCompletionService` متد `PetVisitStatusService::markVisitedIfUnvisited($petId, $visitId)` را از `MOD-03` درون همان تراکنش صدا می‌زند.
2. **مالکیت نوشتن (Write Ownership):** تنها ماژول مالک جدول اجازه `INSERT/UPDATE/DELETE` روی آن جدول را دارد؛ `MOD-08` (Reporting) فقط کوئری‌های `SELECT` اجرا می‌کند و `MOD-11` (Backup) فقط از طریق `PurePhpSqlDumper` بکاپ/بازیابی می‌گیرد.
3. **پشتیبانی یکپارچه ممیزی و لاگ:** هر ماژول پس از عملیات حساس، `ActivityLogger::log(...)` و در تغییرات ساختاری `AuditLogger::record(...)` را از `MOD-09` فراخوانی می‌کند.
4. **قرارداد دسترسی پزشک به حیوان:** تابع متمرکز `DoctorAccessService::canAccessPet($doctorId, $petId)` در `MOD-04` (با دریافت استعلام از `MOD-06` برای نوبت فعال در قالب Interface) منبع واحد حقیقت برای Policyهای `Pets`, `Medical` و `PrivateFileController` است.

## ۴. ساختار داخلی استاندارد هر ماژول
```text
app/Modules/Booking/
├── Contracts/          # Interfaceهای عمومی ماژول
├── DTOs/               # اشیای انتقال داده تایپ‌دار (readonly)
├── Enums/              # AppointmentStatus, RecurrenceType, ConflictPolicy
├── Exceptions/         # SlotUnavailableException, InvalidTransitionException
├── Http/
│   ├── Controllers/    # Admin/, Doctor/, Customer/
│   └── Requests/       # FormRequestهای اعتبارسنجی
├── Models/             # Appointment, AppointmentStatusHistory, ...
├── Policies/           # AppointmentPolicy
└── Services/           # BookingService, BookingLimitService, StateMachine, ...
```
