# REGRESSION TESTS — آزمون‌های رگرسیون

نسخه: 1.0 (PLAN) — تاریخ: 2026-12-15

## 1. تعریف و هدف

رگرسیون = مجموعه تست‌های حیاتیِ تکرارشدنی که در پایان هر فاز/تغییر پرریسک اجرا می‌شوند تا رفتار قبلاً تأییدشده نشکند. در PLAN فقط **برنامه** تعریف می‌شود؛ اجرا در IMPLEMENT و ثبت در `TEST_RESULTS.md`.

## 2. گروه‌های رگرسیون

| گروه | تست‌های پایه | بسامد پیشنهادی |
|---|---|---|
| RG-AUTH | TEST-AUTH-001..012 | هر فاز پس از P05 و همه PRهای Auth |
| RG-RBAC | TEST-AUTH-007/008، TEST-CUST-011/012، TEST-PET-013 (Scope)، TEST-DOC-007/008/020، TEST-BOOK-005/010/017/020، TEST-CUS-002/004/014/016 | هر تغییر Policy/Route |
| RG-BOOKING | TEST-BOOKING-001..005، TEST-BOOK-001..021، TEST-REC-001..005 | هر تغییر در Booking/Calendar |
| RG-CALENDAR | TEST-CALENDAR-001..005، TEST-SCHED-001..007 | هر تغییر در JalaliDate/DatePicker/Schedule |
| RG-PET | TEST-PET-001..017، TEST-PET-002 | هر تغییر در Pet/Visit |
| RG-MED | TEST-MED-001..010 | هر تغییر در Medical/Visit |
| RG-SETTINGS | TEST-SET-001..009 | هر تغییر در Settings/Branding |
| RG-BACKUP | TEST-BACKUP-001..011 | هر تغییر در Backup/Integration |
| RG-REPORT | TEST-REP-001..010، TEST-DASH-001..008 | هر تغییر Query/گزارش/داشبورد |
| RG-AUDIT | TEST-AUDIT-001..009، TEST-AUTH-009/010 | هر تغییر Logger |
| RG-INSTALL | TEST-INSTALL-001..004، TEST-INSTALL-SMOKE-001 | هر تغییر Installer/bootstrap |
| RG-QA | TEST-QA-001..011 | پایان هر فاز بزرگ و P19 |

## 3. قواعد اجرای رگرسیون

1. **Smoke حداقلی پس از هر تسک:** تست‌های مستقیم تسک + گروه RBAC مرتبط + `TEST-FOUND-001` (مسیر پایه).
2. **فاز کامل:** کل RGهای مربوطه + تست‌های جدید فاز.
3. **آستانه:** هیچ `FAILED`/`BLOCKED` مجاز نیست؛ در صورت شکست، تسک جدید برای رفع ثبت می‌شود (بدون حذف تست).
4. **ثبت:** هر اجرا در `TEST_RESULTS.md` با تاریخ/کامیت/نتیجه؛ شاخص‌های خلاصه در `PROJECT_STATE`.
5. **CI (در محیط دارای ابزار):** اجرای خودکار RGهای مربوط به مسیرهای تغییر یافته در PR؛ اجرای کامل شبانه (در صورت وجود CI).

## 4. موارد انتخاب‌شده برای حساسیت بالا

| تغییر | ریسک رگرسیون | تست‌های اجباری اضافه |
|---|---|---|
| زمان UTC↔Tehran (A-16) | مرز روز/شمسی/اسلات | TEST-CALENDAR-001، TEST-BOOKING-002/003/005، TEST-DASH-004 |
| سقف unvisited | رزرو/ویزیت | TEST-PET-001/007/017، TEST-CUS-006 |
| قفل رزرو (`slot_locks`) | هم‌زمانی و آزادسازی | TEST-BOOKING-001، TEST-BOOK-002/016/018 |
| Generated columns | سازگاری MySQL/MariaDB | TEST-BOOK-002، TEST-PET-006، TEST-CUST-001 |
| Whitelabel/Branding | همه Layoutها | TEST-SET-007/008/009 |
| Backup/Restore | یکپارچگی داده | TEST-BACKUP-003/005/009 |

## 5. چک‌لیست پایان فاز (تکرارشونده)

- [ ] همه تست‌های فاز `PASSED` یا CHECKLIST تأییدشده
- [ ] RGهای مرتبط `PASSED`
- [ ] `PROJECT_STATE.md` و `TEST_RESULTS.md` به‌روز
- [ ] `CHANGELOG.md` به‌روز
- [ ] هیچ تست حذف/تضعیف نشده
- [ ] Evidence هر تست ثبت شده
