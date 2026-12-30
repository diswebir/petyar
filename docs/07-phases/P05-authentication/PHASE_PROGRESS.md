# پیشرفت فاز `P05` — احراز هویت و کنترل دسترسی (Authentication & Authorization)

**شناسه فاز:** `P05` | **وضعیت فاز:** `COMPLETED`  
**آخرین به‌روزرسانی:** `2026-12-27` (`1405/10/06`) — شواهد CI: run `52698965623` سبز کامل

## ۱. خلاصه عددی واقعی

- **Total Tasks:** `10`
- **Completed Tasks:** `10`
- **In Review Tasks:** `0`
- **In Progress Tasks:** `0`
- **Not Started Tasks:** `0`
- **Failed Tasks:** `0`
- **Blocked Tasks:** `0`
- **Progress Percentage (فقط `COMPLETED / TOTAL`):** `100.0%`
- **Total Tests:** `30` طراحی‌شده (`Passed: 28` متد اجرایی P05 نگاشت‌شده به ۳۰ سناریو در CI، `Failed: 0`, `Not Run: 0`, `Blocked: 0`) — کل سوئیت: 53/53 سبز

> **فرمول محاسبه:** `(Completed Tasks / Total Tasks) * 100 = (10 / 10) * 100 = 100.0%`. 

## ۲. جدول وضعیت تسک‌ها

> معادل‌سازی‌های صادقانه نسبت به MVP: مدل‌های `User/Role/Permission` کانونی در `app/Models` ماندند (ماژول Auth شامل `LoginAttempt`، سرویس‌ها، میدلورها و کنترلرها است)؛ مسیر `/change-password` به‌عنوان alias صفحه `/account/security` حفظ شد؛ در SQLite یکتایی موبایل فعال با partial index و در MySQL با ستون generated ‏`active_mobile` پیاده شد (معنای یکسان). شواهد: `tests/Feature/Auth/` ‏(۲۸ تست) + CI run ‏`52698965623`.


| تسک | عنوان | اولویت | وضعیت تسک | تست‌های PASSED | نتیجه DoD |
|---|---|---|---|---|---|
| `P05-T001` | ایجاد Migrationها و مدل‌های `users`, `sessions`, `login_attempts` | `COMPLETED` | `3 / 3` | جدول `login_attempts` + یکتایی موبایل آگاه از SoftDelete (partial index در SQLite / generated column در MySQL)؛ ‏`password` در `$hidden`؛ migration برگشت‌پذیر تست شد. |
| `P05-T002` | ایجاد Migrationها، مدل‌ها و Seeder نقش‌ها و مجوزها | `COMPLETED` | `3 / 3` | Seeder ‏idempotent با `updateOrCreate`؛ هر ۳ نقش `is_system=1`؛ حذف نقش دارای کاربر در DB ‏(FK ‏restrict) قفل است؛ مجوزهای ‏`roles.*` افزوده شدند (جمعاً ۱۶). |
| `P05-T003` | پیاده‌سازی صفحه ورود (`SHD-01`)، ورود/خروج و هدایت ریشه `/` | `COMPLETED` | `3 / 3` | `LoginController`/`LoginRequest`/`AuthService` در ماژول Auth؛ چرخش Session، پیام خطای یکسان ضد Enumeration، هدایت `/` و خروج امن — تست‌شده. |
| `P05-T004` | پیاده‌سازی محدودیت تلاش ورود ناموفق و قفل موقت | `COMPLETED` | `3 / 3` | `LoginThrottleService` دیتابیسی: قفل پس از ۵ شکست (شناسه+IP)، تلاش ۶ام حتی با رمز صحیح رد (JSON ‏429)، بازگشایی پس از ۱۵ دقیقه، ریست با ورود موفق. |
| `P05-T005` | پیاده‌سازی `EnsureUserIsActive` و ابطال فوری نشست | `COMPLETED` | `3 / 3` | `EnsureUserIsActive` روی همه مسیرهای وب + `invalidateUserSessions`؛ کاربر غیرفعال در درخواست بعدی به `/login` می‌رود. |
| `P05-T006` | پیاده‌سازی تغییر رمز و الزام تغییر رمز اجباری (`SHD-04`) | `COMPLETED` | `3 / 3` | صفحه `/account/security` (+alias ‏`/change-password`)، رد رمز تکراری، ابطال نشست‌های دیگر، بازنشانی مدیر با ۱۲+ کاراکتر. |
| `P05-T007` | پیاده‌سازی لیست سفید IP اختیاری پنل مدیریت | `COMPLETED` | `3 / 3` | `IpWhitelistService` + میدلور روی گروه admin؛ IP تکی/CIDR در IPv4 و IPv6؛ پیش‌فرض غیرفعال؛ تنظیم از پنل تنظیمات. |
| `P05-T008` | پیاده‌سازی `PermissionService`، Gateها و Middleware `Default-Deny` | `COMPLETED` | `3 / 3` | `PermissionService` متمرکز با کش `rbac:role:{id}` و Default-Deny واقعی (مجوز تعریف‌نشده حتی برای admin رد می‌شود)؛ بدون `Gate::before` کورکورانه (مطابق ADR). |
| `P05-T009` | پیاده‌سازی صفحه مدیریت نقش‌ها و ماتریس مجوزها (`ADM-20`) | `COMPLETED` | `3 / 3` | صفحه ADM-20 ماتریس مجوزها در `/admin/roles`؛ ساخت نقش سفارشی؛ قفل ‏`roles.view/edit/configure` روی admin؛ منع حذف نقش سیستمی و نقش دارای کاربر. |
| `P05-T010` | ایجاد فایل‌های Route سه پنل و `RouteAuthorizationTest` | `COMPLETED` | `3 / 3` | تفکیک `routes/admin.php|doctor.php|customer.php` با `auth+role(+admin-ip)` در bootstrap؛ ‏`RouteAuthorizationTest` پیمایش کل Routeها + منع دسترسی متقاطع سه پنل. |
