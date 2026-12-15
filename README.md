# Petyar — سامانه مدیریت کلینیک دامپزشکی و پت‌شاپ

**نسخه:** 0.1.0-plan (مستندات PLAN) — نسخه محصول هدف: `1.0.0`  
**وضعیت:** حالت PLAN کامل — پیاده‌سازی محصول هنوز شروع نشده است (0/107 تسک).  
**حالت فعلی اجرا:** `PLAN` (بدون کد محصول؛ منتظر تأیید کارفرما برای `IMPLEMENT`).

---

## معرفی

Petyar یک سامانه **خصوصی** (بدون وب‌سایت عمومی) مدیریت کلینیک دامپزشکی و پت‌شاپ است که برای سه نقش **مدیر، پزشک و مشتری** سه پنل مجزا دارد؛ کاملاً فارسی و راست‌به‌چپ (RTL)، با تقویم **شمسی** (ذخیره میلادی/UTC، منطقه `Asia/Tehran`)، موتور رزرو ضدتداخل، پرونده پزشکی، گزارش‌گیری، پایش و پشتیبان‌گیری، و **نصب روی هاست اشتراکی cPanel بدون SSH/ترمینال/Composer/NPM**.

- ورود از ریشه دامنه (`/login`)؛ بدون صفحه عمومی دیگر.
- ساختار ماژولار Modular Monolith (PHP 8.1–8.3، MySQL/MariaDB InnoDB).
- نصب از طریق **Web Installer هشت‌مرحله‌ای**؛ قفل پس از نصب.

## وضعیت فعلی (خلاصه)

| شاخص | مقدار |
|---|---|
| فازها | 21 (P00–P20) |
| تسک‌های اتمیک | 107 (`PXX-TNNN`) |
| تست‌های طراحی‌شده | 240 (202 اجرایی/رفتاری + 38 CHECKLIST) |
| نیازمندی‌ها | 29 FR (FR-001…FR-027 + FR-028، FR-029) و 18 NFR |
| جداول پیشنهادی | 29 اصلی + 9 کمکی + 2 View |
| صفحات | 86 شناسه صفحه (مدیر 44، پزشک 15، مشتری 11، عمومی/نصب 16) |
| وضعیت تست‌ها | همه `NOT_RUN` (هیچ تستی اجرا نشده) |
| وضعیت تسک‌ها | همه `NOT_STARTED` (به‌جز مستندات PLAN) |

فهرست کامل گزارش پایان PLAN در `HANDOFF.md` و `PROJECT_STATE.md` آمده است.

## معماری و پشته فناوری (خلاصه)

- **معماری:** Modular Monolith با لایه‌های Controller → Service → Repository → Model؛ Viewهای ساده PHP؛ Policy/Permission.
- **Backend:** PHP 8.1–8.3 (هسته سبک اختصاصی + PDO + Composer autoload؛ بدون فریم‌ورک سنگین — ADR-001، Q-10).
- **Database:** MySQL 8 / MariaDB 10.4+ (InnoDB، utf8mb4، Generated Columns، CHECK، Trasnaction + FOR UPDATE).
- **Frontend:** Tailwind CSS (CLI build)، Alpine.js، Lucide، ApexCharts، Vazirmatn — همه محلی/pre-built؛ بدون CDN.
- **Auth:** Session + RBAC پیش‌فرض ممنوع + Scope داده‌ای.
- **Anti-Double-Booking:** `slot_locks` + بازخوانی هم‌پوشانی در تراکنش + قید `UNIQUE(doctor_id, start_at, active_flag)`.
- **Deployment:** بسته `dist/Veterinary-Management-v1.0.0-cPanel.zip`؛ بدون فایل توسعه/اسرار/داده Demo.

جزئیات: `docs/02-architecture/`، `docs/03-database/`.

## ساختار مستندات

```
MASTER_PROMPT.md            سند اصلی الزامات (تغییرنخورده)
AGENTS.md                   راهنمای Agentها (ترتیب مطالعه، حالت‌ها، قواعد)
PROJECT_STATE.md            وضعیت لحظه‌ای پروژه (منبع وضعیت)
HANDOFF.md                  تحویل‌نامه و اقدام بعدی
CHANGELOG.md                تاریخچه تغییرات
docs/
  00-overview/              نمای کلی، دامنه، اهداف، فرضیات، سؤالات باز، ریسک‌ها
  01-requirements/          PRD، FR، NFR، Business Rules، User Stories، Acceptance، Traceability
  02-architecture/          Technology Stack، Architecture، Modules، Structure، Access، Errors، ADR، Permission Matrix
  03-database/              ERD، Schema، Data Dictionary، Rules، Index، Migration
  04-ui-ux/                 Design System، Components، Colors، Typography، Sitemap، Flows، Responsive + 3 پنل
  05-modules/               12 سند ماژول (Auth، Customer، Pet، Doctor، Medical، Booking، Calendar، Reporting، Monitoring، Settings، Backup، Dashboard)
  06-testing/               Test Strategy، Master Plan (240)، Data، Environment، Regression، Coverage، Results
  07-phases/                21 فاز (tasks/ و tests/)، ROADMAP، MASTER_TASK_LIST، DEPENDENCY_MAP
  08-deployment/            Server Requirements، cPanel، Web Installer، Cron، Backup/Restore، Update، Troubleshooting
  09-release/               Release Checklist، Final QA، Known Limitations، Release Notes، Security Review
```

## چگونگی ادامه (برای Agent جدید)

1. `AGENTS.md` → `PROJECT_STATE.md` → `HANDOFF.md` را بخوانید.
2. تا تأیید کارفرما، **هیچ کد محصولی** ننویسید (حالت PLAN).
3. پس از تأیید: `MODE = IMPLEMENT`؛ محیط دارای PHP 8.1+ و MySQL/MariaDB را آماده کنید؛ از `P04-T001` مطابق `docs/07-phases/P04-foundation/tasks/P04-T001.md` شروع کنید.
4. هرگز وضعیت تست را پیش از اجرای واقعی `PASSED` اعلام نکنید (`NOT_RUN`/`BLOCKED`).

## تصمیم‌های باز (نیازمند تأیید کارفرما)

Q-01..Q-15 در `docs/00-overview/OPEN_QUESTIONS.md` — به‌ویژه تصمیم‌های Critical: Q-01، Q-07، Q-08، Q-10، Q-11.

## قواعد کلیدی

- هیچ تسکی بدون هدف/معیار پذیرش/تست نیست؛ تست پیش از رفتار نوشته می‌شود.
- هیچ‌گاه بدون شاهد «تست پاس شد» اعلام نمی‌شود.
- هیچ رمز/توکن/کلید واقعی در مخزن/مستندات نیست.
- سازگاری با محدودیت‌های cPanel در همه تصمیم‌ها رعایت می‌شود.

---

**یادآوری صداقت وضعیت:** این مخزن در حال حاضر فقط **مستندات PLAN** دارد؛ کد محصول، تست اجرایی، و بسته `dist/` هنوز تولید نشده‌اند و تا زمان اجرای فازهای IMPLEMENT تا P20، هیچ ادعای «آماده انتشار» یا «تست‌شده» معتبر نیست.
