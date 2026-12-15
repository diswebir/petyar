# Tests for P04-T005 — پیاده‌سازی لایه View امن و Layout پایه RTL فارسی

- Phase: P04 (Project Foundation & Installation Proof)
- Task Document: `../tasks/P04-T005.md`
- Related Requirements: NFR-008, NFR-010, NFR-012

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-FOUND-009

| Field | Value |
|---|---|
| Related Task | P04-T005 |
| Related Requirement | NFR-008, NFR-010, NFR-012 |
| Test Type | UNIT |
| Execution Method | خودکار PHPUnit |

**Test Objective:** Escape خروجی

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** رشته حاوی <script>

**When:** View آن را رندر می‌کند

**Then:** خروجی به‌صورت escaped تولید شود

**Expected Database State:** ندارد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-FOUND-010

| Field | Value |
|---|---|
| Related Task | P04-T005 |
| Related Requirement | NFR-008, NFR-010, NFR-012 |
| Test Type | FEATURE |
| Execution Method | خودکار Feature |

**Test Objective:** Layout RTL و فونت محلی

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** صفحه نمونه با Layout app

**When:** رندر می‌شود

**Then:** دارای dir=rtl، lang=fa و ارجاع به فونت محلی بدون درخواست خارجی باشد

**Expected Database State:** ندارد

**Expected UI State:** صفحه RTL

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
