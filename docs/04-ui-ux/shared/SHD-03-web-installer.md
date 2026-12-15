# SHD-03: نصب‌کننده تحت وب ۸ مرحله‌ای

## 1. Page ID
`SHD-03`

## 2. Page Name
نصب‌کننده تحت وب ۸ مرحله‌ای

## 3. Purpose
نصب کامل و هدایت‌شده سامانه روی هاست cPanel بدون نیاز به SSH یا ترمینال.

## 4. Target Role
مالک نصب (دارای `install.token`)

## 5. Route
`/install` و زیرمسیرهای `environment`, `database`, `migrate`, `admin`, `settings`, `verify`, `finish`

## 6. Layout
`layouts/installer` (Stepper ۸ مرحله‌ای)

## 7. Components
`x-card`, `x-form.input`, `x-button`, `x-alert`, `x-badge`, نوار پیشرفت AJAX

## 8. User Flow
ورود `install.token` → بررسی محیط → تست و ذخیره DB → اجرای دسته‌ای Migrationها → ساخت مدیر → تنظیمات اولیه → بررسی نهایی → قفل با `installed.lock` و هدایت به `/login`.

## 9. Data Source
فایل `install.token`، تابع‌های بررسی PHP/PDO، جداول `migrations` و `settings`.

## 10. Required Permissions
فقط وقتی `installed.lock` وجود **ندارد** + تأیید توکن نشست.

## 11. Actions
بررسی توکن، بازآزمایی محیط، تست اتصال DB، اجرای Migration، تأیید صریح DB غیرخالی، ساخت مدیر، پایان و کپی دستور Cron.

## 12. Validation Rules
توکن دقیق (`hash_equals`)؛ اطلاعات DB معتبر + InnoDB؛ رمز مدیر ≥ ۱۰ کاراکتر با حرف و عدد (بدون رمز ثابت)؛ نام کلینیک الزامی.

## 13. Loading State
نوار پیشرفت واقعی برای هر فایل Migration در گام ۴؛ Spinner برای تست اتصال DB.

## 14. Empty State
در نبود مشکل محیط، بنر سبز «همه پیش‌نیازها آماده است».

## 15. Error State
نمایش دلیل دقیق فارسی هر افزونه یا پوشه نامعتبر؛ پیام خوانای خطای اتصال DB بدون بازگرداندن رمز عبور؛ مسدودسازی DB غیرخالی بدون تأیید.

## 16. Responsive Behavior
Stepper در موبایل به شکل «گام ۳ از ۸» فشرده می‌شود.

## 17. Acceptance Criteria
نصب کامل بدون SSH؛ پس از اتمام `/install` کد `404` برگرداند.

## 18. UI Test Cases
`UI-SHD-03-A`: رد توکن اشتباه. `UI-SHD-03-B`: نمایش نوار پیشرفت Migration و مسدودسازی DB غیرخالی. `UI-SHD-03-C`: بازگشت `404` پس از قفل.
