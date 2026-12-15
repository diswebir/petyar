# Tests for P11-T008 — ساخت تقویم اختصاصی پزشکان (روز/هفته/ماه) با نمایش وضعیت، فیلتر و ثبت سریع نوبت

- Phase: P11 (Booking Engine)
- Task Document: `../tasks/P11-T008.md`
- Related Requirements: FR-019, FR-016, FR-006

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-BOOK-019

| Field | Value |
|---|---|
| Related Task | P11-T008 |
| Related Requirement | FR-019, FR-016, FR-006 |
| Test Type | FEATURE |
| Execution Method | خودکار Feature + Playwright |

**Test Objective:** تغییر نما و ناوبری شمسی

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** پزشک واردشده

**When:** تقویم هفته جاری باز می‌شود

**Then:** روزهای هفته شمسی و نوبت‌های پزشک جاری نمایش داده شوند

**Expected Database State:** ندارد

**Expected UI State:** تقویم هفته

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-BOOK-020

| Field | Value |
|---|---|
| Related Task | P11-T008 |
| Related Requirement | FR-019, FR-016, FR-006 |
| Test Type | PERMISSION |
| Execution Method | خودکار Feature |

**Test Objective:** پزشک تقویم پزشک دیگر را نمی‌بیند

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** پزشک A

**When:** درخواست تقویم پزشک B

**Then:** 403

**Expected Database State:** ندارد

**Expected UI State:** صفحه 403

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-BOOK-021

| Field | Value |
|---|---|
| Related Task | P11-T008 |
| Related Requirement | FR-019, FR-016, FR-006 |
| Test Type | FEATURE |
| Execution Method | خودکار Feature |

**Test Objective:** نمایش غیررنگی وضعیت

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** نوبت‌های با وضعیت‌های مختلف

**When:** تقویم رندر می‌شود

**Then:** هر نوبت برچسب متنی و آیکون متمایز دارد

**Expected Database State:** ندارد

**Expected UI State:** تقویم

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
