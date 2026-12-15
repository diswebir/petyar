# طراحی ماژول احراز هویت و دسترسی (`MOD-01` — Authentication & RBAC)

**شناسه سند:** `DOC-MOD-001` | **نیازمندی‌ها:** `FR-028`, `FR-029` | **فاز:** `P05` | **جداول مالک:** `users`, `roles`, `permissions`, `role_permission`, `user_role`, `sessions`, `login_attempts`

## ۱. مسئولیت‌ها
- ورود اختصاصی (با شماره موبایل نرمال‌سازی‌شده `09XXXXXXXXX` یا نام کاربری)، بدون ثبت‌نام عمومی (`ASM-002`).
- مدیریت نشست امن روی دیتابیس (`sessions`) با `HttpOnly`, `SameSite=Lax`, `Secure` (در HTTPS) و چرخش Session ID پس از ورود (`session()->regenerate()`).
- محدودیت تلاش ورود ناموفق (`security.max_login_attempts`, پیش‌فرض `5` در `15` دقیقه؛ قفل `15` دقیقه) با ثبت در `login_attempts` و `activity_logs` (`auth`).
- هدایت هوشمند: `/` برای مهمان → `/login`؛ برای کاربر واردشده → داشبورد نقش (`/admin/dashboard`, `/doctor/dashboard`, `/customer/dashboard`).
- تغییر رمز عبور توسط کاربر، الزام تغییر رمز پس از بازنشانی توسط مدیر (`must_change_password = true`)، و ابطال فوری نشست هنگام غیرفعال‌سازی (`is_active = false`).
- لیست سفید IP اختیاری برای پنل مدیریت (`security.admin_ip_whitelist_enabled`, `security.admin_ip_whitelist` با پشتیبانی CIDR).
- RBAC مبتنی بر `roles`/`permissions` با سیاست `Default-Deny`، کش دیتابیسی مجوزهای هر نقش (ابطال هنگام تغییر)، Middleware `permission:<slug>` و Policyهای مالکیت.

## ۲. سرویس‌ها و قراردادها
- `AuthService`: `attemptLogin(identifier, password, ip, remember)`, `logout()`, `changePassword(user, current, next)`, `adminResetPassword(targetUser, adminUser): string` (تولید رمز موقت ۱۲+ کاراکتری).
- `LoginThrottleService`: `isLocked(identifier, ip)`, `recordAttempt(...)`, `clearAttempts(...)`.
- `PermissionService`: `userHasPermission(user, slug)`, `getUserPermissions(user)` (کش‌شده)، `syncRolePermissions(role, slugs, actor)` (محافظت از قفل نشدن `admin`).
- `IpWhitelistService`: `isAllowed(ip, whitelistEntries)`.

## ۳. قوانین امنیتی کلیدی
- رمز عبور با `PASSWORD_ARGON2ID` (در صورت پشتیبانی PHP هاست) و در غیر این صورت `PASSWORD_BCRYPT` (`cost=12`) هش می‌شود.
- پیام خطای ورود ناموفق برای کاربر ناموجود و رمز اشتباه **یکسان** است («نام کاربری/شماره موبایل یا رمز عبور نادرست است») تا از User Enumeration جلوگیری شود.
- هنگام `POST /logout` نشست فعلی باطل و توکن CSRF بازتولید می‌شود.
- تمام مسیرهای `/admin/*`، `/doctor/*`، `/customer/*` بدون احراز هویت `302 /login` (یا `401` برای JSON) برمی‌گردانند.
