# ARCHITECTURE DECISIONS — سوابق تصمیم معماری (ADR)

هر تصمیم مهم با قالب Context / Decision / Alternatives / Consequences / Status ثبت می‌شود. تغییر هر ADR نیازمند ADR جدید با ارجاع و تأیید کارفرما (قاعده ۱۵ MASTER_PROMPT) است.

---

## ADR-001 — انتخاب پشته فناوری سازگار با cPanel

- **Status:** Proposed (تأیید در Q-10)
- **Context:** محصول باید روی هاست اشتراکی cPanel بدون SSH/Docker/Node-runtime/Redis نصب و اجرا شود؛ حجم بسته و سادگی استقرار اولویت دارد؛ تیم توسعه نیازمند سرعت و نگهداشت‌پذیری است.
- **Decision:** PHP 8.1+ با **هسته سبک اختصاصی** (Router/Middleware/Service/Repository/View/Migrator) + PDO + MySQL/MariaDB InnoDB + `utf8mb4`. Composer فقط برای توسعه و بسته‌بندی `vendor/` در انتشار. Frontend با Tailwind CLI + esbuild به‌صورت pre-built.
- **Alternatives:** (1) Laravel بسته‌بندی‌شده: امکانات آماده اما حجم بیشتر و ریسک‌های cache/queue/env روی هاست اشتراکی؛ (2) CodeIgniter 4: سبک‌تر اما همچنان وابستگی چارچوبی؛ (3) WordPress/Plugin: نامناسب برای دامنه و امنیت.
- **Consequences:** + کمینه ریسک استقرار، + کنترل کامل Query/قفل/تراکنش، − نیاز به الگوهای منظم و تست‌های دقیق‌تر برای جلوگیری از پراکندگی کد. در صورت انتخاب Laravel، نگاشت ساختار در PROJECT_STRUCTURE مستند خواهد شد.

## ADR-002 — معماری Modular Monolith لایه‌ای

- **Status:** Accepted (PLAN)
- **Context:** دامنه چندماژولی (CRM، Pets، Booking، Medical، Reports، Backup) با تیم/Agentهای متعدد؛ محدودیت منابع هاست؛ نیاز به تست‌پذیری و مرزهای روشن.
- **Decision:** Modular Monolith با لایه‌های Presentation → HTTP → Service → Repository → Data، و ماژول‌های دامنه با Service API و Domain Events پس از Commit؛ بدون چرخه وابستگی.
- **Alternatives:** Microservices (پیچیدگی استقرار و زیرساخت غیرممکن روی هاست مشترک)؛ تک‌لایه‌ای بدون ماژول (کاهش نگهداشت‌پذیری).
- **Consequences:** + استقرار واحد، + تست‌پذیری، − انضباط در مرز ماژول‌ها لازم است (قواعد MODULE_ARCHITECTURE).

## ADR-003 — احراز هویت نشست‌محور + RBAC deny-by-default

- **Status:** Accepted (PLAN)
- **Context:** سامانه خصوصی، سه نقش، بدون نیاز به API عمومی/Token برای کلاینت خارجی؛ امنیت نشست و کنترل مجوز ضروری.
- **Decision:** Session-based auth با کوکی `HttpOnly`, `SameSite=Lax`, `Secure` در HTTPS؛ چرخش Session ID پس از ورود؛ انقضای بی‌کاری؛ قفل موقت پس از ۵ تلاش؛ RBAC با `permissions` اتمیک و `Authorizer`؛ Policy و Scope در Repository.
- **Alternatives:** JWT برای SPA/API (نیاز نداشته و مدیریت ابطال سخت‌تر)؛ فقط کنترل UI (نقض صریح MASTER_PROMPT).
- **Consequences:** + سادگی و امنیت، − همه مسیرها باید Middleware مجوز داشته باشند (تست ماتریس دسترسی).

## ADR-004 — تقویم شمسی با کتابخانه داخلی

- **Status:** Accepted (PLAN)
- **Context:** همه تاریخ‌های نمایشی شمسی، ذخیره میلادی، پشتیبانی کبیسه و مرز سال، منطقه Asia/Tehran، رزرو دوره‌ای بر مبنای شمسی.
- **Decision:** کلاس `JalaliDate` (تبدیل دوطرفه دقیق، parse/format، شروع هفته شنبه، نام ماه فارسی) با تست‌های مرزی؛ Date Picker سبک بومی JS؛ تبدیل در لایه سرویس/Helper. ذخیره `DATE`/`DATETIME` میلادی و UTC برای لحظه‌ها.
- **Alternatives:** کتابخانه‌های خارجی PHP/JS (وابستگی بیشتر و ریسک CDN)؛ ذخیره شمسی (نقض نیازمندی).
- **Consequences:** + کنترل و تست کامل، − نیازمند تست‌های دقیق مرزی (TEST-CALENDAR-001..005).

## ADR-005 — شناسه‌ها و کدهای نمایشی

- **Status:** Accepted (PLAN)
- **Context:** نیاز به کلیدهای کارا برای FK/ایندکس و شناسه‌های خوانا برای کاربر (مشتری/حیوان/نوبت).
- **Decision:** کلید اصلی `BIGINT UNSIGNED AUTO_INCREMENT` (نام `id`). کدهای نمایشی یکتا در ستون‌های جدا: `customers.customer_code`, `pets.pet_code`, `appointments.code` (قابل تولید با پیشوند و شمارنده/تصادفی خوانا). هیچ منطق تجاری به مقدار کد وابسته نیست.
- **Alternatives:** ULID/UUID برای همه جداول (حجم/پیچیدگی ایندکس بیشتر روی هاست مشترک)؛ شناسه فقط کد (ضعف FK و یکپارچگی).
- **Consequences:** + کارایی و سادگی، + شناسه خوانا، − تولید یکتای کد با قید UNIQUE و retry.

## ADR-006 — ضدتداخل رزرو با دو لایه دفاعی

- **Status:** Accepted (PLAN)
- **Context:** FR-013 الزام جلوگیری از Double Booking و Race Condition در سطح Backend/Database؛ بررسی هم‌پوشانی کل بازه ویزیت + buffer؛ دو درخواست هم‌زمان فقط یکی موفق.
- **Decision:**
  1. **لایه اول (سریال‌سازی):** در یک تراکنش `REPEATABLE READ`، ابتدا ردیف قفل روزانه `slot_locks (doctor_id, lock_date)` با `INSERT ... ON DUPLICATE KEY UPDATE` و سپس `SELECT ... FOR UPDATE` قفل می‌شود؛ سپس نوبت‌های فعال همان روز پزشک بازخوانی و هم‌پوشانی `[start_at, effective_end_at)` بررسی می‌شود؛ سپس INSERT و COMMIT.
  2. **لایه دوم (قیود):** قید یکتایی/قید نهایی برای نوبت‌های فعال با `start_at` یکسان (`UNIQUE (doctor_id, start_at, active_flag)` با `active_flag` تولیدشده/محاسبه‌شده یا ستون `active_slot_key` که برای وضعیت‌های فعال مقدار `doctor_id:start_at` و برای غیرفعال `NULL` دارد) + `CHECK (start_at < end_at AND end_at <= effective_end_at)`.
  3. **پردازش خطا:** `SQLSTATE 23000` (Duplicate) یا تشخیص هم‌پوشانی → `SlotUnavailableException` (409) با پیام فارسی؛ Retry محدود (۲ بار) در Deadlock (1213).
  4. **آزادسازی:** تغییر وضعیت به غیرفعال `active_slot_key` را `NULL` می‌کند و اسلات بلافاصله آزاد است.
- **Alternatives:** فقط `SELECT ... FOR UPDATE` روی ردیف پزشک (گلوگاه برای همه روزها)؛ فقط unique روی `start_at` (هم‌پوشانی با start متفاوت/مدت بلندتر را نمی‌گیرد)؛ فقط بررسی اپلیکیشن (Race‌پذیر).
- **Consequences:** + تضمین دو لایه و تست هم‌زمانی واقعی (TEST-BOOKING-001)، + آزادسازی طبیعی، − نیازمند قفل روزانه و مدیریت Deadlock.

## ADR-007 — رزرو دوره‌ای بر مبنای تقویم شمسی

- **Status:** Accepted (PLAN)
- **Context:** FR-017 و FR-020؛ کاربر انتظار «هر ماه»/«هر سال» شمسی را دارد؛ تبدیل نباید روز را جابه‌جا کند.
- **Decision:** محاسبه رخدادها بر مبنای تاریخ شمسی (سال/ماه/روز) با `RecurrenceCalculator`؛ پایان/تعداد؛ سیاست برخورد A-12 قابل تنظیم؛ هر رخداد از مسیر BookingService.
- **Alternatives:** مبنای میلادی (تجربه کاربری ضعیف برای مراجعات ماهانه شمسی).
- **Consequences:** + تجربه کاربری درست، − نیاز به تبدیل دقیق و تست‌های ماه‌های ۳۰/۳۱ روزه و اسفند.

## ADR-008 — موتور PDF فارسی

- **Status:** Proposed (نهایی‌سازی در P17)
- **Context:** خروجی PDF با شکل‌دهی صحیح حروف فارسی و RTL؛ بدون CDN و با امکان بسته‌بندی روی هاست.
- **Decision (پیشنهاد):** استفاده از کتابخانه PHP فارسی‌سازگار (ارزیابی `mpdf/mpdf` یا `dompdf/dompdf` با فونت Vazirmatn) بسته‌بندی‌شده در vendor؛ در صورت مشکل مجوز/اندازه، جایگزین: صفحه چاپ HTML با `@media print` و راهنمای «چاپ به PDF» مرورگر (مستند به‌عنوان گزینه رسمی).
- **Consequences:** + خروجی سرورساید، − افزایش حجم vendor؛ نیاز به تست بصری Persian shaping (TEST-REP-009).

## ADR-009 — دارایی‌های Frontend و Build

- **Status:** Accepted (PLAN)
- **Context:** بدون Node روی هاست؛ نیاز به Design System و JS بدون CDN.
- **Decision:** Tailwind CSS CLI + esbuild در محیط توسعه؛ خروجی minified/hashed در `public/assets/`؛ فونت، آیکون و ApexCharts محلی. هیچ درخواست خارجی در صفحات.
- **Alternatives:** CDN (ممنوع)، Tailwind Play CDN (ممنوع در Production).
- **Consequences:** + استقلال کامل، − نیاز به اجرای build در توسعه/CI و بررسی نسخه‌های خروجی در بسته.

## ADR-010 — فهرست‌های دامنه و تنظیمات در دیتابیس

- **Status:** Accepted (PLAN)
- **Context:** FR-002 (انواع/نژاد قابل تنظیم)، FR-008 (تنظیمات ماژولار)، پرهیز از Hardcode.
- **Decision:** `pet_types`, `species`, `breeds`, `diseases`, `settings` جداول دیتابیس با Seed اولیه؛ ثابت‌های فقط برای Enumهای سیستمی (وضعیت‌های نوبت/ویزیت) در کد مرکزی.
- **Consequences:** + انعطاف مدیریتی، − نیاز به مدیریت ارجاع/غیرفعال‌سازی به‌جای حذف.

## ADR-011 — ذخیره فایل و مدارک

- **Status:** Accepted (PLAN)
- **Context:** تصاویر حیوان (FR-002/FR-024)، مدارک پزشکی (FR-003)، لوگو/برند (FR-009)، بکاپ‌ها (FR-027)؛ امنیت و کنترل دسترسی (بند ۱۶).
- **Decision:** ذخیره در `storage/app/uploads/...` و `storage/backups/` خارج از وب‌روت یا محافظت‌شده با `.htaccess`؛ نام تصادفی؛ سرو از طریق Controller با Policy و Audit؛ اعتبارسنجی MIME واقعی و اندازه از Settings.
- **Alternatives:** ذخیره در `public/uploads` (افشا و اجرای احتمالی).
- **Consequences:** + امنیت، − نیاز به Endpoint دانلود و مدیریت مسیرها در استقرار.

## ADR-012 — منطق تخصیص و دسترسی پزشک

- **Status:** Accepted (PLAN)
- **Context:** FR-007 (اختصاص پزشک، تغییر، دسترسی قبلی/جدید، مراجعه به پزشک دیگر)؛ A-13.
- **Decision:** جدول `doctor_assignments` با `is_primary` فعال یکتا؛ Policy دسترسی: پزشک جدید کامل؛ پزشک قبلی فقط خواندن سوابق تاریخی؛ دسترسی موردی با `referral_access` (نوبت/ارجاع) و ثبت Audit.
- **Consequences:** + شفافیت و قابلیت ردیابی، − پیچیدگی Policy که با تست‌های TEST-DOC-006..008 پوشش می‌یابد.

---

## نمایه تصمیم‌ها

| ADR | موضوع | وضعیت | فاز مرتبط |
|---|---|---|---|
| 001 | پشته فناوری | Proposed (Q-10) | P01/P04 |
| 002 | Modular Monolith | Accepted | P01 |
| 003 | Session + RBAC | Accepted | P05 |
| 004 | تقویم شمسی داخلی | Accepted | P10 |
| 005 | کلیدها و کدهای نمایشی | Accepted | P02 |
| 006 | ضدتداخل رزرو (قفل + قید) | Accepted | P11 |
| 007 | رزرو دوره‌ای شمسی | Accepted | P11 |
| 008 | موتور PDF فارسی | Proposed (P17) | P17 |
| 009 | دارایی‌های pre-built | Accepted | P04 |
| 010 | فهرست‌ها و تنظیمات در DB | Accepted | P06/P08 |
| 011 | ذخیره امن فایل‌ها | Accepted | P04/P08 |
| 012 | دسترسی پزشک/اختصاص | Accepted | P07/P09 |
