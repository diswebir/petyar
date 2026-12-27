# محیط تست (Test Environment)

**شناسه سند:** `DOC-TST-004` | **نسخه:** `1.0` | **تاریخ:** `2026-12-15` (`1405/09/24`)

## ۱. محیط مورد نیاز برای اجرای تست‌های `MODE = IMPLEMENT` (`P04`–`P20`)
| مؤلفه | مشخصات الزامی | کاربرد |
|---|---|---|
| PHP CLI | `8.2+` (ترجیحاً `8.3`) با افزونه‌های `pdo_mysql`, `mbstring`, `openssl`, `intl`, `zip`, `gd`, `curl`, `fileinfo`, `xml`, `bcmath` | اجرای Laravel، PHPUnit/Pest، اسکریپت بیلد |
| Composer | `2.7+` | نصب وابستگی‌ها و ساخت `vendor/` برای `dist/` |
| MySQL / MariaDB | MySQL `8.0+` یا MariaDB `10.6+` (InnoDB) | تست Migration، ایندکس، `EXPLAIN` و **تست هم‌زمانی واقعی** |
| Node.js + NPM | Node `20+` / `22+` | بیلد Vite/Tailwind/Alpine و اجرای Playwright |
| Chromium (Playwright) | نصب در محیط تست | تست E2E، RTL و Responsive (`360/768/1280/1920`) |
| محیط شبیه‌سازی cPanel | Apache/PHP-FPM یا سرور PHP با `disable_functions=exec,shell_exec,proc_open,popen,symlink` و ساختار دوپوشه‌ای | تست `P04-T009` و `P20-T007` |

## ۲. وضعیت واقعی Sandbox فعلی (بازرسی‌شده در `2026-12-15`)
در بررسی عملی روی `/home/user/petyar`:
| ابزار | وضعیت فعلی | نسخه |
|---|---|---|
| `python3` | موجود | `3.11.2` |
| `node` | موجود | `v22.22.3` |
| `npm` | موجود | همراه Node 22 |
| `git` | موجود | نصب‌شده |
| `php` | **ناموجود** | — |
| `composer` | **ناموجود** | — |
| `mysql` / `mariadb` | **ناموجود** | — |
| `sqlite3` | **ناموجود** | — |

> **نتیجه:** در `MODE = PLAN` تمام کارها بدون مانع انجام شده است. برای ورود به `MODE = IMPLEMENT` (`P04` به بعد) باید PHP 8.2+، Composer و MySQL/MariaDB در محیط اجرا در دسترس باشند (`OQ-C13` / `RSK-001`). در غیر این صورت، اجرای تست‌های Backend و تولید `vendor/` در وضعیت `BLOCKED` قرار می‌گیرد.

## ۳. تفاوت محیط شبیه‌سازی‌شده با هاست واقعی cPanel
حتی پس از تست موفق در محیط شبیه‌سازی‌شده، موارد زیر صرفاً روی هاست واقعی cPanel قابل اثبات قطعی هستند:
- قواعد اختصاصی `ModSecurity` / WAF هاست.
- محدودیت‌های `open_basedir` و `CageFS` / CloudLinux (LVE CPU/RAM/IO limits).
- دسترسی شبکه‌ای خروجی هاست به `api.telegram.org` و `tapi.bale.ai`.
- رفتار دقیق فایل `.htaccess` روی LiteSpeed Enterprise در مقایسه با Apache.
- مسیر دقیق باینری PHP در cPanel Cron Jobs (مانند `/usr/local/bin/ea-php83`).
