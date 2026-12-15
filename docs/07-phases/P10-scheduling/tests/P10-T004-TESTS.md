# Tests for P10-T004 — پیاده‌سازی برنامه کاری اختصاصی پزشک (روزها، ساعات، مدت ویزیت، استراحت، مرخصی)

- Phase: P10 (Calendar & Scheduling)
- Task Document: `../tasks/P10-T004.md`
- Related Requirements: FR-011, FR-010

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-SCHED-003

| Field | Value |
|---|---|
| Related Task | P10-T004 |
| Related Requirement | FR-011, FR-010 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** ذخیره برنامه پزشک

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** پزشک و روزهای شنبه/دوشنبه

**When:** ذخیره می‌شود

**Then:** doctor_schedules درج شود

**Expected Database State:** doctor_schedules

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-SCHED-004

| Field | Value |
|---|---|
| Related Task | P10-T004 |
| Related Requirement | FR-011, FR-010 |
| Test Type | VALIDATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** رد بازه خارج از کلینیک

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** کلینیک 09:00-18:00 و درخواست 08:00-10:00

**When:** ذخیره می‌شود

**Then:** طبق قانون انتخاب‌شده رد یا برش با پیام روشن

**Expected Database State:** بدون تغییر یا مقدار برش‌خورده

**Expected UI State:** پیام راهنما

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-SCHED-005

| Field | Value |
|---|---|
| Related Task | P10-T004 |
| Related Requirement | FR-011, FR-010 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** ثبت مرخصی

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** پزشک و بازه مرخصی

**When:** ثبت می‌شود

**Then:** رکورد leave فعال و در Availability لحاظ شود

**Expected Database State:** doctor_leaves

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
