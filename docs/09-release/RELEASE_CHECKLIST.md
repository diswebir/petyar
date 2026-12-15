# RELEASE CHECKLIST — چک‌لیست انتشار نسخه ۱.۰.۰

نسخه: 1.0 (PLAN) — تاریخ: 2026-12-15  
بسته هدف: `dist/Veterinary-Management-v1.0.0-cPanel.zip`  
وضعیت: **PLAN — همه آیتم‌ها PENDING/NOT_RUN** (هیچ آیتمی پیش از اجرای واقعی در IMPLEMENT/RELEASE علامت نمی‌خورد)

## 1. آمادگی کد و کیفیت

| # | آیتم | روش تأیید | وضعیت |
|---|---|---|---|
| RC-01 | همه ۱۰۷ تسک در `MASTER_TASK_LIST` برابر `COMPLETED` | بازبینی فایل + شواهد | PENDING |
| RC-02 | همه تست‌های اجرایی `PASSED` با Evidence ثبت‌شده در `TEST_RESULTS.md` | بازبینی نتایج | NOT_RUN |
| RC-03 | همه CHECKLISTها تأیید و مستند | بازبینی مستندات | PENDING |
| RC-04 | Regression کامل (`TEST-QA-010`) سبز | خروجی CI/اجرا | NOT_RUN |
| RC-05 | بازبینی امنیتی (`SECURITY_REVIEW.md`) بدون یافته بازِ Critical/High | سند امنیتی | PENDING |
| RC-06 | بازبینی کد نهایی و رعایت قواعد نام‌گذاری/ساختار (`PROJECT_STRUCTURE`) | Code review | PENDING |

## 2. پاک‌بودن بسته (بدون فایل ممنوعه)

| # | آیتم | روش تأیید | وضعیت |
|---|---|---|---|
| RC-07 | نبود فایل‌های توسعه: `node_modules/`, `tests/` (E2E)، `.git/`, `.env*`, `docs/` داخلی/`MASTER_PROMPT.md` (طبق تصمیم انتشار)، فایل‌های Playwright/Composer dev، `storage/logs/*`، `storage/backups/*` | اسکریپت بازبینی ZIP (`TEST-RELEASE-002`) | PENDING |
| RC-08 | نبود رمز/توکن/کلید واقعی در هر فایل بسته (grep الگوهای `password=`, `api_token`, `BOT_TOKEN`, کلیدها) | اسکن بسته | PENDING |
| RC-09 | نبود داده Demo/Test در Seedهای نهایی (فقط نقش‌ها، مجوزها، تنظیمات پیش‌فرض، طبقه‌بندی پایه، تعطیلات قابل ویرایش) | بازبینی Seederها | PENDING |
| RC-10 | نبود `config/config.php` واقعی در بسته (فقط `config/config.example.php` یا معادل) | بازبینی ZIP | PENDING |
| RC-11 | نبود `storage/install.lock` در بسته | بازبینی ZIP | PENDING |

## 3. سازگاری و استقرار

| # | آیتم | روش تأیید | وضعیت |
|---|---|---|---|
| RC-12 | نصب موفق روی **محیط پاک** با مراحل `CPANEL_INSTALLATION` (بدون ترمینال) | TEST-RELEASE-001 | PENDING |
| RC-13 | نصب‌کننده پس از نصب قفل می‌شود | TEST-INSTALL-002 | NOT_RUN |
| RC-14 | تست واقعی روی **هاست cPanel** (staging) انجام و نتیجه ثبت شده است | گزارش نصب staging | PENDING — **بدون آن، سازگاری cPanel در مستندات «تأییدنشده» می‌ماند** |
| RC-15 | Cronهای `backup`/`expire`/`cleanup` روی هاست آزمایشی اجرا و لاگ تأیید شد | گزارش | PENDING |
| RC-16 | بکاپ + بازیابی واقعی روی محیط آزمایشی | TEST-BACKUP-003، TEST-QA-002 | NOT_RUN |

## 4. مستندات

| # | آیتم | روش تأیید | وضعیت |
|---|---|---|---|
| RC-17 | `README.md` به‌روز و منطبق با بسته واقعی | بازبینی | PENDING |
| RC-18 | `RELEASE_NOTES.md` نسخه ۱.۰.۰ کامل | بازبینی | PENDING |
| RC-19 | `KNOWN_LIMITATIONS.md` صادقانه و به‌روز | بازبینی | PENDING |
| RC-20 | `FINAL_QA_REPORT.md` با اعداد واقعی (نه ادعایی) | بازبینی | PENDING |
| RC-21 | `TEST_RESULTS.md` با اعداد نهایی واقعی | بازبینی | PENDING |
| RC-22 | مستندات نصب/بکاپ/عیب‌یابی با بسته هم‌خوان | TEST-RELEASE-003/004 | PENDING |

## 5. ساخت و امضای بسته

| # | آیتم | روش تأیید | وضعیت |
|---|---|---|---|
| RC-23 | فایل `dist/Veterinary-Management-v1.0.0-cPanel.zip` از `scripts/build-release.sh` ساخته شده | خروجی اسکریپت | PENDING |
| RC-24 | نسخه‌گذاری داخل بسته (`app_version`) برابر `1.0.0` | بازبینی | PENDING |
| RC-25 | SHA-256 بسته محاسبه و در `RELEASE_NOTES`/گزارش ثبت شده | checksum | PENDING |
| RC-26 | حجم بسته/فایل‌ها معقول و دارایی‌های Build‌شده موجود (`public/assets/*`) | بازبینی | PENDING |
| RC-27 | راهنمای نصب/README داخل ZIP و `CHANGELOG` نسخه ۱.۰.۰ | بازبینی | PENDING |

## 6. امضا و تأیید نهایی

| # | آیتم | وضعیت |
|---|---|---|
| RC-28 | تأیید QA نهایی (P19-T005) | PENDING |
| RC-29 | تأیید کارفرما برای انتشار | PENDING |
| RC-30 | ثبت گزارش صداقت وضعیت (TEST-RELEASE-005): هر ادعا با شاهد | PENDING |

> **قاعده:** تا زمانی که RC-14 (تست هاست واقعی) انجام نشده، جمله «سازگار با cPanel» فقط به‌صورت «طراحی‌شده برای/شبیه‌سازی‌شده» گزارش می‌شود و نه «VERIFIED».
