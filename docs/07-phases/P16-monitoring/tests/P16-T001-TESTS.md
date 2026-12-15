# Tests for P16-T001 — پوشش کامل رویدادهای Audit در همه ماژول‌ها (ایجاد/ویرایش/حذف/وضعیت/تنظیمات/دسترسی)

- Phase: P16 (Monitoring & Audit)
- Task Document: `../tasks/P16-T001.md`
- Related Requirements: FR-005, NFR-015

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-AUDIT-003

| Field | Value |
|---|---|
| Related Task | P16-T001 |
| Related Requirement | FR-005, NFR-015 |
| Test Type | INTEGRATION |
| Execution Method | خودکار Feature |

**Test Objective:** ثبت خودکار رویدادهای Write

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** ویرایش مشتری توسط مدیر

**When:** درخواست موفق

**Then:** رکورد activity_logs با actor/role/module/entity ثبت شود

**Expected Database State:** activity_logs

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-AUDIT-004

| Field | Value |
|---|---|
| Related Task | P16-T001 |
| Related Requirement | FR-005, NFR-015 |
| Test Type | INTEGRATION |
| Execution Method | خودکار Feature |

**Test Objective:** عدم ثبت مقادیر حساس

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** درخواست تغییر تنظیمات حاوی توکن

**When:** لاگ ثبت می‌شود

**Then:** توکن در لاگ نباشد

**Expected Database State:** activity_logs

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
