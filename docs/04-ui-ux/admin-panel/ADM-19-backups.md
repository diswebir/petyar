# ADM-19: مدیریت پشتیبان‌گیری، بازیابی و تلگرام/بله

## 1. Page ID
`ADM-19`

## 2. Page Name
مدیریت پشتیبان‌گیری، بازیابی و تلگرام/بله

## 3. Purpose
اجرای بکاپ دستی، زمان‌بندی، مشاهده تاریخچه/سلامت، بازیابی امن و پیکربندی ارسال رمزنگاری‌شده به تلگرام و بله.

## 4. Target Role
Admin

## 5. Route
`GET /admin/backups`

## 6. Layout
`layouts/app`

## 7. Components
`x-tabs` (نسخه‌های پشتیبان / زمان‌بندی و نگهداری / تلگرام و بله), `x-card`, `x-table`, `x-badge`, `x-modal` (ساخت بکاپ / بازیابی با رمز مجدد), `x-alert` (وضعیت Cron)

## 8. User Flow
مشاهده وضعیت سلامت Cron → ساخت بکاپ دستی با انتخاب اجزا → دانلود/بررسی `SHA-256`/بازیابی → یا تنظیم و تست تلگرام/بله.

## 9. Data Source
`backup_records`, `backup_deliveries`, `settings` (`backup.*`, `integration.*`, `system.last_cron_run_at`).

## 10. Required Permissions
`backups.*` (+ `backups.restore`, `backups.configure_messengers`).

## 11. Actions
بکاپ دستی، بررسی سلامت (`SHA-256`)، دانلود، حذف، بازیابی (با رمز مدیر و تأیید)، تست اتصال تلگرام/بله، کپی دستور Cron.

## 12. Validation Rules
ارسال به پیام‌رسان فقط در صورت تعریف کلید بازیابی ≥ ۱۶ کاراکتر؛ بازیابی نیازمند رمز مدیر فعلی و عبارت تأیید.

## 13. Loading State
Spinner و پیام «در حال تهیه پشتیبان؛ لطفاً صفحه را نبندید».

## 14. Empty State
Empty State («هنوز نسخه پشتیبانی تهیه نشده»).

## 15. Error State
نمایش خطای واضح برای `skipped_size_limit` (>50MB) یا خطای شبکه؛ یادآوری حفظ نسخه محلی.

## 16. Responsive Behavior
کارت‌محور در موبایل.

## 17. Acceptance Criteria
توکن ربات‌ها هرگز کامل نمایش داده نشوند (ماسک `••••1234`)؛ هشدار صریح نگهداری آفلاین کلید بازیابی.

## 18. UI Test Cases
`UI-ADM-19-A`: تست اتصال تلگرام/بله و ماسک توکن. `UI-ADM-19-B`: الزام رمز مدیر در Modal بازیابی.
