# Tests for P03-T002 — تدوین Sitemap سه پنل (Admin/Doctor/Customer) و نقشه مسیرها

- Phase: P03 (UI/UX & Design System)
- Task Document: `../tasks/P03-T002.md`
- Related Requirements: FR-019, FR-021, FR-022, FR-026, FR-027

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-UI-003

| Field | Value |
|---|---|
| Related Task | P03-T002 |
| Related Requirement | FR-019, FR-021, FR-022, FR-026, FR-027 |
| Test Type | CHECKLIST |
| Execution Method | بازبینی مستند |

**Test Objective:** تطابق Sitemap با مستندات صفحات

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** SITEMAP.md و فهرست صفحات هر پنل

**When:** مقایسه Page IDها

**Then:** هر Page ID در سایتمپ دارای مستند صفحه و بالعکس است

**Expected Database State:** ندارد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
