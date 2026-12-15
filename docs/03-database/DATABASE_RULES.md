# DATABASE RULES — قوانین یکپارچگی، ضدتداخل، بایگانی و Audit

نسخه: 1.0 (PLAN) — تاریخ: 2026-12-15

## 1. قواعد عمومی

1. **موتور/مجموعه‌کاراکتر:** InnoDB، `utf8mb4`, `utf8mb4_unicode_ci`؛ همه جداول دارای PK و FK ایندکس‌دار.
2. **نام‌گذاری:** snake_case انگلیسی؛ FK با `_id`.
3. **زمان‌ها:** لحظه‌ها `DATETIME` میلادی **UTC** (A-16/BR-44؛ ساخت با `DateTimeZone('UTC')` و تبدیل مرزی به `Asia/Tehran` در نمایش/ورودی)؛ تاریخ‌های بدون ساعت `DATE` میلادی با معنای روز محلی `Asia/Tehran` (مثل `appointment_date`، `birth_date`، `holiday_date`)؛ ساعت‌های روز `TIME` محلی (جزئیات در DATA_DICTIONARY).
4. **حذف:** Hard Delete در موجودیت‌های دارای سابقه (مشتری، حیوان، پزشک، نوبت، ویزیت، رکورد پزشکی، فایل ارجاع‌دار) ممنوع است؛ معادل نرم: `status`, `archived_at`, `unassigned_at`, یا وضعیت پایانی. حذف فیزیکی فقط برای داده‌های فنی بی‌ارجاع (slot_locks قدیمی، لاگ طبق Retention) مجاز است.
5. **بدون ستون محاسبه‌شده غیرضروری:** سن، وضعیت اعتبار بیمه و ... محاسبه می‌شوند (جدول `DATA_DICTIONARY` بخش ۴). استثناهای denormalized کنترل‌شده: `pets.visit_status`, `appointments.duration_min/buffer_min/effective_end_at` با دلیل صریح.
6. **JSON:** فقط برای داده‌های ساخت‌یافته غیرقابل نرمال‌سازی (meta_json, data_json, value_json) با اندازه محدود.

## 2. ستون‌های تولیدشده (Generated Columns)

برای اعمال قیود جزئی یکتایی در MySQL/MariaDB از ستون‌های تولیدشده Stored استفاده می‌شود:

| جدول | ستون | بیان | قید |
|---|---|---|---|
| customers | mobile_active | `IF(status <> 'archived', mobile, NULL)` | `UNIQUE` |
| doctor_assignments | active_primary_key | `IF(is_primary=1 AND unassigned_at IS NULL, CONCAT(customer_id,':',doctor_id), NULL)` | `UNIQUE` |
| appointments | active_flag | `IF(status IN ('pending','confirmed','in_progress'), 1, NULL)` | بخشی از `UNIQUE(doctor_id, start_at, active_flag)` |

> سازگاری: MariaDB 10.2+ و MySQL 5.7+ از Generated Columns پشتیبانی می‌کنند (MySQL 8 برای ایندکس ثانویه روی ستون مجازی نیازمند Stored/VIRTUAL با پشتیبانی است؛ برای اطمینان از `STORED` استفاده می‌شود). در `DATABASE_SCHEMA` ذکر شده است.

## 3. قیدهای CHECK (در صورت پشتیبانی نسخه؛ در غیر این صورت اعتبارسنجی سرویس + تست)

- `appointments`: `start_at < end_at`، `end_at <= effective_end_at`
- `doctor_profiles`: `default_visit_duration_min BETWEEN 5 AND 120`، `default_buffer_min BETWEEN 0 AND 60`
- `clinic_schedules`, `doctor_schedules`: `start_time < end_time`، `day_of_week BETWEEN 0 AND 6`
- `doctor_leaves`: `end_at >= start_at`
- `pet_insurances`: `end_date >= start_date`
- `pets`: `weight_kg IS NULL OR weight_kg BETWEEN 0.01 AND 500`
- `recurring_appointments`: `max_occurrences IS NULL OR max_occurrences BETWEEN 1 AND 24`

## 4. ضدتداخل رزرو (FR-013 / ADR-006) — تفصیل کامل

### 4.1 Invariant
> برای هر پزشک، هیچ دو نوبت فعال (`pending`, `confirmed`, `in_progress`) نباید بازه‌های `[start_at, effective_end_at)` هم‌پوشان داشته باشند.

### 4.2 لایه‌ها
1. **لایه ۱ — سریال‌سازی تراکنشی (لازم برای هم‌پوشانی با start متفاوت):**  
   در `BookingService::create` داخل `BEGIN`:
   ```sql
   INSERT INTO slot_locks (doctor_id, lock_date, created_at)
   VALUES (:doctor, :date, NOW())
   ON DUPLICATE KEY UPDATE doctor_id = doctor_id;
   SELECT doctor_id FROM slot_locks WHERE doctor_id=:doctor AND lock_date=:date FOR UPDATE;
   ```
   سپس بازخوانی نوبت‌های فعال همان پزشک در همان روز (`SELECT ... WHERE doctor_id=? AND appointment_date=? AND status IN ('pending','confirmed','in_progress')`؛ `lock_date` و `appointment_date` هر دو **تاریخ محلی `Asia/Tehran`** هستند) و بررسی هم‌پوشانی در PHP: `start < existing.effective_end_at AND existing.start_at < effective_end_at`.
   > نکته: بازه‌های `start_at`/`effective_end_at` در **UTC** ذخیره می‌شوند؛ مقایسه هم‌پوشانی با همان نمایش UTC انجام می‌شود و مرز روز برای قفل/فیلتر با تبدیل به `Asia/Tehran` تعیین می‌گردد.
2. **لایه ۲ — قید DB (برای هم‌زمانی با start یکسان، حتی اگر کد دچار نقص شود):**  
   `UNIQUE (doctor_id, start_at, active_flag)`. تلاش برای درج تکراری → SQLSTATE 23000 → `SlotUnavailableException`.
3. **پردازش خطا:** تراکنش Rollback؛ در Deadlock (1213) حداکثر ۲ بار Retry با backoff کوتاه؛ پس از آن `SlotUnavailable`.

### 4.3 آزادسازی
- انتقال به `cancelled`, `rejected`, `no_show`, `expired` → `active_flag` به NULL تولید می‌شود → قید یکتایی آزاد و Availability بلافاصله قابل رزرو است.
- `slot_locks` نیازی به حذف ندارد (ردیف قفل باقی می‌ماند برای سریال‌سازی؛ اندازه‌اش محدود است: پزشکان × روزهای دارای رزرو).

### 4.4 تست‌های الزامی
- **TEST-BOOKING-001:** دو پردازش/اتصال واقعی هم‌زمان → فقط یک نوبت فعال.
- **TEST-BOOK-006:** نوبت 10:00–10:30 (buffer تا 10:40) و تلاش 10:20 → رد.
- **TEST-BOOK-008:** خطای پس از INSERT → Rollback بدون نیمه‌رکورد.

## 5. یکپارچگی عملیات چندجدولی (Transactions)

| عملیات | جداول در یک تراکنش | جداسازی/Rollback |
|---|---|---|
| ایجاد مشتری | customers + customer_history + activity_logs | اتمیک؛ Audit پس از Commit نیز مجاز است |
| اختصاص پزشک | doctor_assignments (بستن قبلی + ایجاد جدید) | اتمیک؛ قید یکتایی فعال |
| ایجاد نوبت | slot_locks + appointments + appointment_history | اتمیک (ADR-006) |
| انتقال وضعیت نوبت | appointments + appointment_history (+ logs) | اتمیک؛ `UPDATE ... WHERE id=? AND status=?` (optimistic) |
| تکمیل ویزیت | visits + medical_entries + vaccination_records + appointments + appointment_history + pets | اتمیک؛ idempotent با UNIQUE(appointment_id) |
| ثبت فایل | uploaded_files + جدول ارجاع‌دهنده | اتمیک رکورد؛ فایل فیزیکی در صورت خطا پاک‌سازی |
| بازیابی بکاپ | بازنویسی جداول | با بکاپ ایمنی قبلی و گزارش نتیجه |

## 6. بایگانی و Soft Delete

| موجودیت | مکانیزم | اثر بر Queryها |
|---|---|---|
| customers | `status='archived'`, `archived_at` | فیلتر پیش‌فرض حذف archived؛ نمایش با فیلتر؛ mobile آزاد می‌شود |
| pets | `status='archived'` | مشابه |
| users | `status='inactive'` | ورود ممنوع؛ سوابق حفظ |
| doctor_profiles | `is_active=0` | در رزرو/اختصاص جدید نمایش داده نمی‌شود |
| appointments | وضعیت‌های پایانی | در گزارش‌ها با وضعیت؛ آزادسازی ظرفیت |
| backup_records | `status='deleted'` (حذف منطقی) + حذف فایل | تاریخچه حفظ |
| activity_logs | Retention (حذف قدیمی‌ها طبق سیاست) | — |

## 7. Audit و Log

- هر تغییر در مشتری → `customer_history` (before/after فیلدهای غیرحساس).
- هر رویداد حساس → `activity_logs` (actor, role, module, action, entity, status, ip).
- خطای سیستمی → `error_logs` با correlation_id.
- رکوردهای پزشکی در Audit فقط با نوع/شناسه ثبت می‌شوند، نه متن (BR-36).
- لاگ‌ها قابل ویرایش توسط کاربر نیستند؛ حذف فقط طبق Retention.

## 8. پشتیبان‌گیری و بازیابی (استراتژی داده)

- پشتیبان شامل: dump دیتابیس (ساختار + داده) + فایل‌های `storage/app/uploads/*` و `storage/app/documents/*` + تنظیمات ضروری (`config.php` بدون نمایش توکن یا فایل تنظیمات فیلترشده).
- هر یک از بخش‌ها قابل انتخاب توسط مدیر است (Database, Uploaded Files, Pet Images, Documents, Required Settings).
- سلامت فایل با SHA-256 و تست بازشدن آرشیو بررسی می‌شود.
- بازیابی: اعتبارسنجی فایل → بکاپ ایمنی → بازنویسی → گزارش؛ محدود به Admin و با تأیید صریح.
- نگهداری: تعداد نسخه‌های هر نوع طبق تنظیمات؛ حذف نسخه‌های قدیمی به‌صورت منطقی (رکورد deleted) + حذف فایل.

## 9. یکپارچگی داده‌های خاص

| قاعده | توضیح |
|---|---|
| یک شناسنامه per pet | `UNIQUE(pet_identities.pet_id)` |
| یک پرونده per pet | `UNIQUE(medical_records.pet_id)` |
| یک ویزیت per appointment | `UNIQUE(visits.appointment_id)` (NULL چند مجاز) |
| یک تعطیلی مؤثر per date | `UNIQUE(holidays.holiday_date)` |
| یک تنظیم per key | `UNIQUE(settings.key)` |
| نژاد متعلق به گونه درست | اعتبارسنجی سرویس در زمان ذخیره pet |
| مرخصی فعال در بازه نوبت | Availability و BookingService بررسی می‌کنند |
