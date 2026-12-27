# Agent Handoff

**تاریخ:** `2026-12-27` — UTC  
**شاخه گیت:** `arena/692e7dbf-petyar` | **حالت اجرایی:** `MODE = IMPLEMENT` (MVP) | **نسخه:** `0.3.0`

## آخرین کار انجام‌شده (2026-12-27) — فاز ۳: Reschedule و پوشش گردش‌کارها (`0.3.0`)

به دستور کارفرما از `MODE = PLAN` خارج و برش عمودی MVP کامل ساخته شد (جزئیات در `PROJECT_STATE.md` بخش «به‌روزرسانی اجرایی MVP» و `CHANGELOG.md` نسخه `[0.1.0]`):

- کد محصول در `app/` (Core + Modules)، `routes/`، `resources/views/` (۴۹ قالب)، `public/` (index.php، assets، فونت Vazirmatn، branding)، `database/schema.{mysql,sqlite}.sql`، `scripts/{lint.php,cron.php,build-cpanel-zip.sh}` و `tests/run.php`.
- نصب‌کننده ۸ مرحله‌ای، RBAC پیش‌فرض-بسته با ۸۳ مجوز، رزرو ضد تداخل، پرونده پزشکی، بکاپ رمزنگاری‌شده و Cron بکاپ/انقضا/پاک‌سازی لاگ آماده‌اند.
- تست سرتاسری `tests/run.php`: نصب ← ساخت پزشک/مشتری/حیوان ← شیفت ← رزرو ← تأیید/شروع/تکمیل ویزیت ← مشاهده مشتری؛ خروجی sandbox: **۵۹ passed, 0 failed** (PHP 8.3 via php-wasm؛ روی CI با PHP بومی تکرار می‌شود).
- انتشار خودکار: تگ `v*` → `.github/workflows/release.yml` → اجرای lint+تست → ساخت `dist/Veterinary-Management-v{VERSION}-cPanel.zip` → پیوست به GitHub Release. روی هاست cPanel فقط آپلود ZIP و نصب از File Manager لازم است (راهنما داخل ZIP: `README-INSTALL.txt`).

- **فاز ۳ (`0.3.0`):** پیاده‌سازی Reschedule تسک `P11-T010` (فقط مدیر، تراکنش با قفل مرتب دو روز، رول‌بک هنگام اسلات پر، تاریخچه/اعلان/لاگ) + اصلاح باگ مرخصی پزشک در Availability + سوئیت Phase E ‏(۶۱ بررسی گردش‌کار). مجموع تست‌ها: **151 passed, 0 failed**، lint ‏**105 files, 0 failed**؛ نگاشت پوشش در `docs/06-testing/EXECUTABLE_TESTS.md` و جزئیات در `CHANGELOG.md` بخش `[0.3.0]`.
- **فاز ۲ (`0.2.0`):** بازیابی بکاپ (`scripts/restore.php` + راستی‌آزمایی پنل)، تحویل بکاپ به تلگرام/بله با ثبت در `backup_deliveries`، خروجی Excel برای گزارش‌ها/مشتریان، چاپ پرونده و گزارش؛ اصلاح باگ Router ‏(`{uuid}`) و ترتیب آرگومان `SettingsService::set`؛ تست‌های فاز D (قفل ورود، مالکیت فایل، ریست رمز، چرخه بکاپ، قفل هم‌زمانی) — `tests/run.php` = **90 passed, 0 failed**، lint = **105 files, 0 failed** (جزئیات: `CHANGELOG.md` بخش `[0.2.0]`).

**وضعیت گیت:** شاخه `arena/692e7dbf-petyar`، ‏PR ‏#6 به‌روز. برای انتشار: ابتدا Merge ‏PR ‏#6 روی `main`، سپس `git tag v0.3.0 && git push origin v0.3.0` (Workflow انتشار روی برنچ فیچر قابل dispatch نیست).

**کارهای بعدی پیشنهادی:** بررسی تحویل زنده تلگرام/بله و قفل InnoDB روی استیجینگ cPanel پس از انتشار، بازبینی و ثبت رسمی تغییر پشته (ADR)، سؤالات باز `OQ-C01..C13`، و تبدیل تدریجی تست‌های طراحی‌شده ۶۰۰تایی به تست اجرایی.

## Last Completed Work

تکمیل کامل بسته مستندات برنامه‌ریزی و طراحی در حالت `MODE = PLAN` بدون تولید هیچ‌گونه کد اجرایی محصول:
- ذخیره عین متن مرجع در `MASTER_PROMPT.md` (۳۸ بخش).
- ایجاد فایل‌های حاکمیتی ریشه (`AGENTS.md`, `README.md`, `PROJECT_STATE.md`, `CHANGELOG.md`, `HANDOFF.md`).
- ایجاد `docs/00-overview/` (۶ فایل)، `docs/01-requirements/` (۷ فایل شامل ماتریس ردیابی ۴۷ نیازمندی)، `docs/02-architecture/` (۷ فایل شامل ۱۲ ADR)، `docs/03-database/` (۶ فایل شامل ۴۲ جدول و ۴۵۳ ستون)، `docs/04-ui-ux/` (۷ سند پایه + ۴۱ سند ۱۸بخشی صفحه: ۲۰ ادمین، ۹ پزشک، ۸ مشتری، ۴ مشترک)، `docs/05-modules/` (۱۲ سند ماژول)، `docs/06-testing/` (۷ فایل)، `docs/07-phases/` (`ROADMAP.md`, `DEPENDENCY_MAP.md`, `MASTER_TASK_LIST.md` + ۲۱ پوشه فاز × ۱۰ سند + ۲۰۰ تسک ۲۴بخشی + ۲۰۰ فایل تست شامل ۶۰۰ تست ۱۶بخشی)، `docs/08-deployment/` (۷ فایل) و `docs/09-release/` (۴ فایل).
- اجرای اسکریپت راستی‌آزمایی ساختاری (تأیید وجود فایل‌ها، نبود چرخه در DAG فازها و تسک‌ها، نبود عبارات جایگزین ممنوع، پوشش ۱۰۰٪ نیازمندی‌ها، وجود ۷ تست اجباری بخش ۲۳ و نبود هرگونه کد اجرایی محصول).

## Current Task

ندارد — بسته `MODE = PLAN` به پایان رسیده و تسک‌های `P00-T001` تا `P03-T009` (۳۲ تسک) در وضعیت `REVIEW` منتظر تأیید کارفرما هستند.

## Files Created

مجموع کل فایل‌های Markdown مستندات در مخزن: **۷۲۳ فایل** (۶ فایل ریشه + ۷۱۷ فایل در `docs/` شامل ۶۱۳ فایل در `docs/07-phases/`):
- ریشه: `MASTER_PROMPT.md`, `AGENTS.md`, `README.md` (ویرایش‌شده), `PROJECT_STATE.md`, `CHANGELOG.md`, `HANDOFF.md`
- `docs/00-overview/`: ۶ فایل
- `docs/01-requirements/`: ۷ فایل
- `docs/02-architecture/`: ۷ فایل
- `docs/03-database/`: ۶ فایل
- `docs/04-ui-ux/`: ۴۸ فایل (۷ پایه + ۲۰ ادمین + ۹ پزشک + ۸ مشتری + ۴ مشترک)
- `docs/05-modules/`: ۱۲ فایل
- `docs/06-testing/`: ۷ فایل
- `docs/07-phases/`: ۶۱۳ فایل (`3` فایل کلان + `210` فایل مدیریتی فاز + `200` فایل تسک + `200` فایل تست)
- `docs/08-deployment/`: ۷ فایل
- `docs/09-release/`: ۴ فایل

*(هیچ پوشه `app/`, `config/`, `database/`, `public/`, `resources/`, `routes/`, `storage/`, `tests/` یا `dist/` ایجاد نشده است.)*

## Files Modified

- `README.md` (جایگزینی فایل اولیه ۹ بایتی `# petyar` با مستندات کامل معرفی پروژه).
- هیچ فایل کد محصولی ایجاد یا تغییر داده نشده است.

## Database Changes

هیچ Migration یا دیتابیسی ایجاد/اجرا نشده است (`MODE = PLAN`). طراحی کامل ۴۲ جدول در `docs/03-database/` مستند شده است.

## Tests Written

- **۶۰۰ تست‌کیس طراحی‌شده (Markdown)** با قالب ۱۶بخشی بخش ۲۲ `MASTER_PROMPT.md` در `docs/07-phases/PXX-.../tests/PXX-TXXX-TESTS.md` (شامل تمام ۷ تست اجباری بخش ۲۳).
- **۰ تست اجرایی کد** (PHPUnit/Pest/Playwright) — در `MODE = IMPLEMENT` نوشته می‌شوند.

## Tests Executed

- **۰ تست از ۶۰۰ تست طراحی‌شده اجرا شده است** (همگی `NOT_RUN`).
- فقط اسکریپت راستی‌آزمایی ساختاری مستندات (`/tmp/petyar_plan/verify_all.py`) برای بررسی یکپارچگی فایل‌های Markdown اجرا شد (خارج از مخزن و جایگزین تست محصول نیست).

## Test Results

- `Passed: 0` | `Failed: 0` | `Not Run: 600` | `Blocked: 0`
- راستی‌آزمایی ساختاری مستندات: نتیجه در گزارش نهایی `MODE = PLAN` و لاگ نشست ثبت شده است.

## Unresolved Issues

- ۱۳ سؤال بحرانی باز (`OQ-C01..C13`) و ۸ سؤال غیربحرانی (`OQ-N01..N08`) در `docs/00-overview/OPEN_QUESTIONS.md`.
- نبود ابزارهای `php`، `composer`، `mysql` و `sqlite3` در Sandbox فعلی (`OQ-C13`, `RSK-001`).

## Important Decisions

تمام ۱۲ تصمیم معماری (`ADR-001` تا `ADR-012`) در وضعیت `PROPOSED` هستند و در `docs/02-architecture/ARCHITECTURE_DECISIONS.md` مستند شده‌اند (به‌ویژه: Modular Monolith، Laravel 12 + PHP 8.2+، MySQL/MariaDB InnoDB، استقرار دوپوشه‌ای بدون `symlink()`، `doctor_booking_locks`، بکاپ Pure-PHP PDO، رمزنگاری `AES-256-GCM` و `mPDF` با لایسنس GPL-2.0).

## Remaining Work

- تأیید کارفرما برای خروج از `MODE = PLAN` و بستن رسمی `P00`–`P03` (۳۲ تسک).
- پیاده‌سازی و تست کامل فازهای `P04` تا `P20` (۱۶۸ تسک اتمیک، ۵۰۴ تست اجرایی + ۹۶ چک‌لیست `P00`–`P03`).
- تولید و تست واقعی بسته `dist/Veterinary-Management-v1.0.0-cPanel.zip`.

## Next Exact Action

1. منتظر دریافت پاسخ صریح کارفرما بمان (تأیید `MODE = IMPLEMENT` + پاسخ به `OQ-C01..C13`).
2. اگر کارفرما پاسخ‌ها را تغییر داد، ابتدا `ASSUMPTIONS.md`، `OPEN_QUESTIONS.md` و اسناد متأثر را به‌روزرسانی کن.
3. پس از تأیید، وضعیت `P00`–`P03` را (در صورت تأیید کارفرما) از `REVIEW` به `COMPLETED` منتقل کن و `PROJECT_STATE.md` را به `MODE = IMPLEMENT` و `P04-T001` تغییر بده.
4. پیش از اجرای `P04-T001`، وجود `php -v` (≥ 8.2)، `composer -V` و MySQL/MariaDB InnoDB را بررسی کن؛ اگر هنوز نصب نبودند، تسک را `BLOCKED` اعلام و گزارش کن.

## Required Files to Read

1. `MASTER_PROMPT.md`
2. `AGENTS.md`
3. `PROJECT_STATE.md`
4. `HANDOFF.md`
5. `CHANGELOG.md`
6. `docs/00-overview/OPEN_QUESTIONS.md`
7. `docs/07-phases/ROADMAP.md`
8. `docs/01-requirements/REQUIREMENTS_TRACEABILITY.md`

## Warnings and Limitations

- **مطلقاً بدون تأیید صریح کارفرما کد اجرایی تولید نکن.**
- **اسکریپت‌های کمکی داخل `/tmp/petyar_plan/`** بیرون از مخزن هستند و ممکن است در نشست‌های بعدی حذف شوند؛ منبع حقیقت فقط فایل‌های Markdown داخل `/home/user/petyar/` هستند.
- **هرگز سازگاری cPanel واقعی را بدون تست روی یک هاست واقعی cPanel با وضعیت `VERIFIED` ثبت نکن** (`SIMULATED_ONLY` یا `NOT_VERIFIED`).
- **تست‌های هم‌زمانی (`TEST-BOOKING-001` و سقف `unvisited`) باید روی MySQL/MariaDB InnoDB واقعی اجرا شوند** (نه SQLite).
- همیشه فقط روی شاخه `arena/391ac306-petyar` کار کن.
