# Tests for P17-T002 — پیاده‌سازی ۱۷ گزارش تعریف‌شده FR-026

- Phase: P17 (Reporting Engine)
- Task Document: `../tasks/P17-T002.md`
- Related Requirements: FR-026, FR-004, FR-025, FR-027, FR-005

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-REP-004

| Field | Value |
|---|---|
| Related Task | P17-T002 |
| Related Requirement | FR-026, FR-004, FR-025, FR-027, FR-005 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** صحت گزارش مراجعات روزانه/هفتگی/ماهانه

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** visits در بازه‌های مختلف

**When:** هر گزارش اجرا می‌شود

**Then:** مجموع اعداد با تست مرجع برابر

**Expected Database State:** خواندن

**Expected UI State:** جدول

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-REP-005

| Field | Value |
|---|---|
| Related Task | P17-T002 |
| Related Requirement | FR-026, FR-004, FR-025, FR-027, FR-005 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** گزارش عملکرد پزشکان

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** دو پزشک با ویزیت متفاوت

**When:** گزارش اجرا می‌شود

**Then:** تعداد ویزیت و نوبت و لغو به تفکیک صحیح

**Expected Database State:** خواندن

**Expected UI State:** جدول و نمودار

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-REP-006

| Field | Value |
|---|---|
| Related Task | P17-T002 |
| Related Requirement | FR-026, FR-004, FR-025, FR-027, FR-005 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** گزارش بیمه‌های منقضی

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** بیمه منقضی و فعال

**When:** گزارش اجرا می‌شود

**Then:** فقط منقضی‌ها و نزدیک‌ها

**Expected Database State:** خواندن

**Expected UI State:** جدول

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-REP-007

| Field | Value |
|---|---|
| Related Task | P17-T002 |
| Related Requirement | FR-026, FR-004, FR-025, FR-027, FR-005 |
| Test Type | FEATURE |
| Execution Method | خودکار Feature |

**Test Objective:** گزارش فعالیت کاربران و پشتیبان‌گیری

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** لاگ‌ها و رکوردهای بکاپ

**When:** گزارش اجرا می‌شود

**Then:** نتیجه مطابق داده

**Expected Database State:** خواندن

**Expected UI State:** جدول

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
