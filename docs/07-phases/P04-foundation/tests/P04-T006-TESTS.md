# Tests for P04-T006 — فرآیند دارایی‌ها: Tailwind کامپایل‌شده، Alpine/JS ماژولار، Lucide، ApexCharts

- Phase: P04 (Project Foundation & Installation Proof)
- Task Document: `../tasks/P04-T006.md`
- Related Requirements: NFR-003, NFR-008, NFR-009, NFR-010

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-FOUND-011

| Field | Value |
|---|---|
| Related Task | P04-T006 |
| Related Requirement | NFR-003, NFR-008, NFR-009, NFR-010 |
| Test Type | CHECKLIST |
| Execution Method | خودکار Feature |

**Test Objective:** عدم وابستگی دارایی‌ها به CDN

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** خروجی HTML صفحات پایه

**When:** جست‌وجوی هر URL خارجی در src/href

**Then:** هیچ ارجاع خارجی وجود ندارد

**Expected Database State:** ندارد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-FOUND-012

| Field | Value |
|---|---|
| Related Task | P04-T006 |
| Related Requirement | NFR-003, NFR-008, NFR-009, NFR-010 |
| Test Type | INTEGRATION |
| Execution Method | دستی/خودکار در CI |

**Test Objective:** صحت build دارایی‌ها

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** محیط build توسعه

**When:** npm run build اجرا می‌شود

**Then:** خروجی CSS/JS با موفقیت ساخته و بارگذاری می‌شود

**Expected Database State:** ندارد

**Expected UI State:** صفحه با استایل

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
