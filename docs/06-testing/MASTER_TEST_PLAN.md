# MASTER TEST PLAN — برنامه جامع آزمون (۲۴۰ تست طراحی‌شده)

نسخه: 1.0 (PLAN) — تاریخ: 2026-12-15

> این سند فهرست مرجع همه تست‌های طراحی‌شده پیش از پیاده‌سازی است. مشخصات کامل هر تست در `docs/07-phases/PXX-*/tests/PXX-TNNN-TESTS.md` و برنامه فازی در `docs/07-phases/PXX-*/PHASE_TEST_PLAN.md` است.

> **وضعیت همه تست‌ها: `NOT_RUN`** — هیچ کدی هنوز اجرا نشده است.

## خلاصه

- کل تست‌های طراحی‌شده: **240**
- تست‌های اجرایی (خودکار/نیمه‌خودکار/دستی): **202**
- چک‌لیست‌های بازبینی مستند (CHECKLIST): **38**
- تست‌های اجرا/گذرانده: **0** — `NOT_RUN`: **240** — `BLOCKED`: **0**

### توزیع بر اساس فاز

| فاز | تعداد تست |
|---|---|
| P00 — کشف و تحلیل نیازمندی‌ها | 8 |
| P01 — معماری | 8 |
| P02 — پایگاه داده | 7 |
| P03 — طراحی رابط کاربری | 8 |
| P04 — هسته و زیرساخت | 14 |
| P05 — احراز هویت و کنترل دسترسی | 12 |
| P06 — تنظیمات، برندینگ و لاگ پایه | 11 |
| P07 — ماژول مشتریان | 10 |
| P08 — ماژول حیوانات | 16 |
| P09 — ماژول پزشکان | 9 |
| P10 — زمان‌بندی و موتور دسترس‌پذیری | 16 |
| P11 — موتور رزرو | 27 |
| P12 — پرونده پزشکی و ویزیت | 11 |
| P13 — پنل پزشک | 11 |
| P14 — پنل مشتری | 16 |
| P15 — داشبورد و تقویم مدیر | 8 |
| P16 — پایش و لاگ‌ها | 7 |
| P17 — گزارش‌گیری | 10 |
| P18 — پشتیبان‌گیری، بازیابی و تلگرام/بله | 11 |
| P19 — QA نهایی و بهینه‌سازی | 11 |
| P20 — انتشار و مستندسازی | 9 |
| **جمع** | **240** |

### توزیع بر اساس نوع

| نوع | تعداد | توضیح |
|---|---|---|
| INTEGRATION | 70 | تست یکپارچگی سرویس/دیتابیس |
| FEATURE | 53 | تست ویژگی/رفتار سطح Feature (PHPUnit Feature) |
| CHECKLIST | 38 | بازبینی مستند (غیراجرایی) |
| PERMISSION | 21 | تست مجوز/RBAC/Scope |
| UNIT | 16 | تست واحد |
| DB | 9 | تست قید/ساختار دیتابیس |
| VALIDATION | 8 | تست اعتبارسنجی |
| SECURITY | 7 | تست امنیتی |
| UI | 7 | تست رابط کاربری (Playwright/دستی) |
| ACCEPTANCE | 2 | پذیرش |
| CONCURRENCY | 2 | تست هم‌زمانی واقعی |
| E2E | 2 | تست سرتاسری |
| PERFORMANCE | 2 | کارایی |
| REGRESSION | 1 | رگرسیون |
| TRACEABILITY | 1 | ردیابی |
| INSTALLATION | 1 | نصب واقعی |

## فهرست کامل تست‌ها به تفکیک فاز

### P00 — کشف و تحلیل نیازمندی‌ها (8 تست)

| Test ID | Task | Type | عنوان | روش اجرا | وضعیت |
|---|---|---|---|---|---|
| TEST-DOC-001 | P00-T001 | CHECKLIST | اطمینان از پوشش کامل FRهای اعلام‌شده | بازبینی مستند | NOT_RUN |
| TEST-DOC-002 | P00-T001 | CHECKLIST | یکتایی شناسه‌ها | بازبینی مستند | NOT_RUN |
| TEST-DOC-003 | P00-T002 | CHECKLIST | سنجش‌پذیری NFRها | بازبینی مستند | NOT_RUN |
| TEST-DOC-004 | P00-T003 | CHECKLIST | پوشش ابهامات مطرح‌شده در MASTER_PROMPT | بازبینی مستند | NOT_RUN |
| TEST-DOC-005 | P00-T004 | CHECKLIST | شفافیت دامنه | بازبینی مستند | NOT_RUN |
| TEST-DOC-006 | P00-T005 | CHECKLIST | پوشش ریسک‌های کلیدی | بازبینی مستند | NOT_RUN |
| TEST-DOC-007 | P00-T006 | CHECKLIST | پوشش قوانین تجاری حیاتی | بازبینی مستند | NOT_RUN |
| TEST-DOC-008 | P00-T007 | CHECKLIST | پوشش FRها با داستان‌ها | بازبینی مستند | NOT_RUN |

### P01 — معماری (8 تست)

| Test ID | Task | Type | عنوان | روش اجرا | وضعیت |
|---|---|---|---|---|---|
| TEST-DOC-009 | P01-T001 | CHECKLIST | انسجام PRD با نیازمندی‌ها | بازبینی مستند | NOT_RUN |
| TEST-ARCH-001 | P01-T002 | CHECKLIST | سازگاری انتخاب با محدودیت cPanel | بازبینی مستند | NOT_RUN |
| TEST-ARCH-002 | P01-T002 | CHECKLIST | ثبت ADR | بازبینی مستند | NOT_RUN |
| TEST-ARCH-003 | P01-T003 | CHECKLIST | مرز ماژول‌ها بدون چرخه | بازبینی مستند | NOT_RUN |
| TEST-ARCH-004 | P01-T003 | CHECKLIST | وجود قواعد نام‌گذاری و ساختار | بازبینی مستند | NOT_RUN |
| TEST-ARCH-005 | P01-T004 | CHECKLIST | پوشش کامل عملیات در ماتریس | بازبینی مستند | NOT_RUN |
| TEST-ARCH-006 | P01-T004 | CHECKLIST | پوشش قواعد مالکیت | بازبینی مستند | NOT_RUN |
| TEST-ARCH-007 | P01-T005 | CHECKLIST | وجود قرارداد برای رویدادهای حیاتی | بازبینی مستند | NOT_RUN |

### P02 — پایگاه داده (7 تست)

| Test ID | Task | Type | عنوان | روش اجرا | وضعیت |
|---|---|---|---|---|---|
| TEST-DB-001 | P02-T001 | CHECKLIST | پوشش موجودیت‌های الزامی MASTER_PROMPT | بازبینی مستند | NOT_RUN |
| TEST-DB-002 | P02-T001 | CHECKLIST | نبود ستون مشتق‌شده غیرضروری | بازبینی مستند | NOT_RUN |
| TEST-DB-003 | P02-T002 | CHECKLIST | کامل بودن مشخصات جدول | بازبینی مستند | NOT_RUN |
| TEST-DB-004 | P02-T002 | CHECKLIST | پوشش دیکشنری داده | بازبینی مستند | NOT_RUN |
| TEST-DB-005 | P02-T003 | CHECKLIST | نگاشت ایندکس به Query | بازبینی مستند | NOT_RUN |
| TEST-DB-006 | P02-T004 | CHECKLIST | امنیت اجرای مایگریشن | بازبینی مستند | NOT_RUN |
| TEST-DB-007 | P02-T005 | CHECKLIST | اثبات نظری جلوگیری از Race | بازبینی مستند | NOT_RUN |

### P03 — طراحی رابط کاربری (8 تست)

| Test ID | Task | Type | عنوان | روش اجرا | وضعیت |
|---|---|---|---|---|---|
| TEST-UI-001 | P03-T001 | CHECKLIST | پوشش کامل کامپوننت‌ها | بازبینی مستند | NOT_RUN |
| TEST-UI-002 | P03-T001 | CHECKLIST | مستقل نبودن انتقال وضعیت از رنگ | بازبینی مستند | NOT_RUN |
| TEST-UI-003 | P03-T002 | CHECKLIST | تطابق Sitemap با مستندات صفحات | بازبینی مستند | NOT_RUN |
| TEST-UI-004 | P03-T003 | CHECKLIST | پوشش جریان‌های حیاتی | بازبینی مستند | NOT_RUN |
| TEST-UI-005 | P03-T004 | CHECKLIST | پوشش رفتار Responsive | بازبینی مستند | NOT_RUN |
| TEST-UI-006 | P03-T005 | CHECKLIST | کامل بودن Page Specها | بازبینی مستند | NOT_RUN |
| TEST-UI-007 | P03-T006 | CHECKLIST | کامل بودن Page Specهای پزشک | بازبینی مستند | NOT_RUN |
| TEST-UI-008 | P03-T007 | CHECKLIST | کامل بودن Page Specهای مشتری | بازبینی مستند | NOT_RUN |

### P04 — هسته و زیرساخت (14 تست)

| Test ID | Task | Type | عنوان | روش اجرا | وضعیت |
|---|---|---|---|---|---|
| TEST-FOUND-001 | P04-T001 | FEATURE | مسیریابی پایه و پاسخ 404 | خودکار PHPUnit | NOT_RUN |
| TEST-FOUND-002 | P04-T001 | INTEGRATION | عدم دسترسی مستقیم به فایل‌های داخلی | خودکار Integration | NOT_RUN |
| TEST-FOUND-003 | P04-T002 | UNIT | بارگذاری و مقدار پیش‌فرض Config | خودکار PHPUnit | NOT_RUN |
| TEST-FOUND-004 | P04-T002 | FEATURE | هدایت به نصب‌کننده در نبود Config | خودکار Feature | NOT_RUN |
| TEST-FOUND-005 | P04-T003 | INTEGRATION | اتصال PDO و prepared statement | خودکار PHPUnit | NOT_RUN |
| TEST-FOUND-006 | P04-T003 | INTEGRATION | Rollback در خطای داخل تراکنش | خودکار PHPUnit | NOT_RUN |
| TEST-FOUND-007 | P04-T004 | INTEGRATION | اجرای مایگریشن از دیتابیس خالی | خودکار PHPUnit | NOT_RUN |
| TEST-FOUND-008 | P04-T004 | INTEGRATION | Idempotency مایگریشن | خودکار PHPUnit | NOT_RUN |
| TEST-FOUND-009 | P04-T005 | UNIT | Escape خروجی | خودکار PHPUnit | NOT_RUN |
| TEST-FOUND-010 | P04-T005 | FEATURE | Layout RTL و فونت محلی | خودکار Feature | NOT_RUN |
| TEST-FOUND-011 | P04-T006 | CHECKLIST | عدم وابستگی دارایی‌ها به CDN | خودکار Feature | NOT_RUN |
| TEST-FOUND-012 | P04-T006 | INTEGRATION | صحت build دارایی‌ها | دستی/خودکار در CI | NOT_RUN |
| TEST-FOUND-013 | P04-T007 | INTEGRATION | اجرای PHPUnit روی تست پایه | خودکار CLI توسعه | NOT_RUN |
| TEST-INSTALL-SMOKE-001 | P04-T008 | ACCEPTANCE | نصب بدون ترمینال در محیط شبیه‌سازی | دستی + اسکریپت اسموک در CI | NOT_RUN |

### P05 — احراز هویت و کنترل دسترسی (12 تست)

| Test ID | Task | Type | عنوان | روش اجرا | وضعیت |
|---|---|---|---|---|---|
| TEST-AUTH-001 | P05-T001 | FEATURE | نمایش صفحه ورود بدون داده خصوصی | خودکار Feature | NOT_RUN |
| TEST-AUTH-002 | P05-T001 | FEATURE | ورود موفق و هدایت نقش‌محور | خودکار Feature | NOT_RUN |
| TEST-AUTH-003 | P05-T001 | FEATURE | قفل موقت پس از تلاش‌های ناموفق | خودکار Feature | NOT_RUN |
| TEST-AUTH-004 | P05-T002 | FEATURE | خروج امن | خودکار Feature | NOT_RUN |
| TEST-AUTH-005 | P05-T002 | FEATURE | انقضای بی‌کاری | خودکار Feature | NOT_RUN |
| TEST-AUTH-006 | P05-T003 | UNIT | Deny by default | خودکار PHPUnit | NOT_RUN |
| TEST-AUTH-007 | P05-T003 | PERMISSION | مسیرها بدون مجوز قابل دسترسی نیستند | خودکار Feature | NOT_RUN |
| TEST-AUTH-008 | P05-T003 | PERMISSION | ماتریس نقش‌ها مطابق سند | خودکار Feature | NOT_RUN |
| TEST-AUTH-009 | P05-T004 | INTEGRATION | ثبت و ماسک اطلاعات حساس | خودکار PHPUnit | NOT_RUN |
| TEST-AUTH-010 | P05-T004 | INTEGRATION | عدم توقف عملیات در خطای لاگ | خودکار PHPUnit | NOT_RUN |
| TEST-AUTH-011 | P05-T005 | FEATURE | قفل شدن نصب‌کننده | خودکار Feature | NOT_RUN |
| TEST-AUTH-012 | P05-T005 | FEATURE | عدم فعال شدن نصب‌کننده با حذف قفل | خودکار Feature | NOT_RUN |

### P06 — تنظیمات، برندینگ و لاگ پایه (11 تست)

| Test ID | Task | Type | عنوان | روش اجرا | وضعیت |
|---|---|---|---|---|---|
| TEST-SET-001 | P06-T001 | UNIT | اعتبارسنجی نوع و محدوده | خودکار PHPUnit | NOT_RUN |
| TEST-SET-002 | P06-T001 | INTEGRATION | ابطال کش پس از تغییر | خودکار PHPUnit | NOT_RUN |
| TEST-SET-003 | P06-T001 | INTEGRATION | ثبت Audit تغییر تنظیم | خودکار PHPUnit | NOT_RUN |
| TEST-SET-004 | P06-T002 | FEATURE | ذخیره دسته تنظیمات | خودکار Feature | NOT_RUN |
| TEST-SET-005 | P06-T002 | PERMISSION | رد ذخیره توسط غیرمجاز | خودکار Feature | NOT_RUN |
| TEST-SET-006 | P06-T002 | FEATURE | نمایش ماسک‌شده مقادیر حساس | خودکار Feature | NOT_RUN |
| TEST-SET-007 | P06-T003 | FEATURE | اعمال نام و لوگو در همه Layoutها | خودکار Feature | NOT_RUN |
| TEST-SET-008 | P06-T003 | INTEGRATION | آپلود امن فایل برند | خودکار Feature | NOT_RUN |
| TEST-SET-009 | P06-T003 | VALIDATION | رد فایل نامعتبر | خودکار Feature | NOT_RUN |
| TEST-AUDIT-001 | P06-T004 | INTEGRATION | ثبت ساختاریافته تغییر مدل | خودکار PHPUnit | NOT_RUN |
| TEST-AUDIT-002 | P06-T004 | INTEGRATION | فیلترپذیری با ایندکس | خودکار PHPUnit | NOT_RUN |

### P07 — ماژول مشتریان (10 تست)

| Test ID | Task | Type | عنوان | روش اجرا | وضعیت |
|---|---|---|---|---|---|
| TEST-CUST-001 | P07-T001 | DB | یکتایی customer_code | خودکار PHPUnit | NOT_RUN |
| TEST-CUST-002 | P07-T001 | DB | ساختار تاریخچه | خودکار PHPUnit | NOT_RUN |
| TEST-CUST-003 | P07-T002 | INTEGRATION | ایجاد مشتری و تولید کد | خودکار PHPUnit | NOT_RUN |
| TEST-CUST-004 | P07-T002 | INTEGRATION | ثبت تاریخچه تغییر | خودکار PHPUnit | NOT_RUN |
| TEST-CUST-005 | P07-T002 | INTEGRATION | بایگانی و جلوگیری از حذف سخت | خودکار PHPUnit | NOT_RUN |
| TEST-CUST-006 | P07-T003 | FEATURE | جست‌وجوی مشتری | خودکار Feature | NOT_RUN |
| TEST-CUST-007 | P07-T003 | FEATURE | ایجاد مشتری از فرم | خودکار Feature | NOT_RUN |
| TEST-CUST-008 | P07-T003 | FEATURE | Empty State و خطای اعتبارسنجی | خودکار Feature | NOT_RUN |
| TEST-CUST-009 | P07-T004 | INTEGRATION | اختصاص و تغییر پزشک | خودکار PHPUnit | NOT_RUN |
| TEST-CUST-010 | P07-T004 | PERMISSION | قواعد دسترسی پس از تغییر پزشک | خودکار Feature | NOT_RUN |

### P08 — ماژول حیوانات (16 تست)

| Test ID | Task | Type | عنوان | روش اجرا | وضعیت |
|---|---|---|---|---|---|
| TEST-PET-003 | P08-T001 | INTEGRATION | CRUD فهرست‌ها با وابستگی | خودکار PHPUnit | NOT_RUN |
| TEST-PET-004 | P08-T001 | INTEGRATION | جلوگیری از حذف نوع دارای ارجاع | خودکار PHPUnit | NOT_RUN |
| TEST-PET-005 | P08-T002 | DB | پیش‌فرض وضعیت ویزیت | خودکار PHPUnit | NOT_RUN |
| TEST-PET-006 | P08-T002 | DB | عدم ذخیره ستون سن | خودکار PHPUnit | NOT_RUN |
| TEST-PET-001 | P08-T003 | INTEGRATION | رد حیوان چهارم ویزیت‌نشده | خودکار PHPUnit | NOT_RUN |
| TEST-PET-007 | P08-T003 | INTEGRATION | آزادسازی ظرفیت پس از ویزیت | خودکار PHPUnit | NOT_RUN |
| TEST-PET-008 | P08-T003 | INTEGRATION | عدم تغییر وضعیت با ثبت/تأیید نوبت | خودکار PHPUnit | NOT_RUN |
| TEST-PET-009 | P08-T003 | PERMISSION | کنترل مالکیت حیوان | خودکار Feature | NOT_RUN |
| TEST-PET-010 | P08-T004 | FEATURE | ایجاد حیوان توسط مدیر | خودکار Feature | NOT_RUN |
| TEST-PET-011 | P08-T004 | FEATURE | نمایش وضعیت ویزیت در فهرست | خودکار Feature | NOT_RUN |
| TEST-PET-012 | P08-T005 | INTEGRATION | آپلود تصویر معتبر | خودکار PHPUnit | NOT_RUN |
| TEST-PET-013 | P08-T005 | SECURITY | رد فایل جعلی و دسترسی غیرمجاز | خودکار PHPUnit | NOT_RUN |
| TEST-PET-014 | P08-T006 | INTEGRATION | محاسبه وضعیت بیمه | خودکار PHPUnit | NOT_RUN |
| TEST-PET-015 | P08-T006 | VALIDATION | رد بازه تاریخ نامعتبر | خودکار PHPUnit | NOT_RUN |
| TEST-PET-016 | P08-T006 | FEATURE | گزارش بیمه‌های در آستانه انقضا | خودکار Feature | NOT_RUN |
| TEST-PET-017 | P08-T007 | INTEGRATION | صحت شمارش وضعیت ویزیت | خودکار PHPUnit | NOT_RUN |

### P09 — ماژول پزشکان (9 تست)

| Test ID | Task | Type | عنوان | روش اجرا | وضعیت |
|---|---|---|---|---|---|
| TEST-DOC-1001 | P09-T001 | DB | یکتایی پروفایل پزشک به ازای کاربر | خودکار PHPUnit | NOT_RUN |
| TEST-DOC-1002 | P09-T001 | VALIDATION | محدوده مدت ویزیت | خودکار PHPUnit | NOT_RUN |
| TEST-DOC-1003 | P09-T002 | FEATURE | ایجاد حساب پزشک | خودکار Feature | NOT_RUN |
| TEST-DOC-1004 | P09-T002 | PERMISSION | رد ایجاد توسط غیرمجاز | خودکار Feature | NOT_RUN |
| TEST-DOC-1005 | P09-T002 | INTEGRATION | غیرفعال‌سازی پزشک دارای نوبت آینده | خودکار Feature | NOT_RUN |
| TEST-DOC-1006 | P09-T003 | PERMISSION | پزشک به مشتری غیراختصاصی دسترسی ندارد | خودکار Feature | NOT_RUN |
| TEST-DOC-1007 | P09-T003 | PERMISSION | دسترسی پزشک قبلی پس از انتقال | خودکار Feature | NOT_RUN |
| TEST-DOC-1008 | P09-T003 | INTEGRATION | مراجعه به پزشک دیگر | خودکار Feature | NOT_RUN |
| TEST-DOC-1009 | P09-T004 | FEATURE | ویرایش محدود پروفایل توسط پزشک | خودکار Feature | NOT_RUN |

### P10 — زمان‌بندی و موتور دسترس‌پذیری (16 تست)

| Test ID | Task | Type | عنوان | روش اجرا | وضعیت |
|---|---|---|---|---|---|
| TEST-CALENDAR-001 | P10-T001 | UNIT | تبدیل دوطرفه دقیق با حالت‌های مرزی | خودکار PHPUnit | NOT_RUN |
| TEST-CALENDAR-002 | P10-T001 | UNIT | رد تاریخ نامعتبر | خودکار PHPUnit | NOT_RUN |
| TEST-CALENDAR-003 | P10-T001 | UNIT | نام ماه و شروع هفته | خودکار PHPUnit | NOT_RUN |
| TEST-CALENDAR-004 | P10-T002 | UI | انتخاب تاریخ در Date Picker | Playwright | NOT_RUN |
| TEST-CALENDAR-005 | P10-T002 | UNIT | فرمت‌بندی نمایش | خودکار PHPUnit | NOT_RUN |
| TEST-SCHED-001 | P10-T003 | INTEGRATION | ذخیره چند شیفت در روز | خودکار PHPUnit | NOT_RUN |
| TEST-SCHED-002 | P10-T003 | VALIDATION | رد هم‌پوشانی بازه‌ها | خودکار PHPUnit | NOT_RUN |
| TEST-SCHED-003 | P10-T004 | INTEGRATION | ذخیره برنامه پزشک | خودکار PHPUnit | NOT_RUN |
| TEST-SCHED-004 | P10-T004 | VALIDATION | رد بازه خارج از کلینیک | خودکار PHPUnit | NOT_RUN |
| TEST-SCHED-005 | P10-T004 | INTEGRATION | ثبت مرخصی | خودکار PHPUnit | NOT_RUN |
| TEST-SCHED-006 | P10-T005 | INTEGRATION | بررسی تعطیلی روز | خودکار PHPUnit | NOT_RUN |
| TEST-SCHED-007 | P10-T005 | INTEGRATION | بستن اضطراری بازه | خودکار PHPUnit | NOT_RUN |
| TEST-BOOKING-002 | P10-T006 | UNIT | بررسی فاصله استراحت بین دو ویزیت | خودکار PHPUnit | NOT_RUN |
| TEST-BOOKING-003 | P10-T006 | UNIT | گام‌گذاری و تولید زنجیره‌ای اسلات‌ها | خودکار PHPUnit | NOT_RUN |
| TEST-BOOKING-004 | P10-T006 | INTEGRATION | حذف اسلات‌های رزروشده و مرخصی و تعطیل | خودکار PHPUnit | NOT_RUN |
| TEST-BOOKING-005 | P10-T006 | UNIT | حذف اسلات‌های گذشته | خودکار PHPUnit | NOT_RUN |

### P11 — موتور رزرو (27 تست)

| Test ID | Task | Type | عنوان | روش اجرا | وضعیت |
|---|---|---|---|---|---|
| TEST-BOOK-001 | P11-T001 | DB | قیود ساختاری نوبت | خودکار PHPUnit | NOT_RUN |
| TEST-BOOK-002 | P11-T001 | DB | یکتایی نوبت فعال در یک زمان شروع برای یک پزشک | خودکار PHPUnit | NOT_RUN |
| TEST-BOOK-003 | P11-T002 | UNIT | انتقال‌های مجاز و نامجاز | خودکار PHPUnit | NOT_RUN |
| TEST-BOOK-004 | P11-T002 | INTEGRATION | ثبت تاریخچه و Audit | خودکار PHPUnit | NOT_RUN |
| TEST-BOOK-005 | P11-T002 | PERMISSION | نقش غیرمجاز نمی‌تواند تأیید کند | خودکار Feature | NOT_RUN |
| TEST-BOOKING-001 | P11-T003 | CONCURRENCY | جلوگیری از رزرو هم‌زمان یک زمان | خودکار PHPUnit Concurrency (۲ proc_open موازی) | NOT_RUN |
| TEST-BOOK-006 | P11-T003 | INTEGRATION | رد اسلات هم‌پوشان با start متفاوت | خودکار PHPUnit | NOT_RUN |
| TEST-BOOK-007 | P11-T003 | INTEGRATION | ثبت موفق و ذخیره اسنپ‌شات | خودکار PHPUnit | NOT_RUN |
| TEST-BOOK-008 | P11-T003 | INTEGRATION | عدم ثبت نیمه‌رکورد در خطا | خودکار PHPUnit | NOT_RUN |
| TEST-BOOK-009 | P11-T004 | FEATURE | رزرو توسط مشتری برای حیوان خود | خودکار Feature | NOT_RUN |
| TEST-BOOK-010 | P11-T004 | PERMISSION | رزرو برای حیوان غیرمالک | خودکار Feature | NOT_RUN |
| TEST-BOOK-011 | P11-T004 | FEATURE | رزرو توسط پزشک/مدیر | خودکار Feature | NOT_RUN |
| TEST-BOOK-012 | P11-T005 | INTEGRATION | سقف رزرو روزانه مشتری | خودکار PHPUnit | NOT_RUN |
| TEST-BOOK-013 | P11-T005 | INTEGRATION | حداقل فاصله تا نوبت و حداکثر بازه آینده | خودکار PHPUnit | NOT_RUN |
| TEST-BOOK-014 | P11-T005 | INTEGRATION | انقضای نوبت Pending | خودکار PHPUnit | NOT_RUN |
| TEST-BOOK-015 | P11-T005 | INTEGRATION | نوبت لغوشده در شمارش محدودیت لحاظ نشود | خودکار PHPUnit | NOT_RUN |
| TEST-BOOK-016 | P11-T006 | INTEGRATION | لغو توسط مشتری و آزادسازی اسلات | خودکار PHPUnit | NOT_RUN |
| TEST-BOOK-017 | P11-T006 | PERMISSION | لغو نوبت دیگری ممنوع | خودکار Feature | NOT_RUN |
| TEST-BOOK-018 | P11-T006 | INTEGRATION | NoShow فقط پس از زمان نوبت | خودکار PHPUnit | NOT_RUN |
| TEST-REC-001 | P11-T007 | UNIT | محاسبه رخدادهای هفتگی و هر دو هفته | خودکار PHPUnit | NOT_RUN |
| TEST-REC-002 | P11-T007 | INTEGRATION | پیش‌نمایش و ثبت مجموعه | خودکار PHPUnit | NOT_RUN |
| TEST-REC-003 | P11-T007 | INTEGRATION | برخورد با روز تعطیل | خودکار PHPUnit | NOT_RUN |
| TEST-REC-004 | P11-T007 | INTEGRATION | لغو یک رخداد و لغو مجموعه | خودکار PHPUnit | NOT_RUN |
| TEST-REC-005 | P11-T007 | CONCURRENCY | عدم تداخل مجموعه با رزرو هم‌زمان | خودکار PHPUnit Concurrency | NOT_RUN |
| TEST-BOOK-019 | P11-T008 | FEATURE | تغییر نما و ناوبری شمسی | خودکار Feature + Playwright | NOT_RUN |
| TEST-BOOK-020 | P11-T008 | PERMISSION | پزشک تقویم پزشک دیگر را نمی‌بیند | خودکار Feature | NOT_RUN |
| TEST-BOOK-021 | P11-T008 | FEATURE | نمایش غیررنگی وضعیت | خودکار Feature | NOT_RUN |

### P12 — پرونده پزشکی و ویزیت (11 تست)

| Test ID | Task | Type | عنوان | روش اجرا | وضعیت |
|---|---|---|---|---|---|
| TEST-MED-001 | P12-T001 | DB | ساختار پرونده یکتا به ازای حیوان | خودکار PHPUnit | NOT_RUN |
| TEST-MED-002 | P12-T001 | DB | عدم حذف فیزیکی رکورد پزشکی | خودکار PHPUnit | NOT_RUN |
| TEST-PET-002 | P12-T002 | INTEGRATION | تغییر وضعیت حیوان پس از اولین ویزیت | خودکار PHPUnit | NOT_RUN |
| TEST-MED-003 | P12-T002 | INTEGRATION | تکمیل مکرر نوبت | خودکار PHPUnit | NOT_RUN |
| TEST-MED-004 | P12-T002 | PERMISSION | پزشک غیرمسئول نمی‌تواند تکمیل کند | خودکار Feature | NOT_RUN |
| TEST-MED-005 | P12-T003 | INTEGRATION | افزودن چند نوع رکورد بدون بازنویسی | خودکار PHPUnit | NOT_RUN |
| TEST-MED-006 | P12-T003 | INTEGRATION | واکسیناسیون و گزارش سررسید | خودکار PHPUnit | NOT_RUN |
| TEST-MED-007 | P12-T003 | INTEGRATION | عدم ثبت متن پرونده در لاگ | خودکار PHPUnit | NOT_RUN |
| TEST-MED-008 | P12-T004 | SECURITY | کنترل دسترسی دانلود مدرک | خودکار Feature | NOT_RUN |
| TEST-MED-009 | P12-T004 | INTEGRATION | آپلود مدرک معتبر | خودکار Feature | NOT_RUN |
| TEST-MED-010 | P12-T004 | SECURITY | رد فایل اجرایی | خودکار Feature | NOT_RUN |

### P13 — پنل پزشک (11 تست)

| Test ID | Task | Type | عنوان | روش اجرا | وضعیت |
|---|---|---|---|---|---|
| TEST-DOC-010 | P13-T001 | FEATURE | شاخص‌های داشبورد پزشک | خودکار Feature | NOT_RUN |
| TEST-DOC-011 | P13-T001 | FEATURE | محدودیت داده پزشک | خودکار Feature | NOT_RUN |
| TEST-DOC-012 | P13-T002 | FEATURE | تأیید نوبت توسط پزشک | خودکار Feature | NOT_RUN |
| TEST-DOC-013 | P13-T002 | FEATURE | لغو با دلیل اجباری | خودکار Feature | NOT_RUN |
| TEST-DOC-014 | P13-T002 | PERMISSION | عدم دسترسی به نوبت پزشک دیگر | خودکار Feature | NOT_RUN |
| TEST-DOC-015 | P13-T003 | FEATURE | ثبت ویزیت و تکمیل نوبت | خودکار Feature | NOT_RUN |
| TEST-DOC-016 | P13-T003 | FEATURE | نمایش تایم‌لاین پرونده در فرم | خودکار Feature | NOT_RUN |
| TEST-DOC-017 | P13-T003 | VALIDATION | فرم خالی | خودکار Feature | NOT_RUN |
| TEST-DOC-018 | P13-T004 | FEATURE | ذخیره برنامه کاری پزشک | خودکار Feature | NOT_RUN |
| TEST-DOC-019 | P13-T004 | PERMISSION | عدم امکان ویرایش برنامه پزشک دیگر | خودکار Feature | NOT_RUN |
| TEST-DOC-020 | P13-T005 | FEATURE | فهرست بیماران با Scope | خودکار Feature | NOT_RUN |

### P14 — پنل مشتری (16 تست)

| Test ID | Task | Type | عنوان | روش اجرا | وضعیت |
|---|---|---|---|---|---|
| TEST-CUS-001 | P14-T001 | FEATURE | شاخص‌های داشبورد مشتری | خودکار Feature | NOT_RUN |
| TEST-CUS-002 | P14-T001 | PERMISSION | عدم نمایش داده مشتری دیگر | خودکار Feature | NOT_RUN |
| TEST-CUS-003 | P14-T002 | FEATURE | نمایش کارت‌های حیوانات و وضعیت | خودکار Feature + Playwright | NOT_RUN |
| TEST-CUS-004 | P14-T002 | PERMISSION | عدم دسترسی به حیوان غیرمالک | خودکار Feature | NOT_RUN |
| TEST-CUS-005 | P14-T003 | UI | ثبت موفق حیوان از Modal | Playwright | NOT_RUN |
| TEST-CUS-006 | P14-T003 | UI | خطای محدودیت حیوان ویزیت‌نشده | Playwright | NOT_RUN |
| TEST-CUS-007 | P14-T003 | FEATURE | جلوگیری از ثبت چندباره | خودکار Feature + Playwright | NOT_RUN |
| TEST-CUS-008 | P14-T003 | VALIDATION | خطاهای فیلد تاریخ تولد و نژاد وابسته | Playwright | NOT_RUN |
| TEST-CUS-009 | P14-T004 | UI | جریان کامل رزرو | Playwright | NOT_RUN |
| TEST-CUS-010 | P14-T004 | UI | خطای اشغال شدن اسلات | Playwright | NOT_RUN |
| TEST-CUS-011 | P14-T004 | FEATURE | اعمال محدودیت در زمان ثبت | خودکار Feature | NOT_RUN |
| TEST-CUS-012 | P14-T004 | FEATURE | Endpoint اسلات‌ها فقط اسلات معتبر برمی‌گرداند | خودکار Feature | NOT_RUN |
| TEST-CUS-013 | P14-T005 | FEATURE | لغو نوبت آینده توسط مشتری | خودکار Feature | NOT_RUN |
| TEST-CUS-014 | P14-T005 | PERMISSION | عدم دسترسی به نوبت دیگری | خودکار Feature | NOT_RUN |
| TEST-CUS-015 | P14-T006 | FEATURE | نمایش سوابق مجاز | خودکار Feature | NOT_RUN |
| TEST-CUS-016 | P14-T006 | PERMISSION | عدم دسترسی به سوابق حیوان دیگر | خودکار Feature | NOT_RUN |

### P15 — داشبورد و تقویم مدیر (8 تست)

| Test ID | Task | Type | عنوان | روش اجرا | وضعیت |
|---|---|---|---|---|---|
| TEST-DASH-001 | P15-T001 | CHECKLIST | کامل بودن کاتالوگ شاخص‌ها | بازبینی مستند | NOT_RUN |
| TEST-DASH-002 | P15-T001 | CHECKLIST | تفکیک رزرو از مراجعه | بازبینی مستند | NOT_RUN |
| TEST-DASH-003 | P15-T002 | INTEGRATION | صحت شاخص‌های شمارشی | خودکار PHPUnit | NOT_RUN |
| TEST-DASH-004 | P15-T002 | UNIT | مرز بازه‌های زمانی | خودکار PHPUnit | NOT_RUN |
| TEST-DASH-005 | P15-T002 | INTEGRATION | تفکیک رزرو از مراجعه | خودکار PHPUnit | NOT_RUN |
| TEST-DASH-006 | P15-T003 | FEATURE | اعمال فیلتر زمانی در داشبورد | خودکار Feature + Playwright | NOT_RUN |
| TEST-DASH-007 | P15-T003 | FEATURE | حالت خالی و Skeleton | Playwright | NOT_RUN |
| TEST-DASH-008 | P15-T004 | FEATURE | نمای تجمیعی | خودکار Feature | NOT_RUN |

### P16 — پایش و لاگ‌ها (7 تست)

| Test ID | Task | Type | عنوان | روش اجرا | وضعیت |
|---|---|---|---|---|---|
| TEST-AUDIT-003 | P16-T001 | INTEGRATION | ثبت خودکار رویدادهای Write | خودکار Feature | NOT_RUN |
| TEST-AUDIT-004 | P16-T001 | INTEGRATION | عدم ثبت مقادیر حساس | خودکار Feature | NOT_RUN |
| TEST-AUDIT-005 | P16-T002 | FEATURE | فیلتر ترکیبی لاگ‌ها | خودکار Feature | NOT_RUN |
| TEST-AUDIT-006 | P16-T002 | PERMISSION | عدم دسترسی نقش غیرمجاز | خودکار Feature | NOT_RUN |
| TEST-AUDIT-007 | P16-T002 | FEATURE | جست‌وجوی متنی امن | خودکار Feature | NOT_RUN |
| TEST-AUDIT-008 | P16-T003 | INTEGRATION | پاک‌سازی طبق سیاست | خودکار PHPUnit | NOT_RUN |
| TEST-AUDIT-009 | P16-T003 | VALIDATION | محدوده تنظیم نگهداری | خودکار PHPUnit | NOT_RUN |

### P17 — گزارش‌گیری (10 تست)

| Test ID | Task | Type | عنوان | روش اجرا | وضعیت |
|---|---|---|---|---|---|
| TEST-REP-001 | P17-T001 | FEATURE | فیلتر و صفحه‌بندی گزارش | خودکار Feature | NOT_RUN |
| TEST-REP-002 | P17-T001 | SECURITY | محدودیت مرتب‌سازی و ورودی | خودکار Feature | NOT_RUN |
| TEST-REP-003 | P17-T001 | PERMISSION | دسترسی گزارش بر اساس نقش | خودکار Feature | NOT_RUN |
| TEST-REP-004 | P17-T002 | INTEGRATION | صحت گزارش مراجعات روزانه/هفتگی/ماهانه | خودکار PHPUnit | NOT_RUN |
| TEST-REP-005 | P17-T002 | INTEGRATION | گزارش عملکرد پزشکان | خودکار PHPUnit | NOT_RUN |
| TEST-REP-006 | P17-T002 | INTEGRATION | گزارش بیمه‌های منقضی | خودکار PHPUnit | NOT_RUN |
| TEST-REP-007 | P17-T002 | FEATURE | گزارش فعالیت کاربران و پشتیبان‌گیری | خودکار Feature | NOT_RUN |
| TEST-REP-008 | P17-T003 | INTEGRATION | CSV فارسی | خودکار PHPUnit | NOT_RUN |
| TEST-REP-009 | P17-T003 | INTEGRATION | تولید PDF فارسی | خودکار PHPUnit + بازبینی بصری | NOT_RUN |
| TEST-REP-010 | P17-T003 | FEATURE | ثبت Audit خروجی و محدودیت Scope | خودکار Feature | NOT_RUN |

### P18 — پشتیبان‌گیری، بازیابی و تلگرام/بله (11 تست)

| Test ID | Task | Type | عنوان | روش اجرا | وضعیت |
|---|---|---|---|---|---|
| TEST-BACKUP-001 | P18-T001 | INTEGRATION | پشتیبان‌گیری دیتابیس و فایل | خودکار PHPUnit | NOT_RUN |
| TEST-BACKUP-002 | P18-T001 | INTEGRATION | قفل اجرای هم‌زمان | خودکار PHPUnit | NOT_RUN |
| TEST-BACKUP-003 | P18-T002 | INTEGRATION | بازیابی کامل بکاپ | خودکار PHPUnit (پردازش جدا) | NOT_RUN |
| TEST-BACKUP-004 | P18-T002 | FEATURE | تأیید صریح و مجوز | خودکار Feature | NOT_RUN |
| TEST-BACKUP-005 | P18-T002 | INTEGRATION | پشتیبان ایمنی پیش از بازیابی | خودکار PHPUnit | NOT_RUN |
| TEST-BACKUP-006 | P18-T003 | UNIT | انتخاب نوع بکاپ طبق سیاست | خودکار PHPUnit | NOT_RUN |
| TEST-BACKUP-007 | P18-T003 | INTEGRATION | نگهداری تعداد نسخه‌ها | خودکار PHPUnit | NOT_RUN |
| TEST-BACKUP-008 | P18-T003 | INTEGRATION | اجرای Cron قفل‌دار | خودکار CLI | NOT_RUN |
| TEST-BACKUP-009 | P18-T004 | UNIT | رمزگذاری و رمزگشایی بکاپ | خودکار PHPUnit | NOT_RUN |
| TEST-BACKUP-010 | P18-T004 | INTEGRATION | ارسال ناموفق نسخه محلی را حفظ می‌کند | خودکار PHPUnit با HTTP Mock | NOT_RUN |
| TEST-BACKUP-011 | P18-T004 | FEATURE | ماسک توکن و تست اتصال | خودکار Feature با HTTP Mock | NOT_RUN |

### P19 — QA نهایی و بهینه‌سازی (11 تست)

| Test ID | Task | Type | عنوان | روش اجرا | وضعیت |
|---|---|---|---|---|---|
| TEST-QA-001 | P19-T001 | E2E | سناریوی کامل مشتری تا ویزیت | Playwright | NOT_RUN |
| TEST-QA-002 | P19-T001 | E2E | سناریوی بکاپ و بازیابی از UI | Playwright + PHPUnit | NOT_RUN |
| TEST-QA-003 | P19-T002 | PERFORMANCE | زمان پاسخ صفحات کلیدی | اسکریپت بنچمارک | NOT_RUN |
| TEST-QA-004 | P19-T002 | PERFORMANCE | عدم N+1 در فهرست‌ها | Query Logger | NOT_RUN |
| TEST-QA-005 | P19-T003 | SECURITY | IDOR در همه مسیرهای شناسه‌دار | خودکار PHPUnit | NOT_RUN |
| TEST-QA-006 | P19-T003 | SECURITY | XSS و CSRF | خودکار PHPUnit | NOT_RUN |
| TEST-QA-007 | P19-T003 | SECURITY | عدم افشای خطا در Production | خودکار PHPUnit | NOT_RUN |
| TEST-QA-008 | P19-T004 | UI | تست Responsive صفحات کلیدی | Playwright | NOT_RUN |
| TEST-QA-009 | P19-T004 | UI | RTL و دسترس‌پذیری پایه | Playwright + بازبینی | NOT_RUN |
| TEST-QA-010 | P19-T005 | REGRESSION | اجرای کامل مجموعه تست | خودکار CI | NOT_RUN |
| TEST-QA-011 | P19-T005 | TRACEABILITY | تطابق ماتریس ردیابی | بازبینی مستند | NOT_RUN |

### P20 — انتشار و مستندسازی (9 تست)

| Test ID | Task | Type | عنوان | روش اجرا | وضعیت |
|---|---|---|---|---|---|
| TEST-INSTALL-001 | P20-T001 | ACCEPTANCE | نصب کامل بدون ترمینال | Playwright + تست دستی | NOT_RUN |
| TEST-INSTALL-002 | P20-T001 | FEATURE | قفل نصب‌کننده پس از نصب | خودکار Feature | NOT_RUN |
| TEST-INSTALL-003 | P20-T001 | FEATURE | خطای اتصال دیتابیس و توقف | خودکار Feature | NOT_RUN |
| TEST-INSTALL-004 | P20-T001 | FEATURE | حفاظت از دیتابیس دارای داده | خودکار Feature | NOT_RUN |
| TEST-RELEASE-001 | P20-T002 | INSTALLATION | نصب ZIP روی محیط پاک | دستی + اسکریپت | NOT_RUN |
| TEST-RELEASE-002 | P20-T002 | CHECKLIST | پاک بودن بسته | اسکریپت بازبینی | NOT_RUN |
| TEST-RELEASE-003 | P20-T002 | CHECKLIST | صحت مستند راهنما | بازبینی مستند | NOT_RUN |
| TEST-RELEASE-004 | P20-T003 | CHECKLIST | تطابق مستندات با بسته واقعی | بازبینی مستند | NOT_RUN |
| TEST-RELEASE-005 | P20-T003 | CHECKLIST | صداقت گزارش وضعیت | بازبینی مستند | NOT_RUN |

## تست‌های الزامی کلیدی (Non-Negotiable)

| Test ID | شرح | فاز |
|---|---|---|
| TEST-BOOKING-001 | جلوگیری از رزرو هم‌زمان یک اسلات با دو درخواست واقعی هم‌زمان | P11 |
| TEST-BOOK-006 | رد اسلات هم‌پوشان با شروع متفاوت (فاصله استراحت) | P11 |
| TEST-BOOK-008 | عدم ثبت نیمه‌رکورد در خطای تراکنش | P11 |
| TEST-BOOKING-002 | بررسی فاصله استراحت بین دو ویزیت (۳۰/۱۰) | P10 |
| TEST-BOOKING-003 | گام‌گذاری زنجیره‌ای اسلات‌ها (۰۹:۰۰، ۰۹:۴۰، ۱۰:۲۰) | P10 |
| TEST-CALENDAR-001 | تبدیل دوطرفه شمسی/میلادی با حالت‌های مرزی | P10 |
| TEST-PET-001 | رد حیوان چهارم ویزیت‌نشده در پیش‌فرض ۳ | P08 |
| TEST-PET-002 | تغییر وضعیت به Visited فقط با ویزیت تکمیل‌شده | P12 |
| TEST-PET-008 | عدم تغییر وضعیت با تأیید/لغو نوبت | P08 |
| TEST-AUTH-001 | نمایش صفحه ورود بدون داده خصوصی | P05 |
| TEST-AUTH-002 | ورود موفق و هدایت نقش‌محور | P05 |
| TEST-AUTH-007 | مسیرها بدون مجوز قابل دسترسی نیستند | P05 |
| TEST-INSTALL-001 | نصب کامل بدون ترمینال در ۸ مرحله | P20 |
| TEST-INSTALL-002 | قفل نصب‌کننده پس از نصب | P20 |
| TEST-QA-005 | تست IDOR در همه مسیرهای شناسه‌دار | P19 |
| TEST-RELEASE-001 | نصب ZIP روی محیط پاک | P20 |

## قواعد وضعیت‌دهی

- هر تست فقط پس از اجرای واقعی و ثبت Evidence می‌تواند `PASSED`/`FAILED` شود؛ تا آن زمان `NOT_RUN` است.
- اگر تست به‌دلیل نبود ابزار/محیط قابل اجرا نباشد: `BLOCKED` (دلیل ثبت شود).
- تست‌های `CHECKLIST` با بازبینی سند و ذکر شاهد `PASSED` می‌شوند (اجرای اسکریپت/بازبینی).
- تست‌های `CONCURRENCY` (TEST-BOOKING-001، TEST-REC-005) باید با دو پردازش/اتصال واقعی هم‌زمان در محیط PHP+MySQL اجرا شوند؛ در غیر این صورت `BLOCKED`.
- هیچ تستی حذف یا تضعیف نمی‌شود (قانون ۸).
