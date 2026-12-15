# ماژول پرونده پزشکی (Medical Records Module)

- **کد ماژول:** `Medical`
- **فازها:** P12، اتصال به P13 (فرم ویزیت پزشک) و P14 (سوابق خواندنی مشتری)
- **مالکیت داده:** `medical_records`, `visits`, `medical_entries`, `diseases`, `vaccination_records`, `pet_documents`
- **وابستگی:** Pet, Booking (نوبت), Auth, UploadService

## 1. هدف و دامنه

- پرونده پزشکی یکتا per pet، **append-only** (FR-003): هیچ رکورد بالینی حذف/بازنویسی نمی‌شود؛ اصلاح = افزودن رکورد جدید یا `superseded_by`.
- ثبت ویزیت: تکمیل نوبت توسط پزشک مسئول/مجاز (`VisitService::complete`) — تراکنش اتمیک شامل: `visits` + رکوردها + `appointments→completed` + `pets.visit_status→visited` (اولین ویزیت).
- واکسیناسیون با `next_due_date`، تشخیص/بیماری‌ها، اندازه‌گیری‌ها، توصیه‌ها، مدارک (آزمایش/تصویربرداری/نسخه/گواهی/بیمه).
- دسترسی: پزشک Scope (اختصاصی/ویزیت‌کننده)، مدیر همه، مشتری فقط رکوردهای `is_internal=0` حیوان خود (FR-022).

## 2. موجودیت‌ها و قواعد

| موجودیت | قواعد |
|---|---|
| medical_records | `UNIQUE(pet_id)`؛ یک رکورد سرپرست per pet |
| visits | `UNIQUE(appointment_id)` (NULL چند مجاز برای ویزیت مستقیم)؛ idempotency؛ `visit_date`, `doctor_id`, `chief_complaint`, `diagnosis`, `treatment_plan`, `recommendations`, `next_visit_date` |
| medical_entries | `type` ∈ note/disease/allergy/vaccination/procedure/recommendation/measurement؛ `is_internal`؛ `recorded_by`, `recorded_at`؛ `data_json`؛ `visit_id`؛ حذف ممنوع |
| vaccination_records | `pet_id`, `visit_id`, `vaccine_name`, `administered_at`, `next_due_date`, `batch_no` |
| pet_documents | `pet_id`, `visit_id?`, `doc_type`, `uploaded_file_id`, `description`, `is_visible_to_customer` |
| diseases | فهرست مرجع قابل گسترش (Seed) |

## 3. Service API

```php
VisitService::complete(int $appointmentId, VisitInput $in, User $doctor): VisitResult // idempotent با UNIQUE
VisitService::createDirect(int $petId, int $doctorId, VisitInput $in, User $actor): Visit
MedicalRecordService::recordFor(int $petId): MedicalRecord
MedicalRecordService::addEntry(int $petId, EntryInput $in, User $actor): MedicalEntry
VaccinationService::record(int $petId, VaccineInput $in): VaccinationRecord
VaccinationService::due(DateTimeImmutable $from, DateTimeImmutable $to): array
DocumentService::attach(int $petId, DocumentInput $in, User $actor): PetDocument
DocumentService::download(int $documentId, User $actor): StreamedFile // Policy + audit
```

## 4. قواعد دامنه (FR-003 / FR-016)

1. `complete` در یک تراکنش: درج `visits` (یکتا روی appointment)؛ درج `medical_entries` (حداقل یکی)؛ `appointments.status → completed` (فقط از `in_progress` یا `confirmed` مطابق State Machine؛ `UNIQUE` محافظ تکرار)؛ اگر `pets.visit_status='unvisited'` → `visited` و `first_visit_at=visit_date`؛ `vaccination_records` اگر داده شده.
2. تکرار فراخوانی `complete` برای همان نوبت: بدون خطای کاربری، نتیجه قبلی برگردانده می‌شود (idempotent) — تست TEST-MED-003.
3. لغو/NoShow نباید وضعیت حیوان را تغییر دهد (TEST-PET-008).
4. حذف رکورد بالینی در هیچ نقشی مجاز نیست (BR-14)؛ UI دکمه حذف ندارد.
5. **حساسیت:** متن رکوردها در `activity_logs` ثبت نمی‌شود؛ فقط نوع/شناسه (TEST-MED-007).
6. مدارک با `is_visible_to_customer` (پیش‌فرض خیر برای آزمایش‌ها/یادداشت داخلی)؛ دانلود فقط از Endpoint مجاز + Audit.
7. `next_visit_date` در آینده (نسبت به تاریخ ویزیت)؛ واکسن: `administered_at ≤ امروز`، `next_due_date > administered_at`.

## 5. رویدادها

`visit.completed`, `visit.created_direct`, `medical_entry.added`, `vaccination.recorded`, `pet_document.attached`, `pet_document.downloaded`, `pet.visit_status_changed`.

## 6. صفحات مرتبط

DOC-VISIT-001/002، DOC-PAT-002، ADM-MED-001/002/003، CUS-PETS-005، ADM-PET-003 (تب پرونده).

## 7. Validation

| فیلد | قاعده |
|---|---|
| chief_complaint | اختیاری ≤ 1000؛ حداقل یکی از فیلدهای بالینی الزامی |
| diagnosis | بعد از ویزیت؛ ≤ 2000 |
| recommendations | ≤ 2000 |
| next_visit_date | اختیاری؛ > تاریخ ویزیت |
| vaccination.vaccine_name | الزامی؛ administered_at الزامی ≤ امروز |
| document.file | نوع allowlist (pdf, jpg, png, webp, docx)؛ حداکثر حجم تنظیم‌پذیر؛ نام ذخیره‌شده تصادفی |

## 8. تست‌های طراحی‌شده

TEST-MED-001 (ساختار پرونده یکتا)، TEST-MED-002 (عدم حذف فیزیکی)، TEST-PET-002 (تغییر وضعیت پس از اولین ویزیت — P12)، TEST-MED-003 (تکمیل مکرر)، TEST-MED-004 (پزشک غیرمسئول)، TEST-MED-005 (چند نوع رکورد بدون بازنویسی)، TEST-MED-006 (واکسن و سررسید)، TEST-MED-007 (عدم ثبت متن در لاگ)، TEST-MED-008 (کنترل دانلود)، TEST-MED-009 (آپلود معتبر)، TEST-MED-010 (رد فایل اجرایی).

## 9. ریسک‌ها

- R-10 (پیوستن سه‌گانه ویزیت/نوبت/حیوان): محافظت با UNIQUE + تراکنش + تست تکمیل مکرر.
- R-11 (افشای مدارک): دانلود از Endpoint Policyدار + خارج از وب‌روت (ADR-011).
