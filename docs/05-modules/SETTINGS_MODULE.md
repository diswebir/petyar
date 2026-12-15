# Settings Module — ماژول تنظیمات و White Label (FR-008, FR-009)

## 1. ساختار
- جدول `settings` (group_key, key, value, value_type, is_encrypted).
- `SettingsRegistry`: تعریف نوعی همه تنظیمات (کلید، گروه، نوع، پیش‌فرض، قواعد اعتبارسنجی، سطح دسترسی، اثر).
- `SettingsRepository`: خواندن گروهی با Cache، اعتبارسنجی مقدار، ذخیره با رمزنگاری در صورت `secret`.
- Refresh Cache پس از تغییر (رویداد `SettingsUpdated`).

## 2. گروه‌های تنظیمات (FR-008)
general, clinic, user, doctor, customer, pet, booking, calendar, working_hours, holiday, security, logging, backup, integration, appearance, white_label, report, file_upload, notification.

## 3. White Label (FR-009)
- `general.app_name`, `clinic.name`, `white_label.logo_path`, `favicon_path`, `login_image_path`, `footer_text`, `brand_name`.
- `appearance.primary_color`, `secondary_color` → CSS Variables در Layout.
- `clinic.phone`, `clinic.address`, `clinic.email` در صفحه ورود/فوتر/گزارش.
- آپلود فایل‌های برند با اعتبارسنجی نوع/حجم؛ ذخیره در `uploaded_files` با owner=`brand`.
- عنوان صفحات از `general.app_name` + نام صفحه.

## 4. اعتبارسنجی
| نوع | قاعده |
|---|---|
| int | بازه بر اساس تنظیم (مثلاً `>0`) |
| bool | 0/1 |
| string | حداکثر طول |
| json | معتبر و ساختار مورد انتظار |
| secret | رمزنگاری‌شده ذخیره؛ ماسک در نمایش |
| color | قالب hex معتبر |
| file | mime/حجم مجاز |

## 5. صفحه تنظیمات
- منوی گروه‌ها؛ فرم تایپ‌شده هر گروه؛ دکمه ذخیره با اعتبارسنجی؛ پیام موفقیت.
- فقط `settings.configure` (admin).

## 6. تست‌ها
TEST-SET-001..004 (اعتبارسنجی، اثر تغییر، ماسک secret، دسترسی)، TEST-WL-001..003 (اعمال برند/رنگ/لوگو در همه پنل‌ها).
