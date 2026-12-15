# Error Handling — مدیریت خطا

## 1. اهداف

- خطاها به پیام فارسی قابل‌فهم برای کاربر ترجمه شوند؛ جزئیات فنی فقط در لاگ ثبت شود.
- در محیط Production هیچ Stack Trace یا مسیر سرور به کاربر نمایش داده نشود.

## 2. سطوح خطا

| سطح | نمونه | رفتار |
|---|---|---|
| Validation | ورودی نامعتبر | خطای 422/بازگشت فرم با `errors` و پیام فیلدها |
| Domain Rule | تداخل اسلات، عبور از سقف ویزیت‌نشده | استثنای دامنه با پیام مشخص (`SlotUnavailableException`, `UnvisitedLimitExceededException`) |
| Authorization | نبود مجوز/مالکیت | 403 با صفحه/پیام «دسترسی مجاز نیست» |
| Authentication | نشست منقضی/ورود نکرده | هدایت به `/login` یا 401 برای AJAX |
| Not Found | رکورد ناموجود | 404 صفحه فارسی |
| System | خطای غیرمنتظره | 500 با پیام عمومی + ثبت در `system_logs`/`error_logs` |
| Rate Limit | تلاش ورود زیاد | 429 با پیام «تلاش زیاد؛ بعداً تلاش کنید» |

## 3. استثناهای دامنه (پیشنهادی)

| استثنا | ماژول | کد پیام |
|---|---|---|
| `SlotUnavailableException` | Booking | `booking.slot_unavailable` |
| `BookingLimitExceededException` | Booking | `booking.limit_exceeded` |
| `InvalidStateTransitionException` | Booking | `booking.invalid_transition` |
| `UnvisitedPetLimitExceededException` | Pet | `pet.unvisited_limit_exceeded` |
| `DoctorUnavailableException` | Scheduling | `scheduling.doctor_unavailable` |
| `BackupFailedException` | Backup | `backup.failed` |
| `InstallationAlreadyCompletedException` | Installer | `installer.locked` |

## 4. ثبت خطا

- خطاهای سیستمی در جدول `system_logs`/`error_logs` با context ماسک‌شده ثبت می‌شوند.
- هیچ‌گاه رمز، توکن، یا متن کامل پرونده پزشکی در context لاگ قرار نمی‌گیرد (کلیدهای حساس redact می‌شوند).
- خطاهای دامنه‌ای که بخشی از رفتار مورد انتظار هستند (مثل تداخل اسلات) در `booking_logs`/`activity_logs` با سطح info ثبت می‌شوند.

## 5. نمایش به کاربر

- در فرم‌ها: خطای فیلدی + خلاصه خطا.
- در عملیات AJAX/Modal: Toast/Alter با پیام فارسی.
- صفحات 403/404/419/429/500 سفارشی فارسی RTL.

## 6. قاعده QA

هر استثنای دامنه باید حداقل یک تست منفی (Negative Test) داشته باشد که پیام/رفتار آن را بررسی کند.
