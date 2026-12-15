# ماژول احراز هویت و کنترل دسترسی (Authentication & Access Control)

- **کد ماژول:** `Auth`
- **فازها:** P04 (هسته)، P05 (کامل)
- **مالکیت داده:** `users`, `roles`, `permissions`, `role_permissions`
- **وابستگی:** Core (Session, Csrf, Router, Database)
- **مصرف‌کننده:** همه ماژول‌ها (Middleware/Policy)

## 1. هدف و دامنه

- ورود با **نام کاربری یا موبایل + رمز عبور** (FR-001، FR-028)، بدون ثبت‌نام عمومی (A-02).
- تنها صفحه عمومی: `/login` در ریشه دامنه؛ هر مسیر دیگر نیازمند نشست است (allowlist صریح `login`, `install`, `assets`).
- نشست امن، CSRF، Rate Limit ورود، قفل موقت پس از تلاش‌های ناموفق، `must_change_password`، خروج.
- RBAC پیش‌فرض ممنوع (FR-002) + Scope داده‌ای نقش‌ها (FR-022).

**خارج از دامنه:** ثبت‌نام، ورود با OTP پیامکی (A-05 / Q-05)، ورود اجتماعی، 2FA (آینده)، بازیابی رمز با ایمیل (در MVP: بازنشانی توسط مدیر).

## 2. موجودیت‌ها و قواعد

| موجودیت | قواعد |
|---|---|
| users | `username`/`mobile`/`email` یکتا؛ `password_hash` با `password_hash(PASSWORD_DEFAULT)`؛ `failed_attempts`، `locked_until`؛ `must_change_password`؛ `status` ∈ active/inactive/locked |
| roles | admin, doctor, customer (سیستمی، قابل حذف نیست) |
| permissions | کلیدهای اتمیک `resource.operation` مطابق `PERMISSION_MATRIX` |
| role_permissions | نگاشت Seed؛ مدیر می‌تواند Role سفارشی نسازد در MVP |

## 3. Service API

```php
AuthService::attempt(string $identifier, string $password, string $ip, string $ua): LoginResult
AuthService::logout(): void
AuthService::changePassword(int $userId, string $current, string $new): void
AuthService::resetPasswordByAdmin(int $userId, bool $mustChange = true): string // رمز موقت یک‌بارمصرف
AuthSession::user(): ?User
AuthSession::can(string $permission, ?Resource $resource = null): bool
AuthSession::authorize(string $permission, ?Resource $resource = null): void // throws ForbiddenException
```

## 4. Middleware و ترتیب

1. `InstallLockMiddleware` (اگر نصب‌نشده → `/install`؛ اگر نصب‌شده و `/install/*` → 404).
2. `StartSessionMiddleware` (کوکی HttpOnly/SameSite=Lax، چرخش شناسه پس از ورود).
3. `AuthenticateMiddleware` (بازگشت به `/login` یا 401 JSON برای `/api/*`).
4. `CsrfMiddleware` روی متدهای غیر GET.
5. `AuthorizeMiddleware(permission)` (403 + ثبت `unauthorized_access`).
6. `RoleScopeMiddleware` (تعیین Scope: Own/Assigned/All بر اساس نقش؛ در Repository اعمال می‌شود).

## 5. قواعد امنیتی

- پیام خطای ورود **یکسان** برای «کاربر ناموجود» و «رمز غلط»: «نام کاربری یا رمز عبور نادرست است».
- قفل موقت پس از ۵ تلاش ناموفق در بازه ۱۵ دقیقه (مقادیر قابل تنظیم در group `security`).
- Rate Limit بر اساس IP + شناسه (پنجره لغزان؛ جدول/کش) و تأخیر افزایشی پاسخ.
- چرخش Session ID پس از ورود؛ `session_regenerate_id(true)`.
- رمزها: حداقل ۸ کاراکتر با حرف و عدد؛ رمز موقت مدیر با `must_change_password=1`.
- CSRF Token برای همه POST/PUT/PATCH/DELETE؛ توکن یک‌بارمصرف برای فرم‌های حساس (ثبت حیوان/نوبت).
- لاگ `auth_logs` (= viewروی `activity_logs` با category=auth): login_success, login_failed, logout, password_changed, password_reset, account_locked, unauthorized_access, change_password_required.
- **هرگز** ذخیره/لاگ رمز، توکن CSRF، یا شناسه نشست.

## 6. رویدادها

`auth.login_succeeded`, `auth.login_failed`, `auth.locked`, `auth.logout`, `auth.password_changed`, `auth.unauthorized_access`.

## 7. صفحات مرتبط

PUB-001/002/003، ERR-401/403، ADM-PROF-001، DOC-PROF-001، CUS-PROF-001، ADM-LOGOUT/DOC-LOGOUT/CUS-LOGOUT.

## 8. تست‌های طراحی‌شده

TEST-AUTH-001 (ورود موفق/ناموفق)، TEST-AUTH-002 (تغییر رمز)، TEST-AUTH-003 (Rate Limit/قفل)، TEST-AUTH-004 (خروج)، TEST-AUTH-005 (چرخش نشست/اعتبار)، TEST-AUTH-006 (CSRF)، TEST-AUTH-007 (unauthorized_access/403)، TEST-AUTH-008 (must_change_password)، TEST-AUTH-009 (دسترسی مستقیم بدون ورود)، TEST-AUTH-010 (رمز موقت مدیر).

## 9. وابستگی‌ها و ریسک‌ها

- وابسته به `activity_logs` (P04) و Seed مجوزها (P05).
- ریسک R-04 (دورزدن مجوز در Route) با تست‌های Route→Permission در P05/P19 پوشش داده می‌شود.
- تصمیم‌های باز: Q-01 (تک‌کلینیکی)، Q-03 (روش ورود)، Q-04 (محدودیت IP)؛ بازیابی رمز با بازنشانی مدیر (A-02/Q-03) و پیامک خارج از MVP (A-05).
