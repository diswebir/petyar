# Tests for P05-T002 — پیاده‌سازی خروج، انقضای نشست و محافظت از نشست

- Phase: P05 (Authentication & Authorization)
- Task Document: `../tasks/P05-T002.md`
- Related Requirements: NFR-012, NFR-013, FR-005

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-AUTH-004

| Field | Value |
|---|---|
| Related Task | P05-T002 |
| Related Requirement | NFR-012, NFR-013, FR-005 |
| Test Type | FEATURE |
| Execution Method | خودکار Feature |

**Test Objective:** خروج امن

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** کاربر واردشده

**When:** POST /logout با CSRF معتبر

**Then:** نشست تخریب و کاربر به /login هدایت شود

**Expected Database State:** رویداد logout ثبت

**Expected UI State:** صفحه ورود

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-AUTH-005

| Field | Value |
|---|---|
| Related Task | P05-T002 |
| Related Requirement | NFR-012, NFR-013, FR-005 |
| Test Type | FEATURE |
| Execution Method | خودکار Feature |

**Test Objective:** انقضای بی‌کاری

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** نشست با last_activity قدیمی‌تر از Timeout

**When:** درخواست محافظت‌شده ارسال می‌شود

**Then:** پاسخ 302 به /login و حذف نشست

**Expected Database State:** رویداد session_expired ثبت

**Expected UI State:** صفحه ورود

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
