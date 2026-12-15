# Tests for P11-T005 — پیاده‌سازی محدودیت‌های تعداد رزرو و اعتبار نوبت در انتظار

- Phase: P11 (Booking Engine)
- Task Document: `../tasks/P11-T005.md`
- Related Requirements: FR-018, FR-015

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-BOOK-012

| Field | Value |
|---|---|
| Related Task | P11-T005 |
| Related Requirement | FR-018, FR-015 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** سقف رزرو روزانه مشتری

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** سقف روزانه=۲ و مشتری با ۲ نوبت فعال در روز

**When:** رزرو سوم

**Then:** LimitExceeded فارسی

**Expected Database State:** بدون رکورد جدید

**Expected UI State:** پیام خطا

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-BOOK-013

| Field | Value |
|---|---|
| Related Task | P11-T005 |
| Related Requirement | FR-018, FR-015 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** حداقل فاصله تا نوبت و حداکثر بازه آینده

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** حداقل ۶۰ دقیقه و حداکثر ۳۰ روز

**When:** رزرو ۲۰ دقیقه بعد یا ۴۰ روز بعد

**Then:** رد با پیام فارسی

**Expected Database State:** بدون تغییر

**Expected UI State:** پیام خطا

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-BOOK-014

| Field | Value |
|---|---|
| Related Task | P11-T005 |
| Related Requirement | FR-018, FR-015 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** انقضای نوبت Pending

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** نوبت Pending قدیمی‌تر از مدت اعتبار

**When:** ExpiryService پردازش می‌کند

**Then:** وضعیت Expired و ظرفیت آزاد شود

**Expected Database State:** appointments.status=expired

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-BOOK-015

| Field | Value |
|---|---|
| Related Task | P11-T005 |
| Related Requirement | FR-018, FR-015 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** نوبت لغوشده در شمارش محدودیت لحاظ نشود

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** مشتری با ۲ نوبت لغوشده در روز

**When:** رزرو فعال جدید

**Then:** مجاز باشد

**Expected Database State:** appointments

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
