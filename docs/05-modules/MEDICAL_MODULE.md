# Medical Module — ماژول پرونده پزشکی (FR-003, FR-016, FR-023)

## 1. دامنه
- پرونده پزشکی Append-Only هر حیوان: ویزیت‌ها، ورودی‌های عمومی، بیماری‌ها، حساسیت‌ها، واکسیناسیون، تاریخچه اصلاحات.
- تکمیل ویزیت توسط پزشک → گذار نوبت به `completed` و تغییر وضعیت حیوان در صورت اولین ویزیت.
- مستندات و مدارک پزشکی (از `uploaded_files`/`pet_documents`).

## 2. قواعد
- ثبت ویزیت جدید داده قبلی را بازنویسی نمی‌کند (BR-25).
- اصلاح رکورد پزشکی: نسخه قبل در `medical_record_revisions` و اعمال تغییر روی رکورد با `changed_fields`.
- حذف فیزیکی ممنوع؛ ابطال با دلیل (اختیاری در آینده).
- هر ویزیت به حیوان، پزشک، تاریخ ثبت، نوبت مرتبط (اختیاری) و ثبت‌کننده گره می‌خورد.
- تکمیل ویزیت معتبر: ویزیت با `status=completed` که توسط پزشک مجاز ثبت شده باشد.

## 3. Serviceها
- `MedicalRecordService`: addVisit/addEntry/addDisease/addAllergy/addVaccination/revise
- `VisitCompletionService`: completeVisit(visit) → رویداد `VisitCompleted` → `PetVisitStatusService` + به‌روزرسانی نوبت مرتبط
- `MedicalAccessService`: بررسی دسترسی پزشک/مشتری/مدیر به پرونده

## 4. اعتبارسنجی
| فیلد | قاعده |
|---|---|
| pet_id | الزامی، حیوان معتبر و مجاز برای پزشک |
| visit_date | الزامی، معتبر، نه خیلی آینده |
| diagnosis_summary/chief_complaint | اختیاری، متن |
| next_visit_date | اختیاری، ≥ تاریخ ویزیت |
| vaccination.administered_at | الزامی |
| vaccination.next_due_date | اختیاری، > administered_at |

## 5. Edge Cases و تست‌ها
- TEST-MED-001: ثبت ویزیت Draft و تکمیل.
- TEST-MED-002: افزودن بیماری/حساسیت/واکسن به پرونده.
- TEST-MED-003: اصلاح رکورد، حفظ تاریخچه.
- TEST-MED-004: عدم دسترسی پزشک غیرمجاز به پرونده.
- TEST-MED-005: مشاهده سوابق مجاز توسط مشتری (خلاصه).
- TEST-MED-006: تکمیل ویزیت از نوبت و همگام‌سازی وضعیت نوبت.
- TEST-PET-002 (تقویت): اولین ویزیت → Visited.
- TEST-MED-007: لاگ تکمیل ویزیت بدون متن پرونده.
