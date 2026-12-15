# Tests for P04-T004 — پیاده‌سازی Migration Runner و مایگریشن‌های پایه (users، roles، permissions، settings، migrations)

- Phase: P04 (Project Foundation & Installation Proof)
- Task Document: `../tasks/P04-T004.md`
- Related Requirements: NFR-018, FR-008, FR-005, NFR-014

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-FOUND-007

| Field | Value |
|---|---|
| Related Task | P04-T004 |
| Related Requirement | NFR-018, FR-008, FR-005, NFR-014 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** اجرای مایگریشن از دیتابیس خالی

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** دیتابیس خالی تست

**When:** Migrator::run اجرا می‌شود

**Then:** همه جداول پایه ساخته و در migrations ثبت می‌شوند

**Expected Database State:** جداول پایه موجود

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-FOUND-008

| Field | Value |
|---|---|
| Related Task | P04-T004 |
| Related Requirement | NFR-018, FR-008, FR-005, NFR-014 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** Idempotency مایگریشن

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** مایگریشن اجراشده

**When:** Migrator::run دوباره اجرا می‌شود

**Then:** هیچ خطا یا تغییر مضاعفی رخ نمی‌دهد

**Expected Database State:** بدون تغییر

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
