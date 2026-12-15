# ماژول تنظیمات و White Label (Settings Module)

- **کد ماژول:** `Settings`
- **فازها:** P06 (هسته + UI پایه)، P10 (کلیدهای زمان‌بندی)، P11 (کلیدهای رزرو)، P18 (کلیدهای بکاپ/پیام‌رسان)
- **مالکیت داده:** `settings`
- **وابستگی:** Auth, UploadService (لوگو/فاوآیکون)

## 1. هدف و دامنه

- تنظیمات ماژولار در **۱۹ دسته** (FR-008) با تایپ/اعتبارسنجی/پیش‌فرض امن؛ بدون نیاز به ویرایش فایل.
- White Label (FR-009): نام سامانه/مجموعه، لوگو، favicon، تصویر ورود، رنگ‌های اصلی/ثانویه، متن Footer، اطلاعات تماس، عنوان صفحه.
- Cache و ابطال خودکار؛ Audit هر تغییر؛ ماسک مقادیر حساس.

## 2. دسته‌ها و کلیدهای شاخص

| # | group | کلیدهای شاخص (پیش‌فرض) |
|---|---|---|
| 1 | general | system_name ("سامانه مدیریت کلینیک دامپزشکی"), clinic_name, tagline, timezone ("Asia/Tehran"), locale ("fa-IR"), calendar ("jalali"), decimal_sep |
| 2 | branding / white_label | logo_file_id, favicon_file_id, login_image_file_id, primary_color (#0F766E), secondary_color (#1E3A8A), footer_text, contact_phone, contact_address, page_title_suffix |
| 3 | clinic | address, phone, mobile, email, license_number, about, working_hours_summary |
| 4 | work_hours | (کلیدهای عمومی پیش‌فرض نمایش؛ داده اصلی در `clinic_schedules`) |
| 5 | appointments | visit_types (json: ["معاینه","واکسن","جراحی","پیگیری"]), default_visit_duration_min (30), default_buffer_min (10), status_colors (اختیاری) |
| 6 | booking | max_active_per_day_per_customer (2), min_lead_minutes_customer (60), max_future_days (60), customer_cancel_deadline_min (120), pending_expire_minutes (30), customer_can_choose_doctor (1), allow_manual_override (0), max_recurring_occurrences (24), recurring_conflict_policy (shift) |
| 7 | pets | max_unvisited_pets (3), max_photo_mb (2), birth_date_required (0), microchip_required (0) |
| 8 | insurance | expiring_threshold_days (30), require_policy_number (1) |
| 9 | notifications | dashboard_alerts (1), appointment_reminder_days (1) |
| 10 | security | password_min_length (8), max_login_attempts (5), lock_minutes (15), session_idle_minutes (60), session_absolute_hours (12), rate_limit_login_per_15min (10) |
| 11 | backup | enabled (1), schedule_times (json ["02:00"]), retention_daily (7), retention_weekly (4), retention_monthly (3), include_database (1), include_files (1), include_settings (1), encrypt (1), archive_password_mode ("auto") |
| 12 | integration | telegram_enabled (0), telegram_bot_token (masked), telegram_chat_id, bale_enabled (0), bale_bot_token (masked), bale_chat_id, send_after_backup (1), send_only_if_changed (1) |
| 13 | logs | retention_days_activity (365), retention_days_auth (365), retention_days_error (180), retention_days_booking (730), audit_retention_days (1800) |
| 14 | reports | default_range_days (30), max_range_days (731), rows_per_page (25), export_max_rows (10000) |
| 15 | uploads | allowed_image_types (jpg,png,webp), allowed_doc_types (pdf,jpg,png,webp,docx), max_doc_mb (5), max_image_mb (2) |
| 16 | display | date_format ("YYYY/MM/DD"), show_persian_digits (1), table_density ("normal"), start_of_week (6=شنبه) |
| 17 | installer | (فقط فلگ‌های سیستمی، غیرقابل ویرایش در UI: installed_at, version) |
| 18 | maintenance | maintenance_mode (0), maintenance_message |
| 19 | about | app_version ("1.0.0"), support_contact, release_channel |

> مجموعه دقیق کلیدها در `DefaultSettingsSeeder` (P06) به‌عنوان منبع واحد تعریف و در Registry با type/min/max/options ثبت می‌شود.

## 3. Service API

```php
Settings::get(string $key, mixed $default = null): mixed
Settings::group(string $group): array          // ['key' => value] با ماسک اختیاری
Settings::setMany(string $group, array $values, User $actor): void // validation + audit + cache invalidate
Settings::masked(string $group): array          // مقادیر حساس "[REDACTED]" برای UI
SettingsRegistry::definition(string $key): SettingDefinition // type, default, rules, sensitive, group
Branding::apply(): BrandContext                 // نام/رنگ/لوگو/تصویر ورود برای Layout
Settings::flushCache(): void
```

## 4. قواعد دامنه

1. تنها کلیدهای ثبت‌شده در Registry پذیرفته می‌شوند؛ کلید ناشناخته → خطای اعتبارسنجی (نه ذخیره خودسرانه).
2. هر کلید Definition دارد: `group, type (string|int|bool|json|time|color|enum|text), default, rules (min/max/regex/options), sensitive(bool), editable(bool)`.
3. مقادیر حساس (`sensitive=true`: توکن‌ها/کلیدها) در UI به‌صورت `[REDACTED]` و در API هرگز بازخوانی نمی‌شوند؛ ذخیره مقدار جدید جایگزین می‌کند؛ خالی گذاشتن = بدون تغییر (نه پاک‌کردن) مگر با گزینه صریح «حذف مقدار» (TEST-SET-006).
4. اعتبارسنجی محدوده‌ها: `max_unvisited_pets` 1..20؛ `default_visit_duration_min` 5..120؛ `default_buffer_min` 0..60؛ `max_active_per_day_per_customer` 1..10؛ `max_future_days` 1..365؛ `pending_expire_minutes` 5..1440؛ `retention_days_*` ≥ 30؛ رنگ‌ها HEX.
5. هر ذخیره: Audit با diff (مقادیر حساس ماسک)، ابطال کش `settings:*`، `availability` cache if needed، Toast موفقیت.
6. `settings(system)` غیرقابل ویرایش در UI؛ فقط Migration/Installer می‌نویسد.
7. تغییر نام/برند بلافاصله در همه Layoutها (خواندن از Cache همگام)؛ در صورت نبود Cache، خواندن مستقیم DB با کمترین هزینه (تنظیمات cache-friendly).
8. کش: فایل `storage/cache/settings.php` اختیاری یا APCu در صورت وجود؛ در صورت نبود، خواندن گروهی یک Query (کلیدهای فعال). Cache همیشه پس از setMany پاک می‌شود.
9. فایل‌های برند از UploadService (اعتبارسنجی MIME/حجم/تصویرسازی) و از طریق Endpoint عمومی امن `GET /media/brand/{file}` با Cache-Control ارائه می‌شوند.

## 5. رویدادها

`settings.updated`, `branding.updated`.

## 6. صفحات مرتبط

ADM-SET-001/002/003، ADM-BAK-004 (گروه integration)، PUB-001 (برند در ورود)، همه Layoutهای سه پنل (BrandContext).

## 7. تست‌های طراحی‌شده

TEST-SET-001 (اعتبارسنجی نوع/محدوده)، TEST-SET-002 (ابطال کش)، TEST-SET-003 (Audit تغییر)، TEST-SET-004 (ذخیره دسته)، TEST-SET-005 (رد غیرمجاز)، TEST-SET-006 (ماسک مقادیر حساس)، TEST-SET-007 (اعمال برند در Layoutها)، TEST-SET-008 (آپلود امن برند)، TEST-SET-009 (رد فایل نامعتبر).

## 8. ریسک‌ها و تصمیم‌های باز

- R-16 (تنظیم نامعتبر که Availability/Booking را خراب کند): اعتبارسنجی Registry + تست‌های محدوده.
- R-17 (White Label و تفاوت مسیر): مسیر آپلود خارج از وب‌روت + Endpoint کنترل‌شده.
- Q-14 (نام برند پیش‌فرض و اطلاعات تماس پیش‌نمایش) — مقدار پیش‌فرض «Petyar» با امکان تغییر.
