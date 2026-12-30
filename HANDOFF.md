# Agent Handoff

**تاریخ:** `2026-12-27` (`1405/10/06`) — ‏UTC
**شاخه گیت:** `arena/6d670f3a-petyar` | **حالت اجرایی:** `MODE = IMPLEMENT` (MVP) | **نسخه:** `0.3.0`

## Last Completed Work

پیاده‌سازی **MVP نسخه `0.1.0`** روی اسکلت Laravel 12 (بسته برنامه‌ریزی `docs/` دست‌نخورده حفظ شد):

- احراز هویت جلسه‌محور موبایل/نام‌کاربری با Rate Limit، قفل اجبار تغییر رمز اولیه و RBAC سه‌نقشی (middlewareهای `role` و `permission`؛ Admin همه مجوزها را دارد).
- پنل مدیر: داشبورد، مدیریت مشتریان (ساخت حساب ورود + کد یکتا + پزشک اختصاصی)، حیوانات و انواع، پزشکان (ساخت حساب ورود)، نوبت‌ها، مشاهده پرونده پزشکی، تنظیمات کلینیک/برند.
- پنل پزشک: داشبورد/تقویم روز، نوبت‌های من و تغییر وضعیت، مشتریان و حیوانات مرتبط (بدون یادداشت مدیریتی)، ثبت ویزیت Append-Only که نوبت را تکمیل می‌کند، پروفایل.
- پنل مشتری: داشبورد، حیوانات من، رزرو نوبت با ساعت‌های پر، نوبت‌های من/لغو، تاریخچه و پرونده پزشکی، پروفایل.
- `BookingService`: ضدتداخل پزشک/حیوان داخل تراکنش دیتابیس. `Jalali`/`Fa`: تبدیل شمسی و ارقام فارسی (الگوریتم با مرجع Python (`jdatetime`) روی هزاران نمونه اعتبارسنجی شد).
- نصب‌کننده مستقل cPanel (`public/install.php`) + آینه MySQL اسکیما (`database/schema.sql`، ۲۱ جدول).
- ساختار انتشار: `scripts/build-cpanel-zip.php` (بسته دوپوشه‌ای `petyar_core` + `public_html` خروجی `dist/Veterinary-Management-v0.1.0-cPanel.zip`) و Workflowهای `ci.yml` و `release-cpanel.yml` (انتشار خودکار ZIP در GitHub Release روی تگ `v*.*.*`).
- تست‌های PHPUnit: `tests/Unit/JalaliTest.php`، `tests/Feature/{AuthAndAccess,Booking,MedicalRecord}Test.php`.

## Current Task

تسک مشخصی در جریان نیست؛ MVP تحویل داده شده و منتظر اجرای CI روی GitHub Actions و بازبینی کارفرماست.

## Files Created (اصلی)

- اسکلت Laravel 12: `app/ bootstrap/ config/ database/ public/ resources/ routes/ storage/ tests/ artisan composer.json phpunit.xml .env.example`
- `app/Models/*` (۱۱ مدل)، `app/Http/Controllers/{Auth,Admin,Doctor,Customer}/*` (۲۱ کنترلر)، `app/Http/Middleware/{EnsureInstalled,EnsurePermission,EnsureRole,MustChangePassword}`، `app/Services/{Booking,Settings,Audit}Service`، `app/Support/{Jalali,Fa}`
- `database/migrations/*` (۱۰ فایل، ۲۱ جدول نهایی)، `database/seeders/{RolesPermissions,Essential,Database,Demo}Seeder`، `database/factories/*`، `database/schema.sql`
- `public/install.php`، `public/assets/{app.css,app.js}`، `public/fonts/Vazirmatn-*.woff2` (+OFL)
- `resources/views/**` (۵۴ قالب Blade برای سه پنل، ورود، خطا و Pagination)
- `scripts/build-cpanel-zip.php`، `scripts/verify-cpanel-schema.php`، `scripts/cpanel/{index.php,.htaccess,INSTALL.txt}`
- `.github/workflows/{ci.yml,release-cpanel.yml}`، `VERSION`، [`docs/08-deployment/RELEASE_WORKFLOW.md`](docs/08-deployment/RELEASE_WORKFLOW.md)

## Database Changes

۲۱ جدول: `users, password_reset_tokens, sessions, cache, cache_locks, jobs, job_batches, failed_jobs, roles, permissions, role_permission, user_role, pet_types, settings, activity_logs, doctors, customers, pets, appointments, medical_records, migrations`. در Production روی MySQL/MariaDB ‏InnoDB؛ تست‌ها روی SQLite ‏`:memory:`.

## Tests

- **نوشته‌شده:** ۱۴ متد تست (۳ واحد Jalali/Fa + ۱۱ Feature) با ده‌ها Assertion؛ تست اسکیمای MySQL در CI با `scripts/verify-cpanel-schema.php`.
- **اجرا (شاهد واقعی):** محیط محلی PHP ندارد؛ اجرا روی GitHub Actions انجام شد — ‏Run ‏`52139544118` در PR ‏#5: هر ۱۴ تست PHPUnit ‏`PASSED` (۶۴+ Assertion)، ‏`schema-mysql` روی MySQL 8 ‏`PASSED`، ساخت و بررسی محتویات ZIP بسته cPanel ‏`PASSED`. (خروجی تست در کامنت PR به‌صورت خودکار منتشر می‌شود تا نقص لاگ Actions مانع دیباگ نشود.)

## Remaining Work

- مشاهده و رفع خطاهای احتمالی CI، سپس بازبینی MVP توسط کارفرما.
- تست نصب واقعی روی یک هاست cPanel واقعی (وضعیت فعلی: `NOT_VERIFIED_ON_REAL_CPANEL`).
- انتشار نسخه بعدی با تگ (مثلاً `v1.0.0`) تا بسته cPanel خودکار در Release قرار گیرد؛ سپس ادامه فازهای کامل (`docs/07-phases`): گزارش‌ها/خروجی‌ها، بکاپ و پیام‌رسان‌ها، شیفت‌ها و تقویم ماهانه، مدارک/بیمه، اعلان‌ها.

## Next Exact Action

1. نتیجه اجرای `CI` روی همین Push را در GitHub Actions ببینید؛ در صورت خطا، لاگ را برطرف و دوباره Push کنید (فقط روی شاخه `arena/6d670f3a-petyar`).
2. پس از سبز شدن CI، یک نصب آزمایشی روی cPanel واقعی با ZIP ساخته‌شده توسط Artifact/Release انجام دهید.
3. برای انتشار رسمی: `VERSION` را به‌روز، `CHANGELOG.md` را تکمیل و تگ `vX.Y.Z` را Push کنید.

## Warnings

- رمزهای DemoSeeder فقط توسعه‌اند؛ در Production هرگز اجرا نشود.
- `public/install.php` پس از نصب موفق خودش را حذف می‌کند؛ در نصب مجدد (دیتابیس پر) از Artifact جدید ZIP استفاده کنید.
- `database/schema.sql` باید با Migrationها همگام بماند؛ CI اسکیما را روی MySQL واقعی Import و Verify می‌کند.
- همیشه فقط روی شاخه جلسات جاری کار کنید؛ تگ انتشار `v*.*.*` تریگر Release خودکار است.

## به‌روزرسانی P04 — ‏`v0.2.0` (‏2026-12-27)
- فاز **P04 Foundation** کامل شد (جزئیات: `docs/07-phases/P04-foundation/PHASE_PROGRESS.md` — ‏۹/۱۰ تسک، ‏۹۰٫۰٪؛ T010 در `IN_REVIEW`).
- هسته ماژولار `app/Modules/Core/`: `PrivateStorageService`، `NotificationService`، `SequenceCodeGenerator`، میدلورهای correlation/security، `DomainException`.
- جدول‌های جدید: `uploaded_files`، `notifications`، `code_sequences`، ستون `pets.pet_code` (migration ‏000010 + ‏`schema.sql` ‏۲۴ جدولی).
- فرانت Vite/Tailwind/Alpine: کامپوننت‌های Blade (۲۳+icon) و ۴ layout؛ build در CI و Release قبل از بسته‌بندی اجرا می‌شود.
- اعلان رویدادها (booking/status/medical/account) و مدارک خصوصی حیوان در هر سه پنل فعال است.
- شواهد: CI run ‏`52141248360` سبز (۲۵ تست، MySQL 8، زیپ verify عمیق). گام بعدی کاربر: مرور و merge ‏PR #5، سپس تگ انتشار (‏`v*.*.*`) برای Release خودکار؛ تست نصب روی cPanel واقعی هنوز انجام نشده است.

## به‌روزرسانی P05 — ‏`v0.3.0` (‏2026-12-27)
- فاز **P05 Authentication & Authorization** کامل شد (۱۰/۱۰ تسک، ۱۰۰٫۰٪؛ `docs/07-phases/P05-authentication/PHASE_PROGRESS.md`).
- ماژول `app/Modules/Auth/`: ‏`AuthService`، ‏`LoginThrottleService` (جدول `login_attempts`، قفل ۵ تلاش/۱۵ دقیقه)، ‏`PermissionService` ‏(Default-Deny + کش `rbac:role:{id}`)، ‏`IpWhitelistService` ‏(CIDR ‏IPv4/IPv6، پیش‌فرض خاموش).
- میدلورها: `EnsureUserIsActive` ‏(اخراج فوری + حذف نشست‌ها)، `EnsurePasswordChanged` ‏(صفحه `/account/security`؛ `/change-password` alias آن است)، بازنشانی رمز مدیر در `POST /admin/users/{user}/reset-password` ‏(۱۲+ کاراکتر).
- UI مدیریت نقش‌ها (`ADM-20`) در `/admin/roles`: ماتریس مجوز، قفل `roles.*` برای admin، منع حذف نقش سیستمی/دارای کاربر. مجوزها: ۱۶ عدد (`roles.view/edit/configure` افزوده شد).
- Routeها سه فایل شدند (`routes/admin|doctor|customer.php`) با `auth+role(+admin-ip)`؛ ‏`RouteAuthorizationTest` روی کل Routeها.
- موبایل کاربر بایگانی‌شده قابل ثبت مجدد است (SQLite: partial index؛ MySQL: ستون generated ‏`active_mobile` در `schema.sql`).
- شواهد: CI run ‏`52698965623` سبز (۵۳ تست). گام بعدی: مرور/merge ‏PR #5 توسط کاربر، سپس تگ انتشار؛ فاز بعدی نقشه راه P06 (تنظیمات) آماده شروع است.
