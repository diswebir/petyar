# Tests for P20-T003 — تکمیل مستندات انتشار و گزارش نهایی تحویل

- Phase: P20 (Installer & Production Release)
- Task Document: `../tasks/P20-T003.md`
- Related Requirements: NFR-018

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-RELEASE-004

| Field | Value |
|---|---|
| Related Task | P20-T003 |
| Related Requirement | NFR-018 |
| Test Type | CHECKLIST |
| Execution Method | بازبینی مستند |

**Test Objective:** تطابق مستندات با بسته واقعی

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** README و RELEASE_NOTES

**When:** مقایسه با محتوای ZIP

**Then:** نام‌ها، مسیرها و نسخه‌ها دقیقاً مطابق هستند

**Expected Database State:** ندارد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-RELEASE-005

| Field | Value |
|---|---|
| Related Task | P20-T003 |
| Related Requirement | NFR-018 |
| Test Type | CHECKLIST |
| Execution Method | بازبینی مستند |

**Test Objective:** صداقت گزارش وضعیت

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** KNOWN_LIMITATIONS.md

**When:** بازبینی

**Then:** موارد تست‌نشده روی cPanel واقعی صریحاً ثبت شده‌اند

**Expected Database State:** ندارد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
