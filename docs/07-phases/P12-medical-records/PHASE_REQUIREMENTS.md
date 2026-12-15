# Phase Requirements — P12: Medical Records

## نیازمندی‌های تحت پوشش (خلاصه)
- `FR-003`
- `FR-016`
- `FR-023`

## نگاشت تسک → نیازمندی
| Task ID | عنوان | نیازمندی‌ها |
|---|---|---|
| `P12-T001` | جداول visits و medical_record_entries با مدل‌ها | FR-003 |
| `P12-T002` | جداول diseases, allergies و vaccinations با مدل‌ها | FR-003 |
| `P12-T003` | جدول medical_record_revisions (تاریخچه اصلاح) | FR-003 |
| `P12-T004` | MedicalRecordService: ثبت ویزیت Draft و ورودی‌های پرونده | FR-003 |
| `P12-T005` | VisitCompletionService: تکمیل ویزیت، همگام‌سازی نوبت و تغییر وضعیت حیوان | FR-003، FR-016، FR-023 |
| `P12-T006` | UI پزشک: فرم ثبت/تکمیل ویزیت و افزودن اقلام پرونده | FR-003 |
| `P12-T007` | نمایش پرونده پزشکی (Timeline) و تاریخچه اصلاحات برای پزشک/مدیر | FR-003 |
| `P12-T008` | دسترسی مشتری به خلاصه سوابق مجاز حیوان خود | FR-003، FR-022 |
