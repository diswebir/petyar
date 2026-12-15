# TEST STRATEGY — راهبرد آزمون

نسخه: 1.0 (PLAN) — تاریخ: 2026-12-15

## 1. اصول

1. **طراحی تست پیش از پیاده‌سازی:** ۲۴۰ تست در PLAN طراحی شده‌اند (`docs/07-phases/PXX-*/tests/`، `MASTER_TEST_PLAN.md`)؛ کد تست در IMPLEMENT و پیش از/هم‌پای کد رفتاری نوشته می‌شود.
2. **صداقت وضعیت:** هیچ تستی پیش از اجرای واقعی `PASSED` نمی‌شود؛ تا آن زمان `NOT_RUN` یا در صورت نبود امکان `BLOCKED`.
3. **هر تسک حداقل یک تست** با شناسه یکتا دارد؛ نگاشت تسک↔تست در `MASTER_TASK_LIST.md` و `REQUIREMENTS_TRACEABILITY.md` قابل پیگیری است.
4. **عدم حذف/تضعیف تست:** هیچ تستی برای «سبز شدن» حذف یا ساده نمی‌شود؛ تغییر تست فقط با دلیل ثبت‌شده در `TEST_RESULTS.md`.
5. **تست‌های غیرمذاکره:** TEST-BOOKING-001 (هم‌زمانی رزرو)، TEST-PET-001/002 (وضعیت ویزیت)، TEST-CALENDAR-001 (شمسی)، TEST-AUTH-007 (RBAC)، TEST-INSTALL-001/002 (نصب و قفل)، TEST-QA-005 (IDOR).

## 2. هرم آزمون

| سطح | ابزار | محدوده | محل کد (IMPLEMENT) |
|---|---|---|---|
| Unit | PHPUnit 10/11 | Core (`JalaliDate`, `Router`, `Config`, Validation)، AvailabilityEngine، StateMachine، ماسک Logger، Encrypt/Decrypt | `tests/Unit/` |
| Feature / Integration | PHPUnit (PDO واقعی آزمون) | سرویس‌ها، Repository، Policy، Form → DB، Migration/Seed، Auth، Booking، Visit، Backup | `tests/Feature/`, `tests/Integration/` |
| Concurrency | PHPUnit + دو پردازش هم‌زمان (`proc_open`) روی MySQL/MariaDB واقعی | TEST-BOOKING-001، TEST-REC-005 | `tests/Concurrency/` |
| E2E / UI | Playwright (فقط محیط توسعه/CI؛ **در بسته cPanel نیست**) | جریان‌های کامل سه پنل، Modal حیوان، رزرو، Responsive/RTL | `tests/e2e/` |
| Manual / Checklist | چک‌لیست + شاهد | مستندات، Release، نصب واقعی | `docs/06-testing/` و گزارش‌ها |

## 3. محیط‌ها

- **Unit/Feature:** PHP 8.1–8.3، MySQL/MariaDB واقعی (همان موتور هدف؛ نه SQLite به‌دلیل Generated Columns/CHECK/قفل ردیف) — `TEST_ENVIRONMENT.md`.
- **E2E:** سرور PHP داخلی یا Apache/NGINX + دیتابیس آزمون؛ Node فقط برای Playwright در توسعه.
- **Release/Install واقعی:** هاست cPanel آزمایشی یا staging (در صورت فراهم شدن؛ در غیر این صورت `BLOCKED` و ثبت در `KNOWN_LIMITATIONS` — سازگاری cPanel تا نصب واقعی VERIFIED نیست).

## 4. داده‌های آزمون

- Factory/Seeder آزمون (`TEST_DATA.md`)؛ هر تست مستقل با تراکنش/Rollback یا دیتابیس تازه.
- هیچ داده Demo در بسته نهایی؛ داده آزمون فقط در محیط توسعه.

## 5. قواعد نام‌گذاری و ثبت

- شناسه تست: `TEST-<AREA>-NNN` (مثل `TEST-BOOKING-001`)؛ یکتایی سراسری.
- فایل کد تست: `tests/.../BookingConcurrencyTest.php::test_prevent_double_booking_same_slot()` با Annotation `@testdox TEST-BOOKING-001 ...` یا Docblock `/** @covers ... TEST-BOOKING-001 */` تا نگاشت خودکار Test ID→کد ممکن باشد.
- هر اجرا: ثبت در `TEST_RESULTS.md` (Test ID، تاریخ، Runner، نتیجه، Evidence)؛ Evidence = خروجی واقعی JUnit XML/متن + commit.

## 6. معیار پذیرش فاز

- همه تسک‌های فاز `COMPLETED` با DoD؛
- همه تست‌های فاز `PASSED` (اجرایی) یا `CHECKLIST` تأییدشده؛
- هیچ `FAILED`/`BLOCKED` بدون تصمیم ثبت‌شده؛
- مستندات فاز همگام.

## 7. ابزارهای CI (طراحی)

- اهداف: `composer test` (PHPUnit)، `npm run e2e` (Playwright، dev-only)، اسکریپت `scripts/ci.sh` در مخزن.
- در محیط دارای PHP/DB، اجرای خودکار در هر PR/ادغام؛ در نبود محیط، اجرای دستی مستند (`TEST_ENVIRONMENT.md`).

## 8. پوشش

- هدف حداقلی: همه FRهای Must و همه تست‌های `PERMISSION`/`SECURITY` اجرا و سبز؛ پوشش خطی Core ≥ 70٪ (هدف، غیرمسدودکننده در PLAN)؛ سنجش در P19 (`TEST_COVERAGE.md`).

## 9. مدیریت ریسک آزمون

| ریسک | کنترل |
|---|---|
| نبود PHP/DB در محیط فعلی | وضعیت `NOT_RUN`/`BLOCKED` صادقانه؛ راه‌اندازی محیط در IMPLEMENT |
| تست هم‌زمانی غیرواقعی | الزام دو پردازش/اتصال واقعی؛ عدم پذیرش تست شبیه‌سازی‌شده |
| تست‌های CHECKLIST مبهم | معیار صریح + شاهد سندی |
| فراموشی به‌روزرسانی وضعیت | `PROJECT_STATE`/`TEST_RESULTS` در DoD هر فاز |
