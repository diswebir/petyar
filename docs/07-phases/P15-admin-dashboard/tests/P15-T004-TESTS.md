# Tests for P15-T004 — ساخت نمای تقویم تجمیعی مدیر برای همه پزشکان

- Phase: P15 (Admin Dashboard)
- Task Document: `../tasks/P15-T004.md`
- Related Requirements: FR-019, FR-004

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-DASH-008

| Field | Value |
|---|---|
| Related Task | P15-T004 |
| Related Requirement | FR-019, FR-004 |
| Test Type | FEATURE |
| Execution Method | خودکار Feature |

**Test Objective:** نمای تجمیعی

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** دو پزشک با نوبت در یک روز

**When:** تقویم تجمیعی باز می‌شود

**Then:** نوبت‌های هر دو با برچسب پزشک نمایش داده شوند

**Expected Database State:** ندارد

**Expected UI State:** تقویم

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
