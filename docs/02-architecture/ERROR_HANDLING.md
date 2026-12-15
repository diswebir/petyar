# استراتژی مدیریت خطا (Error Handling)

**شناسه سند:** `DOC-ARC-006` | **نسخه:** `1.0` | **تاریخ:** `2026-12-15` (`1405/09/24`)

## ۱. اصول کلیدی
- در محیط Production (`APP_DEBUG=false`) **هرگز** Stack Trace، کوئری SQL، مسیر فایل سرور یا متغیر محیطی به کاربر نمایش داده نمی‌شود.
- هر خطای غیرمنتظره با یک شناسه ردیابی یکتا (`correlation_id` — UUID v4 کوتاه مثلاً `ERR-9F3A21`) هم به کاربر نمایش داده می‌شود و هم در `activity_logs` (`channel = 'error'`) و `storage/logs/laravel.log` ثبت می‌گردد.
- تمام داده‌های حساس پیش از ثبت در لاگ توسط `SensitiveDataSanitizer` حذف یا `[REDACTED]` می‌شوند.

## ۲. نگاشت کدهای HTTP و استثناهای دامنه
| استثنا / وضعیت | کد HTTP | رفتار Web (HTML) | رفتار AJAX / JSON | ثبت لاگ |
|---|---|---|---|---|
| کاربر واردنشده | `302` / `401` | هدایت به `/login` (ذخیره intended) | `{"code":"UNAUTHENTICATED","message":"..."}` | خیر (به‌جز مسیرهای مشکوک) |
| عدم مجوز / عدم مالکیت / IP غیرمجاز | `403` | نمایش `errors/403.blade.php` فارسی | `{"code":"FORBIDDEN","message":"..."}` | بله (`auth`, `warning`) |
| رکورد یافت نشد | `404` | نمایش `errors/404.blade.php` | `{"code":"NOT_FOUND","message":"..."}` | خیر |
| انقضای CSRF / نشست فرم | `419` | پیام فارسی و هدایت با دکمه بارگذاری مجدد | `{"code":"CSRF_MISMATCH","message":"..."}` | خیر |
| خطای اعتبارسنجی ورودی | `422` | بازگشت با `errors` و `old` | `{"code":"VALIDATION_ERROR","errors":{...}}` | خیر |
| تداخل نوبت / هم‌زمانی (`SlotUnavailableException`) | `409` | پیام فارسی + بروزرسانی اسلات‌ها | `{"code":"SLOT_CONFLICT","message":"..."}` | بله (`booking`, `info`) |
| سقف حیوان ویزیت‌نشده (`UnvisitedPetLimitException`) | `422` | پیام فارسی + لینک رزرو نوبت | `{"code":"UNVISITED_LIMIT_REACHED","message":"..."}` | بله (`activity`, `info`) |
| گذار وضعیت نامعتبر (`InvalidStatusTransitionException`) | `422` | پیام فارسی | `{"code":"INVALID_TRANSITION","message":"..."}` | بله (`booking`, `warning`) |
| محدودیت نرخ درخواست (Rate Limit) | `429` | نمایش `errors/429.blade.php` با زمان باقی‌مانده | `{"code":"RATE_LIMITED","retry_after":...}` | بله (`auth`, `warning`) |
| خطای غیرمنتظره سرور / DB | `500` | نمایش `errors/500.blade.php` + `correlation_id` | `{"code":"INTERNAL_ERROR","reference":"..."}` | بله (`error`, `error/critical`) |
| حالت نگهداری (حین Restore) | `503` | نمایش `errors/503.blade.php` فارسی | `{"code":"MAINTENANCE","message":"..."}` | خیر |

## ۳. مدیریت خطاهای عملیاتی ویژه
- **Deadlock دیتابیس (SQLSTATE 40001):** در عملیات `BookingService` تا ۳ بار با مکث تصادفی `50–150ms` تکرار می‌شود؛ در شکست نهایی `503`/`409` با پیام «لطفاً مجدداً تلاش کنید».
- **خطای اتصال Telegram/Bale:** Catch در `MessengerDeliveryService`، ثبت پیام خطای کوتاه در `backup_deliveries`، **بدون حذف فایل محلی**، ایجاد اعلان برای مدیر.
- **خطای قطع وسط Restore:** بازگردانی از `pre_restore` snapshot و حفظ Maintenance Mode تا تأیید مدیر.
- **خطای اتصال DB حین نصب:** نمایش پیام فارسی قابل فهم در گام ۳ Web Installer بدون افشای رمز عبور واردشده.
