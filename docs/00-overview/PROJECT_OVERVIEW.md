# PROJECT OVERVIEW — Petyar

## 1. معرفی محصول

**Petyar** یک سامانه مدیریتی خصوصی، حرفه‌ای و قابل شخصی‌سازی برای **کلینیک‌های دامپزشکی و پت‌شاپ‌ها** است. این سامانه برای یک مجموعه مستقل در هر نصب طراحی می‌شود و امکانات زیر را یکپارچه می‌کند:

- مدیریت مشتریان (CRM) و پرونده‌های آن‌ها
- مدیریت حیوانات خانگی، شناسنامه و بیمه
- مدیریت پزشکان، تخصص‌ها، برنامه کاری و شیفت‌ها
- پرونده پزشکی و سوابق ویزیت، بیماری، حساسیت، واکسیناسیون و مدارک
- موتور رزرواسیون با تقویم شمسی، ساعات کاری، تعطیلات، مرخصی، رزرو دوره‌ای و ضدتداخل
- سه پنل مستقل: مدیریت، پزشک، مشتری
- داشبورد مدیریتی داده‌محور، مانیتورینگ و Activity Log
- موتور گزارش‌گیری با خروجی CSV/Excel/PDF/چاپ فارسی
- پشتیبان‌گیری دستی و خودکار، رمزگذاری، بازیابی و اتصال اختیاری Telegram/Bale
- تنظیمات ماژولار و White Label

## 2. اصول حاکم بر محصول

| اصل | توضیح |
|---|---|
| خصوصی بودن کامل | هیچ صفحه عمومی، Landing Page یا محتوای بدون احراز هویت وجود ندارد؛ تنها مسیرهای عمومی `/login` و `/install` هستند. |
| فارسی و RTL | تمام رابط کاربری فارسی، راست‌به‌چپ و با فونت Vazirmatn محلی است. |
| تقویم شمسی | نمایش همه تاریخ‌ها شمسی (Asia/Tehran) و ذخیره‌سازی در دیتابیس میلادی. |
| سازگاری cPanel | نصب و بهره‌برداری بدون SSH، Terminal، Docker، Node.js در runtime، Redis یا Worker دائمی. |
| داده واقعی | هیچ شاخص، نمودار یا قابلیت نمایشی/دکمه بی‌عملکرد در نسخه نهایی وجود ندارد. |
| امنیت پیش‌فرض | احراز هویت اجباری، RBAC deny-by-default، کنترل مالکیت داده در Backend. |
| قابل نگهداری | Modular Monolith، Service Layer، تست‌پذیری بالا، مستندسازی کامل. |

## 3. مخاطبان و نقش‌ها

| نقش | شرح | پنل |
|---|---|---|
| **Admin** | مالک/مدیر مجموعه؛ مدیریت کامل مشتریان، پزشکان، حیوانات، تقویم، تنظیمات، گزارش‌ها، پشتیبان‌گیری و مانیتورینگ | `/admin/*` |
| **Doctor** | پزشک کلینیک؛ داشبورد، تقویم اختصاصی، نوبت‌ها، ویزیت‌ها، برنامه کاری و پرونده‌های مجاز | `/doctor/*` |
| **Customer** | صاحب حیوان؛ داشبورد، حیوانات من، افزودن حیوان، رزرو نوبت و سوابق مجاز | `/customer/*` |

> نقش `Receptionist` به‌عنوان نقش آینده پیشنهاد شده و در MVP فعال نیست (بند ۵.۷ PERMISSION_MATRIX).

## 4. جریان‌های کلیدی محصول

1. **نصب**: آپلود ZIP در cPanel → استخراج → اجرای `/install` → بررسی محیط → تنظیم دیتابیس → ساخت مدیر → تنظیمات اولیه → قفل نصب → ورود.
2. **رزرو نوبت**: مشتری حیوان و پزشک و تاریخ شمسی را انتخاب می‌کند → اسلات‌های آزاد از Availability Engine (سرور) → ثبت ایمن با قفل تراکنشی → وضعیت Pending → تأیید پزشک → Confirmed.
3. **ویزیت**: پزشک نوبت Confirmed را باز می‌کند → ثبت ویزیت و رکوردهای پزشکی → تکمیل → وضعیت نوبت Completed و حیوان Visited (در اولین ویزیت معتبر).
4. **مدیریت**: داشبورد شاخص‌ها → تقویم تجمیعی → گزارش‌ها → مانیتورینگ → بکاپ و بازیابی → تنظیمات برند و رزرو.

## 5. معماری کلان (خلاصه)

```text
Browser (RTL/fa, Tailwind build, Alpine/vanilla JS, JalaliDatePicker, ApexCharts)
        │ HTTPS + Session
        ▼
public/index.php (Front Controller, .htaccess)
        ▼
Router → Middleware (Auth, Permission, CSRF, Audit) → Controller
        ▼
Application Services (Booking, Availability, Pet, Medical, Settings, Backup, Reports, …)
        ▼
Repositories → PDO (Prepared Statements, Transactions, Row Locks)
        ▼
MySQL / MariaDB (InnoDB, utf8mb4)
```

جزئیات: `docs/02-architecture/SYSTEM_ARCHITECTURE.md`.

## 6. پشته فناوری منتخب (خلاصه)

- **Backend**: PHP 8.1+ بدون فریم‌ورک سنگین؛ هسته سبک اختصاصی MVC/Service/Repository
- **Database**: MySQL 8 / MariaDB 10.4+ با InnoDB و utf8mb4
- **Frontend**: PHP Templates ساده با helper escape پیش‌فرض (`e()`) + Tailwind CSS (Build شده) + Alpine.js/vanilla JS + Lucide Icons + ApexCharts (همه محلی؛ بدون CDN)
- **Persian Date**: کتابخانه داخلی `JalaliDate` با تست واحد
- **Font**: Vazirmatn (woff2 محلی)
- **Testing**: PHPUnit (Unit/Feature/Integration/Concurrency) + Playwright (E2E در توسعه)
- **Scheduling**: Cron cPanel با اسکریپت‌های `cron/*.php`
- **Deployment**: بسته ZIP آماده نصب `Veterinary-Management-v1.0.0-cPanel.zip`

مقایسه و دلایل: `docs/02-architecture/TECHNOLOGY_STACK.md` و `ARCHITECTURE_DECISIONS.md`.

## 7. وضعیت فعلی

- فاز جاری: **PLAN (تکمیل‌شده) — در انتظار تأیید کارفرما**
- کد محصول: هنوز تولید نشده (طبق قاعده MODE=PLAN)
- تعداد فازها: ۲۱ (P00–P20) | تعداد تسک‌های اتمیک: ۱۰۷ | تعداد تست‌های طراحی‌شده: ۲۴۰
- جزئیات در `PROJECT_STATE.md`
