# MODULE ARCHITECTURE — معماری ماژول‌ها

نسخه: 1.0 (PLAN) — تاریخ: 2026-12-15

## 1. فهرست ماژول‌ها (۱۲ ماژول)

| # | ماژول | مسئولیت اصلی | موجودیت‌های کلیدی | فاز | وابسته به (Service API) |
|---|---|---|---|---|---|
| 1 | **Core** | Bootstrap، Router، Middleware، Config، Session، Csrf، View، Migrator، Upload، JalaliDate، ErrorHandler | — (زیرساخت) | P04 | — |
| 2 | **Auth/Access** | احراز هویت نشست، کاربران، نقش‌ها، مجوزها، Authorizer، Middlewareهای امنیتی | users, roles, permissions, role_permissions, auth_logs | P05 | Core |
| 3 | **Audit** | Activity/Audit/Error Logging، کاتالوگ رویداد، Retention، نمایش لاگ‌ها | activity_logs, error_logs | P05/P16 | Core |
| 4 | **Settings** | رجیستری و ذخیره تنظیمات، Branding/White Label، کش | settings, uploaded_files | P06 | Core, Audit |
| 5 | **Customers** | CRM مشتری، تاریخچه تغییرات، اختصاص پزشک | customers, customer_history, doctor_assignments | P07 | Core, Audit, Doctors(API سبک) |
| 6 | **Pets** | حیوانات، Taxonomy، تصاویر، وضعیت ویزیت، شناسنامه/بیمه | pets, pet_types, species, breeds, pet_photos, pet_identities, pet_insurances | P08 | Core, Customers, Audit, Settings |
| 7 | **Doctors** | پروفایل پزشکان، Scope دسترسی، بیماران اختصاصی | doctor_profiles, users(role=doctor) | P09 | Core, Auth, Audit |
| 8 | **Scheduling** | ساعات کلینیک، برنامه پزشک، تعطیلات، مرخصی | clinic_schedules, doctor_schedules, doctor_leaves, holidays | P10 | Core, Doctors, Settings, Audit |
| 9 | **Booking** | Availability Engine، رزرو، State Machine، محدودیت‌ها، رزرو دوره‌ای، تقویم | appointments, appointment_history, recurring_appointments, slot_locks | P10–P11 | Core, Scheduling, Pets, Customers, Doctors, Settings, Audit |
| 10 | **Medical** | پرونده پزشکی، ویزیت، رکوردهای پزشکی، واکسن، مدارک | medical_records, visits, medical_entries, diseases, vaccination_records, pet_documents, pet_allergies | P12 | Core, Booking, Pets, Doctors, Audit |
| 11 | **Dashboard/Reports** | شاخص‌های مدیریتی، گزارش‌ها، خروجی‌ها | (Query-only) | P15/P17 | Booking, Medical, Pets, Customers, Audit, Settings |
| 12 | **Backup/Installer** | بکاپ/بازیابی/ارسال/رمزگذاری، Cron، نصب‌کننده وب | backup_records, backup_logs | P18/P20 | Core, Settings, Audit, Auth |

## 2. گراف وابستگی مجاز (بدون چرخه)

```mermaid
graph TD
  Core --> Auth
  Core --> Audit
  Core --> Settings
  Core --> Customers
  Core --> Pets
  Core --> Doctors
  Core --> Scheduling
  Core --> Booking
  Core --> Medical
  Core --> DashReports["Dashboard/Reports"]
  Core --> BackupInstaller["Backup/Installer"]

  Auth --> Audit
  Audit --> Settings
  Settings --> Customers
  Customers --> Pets
  Doctors --> Customers
  Doctors --> Scheduling
  Scheduling --> Booking
  Pets --> Booking
  Booking --> Medical
  Medical --> DashReports
  Booking --> DashReports
  Settings --> DashReports
  Audit --> DashReports
  Settings --> BackupInstaller
  Audit --> BackupInstaller
  Auth --> BackupInstaller

  classDef core fill:#e8f0fe,stroke:#1a73e8;
  class Core core
```

**قواعد:**
- وابستگی فقط به ماژول‌های سمت چپ گراف مجاز است (جهت از بالا به پایین معنایی).
- هر ماژول فقط از **Service API** ماژول دیگر استفاده می‌کند؛ دسترسی مستقیم به جدول ماژول دیگر از Repository آن ماژول ممنوع است.
- **منطق رزرو** فقط در ماژول Booking است؛ هیچ‌جای دیگری بازپیاده‌سازی نمی‌شود.
- سرویس‌های نقطه‌ای برای شکستن وابستگی احتمالی: `CustomerLookup`, `DoctorLookup`, `SettingsReader` (خواندن تنظیمات).

## 3. قرارداد ماژول‌ها (Service API نمونه)

### Core
```php
Router::get(string $pattern, array $handler, array $middleware = [])
Router::post(...)
Config::get(string $key, $default = null)
View::render(string $template, array $data = []): string
JalaliDate::fromGregorian(DateTimeInterface $dt): JalaliDate
JalaliDate::toGregorian(int $jy, int $jm, int $jd): DateTimeImmutable
UploadService::store(UploadedFile $file, string $context): StoredFile
Csrf::token(): string; Csrf::verify(?string $token): bool
Migrator::run(): MigrationReport
```

### Auth/Access
```php
AuthService::attempt(string $identifier, string $password): AuthResult
AuthService::logout(): void
Authorizer::can(int $userId, string $permission, ?object $resource = null): bool
Authorizer::authorize(int $userId, string $permission, ?object $resource = null): void // throws ForbiddenException
SessionGuard::checkTimeout(): bool
```

### Settings
```php
Settings::get(string $key, mixed $default = null): mixed
Settings::set(string $key, mixed $value, int $actorId): void
Settings::group(string $group): array
Branding::vars(): array  // name, logo, favicon, primary, secondary, footer, login_image
```

### Customers / Doctors
```php
CustomerService::create(array $data, int $actorId): Customer
CustomerService::update(int $id, array $data, int $actorId): Customer
CustomerService::archive(int $id, int $actorId): void
DoctorAssignmentService::assign(int $customerId, int $doctorId, int $actorId): void
DoctorAccessService::canAccessCustomer(int $doctorId, int $customerId): bool
```

### Pets
```php
PetService::create(int $customerId, array $data, int $actorId, string $actorRole): Pet
PetVisitStatusService::markVisited(int $petId, ?int $visitId): void
PetLimitService::assertCanCreate(int $customerId): void  // throws LimitationExceededException
InsuranceService::status(PetInsurance $insurance): string // active|expiring_soon|expired
```

### Scheduling / Booking
```php
ClinicScheduleService::windowsForDay(int $dayOfWeek): array
DoctorScheduleService::save(int $doctorId, array $days, int $actorId): void
HolidayService::isClosed(string $date): bool
AvailabilityEngine::slots(int $doctorId, string $date): SlotCollection
BookingService::create(array $data, Actor $actor): Appointment // transaction + lock + conflict
AppointmentStatusService::transition(int $appointmentId, string $to, Actor $actor, ?string $reason = null): Appointment
BookingLimitService::assertCanBook(int $customerId, DateTimeImmutable $start): void
RecurringBookingService::preview(array $pattern): RecurrencePreview
RecurringBookingService::create(array $pattern, Actor $actor): RecurringAppointment
```

### Medical
```php
VisitService::complete(int $appointmentId, array $visitData, Actor $actor): Visit
MedicalRecordService::addEntry(int $petId, array $entry, Actor $actor): MedicalEntry
MedicalDocumentService::attach(int $petId, UploadedFile $file, Actor $actor): PetDocument
```

### Dashboard / Reports
```php
DashboardService::summary(TimeRange $range): DashboardSummary
ReportRegistry::get(string $key): ReportDefinition
ReportService::run(string $key, array $filters, Actor $actor): ReportResult
CsvExporter::export(ReportResult $r): StreamedFile
PdfExporter::export(ReportResult $r): StreamedFile
```

### Audit / Backup / Installer
```php
ActivityLogger::log(string $module, string $action, array $context): void
LogRetentionService::apply(): RetentionReport
BackupService::run(string $type, array $parts, ?int $actorId = null): BackupRecord
RestoreService::restore(int $backupId, string $confirmation, int $actorId): RestoreReport
BackupEncryptor::encrypt(string $path, string $key): string
MessengerSender::send(string $provider, string $chatId, string $filePath): SendResult
InstallerService::checkEnvironment(): array
InstallerService::installDatabase(array $dbConfig): void
```

## 4. رویدادهای دامنه و payload

| Event | Payload | ناشر | مصرف‌کننده |
|---|---|---|---|
| `AppointmentCreated` | `appointment_id, doctor_id, customer_id, start_at, status` | Booking | Audit, Dashboard cache |
| `AppointmentStatusChanged` | `appointment_id, from, to, actor_id, reason` | Booking | Audit, Dashboard cache |
| `AppointmentCompleted` | `appointment_id, visit_id, pet_id, doctor_id, first_visit` | Medical | Pets (`markVisited`), Dashboard, Audit |
| `SlotReleased` | `appointment_id, doctor_id, date` | Booking | Availability cache invalidation |
| `SettingsChanged` | `group, key, old, new` (new/old ماسک‌شده برای حساس) | Settings | Audit, Branding cache |
| `BackupCompleted` | `backup_id, type, size, checksum` | Backup | Audit |
| `BackupFailed` | `type, error_code` | Backup | Audit |
| `UnauthorizedAccessAttempt` | `user_id, route, method` | Auth | Audit |
| `InstallCompleted` | `admin_id, version` | Installer | Audit |

**قواعد:** رویدادها پس از موفقیت تراکنش منتشر می‌شوند؛ مصرف‌کننده نباید خطای رویداد را به شکست عملیات اصلی تبدیل کند (best-effort + لاگ).

## 5. خطاهای دامنه (Domain Exceptions)

| Exception | HTTP | پیام فارسی نمونه |
|---|---|---|
| `ValidationException` | 422 | «اطلاعات وارد شده معتبر نیست.» + خطاهای فیلد |
| `NotFoundException` | 404 | «مورد درخواستی یافت نشد.» |
| `ForbiddenException` | 403 | «شما به این بخش دسترسی ندارید.» |
| `UnauthenticatedException` | 302 → /login | — |
| `SlotUnavailableException` | 409 | «این زمان در دسترس نیست؛ لطفاً زمان دیگری انتخاب کنید.» |
| `LimitationExceededException` | 422 | «سقف مجاز حیوانات ویزیت‌نشده (۳) تکمیل است...» |
| `LimitExceededException` (رزرو) | 422 | «به حداکثر تعداد رزرو مجاز رسیده‌اید.» |
| `InvalidTransitionException` | 422 | «تغییر وضعیت درخواستی مجاز نیست.» |
| `InstallerLockedException` | 403 | «نصب‌کننده قفل است.» |

جزئیات در `ERROR_HANDLING.md`.

## 6. قواعد ساخت ماژول

- هر ماژول در `app/Modules/{Module}/` با زیرپوشه‌های `Controllers`, `Services`, `Repositories`, `Models`, `Validators`, `Policies`, `Views`, `Seeders`, `Exceptions`.
- Serviceها وابستگی‌ها را از constructor می‌گیرند (تست‌پذیری).
- هیچ Serviceی به `$_POST`/`$_GET` دسترسی ندارد؛ Controller ورودی را می‌خواند و اعتبارسنجی می‌کند.
- هر ماژول `README` داخلی در `docs/05-modules/*.md` دارد.
