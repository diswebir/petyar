# Tests for P11-T003 — پیاده‌سازی ثبت نوبت با قفل تراکنشی و تست هم‌زمانی واقعی (Anti-Double-Booking)

- Phase: P11 (Booking Engine)
- Task Document: `../tasks/P11-T003.md`
- Related Requirements: FR-013, FR-014, FR-012

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-BOOKING-001

| Field | Value |
|---|---|
| Related Task | P11-T003 |
| Related Requirement | FR-013, FR-014, FR-012 |
| Test Type | CONCURRENCY |
| Execution Method | خودکار PHPUnit Concurrency (۲ proc_open موازی) |

**Test Objective:** جلوگیری از رزرو هم‌زمان یک زمان

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** پزشک با اسلات آزاد 10:00

**When:** دو مشتری هم‌زمان درخواست رزرو 10:00 ارسال می‌کنند (دو اتصال/پردازش واقعی)

**Then:** فقط یک نوبت فعال ثبت شود؛ مشتری دوم SlotUnavailable با پیام فارسی؛ دیتابیس سازگار

**Expected Database State:** SELECT COUNT(*) FROM appointments WHERE doctor_id=? AND start_at=? AND status IN(active)=1

**Expected UI State:** پیام خطای فارسی برای بازنده

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-BOOK-006

| Field | Value |
|---|---|
| Related Task | P11-T003 |
| Related Requirement | FR-013, FR-014, FR-012 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** رد اسلات هم‌پوشان با start متفاوت

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** نوبت فعال 10:00-10:30 با buffer تا 10:40

**When:** رزرو 10:20 تلاش می‌شود

**Then:** SlotUnavailable (هم‌پوشانی کل بازه)

**Expected Database State:** بدون رکورد جدید

**Expected UI State:** پیام خطا

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-BOOK-007

| Field | Value |
|---|---|
| Related Task | P11-T003 |
| Related Requirement | FR-013, FR-014, FR-012 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** ثبت موفق و ذخیره اسنپ‌شات

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** اسلات آزاد و داده معتبر

**When:** BookingService::create

**Then:** نوبت با duration_min و buffer_min و effective_end_at درست ثبت شود

**Expected Database State:** appointments

**Expected UI State:** پیام موفقیت

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-BOOK-008

| Field | Value |
|---|---|
| Related Task | P11-T003 |
| Related Requirement | FR-013, FR-014, FR-012 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** عدم ثبت نیمه‌رکورد در خطا

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** خطای شبیه‌سازی‌شده پس از INSERT

**When:** تراکنش rollback می‌شود

**Then:** هیچ رکورد نوبت یا تاریخچه‌ای باقی نماند

**Expected Database State:** بدون تغییر

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
