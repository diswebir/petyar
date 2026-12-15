# Tests for P06-T004 — زیرساخت Activity Log ساختاریافته با فیلدهای فیلترپذیر

- Phase: P06 (Core Settings & White Label)
- Task Document: `../tasks/P06-T004.md`
- Related Requirements: FR-005, NFR-015

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-AUDIT-001

| Field | Value |
|---|---|
| Related Task | P06-T004 |
| Related Requirement | FR-005, NFR-015 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** ثبت ساختاریافته تغییر مدل

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** تغییر نام مشتری

**When:** log_model_change صدا زده می‌شود

**Then:** رکورد با before/after و entity_id ثبت شود

**Expected Database State:** activity_logs

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-AUDIT-002

| Field | Value |
|---|---|
| Related Task | P06-T004 |
| Related Requirement | FR-005, NFR-015 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** فیلترپذیری با ایندکس

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** چند لاگ با ماژول و کاربر مختلف

**When:** Query با فیلتر module و actor و بازه تاریخ

**Then:** نتیجه صحیح و EXPLAIN از ایندکس استفاده کند

**Expected Database State:** activity_logs

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
