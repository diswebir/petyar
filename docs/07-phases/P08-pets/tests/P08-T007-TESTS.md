# Tests for P08-T007 — ساخت Endpoint و سرویس‌های آمار حیوانات ویزیت‌شده/ویزیت‌نشده

- Phase: P08 (Pet Management)
- Task Document: `../tasks/P08-T007.md`
- Related Requirements: FR-021, FR-004, FR-023

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-PET-017

| Field | Value |
|---|---|
| Related Task | P08-T007 |
| Related Requirement | FR-021, FR-004, FR-023 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** صحت شمارش وضعیت ویزیت

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** مشتری با ۲ visited و ۱ unvisited

**When:** PetStatsService::forCustomer

**Then:** visited=2 و unvisited=1

**Expected Database State:** ندارد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
