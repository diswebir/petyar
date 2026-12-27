# طراحی ماژول مدیریت حیوانات (`MOD-03` — Pet Management)

**شناسه سند:** `DOC-MOD-003` | **نیازمندی‌ها:** `FR-002`, `FR-022`, `FR-023`, `FR-024`, `FR-025` | **فاز:** `P08`, `P14` | **جداول مالک:** `pet_types`, `pet_breeds`, `pets`, `pet_documents`, `pet_passports`, `insurance_records`

## ۱. مسئولیت‌ها
- مدیریت انواع حیوانات (`pet_types`) و نژادهای وابسته (`pet_breeds`) توسط مدیر با ترتیب نمایش و فعال/غیرفعال‌سازی.
- مدیریت پرونده حیوانات با شناسه یکتای `PET-{JY}-{SEQ:05d}` و ساخت خودکار سرپرونده پزشکی (`medical_records`).
- محاسبه پویا سن از `birth_date` (مثال: «۲ سال و ۴ ماه»، «۵ ماه»، «نامشخص» در صورت `NULL`).
- مدیریت وضعیت ویزیت (`unvisited` / `visited`) و اعمال سخت‌گیرانه سقف حیوانات ویزیت‌نشده (`pet.max_unvisited_per_customer`, پیش‌فرض `3`).
- آپلود تصویر حیوان و مدارک از طریق `PrivateStorageService` (خارج از وب، بدون `symlink`).
- مدیریت شناسنامه (`pet_passports`) و بیمه‌نامه‌ها (`insurance_records`) با محاسبه پویا وضعیت اعتبار (معتبر / نزدیک به انقضا / منقضی‌شده).
- ارائه Endpoint JSON `/taxonomy/pet-types/{id}/breeds` برای پر کردن وابسته نژاد در Modal افزودن حیوان.

## ۲. سرویس‌ها و قراردادها
- `PetService`: `create(customer, dto, actor, overrideLimit=false, overrideReason=null)`, `update(pet, dto, actor)`, `archive(pet, actor)`.
- `PetVisitStatusService`:
  - `getUnvisitedQuota(customer): QuotaDTO` (`used`, `limit`, `remaining`, `canAdd`)
  - `assertCanAddUnvisited(customer)` — درون تراکنش با `SELECT ... FROM customers WHERE id=? FOR UPDATE` برای جلوگیری از Race Condition (`RSK-016`).
  - `markVisitedIfUnvisited(petId, visitId, visitedAt)` — فراخوانی‌شده از `MOD-05` هنگام تکمیل ویزیت بالینی (`visit_type.is_clinical = 1`).
- `PetAgeCalculator`: `formatPersianAge(?Carbon $birthDate, Carbon $asOf): string`.
- `PetTaxonomyService`: CRUD انواع و نژادها با جلوگیری از حذف نوع/نژاد دارای حیوان فعال.
- `PetPassportService` و `InsuranceService`: CRUD + `computeStatus(insurance, alertDays): InsuranceStatus`.

## ۳. تمایز بصری چندبعدی وضعیت ویزیت (`FR-023`)
| وضعیت | برچسب فارسی | آیکون Lucide | رنگ Badge/حاشیه | توضیح کوتاه | سبک کارت |
|---|---|---|---|---|---|
| `visited` | «ویزیت‌شده» | `check-circle-2` | سبز (`emerald`) | حداقل یک ویزیت تکمیل‌شده دارد | نوار جانبی راست سبز پررنگ + پس‌زمینه سفید |
| `unvisited` | «ویزیت‌نشده» | `clock-alert` / `sparkles` | کهربایی (`amber`) | هنوز ویزیت تکمیل‌شده‌ای ثبت نشده | نوار جانبی راست کهربایی نقطه‌چین/خط‌چین + پس‌زمینه کرم بسیار ملایم (`amber-50/40`) |
