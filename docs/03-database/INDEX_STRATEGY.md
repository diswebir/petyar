# Index Strategy — استراتژی ایندکس‌گذاری

## 1. اصول

- هر FK ایندکس دارد.
- ایندکس‌ها بر پایه الگوهای کوئری واقعی هر ماژول تعریف شده‌اند؛ نه «همه ستون‌ها».
- از ایندکس‌های ترکیبی با ترتیب صحیح (ستون فیلتر پرانتخاب سپس مرتب/بازه) استفاده می‌شود.
- ایندکس‌های یکتا برای قیدهای کسب‌وکار حیاتی.

## 2. فهرست ایندکس‌های کلیدی

### appointments
| نام | ستون‌ها | نوع | کاربرد |
|---|---|---|---|
| idx_appt_doctor_start | (doctor_id, starts_at) | INDEX | Availability، تقویم پزشک (Main) |
| idx_appt_customer_start | (customer_id, starts_at) | INDEX | نوبت‌های مشتری، محدودیت روزانه/هفتگی |
| idx_appt_pet_start | (pet_id, starts_at) | INDEX | تاریخچه حیوان |
| idx_appt_status_start | (status, starts_at) | INDEX | داشبورد، گزارش وضعیت، Dashboard |
| uniq_appt_slot | appointment_slots(doctor_id, slot_start) | UNIQUE | جلوگیری از Double Booking 1 |
| idx_appt_doctor_status_day | (doctor_id, status, starts_at) | INDEX (پیشنهادی) | Availability/کوئری پرتکرار |
| idx_appt_deleted | (deleted_at) | INDEX | فیلتر Soft Delete |

### appointment_status_histories
`idx_ash_appt (appointment_id, created_at)`

### appointment_slots
`uniq_slot (doctor_id, slot_start)`، `idx_slot_range (doctor_id, slot_start, slot_end)` برای بازه‌ای.

### pets
`idx_pets_customer (customer_id)`، `idx_pets_type (pet_type_id)`، `idx_pets_status (visit_status)`، `idx_pets_customer_status (customer_id, visit_status)` برای محاسبه سقف ویزیت‌نشده، `uniq_microchip (microchip_number)`، `idx_pets_deleted (deleted_at)`.

### customers
`uniq_mobile_active (mobile, deleted_at)` یا ستون `mobile_active_key`، `idx_customers_active (is_active)`, `idx_customers_name (last_name, first_name)` برای جست‌وجو.

### doctors
`uniq_user (user_id)`، `idx_doctors_active (is_active)`، `uniq_license (license_number)`.

### doctor_assignments
`idx_da_customer (customer_id, ended_at)`، `idx_da_doctor (doctor_id, ended_at)`، قید یکتای فعال (ستون محاسباتی/Service).

### clinic_hours / doctor_schedules / holidays / leaves / exceptions
`idx_ch_day (day_of_week)`؛ `idx_ds_doctor_day (doctor_id, day_of_week)`؛ `uniq_holiday (date, type)`؛ `idx_leave_doctor_range (doctor_id, starts_at, ends_at)`؛ `idx_exc_scope_date (scope, scope_id, date)`.

### medical tables
همه `(pet_id, ...)` یا `(visit_id)`؛ `idx_visits_pet_date (pet_id, visit_date)`، `idx_visits_doctor_date (doctor_id, visit_date)`، `idx_vacc_next_due (next_due_date)`، `idx_insurance_end (end_date)`.

### activity_logs
`idx_act_cat_time (category, created_at)`، `idx_act_actor_time (actor_id, created_at)`، `idx_act_subject (subject_type, subject_id)`، `idx_act_event (event)`، `idx_act_module (module)`.

### uploaded_files / change_histories / revisions
`idx_uf_owner (owner_type, owner_id)`؛ `idx_ch_subject (subject_type, subject_id)`؛ `idx_mrr_subject (subject_type, subject_id)`.

### backup_records / error_logs
`idx_backup_status (status)`، `idx_backup_created (created_at)`؛ `idx_err_time (created_at)`، `idx_err_level (level)`.

## 3. بررسی و بهینه‌سازی

- در P19 با اجرای `EXPLAIN` روی کوئری‌های اصلی (Availability، داشبورد، گزارش‌ها) بررسی می‌شود.
- پرهیز از ایندکس اضافی روی ستون‌های کم‌انتخاب (مثل `is_active` تنها).
- در صورت رشد Data، بایگانی و پاکسازی لاگ‌ها طبق سیاست نگهداری انجام می‌شود.
