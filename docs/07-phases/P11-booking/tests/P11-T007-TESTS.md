# Tests for P11-T007 — پیاده‌سازی رزروهای دوره‌ای (هفتگی/ماهانه/سالانه/هر n هفته/هر n ماه/سفارشی) با سیاست برخورد

- Phase: P11 (Booking Engine)
- Task Document: `../tasks/P11-T007.md`
- Related Requirements: FR-017, FR-013, FR-014

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-REC-001

| Field | Value |
|---|---|
| Related Task | P11-T007 |
| Related Requirement | FR-017, FR-013, FR-014 |
| Test Type | UNIT |
| Execution Method | خودکار PHPUnit |

**Test Objective:** محاسبه رخدادهای هفتگی و هر دو هفته

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** شروع ۱۴۰۴/۰۵/۱۰، هفتگی، ۴ رخداد

**When:** RecurrenceCalculator

**Then:** تاریخ‌های صحیح شمسی و بدون جابه‌جایی روز

**Expected Database State:** ندارد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-REC-002

| Field | Value |
|---|---|
| Related Task | P11-T007 |
| Related Requirement | FR-017, FR-013, FR-014 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** پیش‌نمایش و ثبت مجموعه

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** پزشک و الگوی ماهانه ۳ رخداد

**When:** ثبت مجموعه

**Then:** ۳ نوبت با recurring_id یکسان و همه از قواعد تداخل عبور کنند

**Expected Database State:** appointments + recurring_appointments

**Expected UI State:** پیش‌نمایش

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-REC-003

| Field | Value |
|---|---|
| Related Task | P11-T007 |
| Related Requirement | FR-017, FR-013, FR-014 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** برخورد با روز تعطیل

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** رخداد روی تعطیل رسمی

**When:** تولید می‌شود

**Then:** طبق سیاست تنظیم‌شده (جابه‌جایی/رد با گزارش) عمل شود

**Expected Database State:** appointments

**Expected UI State:** گزارش رخدادهای ردشده

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-REC-004

| Field | Value |
|---|---|
| Related Task | P11-T007 |
| Related Requirement | FR-017, FR-013, FR-014 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** لغو یک رخداد و لغو مجموعه

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** مجموعه ۴ رخدادی

**When:** یکی لغو و سپس مجموعه لغو می‌شود

**Then:** فقط رخدادهای آینده تحت تأثیر و رخدادهای Completed دست‌نخورده بمانند

**Expected Database State:** appointments.status

**Expected UI State:** پیام موفقیت

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-REC-005

| Field | Value |
|---|---|
| Related Task | P11-T007 |
| Related Requirement | FR-017, FR-013, FR-014 |
| Test Type | CONCURRENCY |
| Execution Method | خودکار PHPUnit Concurrency |

**Test Objective:** عدم تداخل مجموعه با رزرو هم‌زمان

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** رزرو هم‌زمان اسلات توسط مجموعه و مشتری دیگر

**When:** هر دو هم‌زمان

**Then:** فقط یکی موفق، دیگری SlotUnavailable

**Expected Database State:** appointments

**Expected UI State:** پیام خطا

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
