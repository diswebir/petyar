# Tests for P05-T003 — پیاده‌سازی RBAC: نقش‌ها، مجوزها، Gate و Policyهای پایه

- Phase: P05 (Authentication & Authorization)
- Task Document: `../tasks/P05-T003.md`
- Related Requirements: FR-007, FR-008, NFR-014

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-AUTH-006

| Field | Value |
|---|---|
| Related Task | P05-T003 |
| Related Requirement | FR-007, FR-008, NFR-014 |
| Test Type | UNIT |
| Execution Method | خودکار PHPUnit |

**Test Objective:** Deny by default

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** کاربر بدون مجوز

**When:** Authorizer::can با مجوز ناموجود یا ثبت‌نشده صدا زده می‌شود

**Then:** false برگردد

**Expected Database State:** ندارد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-AUTH-007

| Field | Value |
|---|---|
| Related Task | P05-T003 |
| Related Requirement | FR-007, FR-008, NFR-014 |
| Test Type | PERMISSION |
| Execution Method | خودکار Feature |

**Test Objective:** مسیرها بدون مجوز قابل دسترسی نیستند

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** کاربر مشتری واردشده

**When:** درخواست به /admin/... ارسال می‌شود

**Then:** پاسخ 403 با صفحه Permission Denied فارسی

**Expected Database State:** ثبت رویداد unauthorized_access

**Expected UI State:** صفحه 403 فارسی

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-AUTH-008

| Field | Value |
|---|---|
| Related Task | P05-T003 |
| Related Requirement | FR-007, FR-008, NFR-014 |
| Test Type | PERMISSION |
| Execution Method | خودکار Feature |

**Test Objective:** ماتریس نقش‌ها مطابق سند

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** Seed مجوزها

**When:** برای هر ردیف ماتریس بررسی می‌شود

**Then:** Allow/Deny برای سه نقش دقیقاً با PERMISSION_MATRIX.md مطابق است

**Expected Database State:** role_permissions مطابق ماتریس

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
