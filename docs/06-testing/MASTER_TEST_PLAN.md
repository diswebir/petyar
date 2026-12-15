# Master Test Plan — برنامه جامع تست

- تعداد تست‌های طراحی‌شده: **240**
- وضعیت در PLAN: همه `NOT_RUN` (به‌جز چک‌لیست‌های مستند فاز P00–P03 که در PLAN اجرا و `PASSED` ثبت شده‌اند).
- تست‌های اجباری Master Prompt: TEST-BOOKING-001، TEST-BOOKING-002، TEST-PET-001، TEST-PET-002، TEST-CALENDAR-001، TEST-AUTH-001، TEST-INSTALL-001 (+ TEST-RESTORE-001).

## 1. توزیع تست‌ها بر اساس فاز

| فاز | تعداد تست |
|---|---|
| `P00` | 6 |
| `P01` | 7 |
| `P02` | 7 |
| `P03` | 10 |
| `P04` | 8 |
| `P05` | 14 |
| `P06` | 10 |
| `P07` | 8 |
| `P08` | 13 |
| `P09` | 6 |
| `P10` | 29 |
| `P11` | 32 |
| `P12` | 10 |
| `P13` | 10 |
| `P14` | 16 |
| `P15` | 8 |
| `P16` | 7 |
| `P17` | 9 |
| `P18` | 14 |
| `P19` | 6 |
| `P20` | 10 |
| **جمع** | **240** |

## 2. توزیع بر اساس نوع تست

| نوع | تعداد |
|---|---|
| Feature | 100 |
| Manual Checklist | 34 |
| Unit | 34 |
| Permission | 15 |
| Validation | 13 |
| Database | 9 |
| UI | 7 |
| Regression | 7 |
| Installation | 7 |
| Date Conversion | 4 |
| Concurrency | 3 |
| Performance | 2 |
| Functional | 1 |
| Integration | 1 |
| Restore | 1 |
| End-to-End | 1 |
| Responsive | 1 |

## 3. تست‌های UI/Responsive/E2E (خلاصه)

| Test ID | فاز | هدف |
|---|---|---|
| `TEST-UI-001` | `P04` | رندر صحیح Layout RTL با فونت محلی |
| `TEST-UI-002` | `P10` | انتخاب تاریخ شمسی و تولید مقدار میلادی |
| `TEST-UI-003` | `P10` | غیرفعال بودن تاریخ‌های خارج از بازه مجاز |
| `TEST-CAL-004` | `P13` | نمایش نوبت‌ها در تقویم با برچسب وضعیت |
| `TEST-CAL-005` | `P13` | تأیید نوبت از Drawer تقویم |
| `TEST-PET-015` | `P14` | باز شدن Modal و فیلتر نژاد بر اساس نوع |
| `TEST-PET-006` | `P14` | جلوگیری از ثبت مکرر در Modal و به‌روزرسانی فهرست پس از موفقیت |
| `TEST-UI-005` | `P19` | بررسی چیدمان صفحات کلیدی در سه اندازه |

## 4. تست‌های هم‌زمانی و تاریخ و امنیت (کلیدی)

| Test ID | نوع | فاز | هدف |
|---|---|---|---|
| `TEST-AUTH-000` | Database | `P05` | ایجاد صحیح جداول هویت و یکتایی‌ها |
| `TEST-AUTH-001` | Feature | `P05` | ناشناس صفحه ورود را می‌بیند و به داده خصوصی دسترسی ندارد |
| `TEST-AUTH-002` | Feature | `P05` | ورود ناموفق پیام عمومی و افزایش شمارنده |
| `TEST-AUTH-003` | Feature | `P05` | قفل موقت پس از سقف تلاش ناموفق |
| `TEST-AUTH-004` | Feature | `P05` | کاربر غیرفعال اجازه ورود/دسترسی ندارد |
| `TEST-AUTH-005` | Feature | `P05` | خروج نشست را باطل می‌کند |
| `TEST-PERM-004B` | Permission | `P05` | جلوگیری از دسترسی نقش اشتباه به مسیر پنل دیگر |
| `TEST-PERM-000` | Permission | `P05` | مجوز تعریف‌نشده به‌صورت پیش‌فرض رد می‌شود |
| `TEST-PERM-003` | Permission | `P05` | کاربر نمی‌تواند نقش خود را ارتقا دهد |
| `TEST-AUTH-006` | Feature | `P05` | نشست منقضی به صفحه ورود هدایت می‌کند |
| `TEST-AUTH-007` | Validation | `P05` | قواعد اعتبارسنجی تغییر رمز |
| `TEST-PERM-002` | Permission | `P05` | مشتری به داده مشتری دیگر دسترسی ندارد |
| `TEST-PERM-004` | Permission | `P05` | کاربر ناشناس به همه مسیرهای محافظت‌شده دسترسی ندارد |
| `TEST-PERM-005` | Permission | `P05` | فقط admin به مدیریت کاربران دسترسی دارد |
| `TEST-PERM-001` | Permission | `P09` | عدم دسترسی پزشک به پرونده خارج از دامنه |
| `TEST-BOOKING-006` | Concurrency | `P11` | صف‌شدن تراکنش‌های هم‌زمان برای یک پزشک |
| `TEST-BOOKING-001` | Concurrency | `P11` | جلوگیری از رزرو هم‌زمان یک زمان |
| `TEST-AUTH-008` | Feature | `P13` | تغییر رمز توسط پزشک |
| `TEST-RESTORE-001` | Restore | `P18` | بازیابی موفق یک نسخه پشتیبان (اجباری پیش از انتشار) |
| `TEST-E2E-002` | Concurrency | `P19` | اجرای مجدد تست هم‌زمانی در مجموعه نهایی |
| `TEST-PERM-006` | Permission | `P19` | بازبینی جامع ماتریس مجوزها |
| `TEST-INSTALL-002` | Installation | `P20` | قفل شدن Installer پس از نصب |
| `TEST-INSTALL-003` | Installation | `P20` | بررسی محیط و توقف در نبود پیش‌نیاز |
| `TEST-INSTALL-004` | Installation | `P20` | تست اتصال دیتابیس معتبر و نامعتبر |
| `TEST-INSTALL-005` | Installation | `P20` | اجرای Migration و Seeder پایه در نصب تازه |
| `TEST-INSTALL-006` | Installation | `P20` | ایجاد مدیر اولیه با اعتبارسنجی رمز |
| `TEST-INSTALL-001` | Installation | `P20` | نصب کامل محصول بدون ابزار خط فرمان روی محیط سازگار cPanel |
| `TEST-INSTALL-007` | Installation | `P20` | نصب موفق از بسته ZIP روی محیط پاک |

## 5. فرمت هر تست

هر تست در فایل `docs/07-phases/Pxx-*/tests/Pxx-Txxx-TESTS.md` با قالب کامل (Test ID، Related Task، Related Requirement، Objective، Preconditions، Test Data، Given/When/Then، Expected Database/UI State، Test Type، Execution Method، Actual Result، Status، Evidence) ثبت شده است.

## 6. رویه اجرا در فازهای IMPLEMENT

1. پیش از پیاده‌سازی هر تسک، تست‌های آن (فایل `tests/Pxx-Txxx-TESTS.md`) بازبینی و تست‌های اجرایی (PHPUnit) نوشته می‌شود (RED).
2. پیاده‌سازی حداقلی برای GREEN انجام می‌شود.
3. بازآرایی (REFACTOR) و اجرای رگرسیون مرتبط (VERIFY).
4. نتیجه واقعی و شواهد در بخش‌های ۱۹–۲۱ فایل تسک و در `TEST_RESULTS.md` ثبت می‌شود.
5. اگر تستی قابل اجرا نبود، `NOT_RUN`/`BLOCKED` با دلیل ثبت و تسک COMPLETED اعلام نمی‌شود.

## 7. تست‌های اجباری — نگاشت به تسک

| تست اجباری | تسک(ها) | فاز |
|---|---|---|
| TEST-BOOKING-001 | P11-T006 (و P11-T022) | P11 |
| TEST-BOOKING-002 | P11-T003 (و P11-T022، P10-T012) | P11 |
| TEST-PET-001 | P08-T009، P14-T004 | P08/P14 |
| TEST-PET-002 | P08-T010، P12-T005 | P08/P12 |
| TEST-CALENDAR-001 | P10-T001 | P10 |
| TEST-AUTH-001 | P05-T002 | P05 |
| TEST-INSTALL-001 | P20-T006 | P20 |
| TEST-RESTORE-001 | P18-T005 | P18 |

