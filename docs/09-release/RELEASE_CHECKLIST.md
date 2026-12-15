# Release Checklist — چک‌لیست انتشار

> این چک‌لیست در زمان اجرای فاز P20 تکمیل می‌شود؛ در PLAN همه موارد `[ ]` (باز) هستند.

## 1. کیفیت و تست
- [ ] همه تست‌های اجباری Master Prompt PASS (TEST-BOOKING-001/002، TEST-PET-001/002، TEST-CALENDAR-001، TEST-AUTH-001، TEST-INSTALL-001)
- [ ] TEST-RESTORE-001 PASS
- [ ] رگرسیون کامل سبز (TEST-QA-002)
- [ ] هیچ باگ BLOCKER/CRITICAL باز نیست

## 2. ساخت و بسته
- [ ] تنظیمات Production امن (APP_DEBUG=false، بدون لاگ توسعه)
- [ ] دارایی‌های Frontend پیش‌ساخته و نسخه‌دار
- [ ] `vendor/` و وابستگی‌ها در بسته
- [ ] بسته بدون `.env` واقعی/توکن/داده نمایشی اجباری
- [ ] `dist/Veterinary-Management-v1.0.0-cPanel.zip` تولید و checksum ثبت شد

## 3. نصب و استقرار
- [ ] TEST-INSTALL-001 روی محیط پاک شبیه‌سازی‌شده PASS
- [ ] نصب از ZIP واقعی تأیید شد
- [ ] Installer پس از نصب قفل است
- [ ] راهنمای Cron و نصب بررسی شد

## 4. مستندات
- [ ] `docs/09-release/FINAL_QA_REPORT.md` تکمیل شد
- [ ] `KNOWN_LIMITATIONS.md` و `RELEASE_NOTES.md` به‌روز شد
- [ ] `REQUIREMENTS_TRACEABILITY.md` و `PROJECT_STATE.md` به‌روز شد

## 5. ملاحظات صداقت گزارش
- [ ] اگر نصب روی هاست واقعی cPanel انجام نشده، سازگاری فقط «شبیه‌سازی‌شده» اعلام شود و نه VERIFIED
