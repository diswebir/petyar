# ERROR HANDLING — مدیریت خطا

نسخه: 1.0 (PLAN) — تاریخ: 2026-12-15

## 1. اصول

1. **مرکزیت:** همه استثناها به `ErrorHandler` مرکزی می‌رسند؛ هیچ `die`/`echo` خطا در کد محصول نیست.
2. **دو حالت:** `APP_ENV=production` → صفحه خطای فارسی عمومی بدون Stack Trace/مسیر/Query؛ `APP_ENV=development` → جزئیات فنی برای توسعه‌دهنده.
3. **کد وضعیت صحیح HTTP:** 400/401/403/404/409/422/429/500.
4. **پیام کاربر:** فارسی، کوتاه، راهنما؛ بدون افشای وجود رکورد یا جزئیات امنیتی.
5. **ثبت:** خطاهای سیستمی در `error_logs` و رویدادهای امنیتی در `activity_logs` با حذف/ماسک اطلاعات حساس.
6. **خطای دیتابیس:** هرگز پیام خام MySQL به کاربر نمایش داده نمی‌شود؛ در لاگ با شناسه همبستگی (`correlation_id`) ثبت و به کاربر کد کوتاه نمایش داده می‌شود.

## 2. سلسله‌مراتب استثناها

```text
Throwable
└── App\Core\Exceptions\AppException (abstract: httpStatus, userMessage, context)
    ├── ValidationException        (422)  errors: array<string, string[]>
    ├── NotFoundException          (404)
    ├── ForbiddenException         (403)
    ├── UnauthenticatedException   (302 → /login)
    ├── ConflictException          (409)
    │   └── SlotUnavailableException (409)
    ├── LimitationExceededException (422)  (سقف حیوان ویزیت‌نشده)
    ├── LimitExceededException      (422)  (محدودیت رزرو)
    ├── InvalidTransitionException  (422)  (State Machine)
    ├── InstallerLockedException    (403)
    ├── CsrfException               (419/403)
    └── DatabaseException           (500)  (مخفی از کاربر + correlation_id)
```

## 3. جدول پاسخ خطا

| موقعیت | HTTP | نوع پاسخ | پیام فارسی | ثبت |
|---|---|---|---|---|
| اعتبارسنجی فرم | 422 | HTML با خطاهای فیلد یا JSON `{errors}` | «لطفاً خطاهای زیر را بررسی کنید.» + متن هر فیلد | لاگ توسعه |
| عدم احراز هویت | 302 | Redirect `/login?next=...` | — | — |
| عدم مجوز | 403 | صفحه Permission Denied | «شما به این بخش دسترسی ندارید.» | `activity_logs` (`unauthorized_access`) |
| منبع ناموجود | 404 | صفحه 404 | «مورد درخواستی یافت نشد.» | — |
| اسلات اشغال | 409 | JSON/HTML | «این زمان در دسترس نیست؛ لطفاً زمان دیگری انتخاب کنید.» | `booking_logs` |
| سقف حیوان unvisited | 422 | JSON/HTML | «سقف مجاز حیوانات ویزیت‌نشده (۳) تکمیل است. پس از تکمیل ویزیت یکی از حیوانات، امکان افزودن حیوان جدید فراهم می‌شود.» | `booking_logs`/`activity_logs` |
| محدودیت رزرو | 422 | JSON/HTML | پیام اختصاصی هر محدودیت | `booking_logs` |
| انتقال نامعتبر وضعیت | 422 | JSON/HTML | «تغییر وضعیت درخواستی مجاز نیست.» | `booking_logs` |
| CSRF نامعتبر | 419/403 | صفحه/JSON | «نشست شما منقضی شده است؛ صفحه را تازه کنید.» | `auth_logs` |
| خطای دیتابیس/سیستم | 500 | صفحه عمومی + `correlation_id` | «خطای غیرمنتظره رخ داد. لطفاً دوباره تلاش کنید.» | `error_logs` با correlation_id |
| نرخ بیش از حد تلاش | 429 | صفحه/JSON | «تعداد تلاش‌ها زیاد است. لطفاً بعداً تلاش کنید.» | `auth_logs` |

## 4. ساختار صفحه خطا

- **نمای عمومی:** Layout `error` با برند (نام/لوگو از Settings)، پیام فارسی، دکمه «بازگشت به داشبورد» یا «ورود»، و `correlation_id` در صورت خطای 500.
- **403:** بدون افشای منبع؛ در صورت ورود با نقش اشتباه، لینک به داشبورد نقش خود.
- **404:** بدون افشای لیست مسیرها.

## 5. Correlation ID

- برای هر خطای غیرمنتظره یک شناسه کوتاه تولید و در `error_logs.correlation_id` ذخیره می‌شود و در صفحه خطا نمایش داده می‌شود تا پشتیبانی بتواند رکورد را بیابد.

## 6. حذف/ماسک اطلاعات حساس در لاگ

- کلیدهای ممنوع در context لاگ: `password`, `password_confirmation`, `token`, `api_token`, `secret`, `authorization`, `cookie`, `card_number`, متن آزاد پرونده پزشکی.
- Logger پیش از ذخیره، context را با allowlist/blacklist پاک می‌کند (تست TEST-AUTH-009 و TEST-AUDIT-004).
- در `APP_ENV=production`: `display_errors=off`، `log_errors=on`، خطاهای PHP به فایل لاگ خصوصی.

## 7. تست‌های مرتبط

| شناسه | پوشش |
|---|---|
| TEST-QA-007 | عدم افشای خطا در Production + ثبت در `error_logs` |
| TEST-FOUND-001 | 404 فارسی بدون Stack Trace |
| TEST-AUTH-007 | 403 با صفحه فارسی و ثبت رویداد |
| TEST-BOOK-006 / TEST-CUS-010 | پیام SlotUnavailable |
| TEST-PET-001 / TEST-CUS-006 | پیام سقف حیوان unvisited |
| TEST-AUDIT-004 / TEST-AUTH-009 | Masking اطلاعات حساس |
