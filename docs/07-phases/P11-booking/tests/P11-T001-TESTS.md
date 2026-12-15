# Tests for P11-T001 — طراحی و مایگریشن جداول نوبت‌ها، تاریخچه وضعیت و رزروهای دوره‌ای

- Phase: P11 (Booking Engine)
- Task Document: `../tasks/P11-T001.md`
- Related Requirements: FR-014, FR-015, FR-017, FR-013

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-BOOK-001

| Field | Value |
|---|---|
| Related Task | P11-T001 |
| Related Requirement | FR-014, FR-015, FR-017, FR-013 |
| Test Type | DB |
| Execution Method | خودکار PHPUnit |

**Test Objective:** قیود ساختاری نوبت

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** داده نامعتبر start>=end

**When:** درج می‌شود

**Then:** خطای قید CHECK

**Expected Database State:** بدون رکورد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-BOOK-002

| Field | Value |
|---|---|
| Related Task | P11-T001 |
| Related Requirement | FR-014, FR-015, FR-017, FR-013 |
| Test Type | DB |
| Execution Method | خودکار PHPUnit |

**Test Objective:** یکتایی نوبت فعال در یک زمان شروع برای یک پزشک

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** نوبت active پزشک در 10:00

**When:** نوبت active دیگر همان پزشک 10:00

**Then:** خطای قید یکتایی

**Expected Database State:** بدون رکورد جدید

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
