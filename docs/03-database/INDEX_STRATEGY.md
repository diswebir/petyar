# INDEX STRATEGY — استراتژی ایندکس و بهینه‌سازی

نسخه: 1.0 (PLAN) — تاریخ: 2026-12-15

## 1. اصول

1. هر ایندکس باید **Query مرجع** داشته باشد؛ ایندکس بدون Query حذف می‌شود.
2. ترتیب ستون‌ها در ایندکس ترکیبی: ستون‌های برابری (Selective) اول، سپس ستون بازه/مرتب‌سازی.
3. از ایندکس‌های تکراری/پرفشار غیرضروری روی جدول‌های پرنوشت پرهیز می‌شود (هزینه درج روی هاست مشترک).
4. همه FKها ایندکس دارند (MySQL آن را برای FK الزام می‌کند).
5. Pagination با `ORDER BY id` یا ایندکس مناسب انجام می‌شود؛ `OFFSET` بزرگ در گزارش‌ها بهینه می‌شود (keyset در صورت نیاز).

## 2. ایندکس‌های کلیدی به تفکیک جدول

### `appointments` (پرکاربردترین جدول)
| ایندکس | ستون‌ها | Query مرجع |
|---|---|---|
| `idx_appt_doctor_date_status` | (doctor_id, appointment_date, status) | Availability/تقویم پزشک/بررسی تداخل روز |
| `idx_appt_customer_start` | (customer_id, start_at) | «نوبت‌های من»، محدودیت‌های رزرو مشتری |
| `idx_appt_status_start` | (status, start_at) | انقضای Pending، نوبت‌های امروز/آینده، داشبورد |
| `idx_appt_pet_start` | (pet_id, start_at) | تاریخچه نوبت حیوان |
| `idx_appt_recurring` | (recurring_id) | عملیات مجموعه دوره‌ای |
| `uq_appt_active_slot` | UNIQUE (doctor_id, start_at, active_flag) | قید ضدتداخل |
| `uq_appt_code` | UNIQUE (code) | جست‌وجو با کد |

### `visits`
| ایندکس | ستون‌ها | Query مرجع |
|---|---|---|
| `idx_visits_pet_date` | (pet_id, visit_date) | پرونده بیمار/تایم‌لاین |
| `idx_visits_doctor_date` | (doctor_id, visit_date) | عملکرد پزشک/داشبورد |
| `uq_visits_appointment` | UNIQUE (appointment_id) | idempotency تکمیل ویزیت |
| `idx_visits_next_date` | (next_visit_date) | مراجعه بعدی/یادآوری |

### `pets`
| ایندکس | ستون‌ها | Query مرجع |
|---|---|---|
| `idx_pets_customer_status` | (customer_id, visit_status) | شمارش unvisited/Visited، محدودیت FR-023 |
| `idx_pets_type` | (pet_type_id) | گزارش به تفکیک نوع حیوان |
| `idx_pets_species`, `idx_pets_breed` | — | فیلترها |
| `idx_pets_created` | (created_at) | گزارش حیوانات جدید |

### `customers`
| ایندکس | ستون‌ها | Query مرجع |
|---|---|---|
| `uq_customers_code` | UNIQUE (customer_code) | جست‌وجو با کد |
| `uq_customers_mobile_active` | UNIQUE (mobile_active) | یکتایی موبایل فعال |
| `idx_customers_name` | (full_name) | جست‌وجوی نام |
| `idx_customers_status` | (status, created_at) | فیلتر وضعیت/گزارش |
| `idx_customers_mobile` | (mobile) | جست‌وجو با موبایل |

### `activity_logs` (حجم بالا)
| ایندکس | ستون‌ها | Query مرجع |
|---|---|---|
| `idx_logs_category_created` | (category, created_at) | تب‌های نوع گزارش + بازه |
| `idx_logs_module_created` | (module, created_at) | فیلتر ماژول + بازه |
| `idx_logs_actor_created` | (actor_id, created_at) | فعالیت کاربر |
| `idx_logs_entity` | (entity_type, entity_id) | تاریخچه یک رکورد |
| `idx_logs_action_created` | (action, created_at) | نوع رویداد |
> ایندکس روی `created_at` تنها اضافه نمی‌شود چون در همه ایندکس‌های ترکیبی انتهایی است.

### `medical_entries`
| ایندکس | ستون‌ها | Query مرجع |
|---|---|---|
| `idx_entries_record_time` | (medical_record_id, recorded_at) | تایم‌لاین پرونده |
| `idx_entries_visit` | (visit_id) | رکوردهای ویزیت |
| `idx_entries_type` | (type, recorded_at) | گزارش بیماری‌ها |

### `vaccination_records`
| ایندکس | ستون‌ها | Query مرجع |
|---|---|---|
| `idx_vacc_pet_date` | (pet_id, administered_at) | سوابق واکسن حیوان |
| `idx_vacc_due` | (next_due_date) | سررسید واکسن |

### `pet_insurances`
| ایندکس | ستون‌ها | Query مرجع |
|---|---|---|
| `idx_ins_pet_end` | (pet_id, end_date) | بیمه‌های حیوان |
| `idx_ins_end` | (end_date) | گزارش انقضا/نزدیک به انقضا |

### `backup_records`
| ایندکس | ستون‌ها | Query مرجع |
|---|---|---|
| `idx_backup_status_created` | (status, created_at) | فهرست/وضعیت آخرین بکاپ |
| `idx_backup_type_created` | (type, created_at) | سیاست نگهداری/هرس |

### جداول کوچک/متوسط
- `doctor_schedules (doctor_id, day_of_week, is_active)` — Availability
- `doctor_leaves (doctor_id, start_at, end_at)` — بررسی مرخصی
- `holidays (holiday_date, is_closed)` — بررسی تعطیلی روز و بازه
- `doctor_assignments (customer_id, unassigned_at)`, `(doctor_id, unassigned_at)` — Scope پزشک و تاریخچه
- `settings (group_key)`, `UNIQUE(key)`
- `notifications (user_id, read_at)`
- `uploaded_files (context)`, `(sha256)`
- `users (role_id, status)`, `UNIQUE(username/mobile/email)`

## 3. Queryهای مرجع و برنامه اجرا (EXPLAIN)

| Query | ایندکس هدف | معیار |
|---|---|---|
| نوبت‌های فعال پزشک در روز | `idx_appt_doctor_date_status` | range scan بدون full scan |
| شمارش unvisited مشتری | `idx_pets_customer_status` | index-only/ref |
| شاخص‌های داشبورد بازه | `idx_appt_status_start` + `idx_visits_doctor_date` | bounded range |
| لاگ‌های فیلترشده | ایندکس ترکیبی مربوط | `type=ref`, `key_len` مناسب |
| سررسید واکسن/بیمه | `idx_vacc_due` / `idx_ins_end` | range |
| جست‌وجوی مشتری نام/موبایل | `idx_customers_name`/`mobile` | `LIKE 'prefix%'` یا FULLTEXT در صورت نیاز |

## 4. راهبرد جست‌وجوی متنی

- جست‌وجوی پیشوندی نام/موبایل با `LIKE 'term%'` روی ایندکس؛ `%term%` برای مجموعه‌های کوچک (مشتریان) قابل قبول است ولی در گزارش‌های بزرگ با فیلترهای دیگر محدود می‌شود.
- در صورت نیاز به جست‌وجوی فارسی پیشرفته، `FULLTEXT` با collation مناسب در P19 ارزیابی می‌شود؛ در MVP ضروری نیست.
- نرمال‌سازی «ی/ك عربی» و نیم‌فاصله در لایه ورودی جست‌وجو (P07) انجام می‌شود (R-07).

## 5. قواعد پرهیز از ایندکس اضافی

- ایندکس‌های تکراری (پیشوندی از ایندکس دیگر) حذف می‌شوند.
- ستون‌های کم‌کاربرد/boolean تنها ایندکس نمی‌گیرند مگر در ترکیب با ستون selective.
- ایندکس‌های پوششی (Covering) تنها در صورت نیاز واقعی و اندازه‌سنجی اضافه می‌شوند.

## 6. بررسی در P19

- `EXPLAIN` همه Queryهای بخش ۳ ثبت و در `docs/06-testing/PERFORMANCE_REPORT.md` گزارش می‌شود.
- هر ایندکس جدید فقط با Query مرجع و اندازه‌گیری قبل/بعد اضافه می‌شود.
