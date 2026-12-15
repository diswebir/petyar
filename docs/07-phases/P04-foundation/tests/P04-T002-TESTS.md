# Tests for P04-T002 — پیاده‌سازی مدیریت تنظیمات محیط و فایل config.php محافظت‌شده

- Phase: P04 (Project Foundation & Installation Proof)
- Task Document: `../tasks/P04-T002.md`
- Related Requirements: NFR-001, NFR-012, NFR-015

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-FOUND-003

| Field | Value |
|---|---|
| Related Task | P04-T002 |
| Related Requirement | NFR-001, NFR-012, NFR-015 |
| Test Type | UNIT |
| Execution Method | خودکار PHPUnit |

**Test Objective:** بارگذاری و مقدار پیش‌فرض Config

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** آرایه تنظیمات نمونه

**When:** Config::get خوانده می‌شود

**Then:** مقادیر و پیش‌فرض‌ها به‌درستی برگردند

**Expected Database State:** ندارد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-FOUND-004

| Field | Value |
|---|---|
| Related Task | P04-T002 |
| Related Requirement | NFR-001, NFR-012, NFR-015 |
| Test Type | FEATURE |
| Execution Method | خودکار Feature |

**Test Objective:** هدایت به نصب‌کننده در نبود Config

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** فایل config.php ناموجود

**When:** درخواست به / ارسال می‌شود

**Then:** پاسخ redirect به /install

**Expected Database State:** ندارد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
