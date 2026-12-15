# Doctor Module — ماژول پزشکان (FR-006, FR-007, FR-011)

## 1. دامنه
- ایجاد/ویرایش حساب و پروفایل پزشک، تخصص، شماره پروانه، مدت ویزیت پیش‌فرض، استراحت.
- وضعیت فعالیت (فعال/غیرفعال)؛ برنامه کاری هفتگی و مرخصی (جزئیات زمان‌بندی در CALENDAR_ENGINE).
- اختصاص مشتریان و دسترسی به پرونده‌های مجاز.

## 2. قواعد
- هر پزشک یک `users` با نقش `doctor` و ردیف `doctors` دارد.
- پزشک غیرفعال: ورود ممنوع، دریافت نوبت جدید ممنوع، نوبت‌های آینده نیازمند بازتخصیص/لغو (BR-24).
- دسترسی داده: نوبت‌های خود، حیوانات مشتریان اختصاص‌یافته فعلی + حیوانات دارای سابقه ویزیت این پزشک (Permission Matrix).
- مدت ویزیت/استراحت پزشک اگر NULL باشد از تنظیمات پیش‌فرض می‌آید.

## 3. Serviceها
- `DoctorService`: create(with user)/update/deactivate/activate
- `DoctorScheduleService`: setWeeklySchedule (سازگارسازی با ساعت کلینیک), addLeave, removeLeave
- `DoctorAccessService`: allowedPetIds(doctor), canAccessPet(doctor, pet)

## 4. اعتبارسنجی
| فیلد | قاعده |
|---|---|
| username | الزامی، یکتا |
| password | الزامی در ایجاد، حداقل ۸ کاراکتر |
| first_name/last_name | الزامی |
| specialty | اختیاری، حداکثر 120 |
| license_number | اختیاری، یکتا |
| visit_duration_minutes | اختیاری، 5..240 |
| rest_gap_minutes | اختیاری، 0..120 |
| schedule ranges | start < end، بدون هم‌پوشانی، subset ساعت کلینیک |

## 5. Edge Cases و تست‌ها
- TEST-DOCTOR-001: ایجاد پزشک و ورود.
- TEST-DOCTOR-002: غیرفعال‌سازی و اثر آن (ورود/نوبت).
- TEST-DOCTOR-003: برنامه کاری معتبر/نامعتبر.
- TEST-DOCTOR-004: تغییر پزشک مشتری و تاریخچه.
- TEST-DOCTOR-005: دسترسی پزشک فقط به پرونده‌های مجاز (با TEST-PERM-001).
- TEST-SCHED-006..010: مرخصی و سازگاری بازه‌ها.
