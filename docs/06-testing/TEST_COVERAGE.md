# TEST COVERAGE — پوشش آزمون و نگاشت نیازمندی‌ها

نسخه: 1.0 (PLAN) — تاریخ: 2026-12-15

> این سند **پوشش طراحی‌شده** را گزارش می‌کند: هر FR/NFR با تست‌های طراحی‌شده‌اش نگاشت شده است (منبع خودکار: `docs/01-requirements/REQUIREMENTS_TRACEABILITY.md`). پوشش خطی کد در PLAN ادعا نمی‌شود و فقط با ابزار واقعی در IMPLEMENT ثبت می‌گردد.

## 1. خلاصه پوشش طراحی‌شده

| شاخص | مقدار |
|---|---|
| FRهای دارای حداقل یک تست | 29 از 29 |
| NFRهای دارای حداقل یک تست | 18 از 18 |
| مجموع نگاشت FR→تست (با تکرار) | 527 |
| تست‌های منحصربه‌فرد ارجاع‌شده توسط FRها | 206 |
| تست‌های بدون ارجاع مستقیم در جدول FR (پشتوانه/چک‌لیست) | 34 |
| تست‌های اجراشده در PLAN | 0 |

## 2. نگاشت FR → تست‌های طراحی‌شده

| FR | عنوان | ماژول | فاز | تعداد تست | تست‌های کلیدی (نمونه) |
|---|---|---|---|---|---|
| FR-001 | CRM مشتریان | Customers | P07 | 14 | TEST-DOC-001, TEST-DOC-002, TEST-DOC-008, TEST-UI-006, TEST-CUST-001, TEST-CUST-002, TEST-CUST-003, TEST-CUST-004 … |
| FR-002 | مدیریت حیوانات | Pets | P08 | 22 | TEST-DOC-001, TEST-DOC-002, TEST-DB-001, TEST-DB-002, TEST-DB-006, TEST-UI-006, TEST-PET-003, TEST-PET-004 … |
| FR-003 | پرونده پزشکی | Medical | P12 | 25 | TEST-DOC-001, TEST-DOC-002, TEST-DB-001, TEST-DB-002, TEST-DB-003, TEST-DB-004, TEST-UI-007, TEST-MED-001 … |
| FR-004 | داشبورد مدیریت | Dashboard | P15 | 24 | TEST-DOC-001, TEST-DOC-002, TEST-DB-005, TEST-UI-006, TEST-PET-017, TEST-DOC-010, TEST-DOC-011, TEST-DASH-001 … |
| FR-005 | مانیتورینگ و Activity Log | Audit | P16 | 29 | TEST-DOC-001, TEST-DOC-002, TEST-ARCH-007, TEST-UI-006, TEST-FOUND-007, TEST-FOUND-008, TEST-AUTH-004, TEST-AUTH-005 … |
| FR-006 | مدیریت پزشکان | Doctors | P09 | 20 | TEST-DOC-001, TEST-DOC-002, TEST-DOC-008, TEST-UI-006, TEST-UI-007, TEST-DOC-1001, TEST-DOC-1002, TEST-DOC-1003 … |
| FR-007 | اختصاص پزشک به مشتری | Customers/Doctors | P07 | 15 | TEST-DOC-001, TEST-DOC-002, TEST-ARCH-005, TEST-ARCH-006, TEST-AUTH-006, TEST-AUTH-007, TEST-AUTH-008, TEST-CUST-009 … |
| FR-008 | تنظیمات جامع سامانه | Settings | P06 | 17 | TEST-DOC-001, TEST-DOC-002, TEST-ARCH-005, TEST-ARCH-006, TEST-DB-006, TEST-UI-006, TEST-FOUND-007, TEST-FOUND-008 … |
| FR-009 | White Label | Settings | P06 | 14 | TEST-DOC-001, TEST-DOC-002, TEST-UI-001, TEST-UI-002, TEST-UI-006, TEST-SET-004, TEST-SET-005, TEST-SET-006 … |
| FR-010 | ساعات کاری کلینیک | Scheduling | P10 | 15 | TEST-DOC-001, TEST-DOC-002, TEST-SCHED-001, TEST-SCHED-002, TEST-SCHED-003, TEST-SCHED-004, TEST-SCHED-005, TEST-SCHED-006 … |
| FR-011 | ساعات کاری اختصاصی پزشکان | Scheduling | P10 | 12 | TEST-DOC-001, TEST-DOC-002, TEST-UI-007, TEST-SCHED-003, TEST-SCHED-004, TEST-SCHED-005, TEST-BOOKING-002, TEST-BOOKING-003 … |
| FR-012 | موتور محاسبه زمان‌های آزاد | Booking | P10 | 19 | TEST-DOC-001, TEST-DOC-002, TEST-DB-005, TEST-SCHED-006, TEST-SCHED-007, TEST-BOOKING-002, TEST-BOOKING-003, TEST-BOOKING-004 … |
| FR-013 | جلوگیری از رزرو هم‌زمان | Booking | P11 | 25 | TEST-DOC-001, TEST-DOC-002, TEST-DOC-007, TEST-DB-001, TEST-DB-002, TEST-DB-003, TEST-DB-004, TEST-DB-005 … |
| FR-014 | ثبت نوبت | Booking | P11 | 28 | TEST-DOC-001, TEST-DOC-002, TEST-DOC-008, TEST-DB-001, TEST-DB-002, TEST-UI-004, TEST-BOOK-001, TEST-BOOK-002 … |
| FR-015 | مدیریت وضعیت نوبت | Booking | P11 | 27 | TEST-DOC-001, TEST-DOC-002, TEST-DOC-007, TEST-ARCH-005, TEST-ARCH-006, TEST-ARCH-007, TEST-DB-003, TEST-DB-004 … |
| FR-016 | تأیید و لغو نوبت | Booking/Doctor Panel | P11 | 24 | TEST-DOC-001, TEST-DOC-002, TEST-UI-004, TEST-UI-007, TEST-BOOK-003, TEST-BOOK-004, TEST-BOOK-005, TEST-BOOK-009 … |
| FR-017 | رزروهای دوره‌ای | Booking | P11 | 13 | TEST-DOC-001, TEST-DOC-002, TEST-DOC-007, TEST-DB-001, TEST-DB-002, TEST-UI-006, TEST-BOOK-001, TEST-BOOK-002 … |
| FR-018 | محدودیت تعداد رزرو | Booking | P11 | 17 | TEST-DOC-001, TEST-DOC-002, TEST-DOC-007, TEST-DB-003, TEST-DB-004, TEST-UI-006, TEST-BOOK-012, TEST-BOOK-013 … |
| FR-019 | تقویم اختصاصی پزشکان | Booking/UI | P11 | 11 | TEST-DOC-001, TEST-DOC-002, TEST-UI-003, TEST-UI-006, TEST-UI-007, TEST-BOOK-019, TEST-BOOK-020, TEST-BOOK-021 … |
| FR-020 | تقویم شمسی | Core | P10 | 17 | TEST-DOC-001, TEST-DOC-002, TEST-DB-003, TEST-DB-004, TEST-CALENDAR-001, TEST-CALENDAR-002, TEST-CALENDAR-003, TEST-CALENDAR-004 … |
| FR-021 | داشبورد مشتری | Customer Panel | P14 | 14 | TEST-DOC-001, TEST-DOC-002, TEST-DOC-008, TEST-UI-003, TEST-UI-008, TEST-PET-017, TEST-CUS-001, TEST-CUS-002 … |
| FR-022 | بخش حیوانات من | Pets/Customer Panel | P14 | 10 | TEST-DOC-001, TEST-DOC-002, TEST-UI-003, TEST-UI-008, TEST-CALENDAR-004, TEST-CALENDAR-005, TEST-CUS-001, TEST-CUS-002 … |
| FR-023 | حیوانات ویزیت‌شده/ویزیت‌نشده | Pets | P08 | 31 | TEST-DOC-001, TEST-DOC-002, TEST-DOC-007, TEST-ARCH-007, TEST-DB-003, TEST-DB-004, TEST-UI-004, TEST-UI-008 … |
| FR-024 | افزودن حیوان از Modal | Pets/Customer Panel | P14 | 16 | TEST-DOC-001, TEST-DOC-002, TEST-UI-004, TEST-UI-008, TEST-PET-001, TEST-PET-007, TEST-PET-008, TEST-PET-009 … |
| FR-025 | شناسنامه و بیمه | Pets | P08 | 21 | TEST-DOC-001, TEST-DOC-002, TEST-DB-001, TEST-DB-002, TEST-UI-008, TEST-PET-014, TEST-PET-015, TEST-PET-016 … |
| FR-026 | Reporting Engine | Reports | P17 | 22 | TEST-DOC-001, TEST-DOC-002, TEST-DB-005, TEST-UI-003, TEST-UI-006, TEST-PET-014, TEST-PET-015, TEST-PET-016 … |
| FR-027 | Backup Management | Backup | P18 | 23 | TEST-DOC-001, TEST-DOC-002, TEST-DB-001, TEST-DB-002, TEST-DB-003, TEST-DB-004, TEST-UI-003, TEST-UI-006 … |
| FR-028 | احراز هویت مبتنی بر نشست ورود/خروج/انقضای نشست | Auth | P05 | 1 | TEST-AUTH-001..005 |
| FR-029 | نصب‌کننده وب هشت‌مرحله‌ای و قفل نصب | Installer | P20 | 1 | TEST-INSTALL-001..004 |

## 3. نگاشت NFR → تست‌های طراحی‌شده

| NFR | عنوان | دسته | فاز | تعداد تست | نمونه تست‌ها |
|---|---|---|---|---|---|
| NFR-001 | PHP 8.1+ و MySQL/MariaDB سازگار با هاست اشتراکی cPanel | Platform | P04 | 15 | TEST-DOC-003, TEST-ARCH-001, TEST-ARCH-002, TEST-FOUND-001, TEST-FOUND-002, TEST-FOUND-003, TEST-FOUND-004, TEST-INSTALL-SMOKE-001 … |
| NFR-002 | نصب و عملکرد بدون SSH/Terminal/Composer/NPM/Node در زمان اجرا | Deployment | P04 | 14 | TEST-DOC-003, TEST-ARCH-001, TEST-ARCH-002, TEST-DB-006, TEST-FOUND-001, TEST-FOUND-002, TEST-INSTALL-SMOKE-001, TEST-INSTALL-001 … |
| NFR-003 | دارایی‌های Frontend کامپایل‌شده و بدون CDN خارجی | Frontend | P04 | 19 | TEST-DOC-003, TEST-DOC-006, TEST-ARCH-001, TEST-ARCH-002, TEST-FOUND-001, TEST-FOUND-002, TEST-FOUND-011, TEST-FOUND-012 … |
| NFR-004 | عملکرد قابل قبول صفحات کلیدی با داده حجم‌دار روی هاست مشترک | Performance | P19 | 5 | TEST-DOC-003, TEST-DB-005, TEST-INSTALL-SMOKE-001, TEST-QA-003, TEST-QA-004 |
| NFR-005 | Modular Monolith با مرز ماژول و Service API | Architecture | P01 | 5 | TEST-DOC-003, TEST-ARCH-001, TEST-ARCH-002, TEST-ARCH-003, TEST-ARCH-004 |
| NFR-006 | یکپارچگی داده و تراکنش‌های امن | Database | P02 | 9 | TEST-DOC-003, TEST-ARCH-003, TEST-ARCH-004, TEST-DB-007, TEST-FOUND-005, TEST-FOUND-006, TEST-SET-001, TEST-SET-002 … |
| NFR-007 | مدل داده نرمال‌شده بدون داده مشتق‌شده غیرضروری | Database | P02 | 3 | TEST-DOC-003, TEST-ARCH-003, TEST-ARCH-004 |
| NFR-008 | رابط کاربری RTL و فارسی‌محور و سازگار موبایل | UI/UX | P03 | 12 | TEST-DOC-003, TEST-UI-001, TEST-UI-002, TEST-UI-005, TEST-FOUND-009, TEST-FOUND-010, TEST-FOUND-011, TEST-FOUND-012 … |
| NFR-009 | Design System مینیمال و حرفه‌ای و یکپارچه | UI/UX | P03 | 8 | TEST-DOC-003, TEST-UI-001, TEST-UI-002, TEST-UI-005, TEST-FOUND-011, TEST-FOUND-012, TEST-QA-008, TEST-QA-009 |
| NFR-010 | دسترس‌پذیری پایه (کیبورد، کنتراست، عدم اتکای صرف به رنگ) | UI/UX | P03 | 9 | TEST-DOC-003, TEST-UI-001, TEST-UI-002, TEST-FOUND-009, TEST-FOUND-010, TEST-FOUND-011, TEST-FOUND-012, TEST-QA-008 … |
| NFR-011 | قابلیت نگهداری و توسعه‌پذیری کد | Maintainability | P01 | 1 | TEST-DOC-003 |
| NFR-012 | احراز هویت و کنترل دسترسی در Backend برای همه مسیرها | Security | P05 | 31 | TEST-DOC-003, TEST-FOUND-003, TEST-FOUND-004, TEST-FOUND-005, TEST-FOUND-006, TEST-FOUND-009, TEST-FOUND-010, TEST-AUTH-001 … |
| NFR-013 | مدیریت امن نشست و قفل تلاش ورود | Security | P05 | 9 | TEST-DOC-003, TEST-AUTH-001, TEST-AUTH-002, TEST-AUTH-003, TEST-AUTH-004, TEST-AUTH-005, TEST-QA-005, TEST-QA-006 … |
| NFR-014 | RBAC deny-by-default و کنترل مالکیت داده | Security | P05 | 17 | TEST-DOC-003, TEST-ARCH-005, TEST-ARCH-006, TEST-FOUND-007, TEST-FOUND-008, TEST-AUTH-001, TEST-AUTH-002, TEST-AUTH-003 … |
| NFR-015 | ثبت رویدادهای مدیریتی و ممیزی | Security | P05 | 12 | TEST-DOC-003, TEST-FOUND-003, TEST-FOUND-004, TEST-AUTH-009, TEST-AUTH-010, TEST-AUDIT-001, TEST-AUDIT-002, TEST-AUDIT-003 … |
| NFR-016 | عدم افشای اطلاعات حساس در خطاها و لاگ‌ها و فایل‌های آپلودی | Security | P05 | 20 | TEST-DOC-003, TEST-AUTH-001, TEST-AUTH-002, TEST-AUTH-003, TEST-AUTH-009, TEST-AUTH-010, TEST-SET-007, TEST-SET-008 … |
| NFR-017 | پشتیبان‌گیری و بازیابی آزمایش‌شده و سازگار با Cron cPanel | Operations | P18 | 21 | TEST-DOC-003, TEST-DOC-006, TEST-AUTH-011, TEST-AUTH-012, TEST-AUDIT-008, TEST-AUDIT-009, TEST-BACKUP-001, TEST-BACKUP-002 … |
| NFR-018 | مستندسازی، ردیابی و صحت گزارش وضعیت (عدم اعلام موفقیت غیرواقعی) | Process | P00 | 19 | TEST-DOC-003, TEST-DOC-004, TEST-DB-006, TEST-FOUND-007, TEST-FOUND-008, TEST-FOUND-013, TEST-QA-001, TEST-QA-002 … |

## 4. پوشش به تفکیک فاز (از MASTER_TEST_PLAN)

| فاز | تست طراحی‌شده | نوع غالب | وضعیت اجرا |
|---|---|---|---|
| P00 — کشف و تحلیل | 8 | CHECKLIST | NOT_RUN |
| P01 — معماری | 8 | CHECKLIST | NOT_RUN |
| P02 — پایگاه داده | 7 | CHECKLIST | NOT_RUN |
| P03 — UI/UX | 8 | CHECKLIST | NOT_RUN |
| P04 — هسته | 14 | INTEGRATION | NOT_RUN |
| P05 — احراز هویت | 12 | FEATURE | NOT_RUN |
| P06 — تنظیمات | 11 | INTEGRATION | NOT_RUN |
| P07 — مشتریان | 10 | INTEGRATION | NOT_RUN |
| P08 — حیوانات | 16 | INTEGRATION | NOT_RUN |
| P09 — پزشکان | 9 | PERMISSION | NOT_RUN |
| P10 — زمان‌بندی | 16 | UNIT | NOT_RUN |
| P11 — رزرو | 27 | INTEGRATION | NOT_RUN |
| P12 — پرونده پزشکی | 11 | INTEGRATION | NOT_RUN |
| P13 — پنل پزشک | 11 | FEATURE | NOT_RUN |
| P14 — پنل مشتری | 16 | FEATURE | NOT_RUN |
| P15 — داشبورد مدیر | 8 | FEATURE | NOT_RUN |
| P16 — پایش | 7 | INTEGRATION | NOT_RUN |
| P17 — گزارش‌گیری | 10 | INTEGRATION | NOT_RUN |
| P18 — پشتیبان‌گیری | 11 | INTEGRATION | NOT_RUN |
| P19 — QA نهایی | 11 | SECURITY | NOT_RUN |
| P20 — انتشار | 9 | CHECKLIST | NOT_RUN |
| **جمع** | **240** | | |

## 5. معیارهای پوشش در IMPLEMENT (هدف، غیرمسدودکننده در PLAN)

| معیار | هدف | الزام |
|---|---|---|
| همه FRهای Must حداقل ۱ تست اجرایی/چک‌لیست | ۱۰۰٪ | الزامی |
| همه کلیدهای Permission Matrix × نقش مرتبط حداقل ۱ تست PERMISSION | ≥ 90٪ | هدف |
| Core (JalaliDate, Router, Config, Logger mask, Encrypt) پوشش خطی | ≥ 70٪ | هدف |
| همه مسیرهای `/admin`, `/doctor`, `/customer`, `/api` در تست دسترسی مستقیم | ۱۰۰٪ | الزامی |
| تست‌های Concurrency روی DB واقعی | ۱۰۰٪ | الزامی |
| همه NFRها دارای شاهد/تست یا بازبینی مستند | ۱۰۰٪ | الزامی |

## 6. قواعد اندازه‌گیری

- شاخص‌های پوشش کد فقط با خروجی واقعی ابزار (Xdebug/PCOV در CI) و پس از IMPLEMENT ثبت می‌شوند.
- تست‌های `CHECKLIST` جدا از تست‌های اجرایی شمرده می‌شوند و پوشش رفتاری محسوب نمی‌شوند.
- این سند پس از هر فاز IMPLEMENT با خروجی واقعی به‌روزرسانی می‌شود و در `TEST_RESULTS.md` ارجاع داده می‌شود.
