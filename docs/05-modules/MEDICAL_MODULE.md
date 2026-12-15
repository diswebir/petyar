# طراحی ماژول پرونده پزشکی (`MOD-05` — Medical Records)

**شناسه سند:** `DOC-MOD-005` | **نیازمندی‌ها:** `FR-003` | **فاز:** `P12` | **جداول مالک:** `visits`, `medical_records`, `medical_record_entries`, `pet_diseases`, `pet_allergies`, `vaccination_records`

## ۱. مسئولیت‌ها
- نگهداری سرپرونده پزشکی یکتا برای هر حیوان (`medical_records`).
- ثبت ویزیت (`visits`) متصل به نوبت (`appointment_id`)، حیوان، مشتری، پزشک و ثبت‌کننده.
- ثبت و نمایش تایم‌لاین ورودی‌های پزشکی (`medical_record_entries`) — **کاملاً Append-Only** (بدون بازنویسی سوابق قبلی).
- مدیریت بیماری‌ها (`pet_diseases`) با شدت و وضعیت (`active`/`chronic`/`resolved`) و تاریخ تشخیص/بهبود (قابل گزارش‌گیری).
- مدیریت حساسیت‌ها (`pet_allergies`) با نمایش هشدار برجسته بالای صفحه پرونده پزشکی (به‌ویژه حساسیت‌های `severe`/`life_threatening`).
- مدیریت سوابق واکسیناسیون (`vaccination_records`) با نام، سری ساخت، سازنده، تاریخ تزریق و موعد یادآور بعدی.
- پیوست مدارک پزشکی (آزمایش، تصویربرداری، نسخه) از طریق `pet_documents` و `PrivateStorageService`.

## ۲. جریان اتمیک تکمیل ویزیت (`VisitCompletionService`)
وقتی پزشک نوبت را تکمیل می‌کند (`DB::transaction`):
1. بررسی Policy دسترسی و وضعیت نوبت (`confirmed` یا `in_progress`).
2. اعتبارسنجی فرم ویزیت (`chief_complaint` و `actions_taken` الزامی).
3. ایجاد ردیف `visits` (و در صورت ورود، `pet_diseases`، `pet_allergies`، `vaccination_records` و `medical_record_entries`).
4. به‌روزرسانی وزن حیوان در `pets.weight_kg` در صورت ثبت وزن جدید در ویزیت.
5. گذار وضعیت نوبت به `completed` از طریق `AppointmentStateMachine` (`MOD-06`).
6. اگر `visit_type.is_clinical = true` باشد: فراخوانی `PetVisitStatusService::markVisitedIfUnvisited($petId, $visit->id, $visit->visited_at)` — تغییر `unvisited` → `visited` و آزادسازی ظرفیت ثبت حیوان مشتری!
7. ثبت رویداد خلاصه (بدون متن بالینی!) در `activity_logs` و `audit_logs`، و ارسال اعلان برای مشتری.

## ۳. قانون عدم بازنویسی و اصلاح (Amendment)
- هیچ رکوردی در این ماژول `DELETE` نمی‌شود.
- ثبت ویزیت جدید همواره ردیف جدید می‌سازد.
- در صورت خطای نگارشی، فقط پزشک ثبت‌کننده (در بازه قابل تنظیم، پیش‌فرض ۴۸ ساعت، یا هر زمان برای مدیر) می‌تواند عملیات `Amend` را با وارد کردن **`amendment_reason` اجباری** انجام دهد که `amended_at` را پر و نسخه کامل قبل/بعد (با ماسک متن محرمانه در لاگ عمومی، و نگهداری رمزنگاری‌شده در ممیزی بالینی) را ثبت می‌کند.
