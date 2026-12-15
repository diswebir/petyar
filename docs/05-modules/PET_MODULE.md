# ماژول حیوانات خانگی (Pet Module)

- **کد ماژول:** `Pet`
- **فازها:** P08، تکمیل وضعیت ویزیت در P12، بازبینی P19
- **مالکیت داده:** `pet_types`, `species`, `breeds`, `pets`, `pet_photos`, `pet_identities`, `pet_insurances`, `pet_allergies`
- **وابستگی:** Customer, Auth, Settings, UploadService

## 1. هدف و دامنه

- CRUD حیوان برای مشتری (خودش) و مدیر؛ فهرست/پروفایل با سن محاسبه‌شده (FR-024).
- طبقه‌بندی وابسته **نوع → گونه → نژاد** با CRUD مدیر.
- وضعیت **Unvisited / Visited** با قانون «حداکثر ۳ حیوان unvisited در هر مشتری (قابل تنظیم)» و «فقط ویزیت واقعی تکمیل‌شده تغییر را می‌دهد» (FR-023).
- شناسنامه (Identity) و بیمه‌نامه‌ها با محاسبه خودکار وضعیت اعتبار، حساسیت‌ها (FR-025).
- تصاویر حیوان با UploadService (U-0X-S)، اعتبارسنجی MIME/حجم.

**خارج از دامنه:** همگام‌سازی پرونده بین کلینیک‌ها، RFID/Microchip hardware integration.

## 2. موجودیت‌ها و قواعد

| موجودیت | قواعد |
|---|---|
| pet_types / species / breeds | سلسله‌مراتب یک‌به‌چند؛ `is_active`؛ حذف دارای ارجاع ممنوع → غیرفعال‌سازی |
| pets | `pet_code` یکتا؛ `customer_id` FK؛ `visit_status` default unvisited؛ `first_visit_at`؛ `status` active/archived؛ حداقل فیلدهای الزامی (FR-024) |
| pet_photos | `pet_id`, `uploaded_file_id`, `is_primary` (حداکثر یک اصلی فعال — کنترل سرویس) |
| pet_identities | `UNIQUE(pet_id)`؛ شماره، تاریخ صدور، مدرک (`uploaded_file_id`) |
| pet_insurances | `policy_number`, `insurer_name`, `start_date`, `end_date`, `coverage`, `attachment_file_id`؛ وضعیت محاسبه‌شده |
| pet_allergies | `pet_id`, `allergen`, `severity`, `notes`؛ خلاصه در `pets.allergy_summary` |

## 3. Service API

```php
PetService::list(PetFilter $f, int $page): Paginated<Pet>
PetService::create(PetInput $in, User $actor): Pet
PetService::update(int $id, PetInput $in, User $actor): Pet
PetService::archive(int $id): void
PetVisitStatusService::assertCanCreateUnvisited(int $customerId): void // LimitExceededException
PetVisitStatusService::markVisited(int $petId, int $visitId): void     // فقط از VisitService
TaxonomyService::tree(bool $activeOnly = true): array
TaxonomyService::createNode(...)/updateNode(...)/deactivate(...)
InsuranceService::add/update/remove(int $petId, InsuranceInput $in): PetInsurance
InsuranceService::status(PetInsurance $i, DateTimeImmutable $today): string
IdentityService::save(int $petId, IdentityInput $in): PetIdentity
AllergyService::replace(int $petId, array $allergies): void
```

## 4. قواعد دامنه (FR-023)

1. حیوان جدید همیشه `visit_status = unvisited`؛ فیلد وضعیت در فرم‌های ایجاد/ویرایش **وجود ندارد** و با Mass-Assignment قابل تغییر نیست.
2. پیش از ایجاد حیوان جدید توسط مشتری (و هر نقش)، `assertCanCreateUnvisited` تعداد `unvisited` همان مشتری را با `max_unvisited_pets` (تنظیمات؛ پیش‌فرض ۳) مقایسه می‌کند؛ در صورت رسیدن به سقف → `LimitExceededException` (HTTP 422 با پیام فارسی و راهنما).
3. تنها مسیر تغییر به `visited`: `VisitService::complete()` در تکمیل ویزیت واقعی (نوبت `completed` یا ویزیت مستقیم مجاز)؛ تغییر دستی توسط هیچ نقشی مجاز نیست (BR-10).
4. اگر حیوان از قبل visited باشد، ویزیت بعدی تغییری نمی‌دهد و `first_visit_at` بازنویسی نمی‌شود.
5. کاهش `max_unvisited_pets` به مقداری کمتر از تعداد فعلی: مجاز؛ فقط ایجاد جدید محدود می‌شود.
6. بایگانی حیوان دارای نوبت آینده فعال: مسدود.
7. نژاد باید متعلق به گونه انتخاب‌شده و گونه متعلق به نوع باشد؛ در غیر این صورت خطای اعتبارسنجی.

## 5. Validation

| فیلد | قاعده |
|---|---|
| name | الزامی 2..60 |
| pet_type_id / species_id / breed_id | الزامی/وابسته؛ breed اختیاری برای برخی گونه‌ها؛ سازگاری سلسله‌مراتبی |
| gender | male/female/unknown |
| birth_date | اختیاری؛ ≤ امروز؛ ≥ 1370-01-01 شمسی (≈1991) برای معقول بودن |
| weight_kg | اختیاری؛ 0.01..500 |
| color, microchip_number | اختیاری؛ میکروچیپ 15 رقمی در صورت وجود |
| photo | jpg/png/webp ≤ 2MB (تنظیم‌پذیر)؛ اعتبارسنجی MIME واقعی |
| allergies | فهرست {allergen(الزامی), severity, notes} |
| policy_number | الزامی در بیمه؛ یکتا در سطح مجموعه یا allowlist |

## 6. رویدادها

`pet.created`, `pet.updated`, `pet.archived`, `pet.visit_status_changed`, `pet.insurance_added`, `pet.insurance_expiring` (محاسبه‌شده در گزارش), `pet.allergy_set`.

## 7. صفحات مرتبط

ADM-PET-001..006، CUS-PETS-001..005، CUS-BOOK-001، DOC-PAT-002، ADM-MED-002.

## 8. تست‌های طراحی‌شده

TEST-PET-001 (Default Unvisited)، TEST-PET-002 (تغییر فقط با ویزیت تکمیل‌شده)، TEST-PET-003 (CRUD طبقه‌بندی/وابستگی)، TEST-PET-004 (حذف دارای ارجاع)، TEST-PET-005 (سن/کد/مصرف‌شده)، TEST-PET-006 (سقف ۳ unvisited)، TEST-PET-007 (تغییر تنظیم سقف)، TEST-PET-008 (بایگانی/بازفعالی)، TEST-PET-009 (تصاویر/اعتبارسنجی)، TEST-PET-010 (CRUD کامل مدیریت)، TEST-PET-011 (فیلتر/وضعیت)، TEST-PET-012/013 (دسترسی/Scope)، TEST-PET-014 (بیمه/وضعیت اعتبار)، TEST-PET-015 (شناسنامه یکتا)، TEST-PET-016 (حساسیت‌ها)، TEST-PET-017 (ویزیت دوم)، TEST-PET-018 (هم‌زمانی سقف — Race Condition)، TEST-PET-019 (عدم دسترسی به حیوان دیگران)، TEST-PET-020 (کاهش سقف).

## 9. ریسک‌ها و تصمیم‌های باز

- R-05 (سقف unvisited): Race Condition → تست TEST-PET-018 با قفل ردیف/شمارش تراکنشی.
- سن از `birth_date` و امروز محاسبه می‌شود (A-14/تقویم شمسی)؛ Q-14 (نام برند پیش‌فرض) و Q-15 (نقش پذیرش) مرتبط با ماژول‌های دیگرند.
