# Master Task List

تعداد کل تسک‌های اتمیک: **107**  
تعداد فازها: **21**

> شناسه تسک‌ها ({PHASE}-T{NUM}) پس از ایجاد تغییر نمی‌کند. ستون وضعیت تنها با شواهد واقعی در فاز اجرا به‌روز می‌شود.

| Task ID | Title | Phase | Priority | Dependencies | Requirements | #Tests | #AC | Status |
|---|---|---|---|---|---|---|---|---|
| P00-T001 | [تدوین کاتالوگ نیازمندی‌های عملکردی FR-001 تا FR-027](P00-discovery/tasks/P00-T001.md) | P00 | HIGH | — | FR-001, FR-002, FR-003, FR-004, FR-005, FR-006, FR-007, FR-008, FR-009, FR-010, FR-011, FR-012, FR-013, FR-014, FR-015, FR-016, FR-017, FR-018, FR-019, FR-020, FR-021, FR-022, FR-023, FR-024, FR-025, FR-026, FR-027 | 2 | 3 | NOT_STARTED |
| P00-T002 | [تدوین نیازمندی‌های غیرعملکردی NFR (امنیت، عملکرد، قابلیت استقرار، نگهداشت‌پذیری)](P00-discovery/tasks/P00-T002.md) | P00 | HIGH | — | NFR-001, NFR-002, NFR-003, NFR-004, NFR-005, NFR-006, NFR-007, NFR-008, NFR-009, NFR-010, NFR-011, NFR-012, NFR-013, NFR-014, NFR-015, NFR-016, NFR-017, NFR-018 | 1 | 2 | NOT_STARTED |
| P00-T003 | [ثبت فرضیات، سؤالات باز و تصمیم‌های پیش‌فرض](P00-discovery/tasks/P00-T003.md) | P00 | CRITICAL | — | NFR-018 | 1 | 3 | NOT_STARTED |
| P00-T004 | [تدوین دامنه، اهداف، ذی‌نفعان و خارج از دامنه پروژه](P00-discovery/tasks/P00-T004.md) | P00 | MEDIUM | — | — | 1 | 3 | NOT_STARTED |
| P00-T005 | [ثبت ریسک‌ها، تحلیل اثر و برنامه کاهش](P00-discovery/tasks/P00-T005.md) | P00 | HIGH | P00-T003 | NFR-003, NFR-017 | 1 | 2 | NOT_STARTED |
| P00-T006 | [تدوین فهرست قوانین تجاری کلیدی (Business Rules) و مرجع آن‌ها](P00-discovery/tasks/P00-T006.md) | P00 | HIGH | P00-T001 | FR-013, FR-015, FR-017, FR-018, FR-023 | 1 | 2 | NOT_STARTED |
| P00-T007 | [تدوین User Stories و معیارهای پذیرش داستان‌ها](P00-discovery/tasks/P00-T007.md) | P00 | MEDIUM | P00-T001, P00-T004 | FR-001, FR-006, FR-014, FR-021 | 1 | 2 | NOT_STARTED |
| P01-T001 | [تهیه سند PRD محصول](P01-architecture/tasks/P01-T001.md) | P01 | HIGH | P00-T001, P00-T002, P00-T004 | — | 1 | 2 | NOT_STARTED |
| P01-T002 | [ارزیابی و انتخاب تکنولوژی سازگار با cPanel و ثبت ADR](P01-architecture/tasks/P01-T002.md) | P01 | CRITICAL | — | NFR-001, NFR-002, NFR-003, NFR-005 | 2 | 3 | NOT_STARTED |
| P01-T003 | [طراحی معماری سیستم (Modular Monolith، لایه‌بندی، مرز ماژول‌ها)](P01-architecture/tasks/P01-T003.md) | P01 | CRITICAL | P01-T002 | NFR-005, NFR-006, NFR-007 | 2 | 3 | NOT_STARTED |
| P01-T004 | [طراحی Permission Matrix و RBAC سه‌نقشی](P01-architecture/tasks/P01-T004.md) | P01 | CRITICAL | P01-T003 | FR-007, FR-008, FR-015, NFR-014 | 2 | 3 | NOT_STARTED |
| P01-T005 | [تعریف قرارداد سرویس‌ها و رویدادهای بین‌ماژولی](P01-architecture/tasks/P01-T005.md) | P01 | MEDIUM | P01-T003 | FR-005, FR-015, FR-023 | 1 | 2 | NOT_STARTED |
| P02-T001 | [طراحی ERD و مدل داده منطقی](P02-database/tasks/P02-T001.md) | P02 | CRITICAL | P01-T004, P01-T005 | FR-002, FR-003, FR-013, FR-014, FR-017, FR-025, FR-027 | 2 | 3 | NOT_STARTED |
| P02-T002 | [تدوین Database Schema و Data Dictionary کامل](P02-database/tasks/P02-T002.md) | P02 | CRITICAL | P02-T001 | FR-003, FR-013, FR-015, FR-018, FR-020, FR-023, FR-027 | 2 | 3 | NOT_STARTED |
| P02-T003 | [تدوین استراتژی ایندکس و بهینه‌سازی Query](P02-database/tasks/P02-T003.md) | P02 | HIGH | P02-T002 | FR-004, FR-012, FR-013, FR-026, NFR-004 | 1 | 3 | NOT_STARTED |
| P02-T004 | [تدوین استراتژی Migration، Seed و ارتقای نسخه](P02-database/tasks/P02-T004.md) | P02 | HIGH | P02-T002 | NFR-002, NFR-018, FR-002, FR-008 | 1 | 3 | NOT_STARTED |
| P02-T005 | [طراحی سازوکار یکپارچگی ضد تداخل رزرو در سطح دیتابیس](P02-database/tasks/P02-T005.md) | P02 | CRITICAL | P02-T003 | FR-013, NFR-006 | 1 | 3 | NOT_STARTED |
| P03-T001 | [طراحی Design System فارسی/RTL (رنگ، تایپوگرافی، فاصله‌ها، Componentها)](P03-ui-ux/tasks/P03-T001.md) | P03 | HIGH | P01-T004 | NFR-008, NFR-009, NFR-010, FR-009 | 2 | 3 | NOT_STARTED |
| P03-T002 | [تدوین Sitemap سه پنل (Admin/Doctor/Customer) و نقشه مسیرها](P03-ui-ux/tasks/P03-T002.md) | P03 | HIGH | P01-T004 | FR-019, FR-021, FR-022, FR-026, FR-027 | 1 | 3 | NOT_STARTED |
| P03-T003 | [ترسیم User Flowهای کلیدی هر سه پنل](P03-ui-ux/tasks/P03-T003.md) | P03 | HIGH | P03-T002 | FR-014, FR-016, FR-023, FR-024 | 1 | 2 | NOT_STARTED |
| P03-T004 | [تعریف قواعد Responsive و چیدمان صفحات](P03-ui-ux/tasks/P03-T004.md) | P03 | MEDIUM | P03-T001 | NFR-008, NFR-009 | 1 | 3 | NOT_STARTED |
| P03-T005 | [مستندسازی صفحات پنل مدیریت (Page Specs)](P03-ui-ux/tasks/P03-T005.md) | P03 | HIGH | P03-T002, P03-T003 | FR-001, FR-002, FR-004, FR-005, FR-006, FR-008, FR-009, FR-015, FR-017, FR-018, FR-019, FR-026, FR-027 | 1 | 3 | NOT_STARTED |
| P03-T006 | [مستندسازی صفحات پنل پزشک (Page Specs)](P03-ui-ux/tasks/P03-T006.md) | P03 | HIGH | P03-T002, P03-T003 | FR-006, FR-011, FR-016, FR-019, FR-003 | 1 | 3 | NOT_STARTED |
| P03-T007 | [مستندسازی صفحات پنل مشتری (Page Specs) و Modal افزودن حیوان](P03-ui-ux/tasks/P03-T007.md) | P03 | HIGH | P03-T002, P03-T003 | FR-021, FR-022, FR-023, FR-024, FR-025 | 1 | 3 | NOT_STARTED |
| P04-T001 | [ایجاد اسکلت پروژه، Front Controller و Bootstrap بدون وابستگی Runtime به Node/Composer](P04-foundation/tasks/P04-T001.md) | P04 | CRITICAL | P01-T003, P01-T002 | NFR-001, NFR-002, NFR-003 | 2 | 3 | NOT_STARTED |
| P04-T002 | [پیاده‌سازی مدیریت تنظیمات محیط و فایل config.php محافظت‌شده](P04-foundation/tasks/P04-T002.md) | P04 | HIGH | P04-T001 | NFR-001, NFR-012, NFR-015 | 2 | 3 | NOT_STARTED |
| P04-T003 | [پیاده‌سازی لایه دیتابیس PDO با تراکنش و مدیریت خطای یکپارچه](P04-foundation/tasks/P04-T003.md) | P04 | CRITICAL | P04-T002 | NFR-006, NFR-012, FR-013 | 2 | 3 | NOT_STARTED |
| P04-T004 | [پیاده‌سازی Migration Runner و مایگریشن‌های پایه (users، roles، permissions، settings، migrations)](P04-foundation/tasks/P04-T004.md) | P04 | CRITICAL | P04-T003 | NFR-018, FR-008, FR-005, NFR-014 | 2 | 3 | NOT_STARTED |
| P04-T005 | [پیاده‌سازی لایه View امن و Layout پایه RTL فارسی](P04-foundation/tasks/P04-T005.md) | P04 | HIGH | P04-T001, P04-T002 | NFR-008, NFR-010, NFR-012 | 2 | 3 | NOT_STARTED |
| P04-T006 | [فرآیند دارایی‌ها: Tailwind کامپایل‌شده، Alpine/JS ماژولار، Lucide، ApexCharts](P04-foundation/tasks/P04-T006.md) | P04 | HIGH | P04-T005 | NFR-003, NFR-008, NFR-009, NFR-010 | 2 | 3 | NOT_STARTED |
| P04-T007 | [راه‌اندازی محیط تست خودکار (PHPUnit) و پایگاه تست](P04-foundation/tasks/P04-T007.md) | P04 | HIGH | P04-T004, P04-T003 | NFR-018 | 1 | 3 | NOT_STARTED |
| P04-T008 | [اثبات سازگاری نصب در محیط شبیه‌سازی cPanel (بدون SSH)](P04-foundation/tasks/P04-T008.md) | P04 | HIGH | P04-T001, P04-T002, P04-T006 | NFR-001, NFR-002, NFR-003, NFR-004 | 1 | 3 | NOT_STARTED |
| P05-T001 | [پیاده‌سازی ورود مبتنی بر شناسه کاربر (موبایل/نام کاربری) با Session امن](P05-authentication/tasks/P05-T001.md) | P05 | CRITICAL | P04-T007 | NFR-012, NFR-013, NFR-014, NFR-016, FR-028 | 3 | 3 | NOT_STARTED |
| P05-T002 | [پیاده‌سازی خروج، انقضای نشست و محافظت از نشست](P05-authentication/tasks/P05-T002.md) | P05 | HIGH | P05-T001 | NFR-012, NFR-013, FR-005 | 2 | 3 | NOT_STARTED |
| P05-T003 | [پیاده‌سازی RBAC: نقش‌ها، مجوزها، Gate و Policyهای پایه](P05-authentication/tasks/P05-T003.md) | P05 | CRITICAL | P05-T001 | FR-007, FR-008, NFR-014 | 3 | 3 | NOT_STARTED |
| P05-T004 | [ثبت رویدادهای احراز هویت و مجوز در Activity Log](P05-authentication/tasks/P05-T004.md) | P05 | HIGH | P05-T003 | FR-005, NFR-015, NFR-016 | 2 | 3 | NOT_STARTED |
| P05-T005 | [قفل نصب‌کننده پس از نصب و محافظت از مسیرهای نصب](P05-authentication/tasks/P05-T005.md) | P05 | HIGH | P05-T003 | NFR-017, NFR-012 | 2 | 3 | NOT_STARTED |
| P06-T001 | [پیاده‌سازی هسته تنظیمات ماژولار (تعریف، نوع داده، اعتبارسنجی، کش، Audit)](P06-settings/tasks/P06-T001.md) | P06 | CRITICAL | P04-T007, P05-T004 | FR-008, NFR-006 | 3 | 3 | NOT_STARTED |
| P06-T002 | [ساخت صفحه تنظیمات دسته‌بندی‌شده پنل مدیریت با ۱۹ دسته](P06-settings/tasks/P06-T002.md) | P06 | HIGH | P06-T001 | FR-008, FR-009 | 3 | 3 | NOT_STARTED |
| P06-T003 | [پیاده‌سازی White Label: نام سامانه، لوگو، Favicon، رنگ‌ها، تصویر ورود، Footer](P06-settings/tasks/P06-T003.md) | P06 | HIGH | P06-T002 | FR-009, NFR-012, NFR-016 | 3 | 3 | NOT_STARTED |
| P06-T004 | [زیرساخت Activity Log ساختاریافته با فیلدهای فیلترپذیر](P06-settings/tasks/P06-T004.md) | P06 | HIGH | P06-T001 | FR-005, NFR-015 | 2 | 3 | NOT_STARTED |
| P07-T001 | [طراحی و مایگریشن جداول مشتریان و تاریخچه تغییرات](P07-customers/tasks/P07-T001.md) | P07 | CRITICAL | P06-T004 | FR-001 | 2 | 3 | NOT_STARTED |
| P07-T002 | [پیاده‌سازی سرویس و عملیات CRUD مشتریان با اعتبارسنجی و Audit](P07-customers/tasks/P07-T002.md) | P07 | HIGH | P07-T001 | FR-001, FR-005 | 3 | 3 | NOT_STARTED |
| P07-T003 | [ساخت صفحات مدیریت مشتریان (فهرست، جست‌وجو، فیلتر، پروفایل، ایجاد/ویرایش)](P07-customers/tasks/P07-T003.md) | P07 | HIGH | P07-T002 | FR-001 | 3 | 3 | NOT_STARTED |
| P07-T004 | [پیاده‌سازی اختصاص پزشک به مشتری با تاریخچه و قواعد دسترسی](P07-customers/tasks/P07-T004.md) | P07 | HIGH | P07-T003 | FR-007, FR-001 | 2 | 3 | NOT_STARTED |
| P08-T001 | [پیاده‌سازی فهرست‌های قابل تنظیم انواع حیوان، گونه و نژاد](P08-pets/tasks/P08-T001.md) | P08 | HIGH | P07-T001 | FR-002 | 2 | 3 | NOT_STARTED |
| P08-T002 | [طراحی و مایگریشن جداول حیوانات، تصاویر و وضعیت ویزیت](P08-pets/tasks/P08-T002.md) | P08 | CRITICAL | P08-T001 | FR-002, FR-023 | 2 | 3 | NOT_STARTED |
| P08-T003 | [پیاده‌سازی PetService: ایجاد، ویرایش، مالکیت و محدودیت حیوانات ویزیت‌نشده](P08-pets/tasks/P08-T003.md) | P08 | CRITICAL | P08-T002 | FR-023, FR-002, FR-024 | 4 | 3 | NOT_STARTED |
| P08-T004 | [ساخت صفحات مدیریت حیوانات پنل مدیریت (فهرست، پروفایل، ایجاد/ویرایش)](P08-pets/tasks/P08-T004.md) | P08 | HIGH | P08-T003 | FR-002, FR-023 | 2 | 3 | NOT_STARTED |
| P08-T005 | [پیاده‌سازی آپلود و مدیریت امن تصاویر حیوانات با پیش‌نمایش](P08-pets/tasks/P08-T005.md) | P08 | HIGH | P08-T003 | FR-002, FR-024, NFR-012, NFR-016 | 2 | 3 | NOT_STARTED |
| P08-T006 | [پیاده‌سازی شناسنامه و بیمه حیوان با وضعیت اعتبار و گزارش انقضا](P08-pets/tasks/P08-T006.md) | P08 | HIGH | P08-T003, P08-T005 | FR-025, FR-026 | 3 | 3 | NOT_STARTED |
| P08-T007 | [ساخت Endpoint و سرویس‌های آمار حیوانات ویزیت‌شده/ویزیت‌نشده](P08-pets/tasks/P08-T007.md) | P08 | MEDIUM | P08-T003 | FR-021, FR-004, FR-023 | 1 | 3 | NOT_STARTED |
| P09-T001 | [طراحی و مایگریشن جداول پزشکان و پروفایل حرفه‌ای](P09-doctors/tasks/P09-T001.md) | P09 | HIGH | P07-T004 | FR-006, FR-007 | 2 | 3 | NOT_STARTED |
| P09-T002 | [پیاده‌سازی سرویس و صفحات مدیریت پزشکان (ایجاد حساب، ویرایش، فعال/غیرفعال)](P09-doctors/tasks/P09-T002.md) | P09 | HIGH | P09-T001, P05-T003 | FR-006 | 3 | 3 | NOT_STARTED |
| P09-T003 | [پیاده‌سازی Scope دسترسی پزشک به مشتریان اختصاصی و پرونده‌های مجاز](P09-doctors/tasks/P09-T003.md) | P09 | CRITICAL | P09-T002 | FR-007, FR-006, NFR-014 | 3 | 3 | NOT_STARTED |
| P09-T004 | [ساخت پروفایل پزشک و صفحه مشاهده مشتریان اختصاصی](P09-doctors/tasks/P09-T004.md) | P09 | MEDIUM | P09-T003 | FR-006 | 1 | 2 | NOT_STARTED |
| P10-T001 | [پیاده‌سازی و تست کتابخانه تبدیل تاریخ شمسی/میلادی](P10-scheduling/tasks/P10-T001.md) | P10 | CRITICAL | P04-T007 | FR-020 | 3 | 3 | NOT_STARTED |
| P10-T002 | [ساخت کامپوننت Date Picker شمسی و نمایش تاریخ در جدول‌ها](P10-scheduling/tasks/P10-T002.md) | P10 | HIGH | P10-T001 | FR-020, FR-022, FR-024 | 2 | 3 | NOT_STARTED |
| P10-T003 | [پیاده‌سازی ساعات کاری کلینیک، شیفت‌ها و بازه‌های چندگانه](P10-scheduling/tasks/P10-T003.md) | P10 | CRITICAL | P10-T002, P06-T001 | FR-010 | 2 | 3 | NOT_STARTED |
| P10-T004 | [پیاده‌سازی برنامه کاری اختصاصی پزشک (روزها، ساعات، مدت ویزیت، استراحت، مرخصی)](P10-scheduling/tasks/P10-T004.md) | P10 | CRITICAL | P10-T003 | FR-011, FR-010 | 3 | 3 | NOT_STARTED |
| P10-T005 | [پیاده‌سازی تعطیلات رسمی، اختصاصی و استثناهای تقویمی و بستن کلینیک](P10-scheduling/tasks/P10-T005.md) | P10 | HIGH | P10-T003 | FR-010, FR-012 | 2 | 3 | NOT_STARTED |
| P10-T006 | [پیاده‌سازی Availability Engine (محاسبه اسلات‌های آزاد با مدت ویزیت، استراحت، تعطیلات، مرخصی و نوبت‌های موجود)](P10-scheduling/tasks/P10-T006.md) | P10 | CRITICAL | P10-T004, P10-T005 | FR-012, FR-011, FR-010 | 4 | 3 | NOT_STARTED |
| P11-T001 | [طراحی و مایگریشن جداول نوبت‌ها، تاریخچه وضعیت و رزروهای دوره‌ای](P11-booking/tasks/P11-T001.md) | P11 | CRITICAL | P10-T006, P08-T003 | FR-014, FR-015, FR-017, FR-013 | 2 | 3 | NOT_STARTED |
| P11-T002 | [پیاده‌سازی State Machine وضعیت نوبت و قواعد انتقال مجاز](P11-booking/tasks/P11-T002.md) | P11 | CRITICAL | P11-T001 | FR-015, FR-016, FR-005 | 3 | 3 | NOT_STARTED |
| P11-T003 | [پیاده‌سازی ثبت نوبت با قفل تراکنشی و تست هم‌زمانی واقعی (Anti-Double-Booking)](P11-booking/tasks/P11-T003.md) | P11 | CRITICAL | P11-T002 | FR-013, FR-014, FR-012 | 4 | 3 | NOT_STARTED |
| P11-T004 | [پیاده‌سازی ثبت نوبت از سه مسیر (مشتری، پزشک، مدیر) با ثبت‌کننده و قواعد مالکیت](P11-booking/tasks/P11-T004.md) | P11 | HIGH | P11-T003 | FR-014, FR-016 | 3 | 3 | NOT_STARTED |
| P11-T005 | [پیاده‌سازی محدودیت‌های تعداد رزرو و اعتبار نوبت در انتظار](P11-booking/tasks/P11-T005.md) | P11 | HIGH | P11-T004 | FR-018, FR-015 | 4 | 3 | NOT_STARTED |
| P11-T006 | [پیاده‌سازی لغو، رد، عدم حضور و آزادسازی ظرفیت](P11-booking/tasks/P11-T006.md) | P11 | HIGH | P11-T005 | FR-016, FR-015, FR-013 | 3 | 3 | NOT_STARTED |
| P11-T007 | [پیاده‌سازی رزروهای دوره‌ای (هفتگی/ماهانه/سالانه/هر n هفته/هر n ماه/سفارشی) با سیاست برخورد](P11-booking/tasks/P11-T007.md) | P11 | HIGH | P11-T006, P10-T001 | FR-017, FR-013, FR-014 | 5 | 3 | NOT_STARTED |
| P11-T008 | [ساخت تقویم اختصاصی پزشکان (روز/هفته/ماه) با نمایش وضعیت، فیلتر و ثبت سریع نوبت](P11-booking/tasks/P11-T008.md) | P11 | HIGH | P11-T007 | FR-019, FR-016, FR-006 | 3 | 3 | NOT_STARTED |
| P12-T001 | [طراحی و مایگریشن جداول پرونده پزشکی، ویزیت‌ها، بیماری‌ها، حساسیت‌ها، واکسیناسیون و مدارک](P12-medical-records/tasks/P12-T001.md) | P12 | CRITICAL | P11-T002, P08-T005 | FR-003, FR-025 | 2 | 3 | NOT_STARTED |
| P12-T002 | [پیاده‌سازی تکمیل ویزیت با تغییر نوبت به Completed و وضعیت حیوان به Visited](P12-medical-records/tasks/P12-T002.md) | P12 | CRITICAL | P12-T001 | FR-003, FR-015, FR-023 | 3 | 3 | NOT_STARTED |
| P12-T003 | [پیاده‌سازی ثبت بیماری، حساسیت، یادداشت، اقدام، توصیه و واکسیناسیون در پرونده](P12-medical-records/tasks/P12-T003.md) | P12 | HIGH | P12-T002 | FR-003, FR-025 | 3 | 3 | NOT_STARTED |
| P12-T004 | [پیاده‌سازی آپلود و مدیریت مدارک پزشکی (تصویر/PDF) با دسترسی کنترل‌شده](P12-medical-records/tasks/P12-T004.md) | P12 | MEDIUM | P12-T003 | FR-003, NFR-012, NFR-016 | 3 | 3 | NOT_STARTED |
| P13-T001 | [ساخت داشبورد پزشک با شاخص‌های واقعی و نوبت‌های امروز](P13-doctor-panel/tasks/P13-T001.md) | P13 | HIGH | P12-T002, P11-T008 | FR-006, FR-004, FR-019 | 2 | 3 | NOT_STARTED |
| P13-T002 | [پیاده‌سازی مدیریت نوبت‌های پزشک (تأیید، رد، لغو، شروع، تکمیل، عدم حضور)](P13-doctor-panel/tasks/P13-T002.md) | P13 | HIGH | P13-T001 | FR-016, FR-015 | 3 | 3 | NOT_STARTED |
| P13-T003 | [ساخت فرم ثبت ویزیت و پرونده پزشکی در پنل پزشک](P13-doctor-panel/tasks/P13-T003.md) | P13 | HIGH | P13-T002, P12-T003 | FR-003, FR-016, FR-023 | 3 | 3 | NOT_STARTED |
| P13-T004 | [ساخت صفحه مدیریت برنامه کاری، شیفت‌ها و مرخصی‌ها در پنل پزشک](P13-doctor-panel/tasks/P13-T004.md) | P13 | MEDIUM | P13-T003 | FR-011, FR-010, FR-012 | 2 | 3 | NOT_STARTED |
| P13-T005 | [ساخت صفحه مشتریان اختصاصی و دسترسی به پرونده‌های مجاز در پنل پزشک](P13-doctor-panel/tasks/P13-T005.md) | P13 | MEDIUM | P13-T003 | FR-006, FR-007 | 1 | 2 | NOT_STARTED |
| P14-T001 | [ساخت داشبورد مشتری با شاخص‌های حیوانات و نوبت‌های واقعی](P14-customer-panel/tasks/P14-T001.md) | P14 | HIGH | P11-T004, P08-T003, P12-T002 | FR-021, FR-022 | 2 | 2 | NOT_STARTED |
| P14-T002 | [ساخت بخش «حیوانات من» با طراحی کارت‌محور و تمایز Visited/Unvisited](P14-customer-panel/tasks/P14-T002.md) | P14 | HIGH | P14-T001, P08-T006 | FR-022, FR-023, FR-025, FR-021 | 2 | 3 | NOT_STARTED |
| P14-T003 | [ساخت Modal افزودن حیوان با اعتبارسنجی لحظه‌ای، آپلود تصویر و جلوگیری از ثبت چندباره](P14-customer-panel/tasks/P14-T003.md) | P14 | HIGH | P14-T002, P08-T005 | FR-024, FR-002, FR-023, FR-020 | 4 | 3 | NOT_STARTED |
| P14-T004 | [ساخت جریان رزرو نوبت مشتری (انتخاب حیوان/پزشک/تاریخ شمسی/اسلات آزاد و تأیید)](P14-customer-panel/tasks/P14-T004.md) | P14 | HIGH | P14-T002, P10-T006, P11-T005 | FR-012, FR-014, FR-018, FR-020 | 4 | 3 | NOT_STARTED |
| P14-T005 | [ساخت بخش «نوبت‌های من» با تاریخچه، لغو و جزئیات](P14-customer-panel/tasks/P14-T005.md) | P14 | HIGH | P14-T004 | FR-016, FR-014, FR-021 | 2 | 3 | NOT_STARTED |
| P14-T006 | [ساخت بخش سوابق مجاز مشتری (ویزیت‌ها، واکسن‌ها، بیمه و شناسنامه)](P14-customer-panel/tasks/P14-T006.md) | P14 | MEDIUM | P14-T004, P12-T002 | FR-003, FR-021, FR-025 | 2 | 3 | NOT_STARTED |
| P15-T001 | [تدوین کاتالوگ شاخص‌های داشبورد با فرمول، منبع داده و بازه زمانی](P15-admin-dashboard/tasks/P15-T001.md) | P15 | HIGH | P12-T002 | FR-004, FR-026 | 2 | 3 | NOT_STARTED |
| P15-T002 | [پیاده‌سازی سرویس کوئری و کش کوتاه‌مدت شاخص‌های مدیریتی](P15-admin-dashboard/tasks/P15-T002.md) | P15 | HIGH | P15-T001 | FR-004 | 3 | 3 | NOT_STARTED |
| P15-T003 | [ساخت داشبورد مدیریت با کارت‌ها، فیلترهای زمانی و نمودارها](P15-admin-dashboard/tasks/P15-T003.md) | P15 | HIGH | P15-T002 | FR-004, NFR-008 | 2 | 3 | NOT_STARTED |
| P15-T004 | [ساخت نمای تقویم تجمیعی مدیر برای همه پزشکان](P15-admin-dashboard/tasks/P15-T004.md) | P15 | MEDIUM | P15-T003, P11-T008 | FR-019, FR-004 | 1 | 2 | NOT_STARTED |
| P16-T001 | [پوشش کامل رویدادهای Audit در همه ماژول‌ها (ایجاد/ویرایش/حذف/وضعیت/تنظیمات/دسترسی)](P16-monitoring/tasks/P16-T001.md) | P16 | HIGH | P06-T004, P11-T008, P12-T002 | FR-005, NFR-015 | 2 | 3 | NOT_STARTED |
| P16-T002 | [ساخت صفحه مانیتورینگ و جست‌وجوی پیشرفته لاگ‌ها با فیلترهای FR-005](P16-monitoring/tasks/P16-T002.md) | P16 | HIGH | P16-T001 | FR-005 | 3 | 3 | NOT_STARTED |
| P16-T003 | [پیاده‌سازی سیاست نگهداری، بایگانی و پاک‌سازی لاگ‌ها](P16-monitoring/tasks/P16-T003.md) | P16 | MEDIUM | P16-T002 | FR-005, NFR-017 | 2 | 3 | NOT_STARTED |
| P17-T001 | [ساخت چارچوب گزارش‌گیری مشترک (تعریف گزارش، فیلتر، صفحه‌بندی، مرتب‌سازی)](P17-reporting/tasks/P17-T001.md) | P17 | HIGH | P15-T002, P16-T002 | FR-026, FR-004 | 3 | 3 | NOT_STARTED |
| P17-T002 | [پیاده‌سازی ۱۷ گزارش تعریف‌شده FR-026](P17-reporting/tasks/P17-T002.md) | P17 | HIGH | P17-T001 | FR-026, FR-004, FR-025, FR-027, FR-005 | 4 | 3 | NOT_STARTED |
| P17-T003 | [پیاده‌سازی خروجی CSV فارسی، Excel و PDF/چاپ RTL](P17-reporting/tasks/P17-T003.md) | P17 | HIGH | P17-T002 | FR-026, FR-009, NFR-003 | 3 | 3 | NOT_STARTED |
| P18-T001 | [پیاده‌سازی موتور پشتیبان‌گیری دیتابیس و فایل‌ها (SQL dump + آرشیو) بدون نیاز به SSH](P18-backup/tasks/P18-T001.md) | P18 | CRITICAL | P06-T001, P16-T001 | FR-027, NFR-017 | 2 | 3 | NOT_STARTED |
| P18-T002 | [پیاده‌سازی بازیابی کنترل‌شده بکاپ با مجوز مدیریتی و آزمایش بازیابی واقعی](P18-backup/tasks/P18-T002.md) | P18 | CRITICAL | P18-T001 | FR-027, NFR-017, NFR-012 | 3 | 3 | NOT_STARTED |
| P18-T003 | [پیاده‌سازی زمان‌بندی بکاپ خودکار، سیاست نگهداری و Cronهای cPanel](P18-backup/tasks/P18-T003.md) | P18 | HIGH | P18-T001, P11-T005 | FR-027, FR-018, NFR-017 | 3 | 3 | NOT_STARTED |
| P18-T004 | [پیاده‌سازی رمزگذاری بکاپ و اتصال اختیاری Telegram/Bale با تست اتصال](P18-backup/tasks/P18-T004.md) | P18 | MEDIUM | P18-T003 | FR-027, NFR-012, NFR-016 | 3 | 3 | NOT_STARTED |
| P19-T001 | [اجرای تست‌های یکپارچگی سرتاسری سه پنل](P19-final-qa/tasks/P19-T001.md) | P19 | HIGH | P15-T004, P18-T004, P17-T003 | NFR-018, FR-014, FR-003, FR-023 | 2 | 2 | NOT_STARTED |
| P19-T002 | [بهینه‌سازی دیتابیس و عملکرد (EXPLAIN، ایندکس، حذف N+1، کش)](P19-final-qa/tasks/P19-T002.md) | P19 | HIGH | P19-T001 | NFR-004, FR-004, FR-026 | 2 | 3 | NOT_STARTED |
| P19-T003 | [بازبینی امنیتی، تست دسترسی‌ها و تست‌های نفوذ پایه](P19-final-qa/tasks/P19-T003.md) | P19 | HIGH | P19-T002 | NFR-012, NFR-013, NFR-014, NFR-015, NFR-016 | 3 | 3 | NOT_STARTED |
| P19-T004 | [کنترل کیفیت UI، RTL، Responsive و دسترس‌پذیری در سه پنل](P19-final-qa/tasks/P19-T004.md) | P19 | MEDIUM | P19-T003 | NFR-008, NFR-009, NFR-010 | 2 | 3 | NOT_STARTED |
| P19-T005 | [اجرای Regression کامل، جمع‌بندی پوشش تست و امضای نهایی QA](P19-final-qa/tasks/P19-T005.md) | P19 | CRITICAL | P19-T004 | NFR-018 | 2 | 3 | NOT_STARTED |
| P20-T001 | [ساخت Web Installer هشت‌مرحله‌ای بدون نیاز به SSH](P20-release/tasks/P20-T001.md) | P20 | CRITICAL | P19-T005, P05-T005 | NFR-001, NFR-002, NFR-003, NFR-017, NFR-018, FR-029 | 4 | 3 | NOT_STARTED |
| P20-T002 | [آماده‌سازی نسخه Production و ساخت بسته ZIP انتشار](P20-release/tasks/P20-T002.md) | P20 | CRITICAL | P20-T001 | NFR-001, NFR-002, NFR-003, NFR-017, NFR-018 | 3 | 4 | NOT_STARTED |
| P20-T003 | [تکمیل مستندات انتشار و گزارش نهایی تحویل](P20-release/tasks/P20-T003.md) | P20 | MEDIUM | P20-T002 | NFR-018 | 2 | 2 | NOT_STARTED |
