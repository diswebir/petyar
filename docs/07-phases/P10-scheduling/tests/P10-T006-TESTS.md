# Tests for P10-T006 — پیاده‌سازی Availability Engine (محاسبه اسلات‌های آزاد با مدت ویزیت، استراحت، تعطیلات، مرخصی و نوبت‌های موجود)

- Phase: P10 (Calendar & Scheduling)
- Task Document: `../tasks/P10-T006.md`
- Related Requirements: FR-012, FR-011, FR-010

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-BOOKING-002

| Field | Value |
|---|---|
| Related Task | P10-T006 |
| Related Requirement | FR-012, FR-011, FR-010 |
| Test Type | UNIT |
| Execution Method | خودکار PHPUnit |

**Test Objective:** بررسی فاصله استراحت بین دو ویزیت

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** شروع 10:00، مدت ۳۰ دقیقه، استراحت ۱۰ دقیقه

**When:** اسلات‌ها تولید می‌شوند

**Then:** 10:00-10:30 و 10:40-11:10 مجاز باشد و 10:30-11:00 در فهرست نباشد

**Expected Database State:** ندارد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-BOOKING-003

| Field | Value |
|---|---|
| Related Task | P10-T006 |
| Related Requirement | FR-012, FR-011, FR-010 |
| Test Type | UNIT |
| Execution Method | خودکار PHPUnit |

**Test Objective:** گام‌گذاری و تولید زنجیره‌ای اسلات‌ها

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** شروع 09:00 پایان 11:00 مدت ۳۰ استراحت ۱۰

**When:** slots(09:00-11:00)

**Then:** 09:00، 09:40، 10:20 (تا جایی که پایان ویزیت <= پایان بازه)

**Expected Database State:** ندارد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-BOOKING-004

| Field | Value |
|---|---|
| Related Task | P10-T006 |
| Related Requirement | FR-012, FR-011, FR-010 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** حذف اسلات‌های رزروشده و مرخصی و تعطیل

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** نوبت confirmed در 09:40 و مرخصی 10:20

**When:** slots محاسبه می‌شود

**Then:** فقط اسلات‌های آزاد برگردد و علت روز بسته در صورت بسته بودن مشخص باشد

**Expected Database State:** خواندن appointments/doctor_leaves/holidays

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-BOOKING-005

| Field | Value |
|---|---|
| Related Task | P10-T006 |
| Related Requirement | FR-012, FR-011, FR-010 |
| Test Type | UNIT |
| Execution Method | خودکار PHPUnit |

**Test Objective:** حذف اسلات‌های گذشته

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** زمان فعلی 10:15 و اسلات 10:00

**When:** slots امروز محاسبه می‌شود

**Then:** اسلات 10:00 حذف شود

**Expected Database State:** ندارد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
