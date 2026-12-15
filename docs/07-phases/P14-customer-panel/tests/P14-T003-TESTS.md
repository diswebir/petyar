# Tests for P14-T003 — ساخت Modal افزودن حیوان با اعتبارسنجی لحظه‌ای، آپلود تصویر و جلوگیری از ثبت چندباره

- Phase: P14 (Customer Panel)
- Task Document: `../tasks/P14-T003.md`
- Related Requirements: FR-024, FR-002, FR-023, FR-020

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-CUS-005

| Field | Value |
|---|---|
| Related Task | P14-T003 |
| Related Requirement | FR-024, FR-002, FR-023, FR-020 |
| Test Type | UI |
| Execution Method | Playwright |

**Test Objective:** ثبت موفق حیوان از Modal

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** مشتری واردشده، محدودیت آزاد

**When:** فرم معتبر پر و ارسال می‌شود

**Then:** Modal وضعیت ارسال، پیام موفقیت و کارت جدید بدون خطا ظاهر شود

**Expected Database State:** رکورد pets جدید

**Expected UI State:** Toast موفقیت + کارت جدید

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-CUS-006

| Field | Value |
|---|---|
| Related Task | P14-T003 |
| Related Requirement | FR-024, FR-002, FR-023, FR-020 |
| Test Type | UI |
| Execution Method | Playwright |

**Test Objective:** خطای محدودیت حیوان ویزیت‌نشده

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** مشتری با ۳ حیوان unvisited

**When:** تلاش برای افزودن چهارمین

**Then:** پیام فارسی روشن با ذکر سقف و راهنما در Modal نمایش داده شود

**Expected Database State:** بدون رکورد جدید

**Expected UI State:** خطای Toast/زیر فرم

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-CUS-007

| Field | Value |
|---|---|
| Related Task | P14-T003 |
| Related Requirement | FR-024, FR-002, FR-023, FR-020 |
| Test Type | FEATURE |
| Execution Method | خودکار Feature + Playwright |

**Test Objective:** جلوگیری از ثبت چندباره

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** ارسال دو بار سریع همان فرم

**When:** درخواست دوم با همان nonce/token

**Then:** فقط یک حیوان ثبت شود

**Expected Database State:** یک رکورد

**Expected UI State:** پیام موفقیت یکتا

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-CUS-008

| Field | Value |
|---|---|
| Related Task | P14-T003 |
| Related Requirement | FR-024, FR-002, FR-023, FR-020 |
| Test Type | VALIDATION |
| Execution Method | Playwright |

**Test Objective:** خطاهای فیلد تاریخ تولد و نژاد وابسته

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** تاریخ نامعتبر یا نژاد متعلق به گونه دیگر

**When:** ارسال

**Then:** خطای فارسی زیر فیلد و عدم ثبت

**Expected Database State:** بدون تغییر

**Expected UI State:** خطای فیلد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
