# پت‌یار — سامانه مدیریت کلینیک دامپزشکی و پت‌شاپ

سامانه مدیریتی خصوصی (سه پنل: مدیریت، پزشک، مشتری) با رابط فارسی/RTL، تقویم شمسی، موتور رزرو ضد تداخل، پرونده پزشکی، گزارش‌گیری، مانیتورینگ و پشتیبان‌گیری — سازگار با هاست اشتراکی cPanel و نصب بدون SSH.

> **وضعیت جاری: `MODE = PLAN`** — این مخزن در حال حاضر شامل **مستندات کامل برنامه‌ریزی** است؛ هنوز هیچ کد محصولی تولید نشده و بسته نصبی ساخته نشده است.

## منابع اصلی (Single Sources of Truth)

| فایل | نقش |
|---|---|
| `MASTER_PROMPT.md` | پرامپت اصلی و قوانین غیرقابل تغییر پروژه |
| `AGENTS.md` | دستورالعمل رفتاری Agentها و پروتکل شروع کار |
| `PROJECT_STATE.md` | وضعیت لحظه‌ای و واقعی پیشرفت پروژه |
| `HANDOFF.md` | انتقال کار بین Agentها |
| `CHANGELOG.md` | تاریخچه تغییرات |
| `docs/` | مستندات کامل برنامه‌ریزی (نمای کلی، نیازمندی، معماری، دیتابیس، UI/UX، ماژول‌ها، تست، فازها، استقرار، انتشار) |

نقطه شروع مستندات: `docs/00-overview/PROJECT_STRUCTURE_DOCS_INDEX.md`

## خلاصه PLAN

| شاخص | مقدار |
|---|---|
| ماژول‌ها | ۱۴ (Core, Auth, Settings, Monitoring, Customer, Doctor, Scheduling, Pet, Booking, Medical, Dashboard, Reporting, Backup, Installer) |
| فازها | ۲۱ (P00..P20) |
| تسک‌های اتمیک | ۱۹۰ |
| تست‌های طراحی‌شده | ۲۴۰ |
| نیازمندی‌ها | ۲۷ FR + 25 NFR + 37 Business Rule |
| جداول دیتابیس | ۴۰ |
| صفحات | عمومی ۳ + مدیریت ۲۷ + پزشک ۱۰ + مشتری ۹ |
| معماری | Modular Monolith (Laravel + Service Layer) |
| استک | PHP 8.3+ / Laravel 13 (جایگزین 12/PHP 8.2) + MySQL/MariaDB InnoDB + Blade + Alpine.js + Tailwind پیش‌ساخته + Vazirmatn |

## وضعیت تست‌ها (صادقانه)

- ۳۰ چک‌لیست مستند PLAN (بازبینی مستندات): `PASSED`
- ۲۱۰ تست اجرایی کد (P04–P20): `NOT_RUN` (کد هنوز ساخته نشده؛ محیط PLAN فاقد PHP/MySQL است)
- بررسی سازگاری مستندات: `python3 docs/06-testing/verify_traceability.py` → errors=0

## تصمیم‌های معلق (نیازمند پاسخ کارفرما)

`docs/00-overview/OPEN_QUESTIONS.md` — به‌ویژه Q-01 (نسخه PHP/MySQL هاست)، Q-02 (Cron)، Q-21 (سیاست اسلات TEST-BOOKING-002).

## گام بعدی

تأیید PLAN توسط کارفرما → ورود به `MODE = IMPLEMENT` از فاز `P04` (اسکلت پروژه). جزئیات در `HANDOFF.md` و `PROJECT_STATE.md`.
