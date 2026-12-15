# Tests for P04-T008 — اثبات سازگاری نصب در محیط شبیه‌سازی cPanel (بدون SSH)

- Phase: P04 (Project Foundation & Installation Proof)
- Task Document: `../tasks/P04-T008.md`
- Related Requirements: NFR-001, NFR-002, NFR-003, NFR-004

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-INSTALL-SMOKE-001

| Field | Value |
|---|---|
| Related Task | P04-T008 |
| Related Requirement | NFR-001, NFR-002, NFR-003, NFR-004 |
| Test Type | ACCEPTANCE |
| Execution Method | دستی + اسکریپت اسموک در CI |

**Test Objective:** نصب بدون ترمینال در محیط شبیه‌سازی

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** محیط شبیه‌سازی cPanel با PHP و MySQL خالی

**When:** ZIP آپلود، استخراج و نصب‌کننده اجرا می‌شود

**Then:** سامانه نصب و ورود مدیر ممکن است (تا پایان P20)؛ در این فاز فقط اسموک‌تست بوت و مسیرها

**Expected Database State:** دیتابیس خالی

**Expected UI State:** صفحه نصب/خطا

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
