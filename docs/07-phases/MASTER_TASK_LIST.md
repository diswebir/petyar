# فهرست جامع تمام تسک‌های اتمیک (Master Task List)

**شناسه سند:** `DOC-PHZ-003` | **نسخه:** `0.1.0-plan` | **تاریخ:** `2026-12-15` (`1405/09/24`)  
**مجموع فازها:** `21` | **مجموع تسک‌ها:** `200` (`REVIEW`: `32`، `NOT_STARTED`: `168`، `COMPLETED`: `0`) | **مجموع تست‌ها:** `600`

> این فهرست شامل **تمام ۲۰۰ تسک اتمیک واقعی** پروژه است و هیچ تسکی حذف یا با عبارات جایگزین خلاصه نشده است.

## P00 — کشف و تحلیل نیازمندی‌ها (Discovery & Requirements Analysis) (`7` تسک | `21` تست)

| شناسه | عنوان تسک | اولویت | وضعیت | نیازمندی‌ها | وابستگی‌ها | تست‌ها |
|---|---|---|---|---|---|---|
| [`P00-T001`](./P00-discovery/tasks/P00-T001.md) | ذخیره مرجع اصلی MASTER_PROMPT.md و تحلیل اولیه دامنه | `CRITICAL` | `REVIEW` | FR-001, FR-028 | — | [`3`](./P00-discovery/tests/P00-T001-TESTS.md) (TEST-P00-T001-01, TEST-P00-T001-02, TEST-P00-T001-03) |
| [`P00-T002`](./P00-discovery/tasks/P00-T002.md) | تعریف محدوده دقیق و یکپارچه‌سازی نیازمندی‌های هم‌پوشان | `CRITICAL` | `REVIEW` | FR-001, FR-005, FR-008, FR-010 | P00-T001 | [`3`](./P00-discovery/tests/P00-T002-TESTS.md) (TEST-P00-T002-01, TEST-P00-T002-02, TEST-P00-T002-03) |
| [`P00-T003`](./P00-discovery/tasks/P00-T003.md) | استخراج و دسته‌بندی سؤالات باز (بحرانی و غیربحرانی) | `CRITICAL` | `REVIEW` | NFR-004 | P00-T001 | [`3`](./P00-discovery/tests/P00-T003-TESTS.md) (TEST-P00-T003-01, TEST-P00-T003-02, TEST-P00-T003-03) |
| [`P00-T004`](./P00-discovery/tasks/P00-T004.md) | ثبت فرضیات پیشنهادی پروژه (Assumptions) | `HIGH` | `REVIEW` | FR-017, FR-018, FR-028 | P00-T003 | [`3`](./P00-discovery/tests/P00-T004-TESTS.md) (TEST-P00-T004-01, TEST-P00-T004-02, TEST-P00-T004-03) |
| [`P00-T005`](./P00-discovery/tasks/P00-T005.md) | تحلیل محدودیت‌های هاست cPanel و محیط Sandbox | `HIGH` | `REVIEW` | NFR-004 | P00-T001 | [`3`](./P00-discovery/tests/P00-T005-TESTS.md) (TEST-P00-T005-01, TEST-P00-T005-02, TEST-P00-T005-03) |
| [`P00-T006`](./P00-discovery/tasks/P00-T006.md) | شناسایی و ثبت ریسک‌های فنی و عملیاتی | `HIGH` | `REVIEW` | NFR-004, NFR-005, NFR-010 | P00-T005 | [`3`](./P00-discovery/tests/P00-T006-TESTS.md) (TEST-P00-T006-01, TEST-P00-T006-02, TEST-P00-T006-03) |
| [`P00-T007`](./P00-discovery/tasks/P00-T007.md) | تعریف اهداف و معیارهای موفقیت پروژه | `MEDIUM` | `REVIEW` | FR-004, FR-027, NFR-006 | P00-T002 | [`3`](./P00-discovery/tests/P00-T007-TESTS.md) (TEST-P00-T007-01, TEST-P00-T007-02, TEST-P00-T007-03) |

## P01 — معماری محصول و سیستم (Product & System Architecture) (`8` تسک | `24` تست)

| شناسه | عنوان تسک | اولویت | وضعیت | نیازمندی‌ها | وابستگی‌ها | تست‌ها |
|---|---|---|---|---|---|---|
| [`P01-T001`](./P01-architecture/tasks/P01-T001.md) | تهیه سند نیازمندی‌های محصول (PRD) | `CRITICAL` | `REVIEW` | FR-001, FR-028 | P00-T002, P00-T007 | [`3`](./P01-architecture/tests/P01-T001-TESTS.md) (TEST-P01-T001-01, TEST-P01-T001-02, TEST-P01-T001-03) |
| [`P01-T002`](./P01-architecture/tasks/P01-T002.md) | ثبت کاتالوگ نیازمندی‌های عملکردی (FR-001..FR-033) | `CRITICAL` | `REVIEW` | FR-001, FR-002, FR-003, FR-027, FR-028, FR-033 | P01-T001 | [`3`](./P01-architecture/tests/P01-T002-TESTS.md) (TEST-P01-T002-01, TEST-P01-T002-02, TEST-P01-T002-03) |
| [`P01-T003`](./P01-architecture/tasks/P01-T003.md) | ثبت نیازمندی‌های غیرعملکردی (NFR-001..NFR-014) | `HIGH` | `REVIEW` | NFR-001, NFR-002, NFR-004, NFR-005, NFR-006, NFR-013 | P01-T001 | [`3`](./P01-architecture/tests/P01-T003-TESTS.md) (TEST-P01-T003-01, TEST-P01-T003-02, TEST-P01-T003-03) |
| [`P01-T004`](./P01-architecture/tasks/P01-T004.md) | تدوین قوانین تجاری، User Stories و معیارهای پذیرش | `HIGH` | `REVIEW` | FR-007, FR-012, FR-015, FR-017, FR-023 | P01-T002 | [`3`](./P01-architecture/tests/P01-T004-TESTS.md) (TEST-P01-T004-01, TEST-P01-T004-02, TEST-P01-T004-03) |
| [`P01-T005`](./P01-architecture/tasks/P01-T005.md) | مقایسه معماری‌ها و طراحی SYSTEM_ARCHITECTURE و ADRها | `CRITICAL` | `REVIEW` | NFR-004, NFR-011 | P01-T003 | [`3`](./P01-architecture/tests/P01-T005-TESTS.md) (TEST-P01-T005-01, TEST-P01-T005-02, TEST-P01-T005-03) |
| [`P01-T006`](./P01-architecture/tasks/P01-T006.md) | انتخاب پشته فنی و طراحی ساختار پروژه و مدیریت خطا | `CRITICAL` | `REVIEW` | NFR-002, NFR-004, NFR-014 | P01-T005 | [`3`](./P01-architecture/tests/P01-T006-TESTS.md) (TEST-P01-T006-01, TEST-P01-T006-02, TEST-P01-T006-03) |
| [`P01-T007`](./P01-architecture/tasks/P01-T007.md) | طراحی معماری ۱۲ ماژول و مستندات `docs/05-modules/` | `CRITICAL` | `REVIEW` | FR-001, FR-012, FR-013, FR-026, FR-027 | P01-T005 | [`3`](./P01-architecture/tests/P01-T007-TESTS.md) (TEST-P01-T007-01, TEST-P01-T007-02, TEST-P01-T007-03) |
| [`P01-T008`](./P01-architecture/tasks/P01-T008.md) | طراحی ماتریس مجوزها (RBAC) و ماتریس ردیابی | `CRITICAL` | `REVIEW` | FR-029, NFR-001 | P01-T002, P01-T007 | [`3`](./P01-architecture/tests/P01-T008-TESTS.md) (TEST-P01-T008-01, TEST-P01-T008-02, TEST-P01-T008-03) |

## P02 — طراحی پایگاه داده (Database Design) (`8` تسک | `24` تست)

| شناسه | عنوان تسک | اولویت | وضعیت | نیازمندی‌ها | وابستگی‌ها | تست‌ها |
|---|---|---|---|---|---|---|
| [`P02-T001`](./P02-database/tasks/P02-T001.md) | طراحی نمودار ERD جامع (۴۲ جدول) | `HIGH` | `REVIEW` | FR-001, FR-002, FR-003, FR-014 | P01-T007 | [`3`](./P02-database/tests/P02-T001-TESTS.md) (TEST-P02-T001-01, TEST-P02-T001-02, TEST-P02-T001-03) |
| [`P02-T002`](./P02-database/tasks/P02-T002.md) | طراحی اسکیمای جداول Auth و RBAC (TBL-01..09) | `CRITICAL` | `REVIEW` | FR-028, FR-029 | P02-T001 | [`3`](./P02-database/tests/P02-T002-TESTS.md) (TEST-P02-T002-01, TEST-P02-T002-02, TEST-P02-T002-03) |
| [`P02-T003`](./P02-database/tasks/P02-T003.md) | طراحی اسکیمای جداول مشتریان و پزشکان (TBL-10..13) | `CRITICAL` | `REVIEW` | FR-001, FR-006, FR-007 | P02-T002 | [`3`](./P02-database/tests/P02-T003-TESTS.md) (TEST-P02-T003-01, TEST-P02-T003-02, TEST-P02-T003-03) |
| [`P02-T004`](./P02-database/tasks/P02-T004.md) | طراحی اسکیمای جداول حیوانات، فایل‌ها، شناسنامه و بیمه (TBL-14..20) | `CRITICAL` | `REVIEW` | FR-002, FR-023, FR-025, FR-030 | P02-T003 | [`3`](./P02-database/tests/P02-T004-TESTS.md) (TEST-P02-T004-01, TEST-P02-T004-02, TEST-P02-T004-03) |
| [`P02-T005`](./P02-database/tasks/P02-T005.md) | طراحی اسکیمای جداول زمان‌بندی و رزرواسیون (TBL-21..29) | `CRITICAL` | `REVIEW` | FR-010, FR-011, FR-012, FR-013, FR-014, FR-015, FR-017 | P02-T004 | [`3`](./P02-database/tests/P02-T005-TESTS.md) (TEST-P02-T005-01, TEST-P02-T005-02, TEST-P02-T005-03) |
| [`P02-T006`](./P02-database/tasks/P02-T006.md) | طراحی اسکیمای جداول پرونده پزشکی (TBL-30..35) | `CRITICAL` | `REVIEW` | FR-003 | P02-T005 | [`3`](./P02-database/tests/P02-T006-TESTS.md) (TEST-P02-T006-01, TEST-P02-T006-02, TEST-P02-T006-03) |
| [`P02-T007`](./P02-database/tasks/P02-T007.md) | طراحی اسکیمای تنظیمات، مانیتورینگ، بکاپ و اعلان‌ها (TBL-36..42) | `HIGH` | `REVIEW` | FR-005, FR-008, FR-027, FR-031 | P02-T006 | [`3`](./P02-database/tests/P02-T007-TESTS.md) (TEST-P02-T007-01, TEST-P02-T007-02, TEST-P02-T007-03) |
| [`P02-T008`](./P02-database/tasks/P02-T008.md) | تهیه دیکشنری داده، قوانین، استراتژی ایندکس و Migration | `HIGH` | `REVIEW` | NFR-004, NFR-005, NFR-006 | P02-T007 | [`3`](./P02-database/tests/P02-T008-TESTS.md) (TEST-P02-T008-01, TEST-P02-T008-02, TEST-P02-T008-03) |

## P03 — طراحی رابط کاربری و سیستم طراحی (UI/UX & Design System) (`9` تسک | `27` تست)

| شناسه | عنوان تسک | اولویت | وضعیت | نیازمندی‌ها | وابستگی‌ها | تست‌ها |
|---|---|---|---|---|---|---|
| [`P03-T001`](./P03-ui-ux/tasks/P03-T001.md) | طراحی سیستم طراحی پایه (Design System) | `HIGH` | `REVIEW` | NFR-007, NFR-008 | P01-T001 | [`3`](./P03-ui-ux/tests/P03-T001-TESTS.md) (TEST-P03-T001-01, TEST-P03-T001-02, TEST-P03-T001-03) |
| [`P03-T002`](./P03-ui-ux/tasks/P03-T002.md) | طراحی کتابخانه کامپوننت‌ها (Component Library) | `HIGH` | `REVIEW` | NFR-008, NFR-011 | P03-T001 | [`3`](./P03-ui-ux/tests/P03-T002-TESTS.md) (TEST-P03-T002-01, TEST-P03-T002-02, TEST-P03-T002-03) |
| [`P03-T003`](./P03-ui-ux/tasks/P03-T003.md) | طراحی سیستم رنگ، White Label و تایپوگرافی فارسی | `HIGH` | `REVIEW` | FR-009, NFR-007, NFR-008, NFR-014 | P03-T001 | [`3`](./P03-ui-ux/tests/P03-T003-TESTS.md) (TEST-P03-T003-01, TEST-P03-T003-02, TEST-P03-T003-03) |
| [`P03-T004`](./P03-ui-ux/tasks/P03-T004.md) | طراحی Sitemap، جریان‌های کاربری، وایرفریم و قواعد Responsive | `HIGH` | `REVIEW` | FR-021, FR-022, NFR-009 | P03-T001 | [`3`](./P03-ui-ux/tests/P03-T004-TESTS.md) (TEST-P03-T004-01, TEST-P03-T004-02, TEST-P03-T004-03) |
| [`P03-T005`](./P03-ui-ux/tasks/P03-T005.md) | مستندسازی مشخصات ۴ صفحه مشترک/سیستمی (`SHD-01..04`) | `HIGH` | `REVIEW` | FR-028, FR-032 | P03-T004 | [`3`](./P03-ui-ux/tests/P03-T005-TESTS.md) (TEST-P03-T005-01, TEST-P03-T005-02, TEST-P03-T005-03) |
| [`P03-T006`](./P03-ui-ux/tasks/P03-T006.md) | مستندسازی مشخصات صفحات پنل مدیریت — بخش اول (`ADM-01..10`) | `HIGH` | `REVIEW` | FR-001, FR-002, FR-004, FR-006 | P03-T004 | [`3`](./P03-ui-ux/tests/P03-T006-TESTS.md) (TEST-P03-T006-01, TEST-P03-T006-02, TEST-P03-T006-03) |
| [`P03-T007`](./P03-ui-ux/tasks/P03-T007.md) | مستندسازی مشخصات صفحات پنل مدیریت — بخش دوم (`ADM-11..20`) | `HIGH` | `REVIEW` | FR-005, FR-008, FR-009, FR-010, FR-019, FR-026, FR-027 | P03-T004 | [`3`](./P03-ui-ux/tests/P03-T007-TESTS.md) (TEST-P03-T007-01, TEST-P03-T007-02, TEST-P03-T007-03) |
| [`P03-T008`](./P03-ui-ux/tasks/P03-T008.md) | مستندسازی مشخصات صفحات پنل پزشک (`DOC-01..09`) | `HIGH` | `REVIEW` | FR-003, FR-006, FR-011, FR-016, FR-019 | P03-T004 | [`3`](./P03-ui-ux/tests/P03-T008-TESTS.md) (TEST-P03-T008-01, TEST-P03-T008-02, TEST-P03-T008-03) |
| [`P03-T009`](./P03-ui-ux/tasks/P03-T009.md) | مستندسازی مشخصات صفحات پنل مشتری (`CUS-01..08`) | `HIGH` | `REVIEW` | FR-014, FR-021, FR-022, FR-023, FR-024, FR-025 | P03-T004 | [`3`](./P03-ui-ux/tests/P03-T009-TESTS.md) (TEST-P03-T009-01, TEST-P03-T009-02, TEST-P03-T009-03) |

## P04 — زیرساخت پروژه و اثبات نصب cPanel (Foundation & Installation Proof) (`10` تسک | `30` تست)

| شناسه | عنوان تسک | اولویت | وضعیت | نیازمندی‌ها | وابستگی‌ها | تست‌ها |
|---|---|---|---|---|---|---|
| [`P04-T001`](./P04-foundation/tasks/P04-T001.md) | راه‌اندازی اسکلت Laravel 12 و ثبت ماژول‌های `app/Modules/` | `CRITICAL` | `NOT_STARTED` | FR-033, NFR-004, NFR-011 | P01-T006, P02-T008 | [`3`](./P04-foundation/tests/P04-T001-TESTS.md) (TEST-P04-T001-01, TEST-P04-T001-02, TEST-P04-T001-03) |
| [`P04-T002`](./P04-foundation/tasks/P04-T002.md) | پیکربندی محیط، `database` session/cache و منطقه زمانی پایه | `CRITICAL` | `NOT_STARTED` | NFR-004, NFR-007 | P04-T001 | [`3`](./P04-foundation/tests/P04-T002-TESTS.md) (TEST-P04-T002-01, TEST-P04-T002-02, TEST-P04-T002-03) |
| [`P04-T003`](./P04-foundation/tasks/P04-T003.md) | راه‌اندازی Vite، Tailwind CSS (RTL)، Alpine.js و Assetهای Self-Hosted | `HIGH` | `NOT_STARTED` | NFR-007, NFR-009, NFR-014 | P04-T001, P03-T003 | [`3`](./P04-foundation/tests/P04-T003-TESTS.md) (TEST-P04-T003-01, TEST-P04-T003-02, TEST-P04-T003-03) |
| [`P04-T004`](./P04-foundation/tasks/P04-T004.md) | پیاده‌سازی ۴ Layout پایه و ۲۳ کامپوننت Blade | `HIGH` | `NOT_STARTED` | NFR-007, NFR-008, NFR-009 | P04-T003, P03-T002 | [`3`](./P04-foundation/tests/P04-T004-TESTS.md) (TEST-P04-T004-01, TEST-P04-T004-02, TEST-P04-T004-03) |
| [`P04-T005`](./P04-foundation/tasks/P04-T005.md) | پیاده‌سازی مدیریت خطای متمرکز، `correlation_id` و صفحات خطا (`SHD-02`) | `HIGH` | `NOT_STARTED` | NFR-002, NFR-003 | P04-T004 | [`3`](./P04-foundation/tests/P04-T005-TESTS.md) (TEST-P04-T005-01, TEST-P04-T005-02, TEST-P04-T005-03) |
| [`P04-T006`](./P04-foundation/tasks/P04-T006.md) | پیاده‌سازی هدرهای امنیتی و `.htaccess` / `robots.txt` | `CRITICAL` | `NOT_STARTED` | NFR-001, NFR-002, NFR-004 | P04-T001 | [`3`](./P04-foundation/tests/P04-T006-TESTS.md) (TEST-P04-T006-01, TEST-P04-T006-02, TEST-P04-T006-03) |
| [`P04-T007`](./P04-foundation/tasks/P04-T007.md) | پیاده‌سازی جداول فایل/اعلان و `PrivateStorageService` | `CRITICAL` | `NOT_STARTED` | FR-030, FR-031, NFR-002 | P04-T002 | [`3`](./P04-foundation/tests/P04-T007-TESTS.md) (TEST-P04-T007-01, TEST-P04-T007-02, TEST-P04-T007-03) |
| [`P04-T008`](./P04-foundation/tasks/P04-T008.md) | پیاده‌سازی `SequenceCodeGenerator` و `NotificationService` | `MEDIUM` | `NOT_STARTED` | FR-001, FR-002, FR-014, FR-031 | P04-T007 | [`3`](./P04-foundation/tests/P04-T008-TESTS.md) (TEST-P04-T008-01, TEST-P04-T008-02, TEST-P04-T008-03) |
| [`P04-T009`](./P04-foundation/tasks/P04-T009.md) | اثبات اولیه نصب دوپوشه‌ای cPanel (Proof of Concept) | `CRITICAL` | `NOT_STARTED` | FR-033, NFR-004 | P04-T006, P04-T007 | [`3`](./P04-foundation/tests/P04-T009-TESTS.md) (TEST-P04-T009-01, TEST-P04-T009-02, TEST-P04-T009-03) |
| [`P04-T010`](./P04-foundation/tasks/P04-T010.md) | پیکربندی محیط تست خودکار (Pest + Playwright + Pint) | `HIGH` | `NOT_STARTED` | NFR-011 | P04-T003 | [`3`](./P04-foundation/tests/P04-T010-TESTS.md) (TEST-P04-T010-01, TEST-P04-T010-02, TEST-P04-T010-03) |

## P05 — احراز هویت و کنترل دسترسی (Authentication & Authorization) (`10` تسک | `30` تست)

| شناسه | عنوان تسک | اولویت | وضعیت | نیازمندی‌ها | وابستگی‌ها | تست‌ها |
|---|---|---|---|---|---|---|
| [`P05-T001`](./P05-authentication/tasks/P05-T001.md) | ایجاد Migrationها و مدل‌های `users`, `sessions`, `login_attempts` | `CRITICAL` | `NOT_STARTED` | FR-028 | P04-T002 | [`3`](./P05-authentication/tests/P05-T001-TESTS.md) (TEST-P05-T001-01, TEST-P05-T001-02, TEST-P05-T001-03) |
| [`P05-T002`](./P05-authentication/tasks/P05-T002.md) | ایجاد Migrationها، مدل‌ها و Seeder نقش‌ها و مجوزها | `CRITICAL` | `NOT_STARTED` | FR-029 | P05-T001 | [`3`](./P05-authentication/tests/P05-T002-TESTS.md) (TEST-P05-T002-01, TEST-P05-T002-02, TEST-P05-T002-03) |
| [`P05-T003`](./P05-authentication/tasks/P05-T003.md) | پیاده‌سازی صفحه ورود (`SHD-01`)، ورود/خروج و هدایت ریشه `/` | `CRITICAL` | `NOT_STARTED` | FR-028, NFR-001 | P05-T002, P04-T004 | [`3`](./P05-authentication/tests/P05-T003-TESTS.md) (TEST-AUTH-001, TEST-P05-T003-02, TEST-P05-T003-03) |
| [`P05-T004`](./P05-authentication/tasks/P05-T004.md) | پیاده‌سازی محدودیت تلاش ورود ناموفق و قفل موقت | `HIGH` | `NOT_STARTED` | FR-028, NFR-002 | P05-T003 | [`3`](./P05-authentication/tests/P05-T004-TESTS.md) (TEST-P05-T004-01, TEST-P05-T004-02, TEST-P05-T004-03) |
| [`P05-T005`](./P05-authentication/tasks/P05-T005.md) | پیاده‌سازی `EnsureUserIsActive` و ابطال فوری نشست | `HIGH` | `NOT_STARTED` | FR-028, NFR-001 | P05-T003 | [`3`](./P05-authentication/tests/P05-T005-TESTS.md) (TEST-P05-T005-01, TEST-P05-T005-02, TEST-P05-T005-03) |
| [`P05-T006`](./P05-authentication/tasks/P05-T006.md) | پیاده‌سازی تغییر رمز و الزام تغییر رمز اجباری (`SHD-04`) | `HIGH` | `NOT_STARTED` | FR-028, NFR-002 | P05-T005 | [`3`](./P05-authentication/tests/P05-T006-TESTS.md) (TEST-P05-T006-01, TEST-P05-T006-02, TEST-P05-T006-03) |
| [`P05-T007`](./P05-authentication/tasks/P05-T007.md) | پیاده‌سازی لیست سفید IP اختیاری پنل مدیریت | `MEDIUM` | `NOT_STARTED` | FR-028, NFR-001 | P05-T005 | [`3`](./P05-authentication/tests/P05-T007-TESTS.md) (TEST-P05-T007-01, TEST-P05-T007-02, TEST-P05-T007-03) |
| [`P05-T008`](./P05-authentication/tasks/P05-T008.md) | پیاده‌سازی `PermissionService`، Gateها و Middleware `Default-Deny` | `CRITICAL` | `NOT_STARTED` | FR-029, NFR-001 | P05-T002 | [`3`](./P05-authentication/tests/P05-T008-TESTS.md) (TEST-P05-T008-01, TEST-P05-T008-02, TEST-P05-T008-03) |
| [`P05-T009`](./P05-authentication/tasks/P05-T009.md) | پیاده‌سازی صفحه مدیریت نقش‌ها و ماتریس مجوزها (`ADM-20`) | `MEDIUM` | `NOT_STARTED` | FR-029 | P05-T008 | [`3`](./P05-authentication/tests/P05-T009-TESTS.md) (TEST-P05-T009-01, TEST-P05-T009-02, TEST-P05-T009-03) |
| [`P05-T010`](./P05-authentication/tasks/P05-T010.md) | ایجاد فایل‌های Route سه پنل و `RouteAuthorizationTest` | `CRITICAL` | `NOT_STARTED` | FR-028, FR-029, NFR-001 | P05-T008 | [`3`](./P05-authentication/tests/P05-T010-TESTS.md) (TEST-P05-T010-01, TEST-P05-T010-02, TEST-P05-T010-03) |

## P06 — تنظیمات مرکزی، White Label و زیرساخت لاگ (Core Settings & White Label) (`9` تسک | `27` تست)

| شناسه | عنوان تسک | اولویت | وضعیت | نیازمندی‌ها | وابستگی‌ها | تست‌ها |
|---|---|---|---|---|---|---|
| [`P06-T001`](./P06-settings/tasks/P06-T001.md) | ایجاد Migration و مدل `settings` و `DefaultSettingsSeeder` | `CRITICAL` | `NOT_STARTED` | FR-008, FR-009 | P04-T002 | [`3`](./P06-settings/tests/P06-T001-TESTS.md) (TEST-P06-T001-01, TEST-P06-T001-02, TEST-P06-T001-03) |
| [`P06-T002`](./P06-settings/tasks/P06-T002.md) | پیاده‌سازی `SettingsRepository` با کش، Cast تایپ و رمزنگاری | `CRITICAL` | `NOT_STARTED` | FR-008, NFR-003 | P06-T001 | [`3`](./P06-settings/tests/P06-T002-TESTS.md) (TEST-P06-T002-01, TEST-P06-T002-02, TEST-P06-T002-03) |
| [`P06-T003`](./P06-settings/tasks/P06-T003.md) | پیاده‌سازی White Label و تزریق سراسری CSS Variables | `HIGH` | `NOT_STARTED` | FR-009, NFR-008 | P06-T002, P04-T004 | [`3`](./P06-settings/tests/P06-T003-TESTS.md) (TEST-P06-T003-01, TEST-P06-T003-02, TEST-P06-T003-03) |
| [`P06-T004`](./P06-settings/tasks/P06-T004.md) | پیاده‌سازی آپلود امن فایل‌های برندینگ (لوگو/Favicon/ورود) | `MEDIUM` | `NOT_STARTED` | FR-009, FR-030, NFR-002 | P06-T003, P04-T007 | [`3`](./P06-settings/tests/P06-T004-TESTS.md) (TEST-P06-T004-01, TEST-P06-T004-02, TEST-P06-T004-03) |
| [`P06-T005`](./P06-settings/tasks/P06-T005.md) | پیاده‌سازی کنترلر و صفحه تنظیمات ۱۹دسته‌ای (`ADM-18`) | `HIGH` | `NOT_STARTED` | FR-008, FR-009 | P06-T004, P05-T008 | [`3`](./P06-settings/tests/P06-T005-TESTS.md) (TEST-P06-T005-01, TEST-P06-T005-02, TEST-P06-T005-03) |
| [`P06-T006`](./P06-settings/tasks/P06-T006.md) | ایجاد Migrationها و مدل‌های `activity_logs` و `audit_logs` | `CRITICAL` | `NOT_STARTED` | FR-005, NFR-012 | P05-T001 | [`3`](./P06-settings/tests/P06-T006-TESTS.md) (TEST-P06-T006-01, TEST-P06-T006-02, TEST-P06-T006-03) |
| [`P06-T007`](./P06-settings/tasks/P06-T007.md) | پیاده‌سازی `SensitiveDataSanitizer`، `ActivityLogger` و `AuditLogger` | `CRITICAL` | `NOT_STARTED` | FR-005, NFR-003 | P06-T006 | [`3`](./P06-settings/tests/P06-T007-TESTS.md) (TEST-P06-T007-01, TEST-P06-T007-02, TEST-P06-T007-03) |
| [`P06-T008`](./P06-settings/tasks/P06-T008.md) | اتصال رویدادهای Auth و RBAC به لاگ‌ها | `HIGH` | `NOT_STARTED` | FR-005, FR-028 | P06-T007, P05-T009 | [`3`](./P06-settings/tests/P06-T008-TESTS.md) (TEST-P06-T008-01, TEST-P06-T008-02, TEST-P06-T008-03) |
| [`P06-T009`](./P06-settings/tasks/P06-T009.md) | پیاده‌سازی `petyar:cron-heartbeat` و نمایشگر سلامت Cron | `MEDIUM` | `NOT_STARTED` | FR-027, NFR-012 | P06-T007 | [`3`](./P06-settings/tests/P06-T009-TESTS.md) (TEST-P06-T009-01, TEST-P06-T009-02, TEST-P06-T009-03) |

## P07 — مدیریت مشتریان — CRM (Customer Management) (`9` تسک | `27` تست)

| شناسه | عنوان تسک | اولویت | وضعیت | نیازمندی‌ها | وابستگی‌ها | تست‌ها |
|---|---|---|---|---|---|---|
| [`P07-T001`](./P07-customers/tasks/P07-T001.md) | ایجاد Migrationها و مدل‌های `customers` و `customer_notes` | `CRITICAL` | `NOT_STARTED` | FR-001 | P05-T001, P04-T008 | [`3`](./P07-customers/tests/P07-T001-TESTS.md) (TEST-P07-T001-01, TEST-P07-T001-02, TEST-P07-T001-03) |
| [`P07-T002`](./P07-customers/tasks/P07-T002.md) | پیاده‌سازی سرویس ایجاد مشتری و ساخت هم‌زمان حساب کاربری | `CRITICAL` | `NOT_STARTED` | FR-001 | P07-T001, P06-T007 | [`3`](./P07-customers/tests/P07-T002-TESTS.md) (TEST-P07-T002-01, TEST-P07-T002-02, TEST-P07-T002-03) |
| [`P07-T003`](./P07-customers/tasks/P07-T003.md) | پیاده‌سازی ویرایش مشتری و ثبت تاریخچه تغییرات (Audit) | `HIGH` | `NOT_STARTED` | FR-001, FR-005 | P07-T002 | [`3`](./P07-customers/tests/P07-T003-TESTS.md) (TEST-P07-T003-01, TEST-P07-T003-02, TEST-P07-T003-03) |
| [`P07-T004`](./P07-customers/tasks/P07-T004.md) | پیاده‌سازی جست‌وجو و فیلتر پیشرفته مشتریان (`CustomerQueryService`) | `HIGH` | `NOT_STARTED` | FR-001, NFR-006 | P07-T001 | [`3`](./P07-customers/tests/P07-T004-TESTS.md) (TEST-P07-T004-01, TEST-P07-T004-02, TEST-P07-T004-03) |
| [`P07-T005`](./P07-customers/tasks/P07-T005.md) | پیاده‌سازی غیرفعال‌سازی، بایگانی و بازیابی مشتری | `HIGH` | `NOT_STARTED` | FR-001 | P07-T003 | [`3`](./P07-customers/tests/P07-T005-TESTS.md) (TEST-P07-T005-01, TEST-P07-T005-02, TEST-P07-T005-03) |
| [`P07-T006`](./P07-customers/tasks/P07-T006.md) | پیاده‌سازی یادداشت‌های مدیریتی مشتری (`customer_notes`) | `MEDIUM` | `NOT_STARTED` | FR-001, FR-029 | P07-T003 | [`3`](./P07-customers/tests/P07-T006-TESTS.md) (TEST-P07-T006-01, TEST-P07-T006-02, TEST-P07-T006-03) |
| [`P07-T007`](./P07-customers/tasks/P07-T007.md) | پیاده‌سازی صفحه فهرست مشتریان (`ADM-02`) | `HIGH` | `NOT_STARTED` | FR-001, NFR-009 | P07-T004, P04-T004 | [`3`](./P07-customers/tests/P07-T007-TESTS.md) (TEST-P07-T007-01, TEST-P07-T007-02, TEST-P07-T007-03) |
| [`P07-T008`](./P07-customers/tasks/P07-T008.md) | پیاده‌سازی فرم ایجاد و ویرایش مشتری (`ADM-04`) و بازنشانی رمز | `HIGH` | `NOT_STARTED` | FR-001, FR-028 | P07-T007, P07-T003, P05-T006 | [`3`](./P07-customers/tests/P07-T008-TESTS.md) (TEST-P07-T008-01, TEST-P07-T008-02, TEST-P07-T008-03) |
| [`P07-T009`](./P07-customers/tasks/P07-T009.md) | پیاده‌سازی پروفایل کامل ۷تبه مشتری (`ADM-03`) | `HIGH` | `NOT_STARTED` | FR-001, FR-007 | P07-T008, P07-T006, P09-T006 | [`3`](./P07-customers/tests/P07-T009-TESTS.md) (TEST-P07-T009-01, TEST-P07-T009-02, TEST-P07-T009-03) |

## P08 — مدیریت حیوانات، شناسنامه و بیمه (Pet Management) (`11` تسک | `33` تست)

| شناسه | عنوان تسک | اولویت | وضعیت | نیازمندی‌ها | وابستگی‌ها | تست‌ها |
|---|---|---|---|---|---|---|
| [`P08-T001`](./P08-pets/tasks/P08-T001.md) | ایجاد Migrationها، مدل‌ها و Seeder پایه انواع و نژادهای حیوانات | `CRITICAL` | `NOT_STARTED` | FR-002 | P07-T001 | [`3`](./P08-pets/tests/P08-T001-TESTS.md) (TEST-P08-T001-01, TEST-P08-T001-02, TEST-P08-T001-03) |
| [`P08-T002`](./P08-pets/tasks/P08-T002.md) | پیاده‌سازی CRUD و صفحه مدیریت انواع و نژادها (`ADM-07`) + Endpoint AJAX | `HIGH` | `NOT_STARTED` | FR-002 | P08-T001, P05-T008 | [`3`](./P08-pets/tests/P08-T002-TESTS.md) (TEST-P08-T002-01, TEST-P08-T002-02, TEST-P08-T002-03) |
| [`P08-T003`](./P08-pets/tasks/P08-T003.md) | پیاده‌سازی مدل‌های `Pet`, `PetPassport`, `InsuranceRecord`, `PetDocument` و `PetAgeCalculator` | `CRITICAL` | `NOT_STARTED` | FR-002, FR-025 | P08-T001 | [`3`](./P08-pets/tests/P08-T003-TESTS.md) (TEST-P08-T003-01, TEST-P08-T003-02, TEST-P08-T003-03) |
| [`P08-T004`](./P08-pets/tasks/P08-T004.md) | پیاده‌سازی سرویس ایجاد و ویرایش حیوان (`PetService`) با ساخت سرپرونده پزشکی | `CRITICAL` | `NOT_STARTED` | FR-002, FR-023 | P08-T003, P08-T006 | [`3`](./P08-pets/tests/P08-T004-TESTS.md) (TEST-P08-T004-01, TEST-P08-T004-02, TEST-P08-T004-03) |
| [`P08-T005`](./P08-pets/tasks/P08-T005.md) | پیاده‌سازی آپلود و نمایش امن تصویر حیوان و Policy دانلود فایل خصوصی | `HIGH` | `NOT_STARTED` | FR-002, FR-030 | P08-T004, P04-T007 | [`3`](./P08-pets/tests/P08-T005-TESTS.md) (TEST-P08-T005-01, TEST-P08-T005-02, TEST-P08-T005-03) |
| [`P08-T006`](./P08-pets/tasks/P08-T006.md) | پیاده‌سازی `PetVisitStatusService` و کنترل اتمیک سقف حیوانات ویزیت‌نشده | `CRITICAL` | `NOT_STARTED` | FR-023, NFR-005 | P08-T003, P06-T002 | [`3`](./P08-pets/tests/P08-T006-TESTS.md) (TEST-PET-001, TEST-P08-T006-02, TEST-P08-T006-03) |
| [`P08-T007`](./P08-pets/tasks/P08-T007.md) | پیاده‌سازی بایگانی مشروط حیوان (منع حذف دارای نوبت فعال/ویزیت) | `MEDIUM` | `NOT_STARTED` | FR-002 | P08-T004 | [`3`](./P08-pets/tests/P08-T007-TESTS.md) (TEST-P08-T007-01, TEST-P08-T007-02, TEST-P08-T007-03) |
| [`P08-T008`](./P08-pets/tasks/P08-T008.md) | پیاده‌سازی مدیریت شناسنامه حیوان (`pet_passports`) | `MEDIUM` | `NOT_STARTED` | FR-025 | P08-T005 | [`3`](./P08-pets/tests/P08-T008-TESTS.md) (TEST-P08-T008-01, TEST-P08-T008-02, TEST-P08-T008-03) |
| [`P08-T009`](./P08-pets/tasks/P08-T009.md) | پیاده‌سازی مدیریت بیمه‌نامه حیوان (`insurance_records`) و مدارک عمومی | `MEDIUM` | `NOT_STARTED` | FR-025, FR-030 | P08-T005 | [`3`](./P08-pets/tests/P08-T009-TESTS.md) (TEST-P08-T009-01, TEST-P08-T009-02, TEST-P08-T009-03) |
| [`P08-T010`](./P08-pets/tasks/P08-T010.md) | پیاده‌سازی صفحه فهرست حیوانات ادمین (`ADM-05`) | `HIGH` | `NOT_STARTED` | FR-002, NFR-006 | P08-T004, P04-T004 | [`3`](./P08-pets/tests/P08-T010-TESTS.md) (TEST-P08-T010-01, TEST-P08-T010-02, TEST-P08-T010-03) |
| [`P08-T011`](./P08-pets/tasks/P08-T011.md) | پیاده‌سازی صفحه پروفایل کامل حیوان ادمین (`ADM-06`) | `HIGH` | `NOT_STARTED` | FR-002, FR-025 | P08-T010, P08-T008, P08-T009 | [`3`](./P08-pets/tests/P08-T011-TESTS.md) (TEST-P08-T011-01, TEST-P08-T011-02, TEST-P08-T011-03) |

## P09 — مدیریت پزشکان و اختصاص مشتری (Doctor Management) (`9` تسک | `27` تست)

| شناسه | عنوان تسک | اولویت | وضعیت | نیازمندی‌ها | وابستگی‌ها | تست‌ها |
|---|---|---|---|---|---|---|
| [`P09-T001`](./P09-doctors/tasks/P09-T001.md) | ایجاد Migrationها و مدل‌های `doctors` و `doctor_customer_assignments` | `CRITICAL` | `NOT_STARTED` | FR-006, FR-007 | P05-T001, P04-T007, P07-T001 | [`3`](./P09-doctors/tests/P09-T001-TESTS.md) (TEST-P09-T001-01, TEST-P09-T001-02, TEST-P09-T001-03) |
| [`P09-T002`](./P09-doctors/tasks/P09-T002.md) | پیاده‌سازی سرویس CRUD پزشکان (`DoctorService`) | `CRITICAL` | `NOT_STARTED` | FR-006 | P09-T001, P06-T007 | [`3`](./P09-doctors/tests/P09-T002-TESTS.md) (TEST-P09-T002-01, TEST-P09-T002-02, TEST-P09-T002-03) |
| [`P09-T003`](./P09-doctors/tasks/P09-T003.md) | پیاده‌سازی صفحه فهرست پزشکان (`ADM-08`) | `HIGH` | `NOT_STARTED` | FR-006 | P09-T002, P04-T004 | [`3`](./P09-doctors/tests/P09-T003-TESTS.md) (TEST-P09-T003-01, TEST-P09-T003-02, TEST-P09-T003-03) |
| [`P09-T004`](./P09-doctors/tasks/P09-T004.md) | پیاده‌سازی فرم ایجاد و ویرایش پزشک (`ADM-10`) | `HIGH` | `NOT_STARTED` | FR-006 | P09-T003 | [`3`](./P09-doctors/tests/P09-T004-TESTS.md) (TEST-P09-T004-01, TEST-P09-T004-02, TEST-P09-T004-03) |
| [`P09-T005`](./P09-doctors/tasks/P09-T005.md) | پیاده‌سازی صفحه پروفایل پزشک در پنل ادمین (`ADM-09`) | `HIGH` | `NOT_STARTED` | FR-006 | P09-T004, P09-T006 | [`3`](./P09-doctors/tests/P09-T005-TESTS.md) (TEST-P09-T005-01, TEST-P09-T005-02, TEST-P09-T005-03) |
| [`P09-T006`](./P09-doctors/tasks/P09-T006.md) | پیاده‌سازی سرویس اختصاص و تغییر پزشک به مشتری (`DoctorAssignmentService`) | `CRITICAL` | `NOT_STARTED` | FR-007, FR-005 | P09-T001, P07-T001, P06-T007 | [`3`](./P09-doctors/tests/P09-T006-TESTS.md) (TEST-P09-T006-01, TEST-P09-T006-02, TEST-P09-T006-03) |
| [`P09-T007`](./P09-doctors/tasks/P09-T007.md) | پیاده‌سازی `DoctorAccessService` (مرجع واحد دسترسی پزشک قبلی/جدید/غیراختصاصی) | `CRITICAL` | `NOT_STARTED` | FR-007, FR-029, NFR-001 | P09-T006 | [`3`](./P09-doctors/tests/P09-T007-TESTS.md) (TEST-P09-T007-01, TEST-P09-T007-02, TEST-P09-T007-03) |
| [`P09-T008`](./P09-doctors/tasks/P09-T008.md) | اتصال `DoctorAccessService` به `PetPolicy`، `CustomerPolicy` و `PrivateFilePolicy` | `HIGH` | `NOT_STARTED` | FR-007, FR-030 | P09-T007, P08-T005 | [`3`](./P09-doctors/tests/P09-T008-TESTS.md) (TEST-P09-T008-01, TEST-P09-T008-02, TEST-P09-T008-03) |
| [`P09-T009`](./P09-doctors/tasks/P09-T009.md) | پیاده‌سازی ویرایش پروفایل شخصی پزشک و Endpoint لیست پزشکان مجاز برای رزرو | `MEDIUM` | `NOT_STARTED` | FR-006, FR-007 | P09-T006 | [`3`](./P09-doctors/tests/P09-T009-TESTS.md) (TEST-P09-T009-01, TEST-P09-T009-02, TEST-P09-T009-03) |

## P10 — تقویم شمسی و موتور زمان‌بندی (Calendar & Scheduling) (`11` تسک | `33` تست)

| شناسه | عنوان تسک | اولویت | وضعیت | نیازمندی‌ها | وابستگی‌ها | تست‌ها |
|---|---|---|---|---|---|---|
| [`P10-T001`](./P10-scheduling/tasks/P10-T001.md) | پیاده‌سازی سرویس تقویم شمسی (`JalaliDateService`) و تست مرزهای سال/کبیسه | `CRITICAL` | `NOT_STARTED` | FR-020, NFR-007 | P04-T002, P06-T002 | [`3`](./P10-scheduling/tests/P10-T001-TESTS.md) (TEST-CALENDAR-001, TEST-P10-T001-02, TEST-P10-T001-03) |
| [`P10-T002`](./P10-scheduling/tasks/P10-T002.md) | پیاده‌سازی کامپوننت Date Picker شمسی (`x-jalali-picker`) | `HIGH` | `NOT_STARTED` | FR-020, NFR-008, NFR-014 | P10-T001, P04-T004 | [`3`](./P10-scheduling/tests/P10-T002-TESTS.md) (TEST-P10-T002-01, TEST-P10-T002-02, TEST-P10-T002-03) |
| [`P10-T003`](./P10-scheduling/tasks/P10-T003.md) | ایجاد Migrationها، مدل‌ها و Seeder پایه جداول زمان‌بندی (`TBL-21..24`) | `CRITICAL` | `NOT_STARTED` | FR-010, FR-011 | P09-T001 | [`3`](./P10-scheduling/tests/P10-T003-TESTS.md) (TEST-P10-T003-01, TEST-P10-T003-02, TEST-P10-T003-03) |
| [`P10-T004`](./P10-scheduling/tasks/P10-T004.md) | پیاده‌سازی سرویس ساعات کاری کلینیک (چندشیفته) | `CRITICAL` | `NOT_STARTED` | FR-010 | P10-T003 | [`3`](./P10-scheduling/tests/P10-T004-TESTS.md) (TEST-P10-T004-01, TEST-P10-T004-02, TEST-P10-T004-03) |
| [`P10-T005`](./P10-scheduling/tasks/P10-T005.md) | پیاده‌سازی سرویس تعطیلات (رسمی/اختصاصی/اضطراری) و ساعات ویژه + ایمپورت JSON | `HIGH` | `NOT_STARTED` | FR-010 | P10-T004 | [`3`](./P10-scheduling/tests/P10-T005-TESTS.md) (TEST-P10-T005-01, TEST-P10-T005-02, TEST-P10-T005-03) |
| [`P10-T006`](./P10-scheduling/tasks/P10-T006.md) | پیاده‌سازی صفحه مدیریت ساعات کاری کلینیک، تعطیلات و انواع مراجعه (`ADM-11`) | `HIGH` | `NOT_STARTED` | FR-010 | P10-T005, P04-T004 | [`3`](./P10-scheduling/tests/P10-T006-TESTS.md) (TEST-P10-T006-01, TEST-P10-T006-02, TEST-P10-T006-03) |
| [`P10-T007`](./P10-scheduling/tasks/P10-T007.md) | پیاده‌سازی سرویس شیفت‌های پزشک (با اعتبارسنجی زیرمجموعه کلینیک و استراحت میان‌روز) | `CRITICAL` | `NOT_STARTED` | FR-011 | P10-T004 | [`3`](./P10-scheduling/tests/P10-T007-TESTS.md) (TEST-P10-T007-01, TEST-P10-T007-02, TEST-P10-T007-03) |
| [`P10-T008`](./P10-scheduling/tasks/P10-T008.md) | پیاده‌سازی سرویس مرخصی و استثناهای کاری پزشک | `HIGH` | `NOT_STARTED` | FR-011 | P10-T007 | [`3`](./P10-scheduling/tests/P10-T008-TESTS.md) (TEST-P10-T008-01, TEST-P10-T008-02, TEST-P10-T008-03) |
| [`P10-T009`](./P10-scheduling/tasks/P10-T009.md) | پیاده‌سازی موتور محاسبه زمان‌های آزاد (`AvailabilityEngine`) | `CRITICAL` | `NOT_STARTED` | FR-012 | P10-T005, P10-T008 | [`3`](./P10-scheduling/tests/P10-T009-TESTS.md) (TEST-P10-T009-01, TEST-P10-T009-02, TEST-P10-T009-03) |
| [`P10-T010`](./P10-scheduling/tasks/P10-T010.md) | پیاده‌سازی صفحه برنامه کاری و مرخصی پزشک (`DOC-07`) | `HIGH` | `NOT_STARTED` | FR-011 | P10-T008, P04-T004 | [`3`](./P10-scheduling/tests/P10-T010-TESTS.md) (TEST-P10-T010-01, TEST-P10-T010-02, TEST-P10-T010-03) |
| [`P10-T011`](./P10-scheduling/tasks/P10-T011.md) | پیاده‌سازی کامپوننت تقویم شمسی روز/هفته/ماه (`x-jalali-calendar`) | `HIGH` | `NOT_STARTED` | FR-019, FR-020, NFR-014 | P10-T002, P10-T009 | [`3`](./P10-scheduling/tests/P10-T011-TESTS.md) (TEST-P10-T011-01, TEST-P10-T011-02, TEST-P10-T011-03) |

## P11 — موتور رزرواسیون ضد تداخل (Booking Engine) (`14` تسک | `42` تست)

| شناسه | عنوان تسک | اولویت | وضعیت | نیازمندی‌ها | وابستگی‌ها | تست‌ها |
|---|---|---|---|---|---|---|
| [`P11-T001`](./P11-booking/tasks/P11-T001.md) | ایجاد Migrationها، مدل‌ها و Seeder پایه جداول رزرواسیون (`TBL-25..29`) | `CRITICAL` | `NOT_STARTED` | FR-013, FR-014, FR-015, FR-017 | P08-T001, P09-T001, P10-T003 | [`3`](./P11-booking/tests/P11-T001-TESTS.md) (TEST-P11-T001-01, TEST-P11-T001-02, TEST-P11-T001-03) |
| [`P11-T002`](./P11-booking/tasks/P11-T002.md) | پیاده‌سازی Enum وضعیت‌ها و ماشین وضعیت (`AppointmentStateMachine`) | `CRITICAL` | `NOT_STARTED` | FR-015 | P11-T001 | [`3`](./P11-booking/tests/P11-T002-TESTS.md) (TEST-P11-T002-01, TEST-P11-T002-02, TEST-P11-T002-03) |
| [`P11-T003`](./P11-booking/tasks/P11-T003.md) | پیاده‌سازی منطق تداخل بازه، Buffer و اسنپ‌شات نوبت | `CRITICAL` | `NOT_STARTED` | FR-012, FR-013 | P11-T001, P10-T009 | [`3`](./P11-booking/tests/P11-T003-TESTS.md) (TEST-BOOKING-002, TEST-P11-T003-02, TEST-P11-T003-03) |
| [`P11-T004`](./P11-booking/tasks/P11-T004.md) | پیاده‌سازی `BookingService` با قفل تراکنشی `doctor_booking_locks` (ضد Double Booking) | `CRITICAL` | `NOT_STARTED` | FR-013, FR-014, NFR-005 | P11-T003, P11-T002, P11-T005 | [`3`](./P11-booking/tests/P11-T004-TESTS.md) (TEST-BOOKING-001, TEST-P11-T004-02, TEST-P11-T004-03) |
| [`P11-T005`](./P11-booking/tasks/P11-T005.md) | پیاده‌سازی محدودیت‌های روزانه، هفتگی و فعال رزرو (`BookingLimitService`) | `HIGH` | `NOT_STARTED` | FR-018 | P11-T001, P10-T001, P06-T002 | [`3`](./P11-booking/tests/P11-T005-TESTS.md) (TEST-P11-T005-01, TEST-P11-T005-02, TEST-P11-T005-03) |
| [`P11-T006`](./P11-booking/tasks/P11-T006.md) | پیاده‌سازی محدودیت‌های زمانی (حداقل فاصله، حداکثر افق، مهلت لغو و انقضای `pending`) | `HIGH` | `NOT_STARTED` | FR-018 | P11-T005, P11-T002 | [`3`](./P11-booking/tests/P11-T006-TESTS.md) (TEST-P11-T006-01, TEST-P11-T006-02, TEST-P11-T006-03) |
| [`P11-T007`](./P11-booking/tasks/P11-T007.md) | پیاده‌سازی ثبت نوبت توسط مشتری، پزشک و مدیر (کنترلرها و Policyها) | `CRITICAL` | `NOT_STARTED` | FR-014, FR-029 | P11-T004, P11-T006 | [`3`](./P11-booking/tests/P11-T007-TESTS.md) (TEST-P11-T007-01, TEST-P11-T007-02, TEST-P11-T007-03) |
| [`P11-T008`](./P11-booking/tasks/P11-T008.md) | پیاده‌سازی تأیید، رد، شروع و عدم حضور نوبت (پزشک/مدیر) | `CRITICAL` | `NOT_STARTED` | FR-016, FR-015 | P11-T007 | [`3`](./P11-booking/tests/P11-T008-TESTS.md) (TEST-P11-T008-01, TEST-P11-T008-02, TEST-P11-T008-03) |
| [`P11-T009`](./P11-booking/tasks/P11-T009.md) | پیاده‌سازی لغو نوبت (مشتری/پزشک/مدیر) و آزادسازی ظرفیت | `CRITICAL` | `NOT_STARTED` | FR-016, FR-018 | P11-T008 | [`3`](./P11-booking/tests/P11-T009-TESTS.md) (TEST-P11-T009-01, TEST-P11-T009-02, TEST-P11-T009-03) |
| [`P11-T010`](./P11-booking/tasks/P11-T010.md) | پیاده‌سازی تغییر زمان نوبت (Reschedule) ایمن در برابر هم‌زمانی | `MEDIUM` | `NOT_STARTED` | FR-013, FR-014 | P11-T004 | [`3`](./P11-booking/tests/P11-T010-TESTS.md) (TEST-P11-T010-01, TEST-P11-T010-02, TEST-P11-T010-03) |
| [`P11-T011`](./P11-booking/tasks/P11-T011.md) | پیاده‌سازی موتور تولید تاریخ و پیش‌نمایش رزروهای دوره‌ای شمسی | `HIGH` | `NOT_STARTED` | FR-017, FR-020 | P11-T004, P10-T001 | [`3`](./P11-booking/tests/P11-T011-TESTS.md) (TEST-P11-T011-01, TEST-P11-T011-02, TEST-P11-T011-03) |
| [`P11-T012`](./P11-booking/tasks/P11-T012.md) | پیاده‌سازی ساخت، ویرایش و لغو سری دوره‌ای (تفکیک یادآوری و رزرو قطعی) | `HIGH` | `NOT_STARTED` | FR-017, FR-013 | P11-T011 | [`3`](./P11-booking/tests/P11-T012-TESTS.md) (TEST-P11-T012-01, TEST-P11-T012-02, TEST-P11-T012-03) |
| [`P11-T013`](./P11-booking/tasks/P11-T013.md) | پیاده‌سازی صفحات مدیریت نوبت‌ها و جزئیات نوبت ادمین (`ADM-13`, `ADM-14`) | `HIGH` | `NOT_STARTED` | FR-014, FR-015, FR-016 | P11-T009, P11-T010, P04-T004 | [`3`](./P11-booking/tests/P11-T013-TESTS.md) (TEST-P11-T013-01, TEST-P11-T013-02, TEST-P11-T013-03) |
| [`P11-T014`](./P11-booking/tasks/P11-T014.md) | پیاده‌سازی صفحه مدیریت رزروهای دوره‌ای ادمین (`ADM-15`) | `MEDIUM` | `NOT_STARTED` | FR-017 | P11-T012, P11-T013 | [`3`](./P11-booking/tests/P11-T014-TESTS.md) (TEST-P11-T014-01, TEST-P11-T014-02, TEST-P11-T014-03) |

## P12 — پرونده پزشکی غیرقابل بازنویسی (Medical Records) (`10` تسک | `30` تست)

| شناسه | عنوان تسک | اولویت | وضعیت | نیازمندی‌ها | وابستگی‌ها | تست‌ها |
|---|---|---|---|---|---|---|
| [`P12-T001`](./P12-medical-records/tasks/P12-T001.md) | ایجاد Migrationها و مدل‌های پرونده پزشکی (`TBL-30..35`) | `CRITICAL` | `NOT_STARTED` | FR-003 | P08-T001, P09-T001, P11-T001 | [`3`](./P12-medical-records/tests/P12-T001-TESTS.md) (TEST-P12-T001-01, TEST-P12-T001-02, TEST-P12-T001-03) |
| [`P12-T002`](./P12-medical-records/tasks/P12-T002.md) | پیاده‌سازی Policy پرونده پزشکی و ویزیت (با `FULL` / `SELF_READ_ONLY` / مشتری) | `CRITICAL` | `NOT_STARTED` | FR-003, FR-007, FR-029, NFR-001 | P12-T001, P09-T007 | [`3`](./P12-medical-records/tests/P12-T002-TESTS.md) (TEST-P12-T002-01, TEST-P12-T002-02, TEST-P12-T002-03) |
| [`P12-T003`](./P12-medical-records/tasks/P12-T003.md) | پیاده‌سازی سرویس ثبت ورودی‌های پرونده پزشکی (Append-Only) | `HIGH` | `NOT_STARTED` | FR-003 | P12-T002, P06-T007 | [`3`](./P12-medical-records/tests/P12-T003-TESTS.md) (TEST-P12-T003-01, TEST-P12-T003-02, TEST-P12-T003-03) |
| [`P12-T004`](./P12-medical-records/tasks/P12-T004.md) | پیاده‌سازی مدیریت بیماری‌ها (`pet_diseases`) با وضعیت و شدت | `HIGH` | `NOT_STARTED` | FR-003 | P12-T002 | [`3`](./P12-medical-records/tests/P12-T004-TESTS.md) (TEST-P12-T004-01, TEST-P12-T004-02, TEST-P12-T004-03) |
| [`P12-T005`](./P12-medical-records/tasks/P12-T005.md) | پیاده‌سازی مدیریت حساسیت‌ها (`pet_allergies`) و هشدار بالینی | `HIGH` | `NOT_STARTED` | FR-003 | P12-T002 | [`3`](./P12-medical-records/tests/P12-T005-TESTS.md) (TEST-P12-T005-01, TEST-P12-T005-02, TEST-P12-T005-03) |
| [`P12-T006`](./P12-medical-records/tasks/P12-T006.md) | پیاده‌سازی مدیریت واکسیناسیون (`vaccination_records`) | `HIGH` | `NOT_STARTED` | FR-003 | P12-T002 | [`3`](./P12-medical-records/tests/P12-T006-TESTS.md) (TEST-P12-T006-01, TEST-P12-T006-02, TEST-P12-T006-03) |
| [`P12-T007`](./P12-medical-records/tasks/P12-T007.md) | پیاده‌سازی `VisitCompletionService` (تکمیل اتمیک ویزیت و تغییر به `Visited`) | `CRITICAL` | `NOT_STARTED` | FR-003, FR-023, FR-015, FR-016 | P12-T003, P12-T004, P12-T005, P12-T006, P08-T006, P11-T008 | [`3`](./P12-medical-records/tests/P12-T007-TESTS.md) (TEST-PET-002, TEST-P12-T007-02, TEST-P12-T007-03) |
| [`P12-T008`](./P12-medical-records/tasks/P12-T008.md) | پیاده‌سازی اصلاح کنترل‌شده ویزیت (Amendment) با دلیل و ممیزی | `HIGH` | `NOT_STARTED` | FR-003, FR-005 | P12-T007 | [`3`](./P12-medical-records/tests/P12-T008-TESTS.md) (TEST-P12-T008-01, TEST-P12-T008-02, TEST-P12-T008-03) |
| [`P12-T009`](./P12-medical-records/tasks/P12-T009.md) | پیاده‌سازی پیوست مدارک پزشکی و تاریخچه یکپارچه (`MedicalTimelineService`) | `MEDIUM` | `NOT_STARTED` | FR-003, FR-030 | P12-T007, P08-T009 | [`3`](./P12-medical-records/tests/P12-T009-TESTS.md) (TEST-P12-T009-01, TEST-P12-T009-02, TEST-P12-T009-03) |
| [`P12-T010`](./P12-medical-records/tasks/P12-T010.md) | اتصال نمای کامل پرونده پزشکی و واکسیناسیون در `ADM-06` | `MEDIUM` | `NOT_STARTED` | FR-003 | P12-T009, P08-T011 | [`3`](./P12-medical-records/tests/P12-T010-TESTS.md) (TEST-P12-T010-01, TEST-P12-T010-02, TEST-P12-T010-03) |

## P13 — پنل اختصاصی پزشک (Doctor Panel) (`9` تسک | `27` تست)

| شناسه | عنوان تسک | اولویت | وضعیت | نیازمندی‌ها | وابستگی‌ها | تست‌ها |
|---|---|---|---|---|---|---|
| [`P13-T001`](./P13-doctor-panel/tasks/P13-T001.md) | پیاده‌سازی داشبورد پزشک (`DOC-01`) و منوی سایدبار پزشک | `HIGH` | `NOT_STARTED` | FR-006, FR-016 | P11-T008, P12-T007, P04-T004 | [`3`](./P13-doctor-panel/tests/P13-T001-TESTS.md) (TEST-P13-T001-01, TEST-P13-T001-02, TEST-P13-T001-03) |
| [`P13-T002`](./P13-doctor-panel/tasks/P13-T002.md) | پیاده‌سازی تقویم اختصاصی پزشک (`DOC-02`) و ثبت نوبت از داخل تقویم | `HIGH` | `NOT_STARTED` | FR-019, FR-020 | P10-T011, P11-T007, P13-T001 | [`3`](./P13-doctor-panel/tests/P13-T002-TESTS.md) (TEST-P13-T002-01, TEST-P13-T002-02, TEST-P13-T002-03) |
| [`P13-T003`](./P13-doctor-panel/tasks/P13-T003.md) | پیاده‌سازی صفحه مدیریت نوبت‌های پزشک (`DOC-03`) | `HIGH` | `NOT_STARTED` | FR-016, FR-014 | P11-T009, P13-T001 | [`3`](./P13-doctor-panel/tests/P13-T003-TESTS.md) (TEST-P13-T003-01, TEST-P13-T003-02, TEST-P13-T003-03) |
| [`P13-T004`](./P13-doctor-panel/tasks/P13-T004.md) | پیاده‌سازی صفحه جزئیات نوبت و فرم ثبت ویزیت (`DOC-04`) | `CRITICAL` | `NOT_STARTED` | FR-003, FR-016, FR-023 | P12-T007, P13-T003 | [`3`](./P13-doctor-panel/tests/P13-T004-TESTS.md) (TEST-P13-T004-01, TEST-P13-T004-02, TEST-P13-T004-03) |
| [`P13-T005`](./P13-doctor-panel/tasks/P13-T005.md) | پیاده‌سازی صفحه مشتریان اختصاص‌یافته به پزشک (`DOC-05`) | `MEDIUM` | `NOT_STARTED` | FR-006, FR-007 | P09-T006, P13-T001 | [`3`](./P13-doctor-panel/tests/P13-T005-TESTS.md) (TEST-P13-T005-01, TEST-P13-T005-02, TEST-P13-T005-03) |
| [`P13-T006`](./P13-doctor-panel/tasks/P13-T006.md) | پیاده‌سازی صفحه پرونده پزشکی حیوان در پنل پزشک (`DOC-06`) | `HIGH` | `NOT_STARTED` | FR-003, FR-007 | P12-T010, P13-T001 | [`3`](./P13-doctor-panel/tests/P13-T006-TESTS.md) (TEST-P13-T006-01, TEST-P13-T006-02, TEST-P13-T006-03) |
| [`P13-T007`](./P13-doctor-panel/tasks/P13-T007.md) | تکمیل اتصال و تست صفحه برنامه کاری پزشک (`DOC-07`) در ناوبری پنل | `MEDIUM` | `NOT_STARTED` | FR-011 | P10-T010, P13-T001 | [`3`](./P13-doctor-panel/tests/P13-T007-TESTS.md) (TEST-P13-T007-01, TEST-P13-T007-02, TEST-P13-T007-03) |
| [`P13-T008`](./P13-doctor-panel/tasks/P13-T008.md) | پیاده‌سازی صفحه رزروهای دوره‌ای پزشک (`DOC-08`) | `MEDIUM` | `NOT_STARTED` | FR-017 | P11-T012, P13-T001 | [`3`](./P13-doctor-panel/tests/P13-T008-TESTS.md) (TEST-P13-T008-01, TEST-P13-T008-02, TEST-P13-T008-03) |
| [`P13-T009`](./P13-doctor-panel/tasks/P13-T009.md) | پیاده‌سازی گزارش عملکرد اختصاصی و اعلان‌های پزشک (`DOC-09`) | `MEDIUM` | `NOT_STARTED` | FR-006, FR-031 | P13-T001, P04-T008 | [`3`](./P13-doctor-panel/tests/P13-T009-TESTS.md) (TEST-P13-T009-01, TEST-P13-T009-02, TEST-P13-T009-03) |

## P14 — پنل اختصاصی مشتری (Customer Panel) (`9` تسک | `27` تست)

| شناسه | عنوان تسک | اولویت | وضعیت | نیازمندی‌ها | وابستگی‌ها | تست‌ها |
|---|---|---|---|---|---|---|
| [`P14-T001`](./P14-customer-panel/tasks/P14-T001.md) | پیاده‌سازی داشبورد مشتری ۱۱مؤلفه‌ای (`CUS-01`) و سایدبار مشتری | `HIGH` | `NOT_STARTED` | FR-021, FR-031 | P08-T006, P09-T006, P11-T007, P12-T007, P04-T004 | [`3`](./P14-customer-panel/tests/P14-T001-TESTS.md) (TEST-P14-T001-01, TEST-P14-T001-02, TEST-P14-T001-03) |
| [`P14-T002`](./P14-customer-panel/tasks/P14-T002.md) | پیاده‌سازی صفحه کارت‌محور «حیوانات من» (`CUS-02`) با تمایز چندبعدی | `HIGH` | `NOT_STARTED` | FR-022, FR-023, NFR-008, NFR-009 | P08-T006, P14-T001 | [`3`](./P14-customer-panel/tests/P14-T002-TESTS.md) (TEST-P14-T002-01, TEST-P14-T002-02, TEST-P14-T002-03) |
| [`P14-T003`](./P14-customer-panel/tasks/P14-T003.md) | پیاده‌سازی Modal حرفه‌ای افزودن حیوان (`FR-024`) با پیش‌نمایش و نژاد وابسته | `HIGH` | `NOT_STARTED` | FR-024, FR-023 | P14-T002, P08-T002, P10-T002 | [`3`](./P14-customer-panel/tests/P14-T003-TESTS.md) (TEST-P14-T003-01, TEST-P14-T003-02, TEST-P14-T003-03) |
| [`P14-T004`](./P14-customer-panel/tasks/P14-T004.md) | پیاده‌سازی پروفایل حیوان، شناسنامه، بیمه و سوابق مجاز مشتری (`CUS-03`) | `HIGH` | `NOT_STARTED` | FR-002, FR-025, FR-003 | P14-T002, P08-T008, P08-T009, P12-T009 | [`3`](./P14-customer-panel/tests/P14-T004-TESTS.md) (TEST-P14-T004-01, TEST-P14-T004-02, TEST-P14-T004-03) |
| [`P14-T005`](./P14-customer-panel/tasks/P14-T005.md) | پیاده‌سازی صفحه رزرو نوبت مشتری (`CUS-04`) و Endpoint اسلات آزاد | `CRITICAL` | `NOT_STARTED` | FR-012, FR-013, FR-014, FR-018 | P10-T009, P11-T007, P09-T009, P14-T001 | [`3`](./P14-customer-panel/tests/P14-T005-TESTS.md) (TEST-P14-T005-01, TEST-P14-T005-02, TEST-P14-T005-03) |
| [`P14-T006`](./P14-customer-panel/tasks/P14-T006.md) | پیاده‌سازی صفحه نوبت‌های من و مراجعات دوره‌ای (`CUS-05`) | `HIGH` | `NOT_STARTED` | FR-014, FR-017 | P14-T005, P11-T012 | [`3`](./P14-customer-panel/tests/P14-T006-TESTS.md) (TEST-P14-T006-01, TEST-P14-T006-02, TEST-P14-T006-03) |
| [`P14-T007`](./P14-customer-panel/tasks/P14-T007.md) | پیاده‌سازی جزئیات و لغو نوبت مشتری (`CUS-06`) | `HIGH` | `NOT_STARTED` | FR-016, FR-018 | P14-T006, P11-T009 | [`3`](./P14-customer-panel/tests/P14-T007-TESTS.md) (TEST-P14-T007-01, TEST-P14-T007-02, TEST-P14-T007-03) |
| [`P14-T008`](./P14-customer-panel/tasks/P14-T008.md) | پیاده‌سازی صفحه تاریخچه مراجعات/واکسن (`CUS-07`) و پروفایل مشتری (`CUS-08`) | `MEDIUM` | `NOT_STARTED` | FR-001, FR-003, FR-007, FR-031 | P14-T004 | [`3`](./P14-customer-panel/tests/P14-T008-TESTS.md) (TEST-P14-T008-01, TEST-P14-T008-02, TEST-P14-T008-03) |
| [`P14-T009`](./P14-customer-panel/tasks/P14-T009.md) | تست یکپارچه واکنش‌گرایی، RTL و دسترسی پنل مشتری (Playwright) | `MEDIUM` | `NOT_STARTED` | NFR-007, NFR-008, NFR-009, NFR-014 | P14-T007, P14-T008 | [`3`](./P14-customer-panel/tests/P14-T009-TESTS.md) (TEST-P14-T009-01, TEST-P14-T009-02, TEST-P14-T009-03) |

## P15 — داشبورد مدیریت و تقویم تجمیعی (Admin Dashboard) (`8` تسک | `24` تست)

| شناسه | عنوان تسک | اولویت | وضعیت | نیازمندی‌ها | وابستگی‌ها | تست‌ها |
|---|---|---|---|---|---|---|
| [`P15-T001`](./P15-admin-dashboard/tasks/P15-T001.md) | پیاده‌سازی سرویس شاخص‌های کلان داشبورد (`AdminDashboardService` — ۱ تا ۱۳) | `HIGH` | `NOT_STARTED` | FR-004 | P10-T001, P11-T001, P12-T001 | [`3`](./P15-admin-dashboard/tests/P15-T001-TESTS.md) (TEST-P15-T001-01, TEST-P15-T001-02, TEST-P15-T001-03) |
| [`P15-T002`](./P15-admin-dashboard/tasks/P15-T002.md) | پیاده‌سازی کوئری‌های رتبه‌بندی و عملکرد پزشکان (شاخص‌های ۱۴ تا ۱۷) | `HIGH` | `NOT_STARTED` | FR-004, FR-006 | P15-T001 | [`3`](./P15-admin-dashboard/tests/P15-T002-TESTS.md) (TEST-P15-T002-01, TEST-P15-T002-02, TEST-P15-T002-03) |
| [`P15-T003`](./P15-admin-dashboard/tasks/P15-T003.md) | پیاده‌سازی سری زمانی نمودار روند مراجعات (شاخص ۱۸ — رزرو vs مراجعه) | `MEDIUM` | `NOT_STARTED` | FR-004, FR-020 | P15-T001 | [`3`](./P15-admin-dashboard/tests/P15-T003-TESTS.md) (TEST-P15-T003-01, TEST-P15-T003-02, TEST-P15-T003-03) |
| [`P15-T004`](./P15-admin-dashboard/tasks/P15-T004.md) | پیاده‌سازی صفحه داشبورد مدیریت (`ADM-01`) با Chart.js و فیلتر زمانی | `HIGH` | `NOT_STARTED` | FR-004, NFR-009 | P15-T002, P15-T003, P06-T009, P04-T004 | [`3`](./P15-admin-dashboard/tests/P15-T004-TESTS.md) (TEST-P15-T004-01, TEST-P15-T004-02, TEST-P15-T004-03) |
| [`P15-T005`](./P15-admin-dashboard/tasks/P15-T005.md) | پیاده‌سازی تقویم تجمیعی و تفکیکی پزشکان در پنل ادمین (`ADM-12`) | `HIGH` | `NOT_STARTED` | FR-019, FR-020 | P10-T011, P11-T007, P15-T004 | [`3`](./P15-admin-dashboard/tests/P15-T005-TESTS.md) (TEST-P15-T005-01, TEST-P15-T005-02, TEST-P15-T005-03) |
| [`P15-T006`](./P15-admin-dashboard/tasks/P15-T006.md) | پیاده‌سازی جست‌وجوی سریع سراسری (Global Search) در هدر ادمین | `LOW` | `NOT_STARTED` | FR-001, FR-002, FR-014 | P15-T004 | [`3`](./P15-admin-dashboard/tests/P15-T006-TESTS.md) (TEST-P15-T006-01, TEST-P15-T006-02, TEST-P15-T006-03) |
| [`P15-T007`](./P15-admin-dashboard/tasks/P15-T007.md) | پیاده‌سازی نمایشگر سلامت سامانه و هشدارهای مدیریتی در داشبورد | `MEDIUM` | `NOT_STARTED` | FR-004, FR-027, FR-025 | P15-T004 | [`3`](./P15-admin-dashboard/tests/P15-T007-TESTS.md) (TEST-P15-T007-01, TEST-P15-T007-02, TEST-P15-T007-03) |
| [`P15-T008`](./P15-admin-dashboard/tasks/P15-T008.md) | اتصال عملکرد واقعی و نوبت‌ها در تب‌های `ADM-09` (پروفایل پزشک) | `LOW` | `NOT_STARTED` | FR-006, FR-004 | P15-T002, P09-T005 | [`3`](./P15-admin-dashboard/tests/P15-T008-TESTS.md) (TEST-P15-T008-01, TEST-P15-T008-02, TEST-P15-T008-03) |

## P16 — مانیتورینگ، لاگ‌ها و ممیزی (Monitoring & Audit) (`8` تسک | `24` تست)

| شناسه | عنوان تسک | اولویت | وضعیت | نیازمندی‌ها | وابستگی‌ها | تست‌ها |
|---|---|---|---|---|---|---|
| [`P16-T001`](./P16-monitoring/tasks/P16-T001.md) | پیاده‌سازی سرویس کوئری و ۱۱ فیلتر ترکیبی `activity_logs` | `HIGH` | `NOT_STARTED` | FR-005, NFR-006 | P06-T006, P10-T001 | [`3`](./P16-monitoring/tests/P16-T001-TESTS.md) (TEST-P16-T001-01, TEST-P16-T001-02, TEST-P16-T001-03) |
| [`P16-T002`](./P16-monitoring/tasks/P16-T002.md) | پیاده‌سازی سرویس کوئری `audit_logs` و محاسبه Diff خوانای قبل/بعد | `HIGH` | `NOT_STARTED` | FR-005 | P06-T006 | [`3`](./P16-monitoring/tests/P16-T002-TESTS.md) (TEST-P16-T002-01, TEST-P16-T002-02, TEST-P16-T002-03) |
| [`P16-T003`](./P16-monitoring/tasks/P16-T003.md) | پیاده‌سازی سرویس روند فعالیت مجزای پزشکان و مشتریان | `MEDIUM` | `NOT_STARTED` | FR-005 | P16-T001 | [`3`](./P16-monitoring/tests/P16-T003-TESTS.md) (TEST-P16-T003-01, TEST-P16-T003-02, TEST-P16-T003-03) |
| [`P16-T004`](./P16-monitoring/tasks/P16-T004.md) | پیاده‌سازی صفحه مانیتورینگ ۴تبه (`ADM-17`) و Drawer جزئیات/Diff | `HIGH` | `NOT_STARTED` | FR-005, NFR-009 | P16-T001, P16-T002, P16-T003, P04-T004 | [`3`](./P16-monitoring/tests/P16-T004-TESTS.md) (TEST-P16-T004-01, TEST-P16-T004-02, TEST-P16-T004-03) |
| [`P16-T005`](./P16-monitoring/tasks/P16-T005.md) | پیاده‌سازی دستور پاک‌سازی و آرشیو خودکار لاگ‌ها (`petyar:prune-logs`) | `HIGH` | `NOT_STARTED` | FR-005, NFR-012 | P16-T001, P06-T009 | [`3`](./P16-monitoring/tests/P16-T005-TESTS.md) (TEST-P16-T005-01, TEST-P16-T005-02, TEST-P16-T005-03) |
| [`P16-T006`](./P16-monitoring/tasks/P16-T006.md) | تکمیل اتصال لاگ‌گذاری تمام ماژول‌های `P07` تا `P12` و تست ممیزی پوشش | `HIGH` | `NOT_STARTED` | FR-005, NFR-012 | P06-T007, P07-T005, P08-T009, P09-T006, P11-T012, P12-T008 | [`3`](./P16-monitoring/tests/P16-T006-TESTS.md) (TEST-P16-T006-01, TEST-P16-T006-02, TEST-P16-T006-03) |
| [`P16-T007`](./P16-monitoring/tasks/P16-T007.md) | پیاده‌سازی پاک‌سازی دوره‌ای `login_attempts`، نشست‌های منقضی و اعلان‌های قدیمی | `LOW` | `NOT_STARTED` | FR-005, FR-028 | P16-T005 | [`3`](./P16-monitoring/tests/P16-T007-TESTS.md) (TEST-P16-T007-01, TEST-P16-T007-02, TEST-P16-T007-03) |
| [`P16-T008`](./P16-monitoring/tasks/P16-T008.md) | پیاده‌سازی مشاهده لاگ خطای سیستمی و دکمه کپی `correlation_id` | `LOW` | `NOT_STARTED` | FR-005 | P16-T004 | [`3`](./P16-monitoring/tests/P16-T008-TESTS.md) (TEST-P16-T008-01, TEST-P16-T008-02, TEST-P16-T008-03) |

## P17 — موتور گزارش‌گیری و خروجی‌ها (Reporting Engine) (`10` تسک | `30` تست)

| شناسه | عنوان تسک | اولویت | وضعیت | نیازمندی‌ها | وابستگی‌ها | تست‌ها |
|---|---|---|---|---|---|---|
| [`P17-T001`](./P17-reporting/tasks/P17-T001.md) | پیاده‌سازی معماری پایه موتور گزارش‌گیری (`ReportRegistry`, `ReportContract`) | `HIGH` | `NOT_STARTED` | FR-026 | P15-T001 | [`3`](./P17-reporting/tests/P17-T001-TESTS.md) (TEST-P17-T001-01, TEST-P17-T001-02, TEST-P17-T001-03) |
| [`P17-T002`](./P17-reporting/tasks/P17-T002.md) | پیاده‌سازی گزارش‌های `RPT-01` تا `RPT-07` (مشتریان، حیوانات، مراجعات، روزانه/هفتگی/ماهانه/سالانه) | `HIGH` | `NOT_STARTED` | FR-026 | P17-T001 | [`3`](./P17-reporting/tests/P17-T002-TESTS.md) (TEST-P17-T002-01, TEST-P17-T002-02, TEST-P17-T002-03) |
| [`P17-T003`](./P17-reporting/tasks/P17-T003.md) | پیاده‌سازی گزارش‌های `RPT-08` تا `RPT-12` (پزشکان، عملکرد، رزروها، لغوها، عدم حضور) | `HIGH` | `NOT_STARTED` | FR-026 | P17-T001, P15-T002 | [`3`](./P17-reporting/tests/P17-T003-TESTS.md) (TEST-P17-T003-01, TEST-P17-T003-02, TEST-P17-T003-03) |
| [`P17-T004`](./P17-reporting/tasks/P17-T004.md) | پیاده‌سازی گزارش‌های `RPT-13` تا `RPT-17` (بیماری‌ها، نوع حیوان، بیمه، فعالیت، بکاپ) | `HIGH` | `NOT_STARTED` | FR-026, FR-025 | P17-T001, P12-T004, P08-T009 | [`3`](./P17-reporting/tests/P17-T004-TESTS.md) (TEST-P17-T004-01, TEST-P17-T004-02, TEST-P17-T004-03) |
| [`P17-T005`](./P17-reporting/tasks/P17-T005.md) | پیاده‌سازی خروجی CSV سازگار با فارسی (UTF-8 BOM + ضد Formula Injection) | `HIGH` | `NOT_STARTED` | FR-026, NFR-002 | P17-T001 | [`3`](./P17-reporting/tests/P17-T005-TESTS.md) (TEST-P17-T005-01, TEST-P17-T005-02, TEST-P17-T005-03) |
| [`P17-T006`](./P17-reporting/tasks/P17-T006.md) | پیاده‌سازی خروجی Excel (XLSX) جریانی با `OpenSpout` | `MEDIUM` | `NOT_STARTED` | FR-026, NFR-006 | P17-T001 | [`3`](./P17-reporting/tests/P17-T006-TESTS.md) (TEST-P17-T006-01, TEST-P17-T006-02, TEST-P17-T006-03) |
| [`P17-T007`](./P17-reporting/tasks/P17-T007.md) | پیاده‌سازی خروجی PDF فارسی/RTL با `mPDF`، `Vazirmatn` و سربرگ White Label | `HIGH` | `NOT_STARTED` | FR-026, FR-009, NFR-007 | P17-T001, P06-T003 | [`3`](./P17-reporting/tests/P17-T007-TESTS.md) (TEST-P17-T007-01, TEST-P17-T007-02, TEST-P17-T007-03) |
| [`P17-T008`](./P17-reporting/tasks/P17-T008.md) | پیاده‌سازی نسخه مناسب چاپ (`layouts/print`) | `MEDIUM` | `NOT_STARTED` | FR-026, FR-009 | P17-T001, P06-T003 | [`3`](./P17-reporting/tests/P17-T008-TESTS.md) (TEST-P17-T008-01, TEST-P17-T008-02, TEST-P17-T008-03) |
| [`P17-T009`](./P17-reporting/tasks/P17-T009.md) | پیاده‌سازی صفحه مرکز گزارش‌گیری (`ADM-16`) | `HIGH` | `NOT_STARTED` | FR-026, NFR-009 | P17-T002, P17-T003, P17-T004, P17-T005, P17-T006, P17-T007, P17-T008 | [`3`](./P17-reporting/tests/P17-T009-TESTS.md) (TEST-P17-T009-01, TEST-P17-T009-02, TEST-P17-T009-03) |
| [`P17-T010`](./P17-reporting/tasks/P17-T010.md) | پیاده‌سازی دستور Cron یادآور بیمه‌های نزدیک به انقضا | `MEDIUM` | `NOT_STARTED` | FR-025, FR-031 | P17-T004, P06-T009 | [`3`](./P17-reporting/tests/P17-T010-TESTS.md) (TEST-P17-T010-01, TEST-P17-T010-02, TEST-P17-T010-03) |

## P18 — پشتیبان‌گیری خودکار، رمزنگاری و پیام‌رسان‌ها (Backup & Integrations) (`11` تسک | `33` تست)

| شناسه | عنوان تسک | اولویت | وضعیت | نیازمندی‌ها | وابستگی‌ها | تست‌ها |
|---|---|---|---|---|---|---|
| [`P18-T001`](./P18-backup/tasks/P18-T001.md) | ایجاد Migrationها و مدل‌های `backup_records` و `backup_deliveries` | `CRITICAL` | `NOT_STARTED` | FR-027 | P05-T001 | [`3`](./P18-backup/tests/P18-T001-TESTS.md) (TEST-P18-T001-01, TEST-P18-T001-02, TEST-P18-T001-03) |
| [`P18-T002`](./P18-backup/tasks/P18-T002.md) | پیاده‌سازی موتور بکاپ دیتابیس Pure-PHP (`PurePhpSqlDumper`) | `CRITICAL` | `NOT_STARTED` | FR-027, NFR-004 | P18-T001 | [`3`](./P18-backup/tests/P18-T002-TESTS.md) (TEST-P18-T002-01, TEST-P18-T002-02, TEST-P18-T002-03) |
| [`P18-T003`](./P18-backup/tasks/P18-T003.md) | پیاده‌سازی `BackupArchiveBuilder` (ZIP + `manifest.json` + انتخاب اجزا) | `CRITICAL` | `NOT_STARTED` | FR-027 | P18-T002 | [`3`](./P18-backup/tests/P18-T003-TESTS.md) (TEST-P18-T003-01, TEST-P18-T003-02, TEST-P18-T003-03) |
| [`P18-T004`](./P18-backup/tasks/P18-T004.md) | پیاده‌سازی رمزنگاری و رمزگشایی قطعه‌ای `AES-256-GCM` (`AesGcmFileEncryptor`) | `CRITICAL` | `NOT_STARTED` | FR-027, NFR-003 | P18-T003 | [`3`](./P18-backup/tests/P18-T004-TESTS.md) (TEST-P18-T004-01, TEST-P18-T004-02, TEST-P18-T004-03) |
| [`P18-T005`](./P18-backup/tasks/P18-T005.md) | پیاده‌سازی `BackupService` (دستی/خودکار) و سیاست نگهداری (`BackupRetentionService`) | `HIGH` | `NOT_STARTED` | FR-027, FR-005 | P18-T004, P06-T007 | [`3`](./P18-backup/tests/P18-T005-TESTS.md) (TEST-P18-T005-01, TEST-P18-T005-02, TEST-P18-T005-03) |
| [`P18-T006`](./P18-backup/tasks/P18-T006.md) | پیاده‌سازی دستور زمان‌بندی بکاپ خودکار (`petyar:backup-scheduled`) | `HIGH` | `NOT_STARTED` | FR-027 | P18-T005, P06-T009 | [`3`](./P18-backup/tests/P18-T006-TESTS.md) (TEST-P18-T006-01, TEST-P18-T006-02, TEST-P18-T006-03) |
| [`P18-T007`](./P18-backup/tasks/P18-T007.md) | پیاده‌سازی کلاینت Telegram Bot و Bale Bot و تست اتصال | `HIGH` | `NOT_STARTED` | FR-027, NFR-003 | P18-T005 | [`3`](./P18-backup/tests/P18-T007-TESTS.md) (TEST-P18-T007-01, TEST-P18-T007-02, TEST-P18-T007-03) |
| [`P18-T008`](./P18-backup/tasks/P18-T008.md) | پیاده‌سازی سرویس بازیابی ایمن (`RestoreService`) با Pre-Restore Snapshot | `CRITICAL` | `NOT_STARTED` | FR-027, NFR-010 | P18-T004, P18-T005 | [`3`](./P18-backup/tests/P18-T008-TESTS.md) (TEST-P18-T008-01, TEST-P18-T008-02, TEST-P18-T008-03) |
| [`P18-T009`](./P18-backup/tasks/P18-T009.md) | پیاده‌سازی کنترلر و صفحه مدیریت پشتیبان‌گیری (`ADM-19`) | `HIGH` | `NOT_STARTED` | FR-027, NFR-009 | P18-T006, P18-T007, P18-T008, P04-T004 | [`3`](./P18-backup/tests/P18-T009-TESTS.md) (TEST-P18-T009-01, TEST-P18-T009-02, TEST-P18-T009-03) |
| [`P18-T010`](./P18-backup/tasks/P18-T010.md) | پیاده‌سازی آپلود و بازیابی فایل بکاپ خارجی (آرشیو دانلودشده قبلی) | `MEDIUM` | `NOT_STARTED` | FR-027 | P18-T009 | [`3`](./P18-backup/tests/P18-T010-TESTS.md) (TEST-P18-T010-01, TEST-P18-T010-02, TEST-P18-T010-03) |
| [`P18-T011`](./P18-backup/tasks/P18-T011.md) | ممیزی امنیتی کامل ماژول بکاپ و پیام‌رسان‌ها | `HIGH` | `NOT_STARTED` | FR-027, NFR-003 | P18-T010 | [`3`](./P18-backup/tests/P18-T011-TESTS.md) (TEST-P18-T011-01, TEST-P18-T011-02, TEST-P18-T011-03) |

## P19 — تضمین کیفیت نهایی و بهینه‌سازی (Final QA & Optimization) (`10` تسک | `30` تست)

| شناسه | عنوان تسک | اولویت | وضعیت | نیازمندی‌ها | وابستگی‌ها | تست‌ها |
|---|---|---|---|---|---|---|
| [`P19-T001`](./P19-final-qa/tasks/P19-T001.md) | تست یکپارچگی End-to-End چرخه کامل کلینیک | `CRITICAL` | `NOT_STARTED` | NFR-005, NFR-007 | P13-T009, P14-T009, P15-T008, P16-T008, P17-T010, P18-T011 | [`3`](./P19-final-qa/tests/P19-T001-TESTS.md) (TEST-P19-T001-01, TEST-P19-T001-02, TEST-P19-T001-03) |
| [`P19-T002`](./P19-final-qa/tasks/P19-T002.md) | تست استرس هم‌زمانی رزرو و سقف حیوان ویزیت‌نشده (MySQL InnoDB) | `CRITICAL` | `NOT_STARTED` | NFR-005 | P19-T001 | [`3`](./P19-final-qa/tests/P19-T002-TESTS.md) (TEST-P19-T002-01, TEST-P19-T002-02, TEST-P19-T002-03) |
| [`P19-T003`](./P19-final-qa/tasks/P19-T003.md) | ممیزی کامل امنیت، OWASP و ماتریس دسترسی‌ها (IDOR / Default-Deny) | `CRITICAL` | `NOT_STARTED` | NFR-001, NFR-002, NFR-003 | P19-T001 | [`3`](./P19-final-qa/tests/P19-T003-TESTS.md) (TEST-P19-T003-01, TEST-P19-T003-02, TEST-P19-T003-03) |
| [`P19-T004`](./P19-final-qa/tasks/P19-T004.md) | تست جامع تقویم شمسی و منطقه زمانی (سال‌های ۱۳۰۰ تا ۱۴۵۰) | `HIGH` | `NOT_STARTED` | NFR-007 | P19-T001 | [`3`](./P19-final-qa/tests/P19-T004-TESTS.md) (TEST-P19-T004-01, TEST-P19-T004-02, TEST-P19-T004-03) |
| [`P19-T005`](./P19-final-qa/tasks/P19-T005.md) | تست UI، واکنش‌گرایی، RTL، دسترس‌پذیری و نبود CDN در کل ۴۱ صفحه | `HIGH` | `NOT_STARTED` | NFR-008, NFR-009, NFR-013, NFR-014 | P19-T001 | [`3`](./P19-final-qa/tests/P19-T005-TESTS.md) (TEST-P19-T005-01, TEST-P19-T005-02, TEST-P19-T005-03) |
| [`P19-T006`](./P19-final-qa/tasks/P19-T006.md) | تست عملکرد و مقیاس (دیتاست ۲۰٬۰۰۰ نوبت و ۱۰۰٬۰۰۰ لاگ) | `HIGH` | `NOT_STARTED` | NFR-006 | P19-T001 | [`3`](./P19-final-qa/tests/P19-T006-TESTS.md) (TEST-P19-T006-01, TEST-P19-T006-02, TEST-P19-T006-03) |
| [`P19-T007`](./P19-final-qa/tasks/P19-T007.md) | بهینه‌سازی دیتابیس و بررسی `EXPLAIN` ۱۰ کوئری سنگین | `HIGH` | `NOT_STARTED` | NFR-006 | P19-T006 | [`3`](./P19-final-qa/tests/P19-T007-TESTS.md) (TEST-P19-T007-01, TEST-P19-T007-02, TEST-P19-T007-03) |
| [`P19-T008`](./P19-final-qa/tasks/P19-T008.md) | تست کامل بکاپ، رمزنگاری و بازیابی روی دیتاست بزرگ | `CRITICAL` | `NOT_STARTED` | NFR-010, FR-027 | P19-T006 | [`3`](./P19-final-qa/tests/P19-T008-TESTS.md) (TEST-P19-T008-01, TEST-P19-T008-02, TEST-P19-T008-03) |
| [`P19-T009`](./P19-final-qa/tasks/P19-T009.md) | تست بازگشتی کامل و تحلیل استاتیک کیفیت کد (Pint + PHPStan) | `HIGH` | `NOT_STARTED` | NFR-011 | P19-T002, P19-T003, P19-T004, P19-T005, P19-T007, P19-T008 | [`3`](./P19-final-qa/tests/P19-T009-TESTS.md) (TEST-P19-T009-01, TEST-P19-T009-02, TEST-P19-T009-03) |
| [`P19-T010`](./P19-final-qa/tasks/P19-T010.md) | رفع تمام مشکلات یافت‌شده، بازآزمایی و نگارش `FINAL_QA_REPORT.md` | `CRITICAL` | `NOT_STARTED` | NFR-011, NFR-012 | P19-T009 | [`3`](./P19-final-qa/tests/P19-T010-TESTS.md) (TEST-P19-T010-01, TEST-P19-T010-02, TEST-P19-T010-03) |

## P20 — نصب‌کننده تحت وب و انتشار نهایی (Installer & Production Release) (`10` تسک | `30` تست)

| شناسه | عنوان تسک | اولویت | وضعیت | نیازمندی‌ها | وابستگی‌ها | تست‌ها |
|---|---|---|---|---|---|---|
| [`P20-T001`](./P20-release/tasks/P20-T001.md) | پیاده‌سازی گام ۱ و ۲ Web Installer (خوشامد + توکن نصب + بررسی محیط) | `CRITICAL` | `NOT_STARTED` | FR-032, NFR-004 | P19-T010, P04-T009 | [`3`](./P20-release/tests/P20-T001-TESTS.md) (TEST-P20-T001-01, TEST-P20-T001-02, TEST-P20-T001-03) |
| [`P20-T002`](./P20-release/tasks/P20-T002.md) | پیاده‌سازی گام ۳ Web Installer (تنظیم دیتابیس، تست اتصال و نوشتن `.env`) | `CRITICAL` | `NOT_STARTED` | FR-032 | P20-T001 | [`3`](./P20-release/tests/P20-T002-TESTS.md) (TEST-P20-T002-01, TEST-P20-T002-02, TEST-P20-T002-03) |
| [`P20-T003`](./P20-release/tasks/P20-T003.md) | پیاده‌سازی گام ۴ Web Installer (Migration دسته‌ای AJAX و محافظت DB غیرخالی) | `CRITICAL` | `NOT_STARTED` | FR-032, NFR-004 | P20-T002 | [`3`](./P20-release/tests/P20-T003-TESTS.md) (TEST-P20-T003-01, TEST-P20-T003-02, TEST-P20-T003-03) |
| [`P20-T004`](./P20-release/tasks/P20-T004.md) | پیاده‌سازی گام ۵ و ۶ Web Installer (حساب مدیر بدون رمز ثابت + تنظیمات اولیه) | `CRITICAL` | `NOT_STARTED` | FR-032, FR-009 | P20-T003 | [`3`](./P20-release/tests/P20-T004-TESTS.md) (TEST-P20-T004-01, TEST-P20-T004-02, TEST-P20-T004-03) |
| [`P20-T005`](./P20-release/tasks/P20-T005.md) | پیاده‌سازی گام ۷ و ۸ Web Installer (بررسی نهایی، قفل `installed.lock` و حذف توکن) | `CRITICAL` | `NOT_STARTED` | FR-032, NFR-001 | P20-T004 | [`3`](./P20-release/tests/P20-T005-TESTS.md) (TEST-P20-T005-01, TEST-P20-T005-02, TEST-P20-T005-03) |
| [`P20-T006`](./P20-release/tasks/P20-T006.md) | تکمیل اسکریپت بیلد و تولید `dist/Veterinary-Management-v1.0.0-cPanel.zip` | `CRITICAL` | `NOT_STARTED` | FR-033, NFR-004, NFR-003 | P20-T005 | [`3`](./P20-release/tests/P20-T006-TESTS.md) (TEST-P20-T006-01, TEST-P20-T006-02, TEST-P20-T006-03) |
| [`P20-T007`](./P20-release/tasks/P20-T007.md) | تست نصب روی محیط پاک شبیه‌سازی‌شده cPanel (بدون SSH و `exec`) | `CRITICAL` | `NOT_STARTED` | FR-032, FR-033, NFR-004 | P20-T006 | [`3`](./P20-release/tests/P20-T007-TESTS.md) (TEST-INSTALL-001, TEST-P20-T007-02, TEST-P20-T007-03) |
| [`P20-T008`](./P20-release/tasks/P20-T008.md) | تست بکاپ و بازیابی روی محیط تازه‌نصب‌شده | `CRITICAL` | `NOT_STARTED` | FR-027, NFR-010 | P20-T007 | [`3`](./P20-release/tests/P20-T008-TESTS.md) (TEST-P20-T008-01, TEST-P20-T008-02, TEST-P20-T008-03) |
| [`P20-T009`](./P20-release/tasks/P20-T009.md) | نهایی‌سازی مستندات انتشار، `RELEASE_NOTES.md` و `RELEASE_CHECKLIST.md` | `HIGH` | `NOT_STARTED` | FR-033 | P20-T008 | [`3`](./P20-release/tests/P20-T009-TESTS.md) (TEST-P20-T009-01, TEST-P20-T009-02, TEST-P20-T009-03) |
| [`P20-T010`](./P20-release/tasks/P20-T010.md) | به‌روزرسانی نهایی `PROJECT_STATE.md`، `HANDOFF.md` و تحویل نسخه `v1.0.0` | `HIGH` | `NOT_STARTED` | FR-033 | P20-T009 | [`3`](./P20-release/tests/P20-T010-TESTS.md) (TEST-P20-T010-01, TEST-P20-T010-02, TEST-P20-T010-03) |
