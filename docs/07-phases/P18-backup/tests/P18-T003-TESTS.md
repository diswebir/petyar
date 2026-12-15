# Tests for P18-T003 — پیاده‌سازی زمان‌بندی بکاپ خودکار، سیاست نگهداری و Cronهای cPanel

- Phase: P18 (Backup & Integrations)
- Task Document: `../tasks/P18-T003.md`
- Related Requirements: FR-027, FR-018, NFR-017

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-BACKUP-006

| Field | Value |
|---|---|
| Related Task | P18-T003 |
| Related Requirement | FR-027, FR-018, NFR-017 |
| Test Type | UNIT |
| Execution Method | خودکار PHPUnit |

**Test Objective:** انتخاب نوع بکاپ طبق سیاست

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** تنظیم روزانه 02:00 و امروز روز بکاپ هفتگی

**When:** BackupPolicy تصمیم می‌گیرد

**Then:** نوع درست (weekly/day/month) انتخاب شود

**Expected Database State:** ندارد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-BACKUP-007

| Field | Value |
|---|---|
| Related Task | P18-T003 |
| Related Requirement | FR-027, FR-018, NFR-017 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** نگهداری تعداد نسخه‌ها

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** ۵ بکاپ و سیاست نگهداری ۲

**When:** اجرای سیاست

**Then:** فقط ۲ نسخه جدید باقی و قدیمی‌ها حذف شوند

**Expected Database State:** backup_records

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-BACKUP-008

| Field | Value |
|---|---|
| Related Task | P18-T003 |
| Related Requirement | FR-027, FR-018, NFR-017 |
| Test Type | INTEGRATION |
| Execution Method | خودکار CLI |

**Test Objective:** اجرای Cron قفل‌دار

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** اجرای هم‌زمان دو cron/backup.php

**When:** اجرا

**Then:** یکی اجرا و دیگری با پیام قفل خارج شود

**Expected Database State:** backup_records

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
