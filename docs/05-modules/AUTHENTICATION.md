# Authentication & Authorization — ماژول احراز هویت و مجوزدهی

## 1. دامنه
- ورود با `username` یا `mobile` + رمز عبور (A-03, Q-04).
- خروج، مدیریت نشست، تغییر رمز، محدودیت تلاش ورود، قفل موقت، فعال/غیرفعال بودن حساب.
- RBAC: نقش‌ها (admin/doctor/customer)، مجوزهای `resource.action`، Scope مالکیت.

## 2. جریان ورود
1. `GET /login` (اگر لاگین → هدایت به داشبورد نقش).
2. `POST /login` با FormRequest (اعتبارسنجی + CSRF).
3. بررسی `login_attempts` (سقف `security.max_login_attempts` در بازه `security.lockout_minutes`).
4. یافتن کاربر با `username` یا `mobile` (فعال و حذف‌نشده) و بررسی `Hash::check`.
5. موفق: `session regenerate`، ثبت `last_login_at`، `activity_log(auth.login.success)`، هدایت به نقش.
6. ناموفق: ثبت `login_attempts` و `activity_log(auth.login.failed)` با پیام عمومی.

## 3. نشست و امنیت
- درایور نشست: `database` (سازگار با هاست، پایدارتر از file در برخی هاست‌ها) یا `file`؛ قابل تنظیم.
- `session lifetime` از تنظیمات؛ `regenerate` پس از ورود؛ `invalidate` پس از خروج.
- رمز عبور: Hash با الگوریتم توصیه‌شده Laravel (bcrypt/argon2 بسته به پشتیبانی هاست).
- کاربر غیرفعال یا حذف‌نشده: ورود رد و نشست‌های موجود باطل (چک در Middleware).
- `must_change_password` برای حساب‌هایی که مدیر ساخته است (اختیاری اجباری طبق تنظیم).

## 4. RBAC
- جدول‌های `roles`, `permissions`, `role_permissions`؛ نقش سیستمی غیرقابل حذف.
- Middleware `can:<permission>` روی مسیرها؛ Policy برای مالکیت (مشتری/پزشک).
- Deny by default: هر مسیر محافظت‌شده فاقد مجوز تعریف‌شده رد می‌شود.

## 5. نقش‌ها و هدایت
| نقش | پس از ورود | محدوده داده |
|---|---|---|
| admin | `/admin/dashboard` | همه |
| doctor | `/doctor/dashboard` | self/assigned |
| customer | `/customer/dashboard` | self |

## 6. Edge Cases و تست‌ها
- TEST-AUTH-001: ناشناس → صفحه ورود، بدون داده خصوصی.
- TEST-AUTH-002: ورود نامعتبر → پیام عمومی + افزایش شمارنده.
- TEST-AUTH-003: قفل موقت پس از سقف تلاش.
- TEST-AUTH-004: ورود کاربر غیرفعال رد.
- TEST-AUTH-005: خروج نشست را باطل می‌کند.
- TEST-AUTH-006: نشست منقضی → هدایت به ورود.
- TEST-PERM-000..004 طبق Permission Matrix.

## 7. وابستگی‌ها
- `users`, `roles`, `permissions`, `role_permissions`, `sessions`, `login_attempts`.
- Monitoring برای ثبت رویدادهای احراز هویت.
