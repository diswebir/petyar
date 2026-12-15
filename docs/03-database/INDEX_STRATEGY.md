# استراتژی ایندکس‌گذاری (Index Strategy)

**شناسه سند:** `DOC-DB-005` | **نسخه:** `1.0` | **تاریخ:** `2026-12-15` (`1405/09/24`)

## ۱. اصول
- هر کلید خارجی (FK) در InnoDB به‌طور خودکار ایندکس دارد (به‌صورت صریح نیز در Migration تعریف می‌شود).
- ایندکس‌های ترکیبی (Composite) بر اساس الگوی کوئری‌های پرتکرار (Equality اول، Range دوم، Sort سوم) طراحی شده‌اند.
- از ایجاد ایندکس‌های تکراری/بی‌استفاده (برای جلوگیری از کند شدن `INSERT/UPDATE` در هاست اشتراکی) پرهیز می‌شود.

## ۲. فهرست ایندکس‌های کلیدی عملکردی
| جدول | نام ایندکس | ستون‌ها | نوع | کوئری هدف |
|---|---|---|---|---|
| `users` | `uq_users_mobile_active` | `(mobile, active_flag)` | `UNIQUE` | ورود با موبایل بدون تداخل با بایگانی‌شده |
| `users` | `uq_users_username_active` | `(username, active_flag)` | `UNIQUE` | ورود با نام کاربری |
| `login_attempts` | `idx_login_attempts_lookup` | `(identifier, ip_address, attempted_at)` | `INDEX` | بررسی قفل موقت و Rate Limit |
| `customers` | `uq_customers_code` | `(customer_code)` | `UNIQUE` | جست‌وجو با شناسه داخلی |
| `customers` | `idx_customers_name` | `(last_name, first_name)` | `INDEX` | جست‌وجو و مرتب‌سازی مشتریان |
| `doctor_customer_assignments` | `uq_active_assignment_per_customer` | `(customer_id, active_marker)` | `UNIQUE` | تضمین حداکثر ۱ پزشک اصلی فعال |
| `doctor_customer_assignments` | `idx_dca_doctor_active` | `(doctor_id, is_active)` | `INDEX` | لیست مشتریان اختصاصی پزشک |
| `pets` | `uq_pets_code` | `(pet_code)` | `UNIQUE` | جست‌وجو با شناسه حیوان |
| `pets` | `idx_pets_customer_visit_status` | `(customer_id, visit_status, deleted_at)` | `INDEX` | شمارش سریع حیوانات `unvisited` |
| `pets` | `idx_pets_type_breed` | `(pet_type_id, pet_breed_id)` | `INDEX` | فیلتر و گزارش نوع/نژاد |
| `insurance_records` | `idx_insurance_end_date` | `(end_date, deleted_at)` | `INDEX` | گزارش بیمه‌های منقضی/نزدیک به انقضا |
| `clinic_schedules` | `idx_clinic_sched_day` | `(day_of_week, is_active)` | `INDEX` | محاسبه ساعات باز کلینیک |
| `holidays_and_exceptions` | `uq_holiday_date_type` | `(exception_date, exception_type, start_time)` | `INDEX` | بررسی تعطیلی/ساعات ویژه روز |
| `doctor_schedules` | `idx_doc_sched_day` | `(doctor_id, day_of_week, is_active)` | `INDEX` | محاسبه شیفت پزشک |
| `doctor_leaves_and_exceptions` | `idx_doc_leave_range` | `(doctor_id, start_date, end_date)` | `INDEX` | استعلام مرخصی پزشک |
| `doctor_booking_locks` | `uq_doc_lock_day` | `(doctor_id, lock_date)` | `UNIQUE` | قفل اتمیک `SELECT ... FOR UPDATE` |
| `appointments` | `uq_appointments_code` | `(appointment_code)` | `UNIQUE` | جست‌وجو با کد نوبت |
| `appointments` | `idx_apt_doctor_date_status` | `(doctor_id, appointment_date, status, start_time, blocked_until)` | `INDEX` | بررسی تداخل بازه و تقویم پزشک (Covering) |
| `appointments` | `idx_apt_customer_date_status` | `(customer_id, appointment_date, status)` | `INDEX` | سقف رزرو روزانه/هفتگی/فعال مشتری |
| `appointments` | `idx_apt_pet_date_status` | `(pet_id, appointment_date, status)` | `INDEX` | جلوگیری از دو نوبت هم‌زمان یک حیوان |
| `appointments` | `idx_apt_pending_expiry` | `(status, expires_at)` | `INDEX` | Cron انقضای خودکار نوبت‌های `pending` |
| `appointments` | `idx_apt_date_status` | `(appointment_date, status)` | `INDEX` | داشبورد مدیریت و گزارش‌های بازه‌ای |
| `visits` | `idx_visits_pet_date` | `(pet_id, visited_at)` | `INDEX` | تایم‌لاین پرونده پزشکی و آخرین مراجعه |
| `visits` | `idx_visits_doctor_date` | `(doctor_id, visited_at)` | `INDEX` | گزارش عملکرد پزشک و دسترسی `SELF_VIS` |
| `medical_record_entries` | `idx_mre_record_created` | `(medical_record_id, created_at)` | `INDEX` | نمایش ترتیب زمانی پرونده |
| `settings` | `uq_settings_key` | `(setting_key)` | `UNIQUE` | واکشی تنظیمات |
| `settings` | `idx_settings_group` | `(setting_group)` | `INDEX` | نمایش تب‌های ۱۹گانه تنظیمات |
| `activity_logs` | `idx_act_channel_created` | `(channel, created_at)` | `INDEX` | فیلتر کانال لاگ و پاک‌سازی نگهداری |
| `activity_logs` | `idx_act_actor_created` | `(actor_user_id, created_at)` | `INDEX` | روند فعالیت یک پزشک یا مشتری |
| `activity_logs` | `idx_act_module_action` | `(module, action, created_at)` | `INDEX` | فیلتر ماژول و عملیات |
| `activity_logs` | `idx_act_subject` | `(subject_type, subject_id)` | `INDEX` | تاریخچه رویدادهای یک رکورد خاص |
| `audit_logs` | `idx_audit_subject` | `(auditable_type, auditable_id, created_at)` | `INDEX` | تاریخچه تغییرات یک رکورد |
| `notifications` | `idx_notif_user_read` | `(user_id, read_at, created_at)` | `INDEX` | شمارش و لیست اعلان‌های خوانده‌نشده |
| `backup_records` | `idx_backup_status_created` | `(status, created_at)` | `INDEX` | تاریخچه بکاپ و سیاست نگهداری |

## ۳. تأیید عملکرد در `P19`
در تسک `P19-T007`، برای ۱۰ کوئری سنگین (Availability، Conflict Check، Dashboard KPIs، تقویم تجمیعی، فیلتر Activity Log، گزارش بیمه‌ها، لیست مشتریان/حیوانات) خروجی `EXPLAIN` روی دیتاست تستی (`1000` مشتری، `3000` حیوان، `20000` نوبت، `100000` لاگ) بررسی می‌شود تا هیچ `FULL TABLE SCAN` ناخواسته‌ای وجود نداشته باشد.
