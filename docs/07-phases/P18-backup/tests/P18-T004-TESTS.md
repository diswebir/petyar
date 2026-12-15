# Tests for P18-T004 — پیاده‌سازی رمزگذاری بکاپ و اتصال اختیاری Telegram/Bale با تست اتصال

- Phase: P18 (Backup & Integrations)
- Task Document: `../tasks/P18-T004.md`
- Related Requirements: FR-027, NFR-012, NFR-016

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-BACKUP-009

| Field | Value |
|---|---|
| Related Task | P18-T004 |
| Related Requirement | FR-027, NFR-012, NFR-016 |
| Test Type | UNIT |
| Execution Method | خودکار PHPUnit |

**Test Objective:** رمزگذاری و رمزگشایی بکاپ

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** فایل بکاپ نمونه

**When:** رمزگذاری و سپس رمزگشایی با کلید

**Then:** خروجی برابر فایل اصلی؛ بدون کلید غیرقابل خواندن

**Expected Database State:** ندارد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-BACKUP-010

| Field | Value |
|---|---|
| Related Task | P18-T004 |
| Related Requirement | FR-027, NFR-012, NFR-016 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit با HTTP Mock |

**Test Objective:** ارسال ناموفق نسخه محلی را حفظ می‌کند

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** سرویس پیام‌رسان در دسترس نیست (Mock خطا)

**When:** ارسال اجرا می‌شود

**Then:** فایل محلی سالم باقی و خطا در backup_logs ثبت شود

**Expected Database State:** backup_logs

**Expected UI State:** پیام خطا در تنظیمات

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-BACKUP-011

| Field | Value |
|---|---|
| Related Task | P18-T004 |
| Related Requirement | FR-027, NFR-012, NFR-016 |
| Test Type | FEATURE |
| Execution Method | خودکار Feature با HTTP Mock |

**Test Objective:** ماسک توکن و تست اتصال

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** توکن ذخیره‌شده

**When:** صفحه Integration و دکمه تست اتصال

**Then:** توکن ماسک‌شده و نتیجه تست اتصال نمایش داده شود

**Expected Database State:** ندارد

**Expected UI State:** وضعیت اتصال

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
