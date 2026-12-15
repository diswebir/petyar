# Tests for P00-T003 — ثبت فرضیات، سؤالات باز و تصمیم‌های پیش‌فرض

- Phase: P00 (Discovery & Requirements Analysis)
- Task Document: `../tasks/P00-T003.md`
- Related Requirements: NFR-018

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-DOC-004

| Field | Value |
|---|---|
| Related Task | P00-T003 |
| Related Requirement | NFR-018 |
| Test Type | CHECKLIST |
| Execution Method | بازبینی مستند |

**Test Objective:** پوشش ابهامات مطرح‌شده در MASTER_PROMPT

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** بند ۵ MASTER_PROMPT

**When:** مقایسه سؤالات مطرح‌شده با OPEN_QUESTIONS.md

**Then:** همه موارد با تصمیم پیش‌فرض یا درخواست تأیید ثبت شده‌اند

**Expected Database State:** ندارد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
