# Pet Module — ماژول حیوانات (FR-002, FR-022..FR-025)

## 1. دامنه
- CRUD حیوان با پرونده مستقل؛ نوع و نژاد قابل تنظیم؛ تصویر؛ شناسنامه؛ بیمه؛ مدارک؛ وضعیت ویزیت.
- سقف حیوانات ویزیت‌نشده (FR-023) و گذار Unvisited→Visited روی تکمیل اولین ویزیت.
- نمایش کارت‌محور در پنل مشتری و فهرست/پروفایل در پنل مدیر/پزشک.

## 2. قواعد
- `visit_status` با `unvisited` آغاز و فقط با اولین ویزیت `completed` معتبر به `visited` تغییر می‌کند (BR-05, BR-06).
- سن ذخیره نمی‌شود؛ محاسبه از `birth_date` (BR-04).
- نژاد باید متعلق به نوع انتخاب‌شده باشد (BR-03).
- سقف ویزیت‌نشده: `count(unvisited) < pet.max_unvisited_pets` در سرور؛ پیش‌فرض ۳ (BR-07, BR-08).
- در پنل مشتری، ایجاد حیوان فقط برای `customer_id = self`.
- تصویر: نوع/حجم از تنظیمات؛ ذخیره در `storage/app/private` با ارائه از Controller.

## 3. Serviceها
- `PetService`: create/update/delete(soft)/restore/find
- `PetVisitStatusService`: canAddUnvisited(customer), markVisitedOnFirstCompletedVisit(pet), counts(customer)
- `PetTypeService`, `PetBreedService`: CRUD با قید وابستگی
- `InsuranceService`: CRUD + محاسبه `validity` (VALID/EXPIRING_SOON/EXPIRED)

## 4. اعتبارسنجی
| فیلد | قاعده |
|---|---|
| customer_id | الزامی، مشتری معتبر و فعال/غیربایگانی |
| pet_type_id | الزامی، فعال |
| pet_breed_id | اختیاری، متعلق به نوع |
| name | الزامی، حداکثر 100 |
| gender | enum |
| birth_date | اختیاری، نباید در آینده باشد |
| weight_kg | اختیاری، > 0 و ≤ 500 |
| microchip_number | اختیاری، یکتا |
| identity_number | اختیاری |
| photo | اختیاری، mime/size مطابق تنظیمات |
| insurance.start_date/end_date | الزامی در صورت ثبت بیمه، end ≥ start |

## 5. Edge Cases و تست‌ها
- TEST-PET-001 (اجباری): محدودیت حیوانات ویزیت‌نشده (۳ → رد چهارم).
- TEST-PET-002 (اجباری): تکمیل اولین ویزیت → Visited + آزادسازی ظرفیت.
- TEST-PET-003: نژاد نامرتبط رد می‌شود.
- TEST-PET-004: محاسبه سن از تاریخ تولد.
- TEST-PET-005: اعتبارسنجی‌های Modal افزودن حیوان.
- TEST-PET-006: جلوگیری از ثبت مکرر (idempotency/disable).
- TEST-PET-007: آپلود تصویر و دسترسی محافظت‌شده.
- TEST-PET-008: یکتایی میکروچیپ.
- TEST-INS-001/002: ثبت بیمه و گزارش انقضا.

## 6. وابستگی‌ها
Customer، Settings (`pet.*`, `file_upload.*`), Monitoring، Medical (کمک به تشخیص اولین ویزیت).
