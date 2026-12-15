# SECURITY REVIEW — بازبینی امنیتی

نسخه: 1.0 (PLAN) — تاریخ: 2026-12-15  
وضعیت: **PLAN — بازبینی طراحی (Design Review)**؛ بازبینی کد در IMPLEMENT (P19-T003) و پیش از انتشار انجام می‌شود. هیچ ادعای «تأیید امنیتی کامل» مطرح نیست.

## 1. دامنه و روش

- بازبینی طراحی بر پایه MASTER_PROMPT (امنیت)، NFR-012..NFR-016، BUSINESS_RULES، PERMISSION_MATRIX، ERROR_HANDLING و ARCHITECTURE_DECISIONS.
- خروجی: کنترل‌های طراحی‌شده، شکاف‌های باز، و تست‌های امنیتی طراحی‌شده.

## 2. کنترل‌های امنیتی طراحی‌شده

| # | کنترل | شرح | مرجع |
|---|---|---|---|
| S-01 | ورود اجباری و allowlist مسیرهای عمومی | فقط `/login`, `/install` (قبل از نصب), assets عمومی؛ همه مسیرهای دیگر نیازمند نشست | Auth/Middleware، FR-028 |
| S-02 | RBAC پیش‌فرض ممنوع + Policy | هر Route→Permission؛ رد پیش‌فرض؛ 403 + ثبت `unauthorized_access` | PERMISSION_MATRIX، USER_ACCESS_AND_POLICIES |
| S-03 | Scope مالکیت داده | مشتری فقط مالکیت؛ پزشک فقط اختصاصی/ویزیت‌شده؛ Queryها با اعمال Scope در Repository | FR-007/FR-022 |
| S-04 | نشست امن | HttpOnly، SameSite=Lax، Secure در HTTPS، چرخش ID پس از ورود، انقضای بی‌کاری/مطلق | AUTHENTICATION_MODULE |
| S-05 | CSRF | توکن برای همه متدهای تغییر؛ توکن یک‌بارمصرف در فرم‌های حساس؛ Rotation | AUTH-006 |
| S-06 | Rate Limit و قفل حساب | پنجره لغزان ورود بر اساس IP+شناسه؛ قفل موقت پس از ۵ تلاش | AUTH-003 |
| S-07 | رمز عبور | `password_hash(PASSWORD_DEFAULT)`، سیاست حداقل طول/ترکیب، بدون ذخیره/لاگ رمز، رمز موقت با تغییر اجباری | AUTH-010 |
| S-08 | ورودی و خروجی | Prepared Statements همه‌جا؛ Escape خروجی (View)؛ اعتبارسنجی سمت سرور؛ allowlist نام ستون مرتب‌سازی؛ جلوگیری از CSV Injection | ERROR_HANDLING/FOUND-009/REP-002 |
| S-09 | XSS | خروجی escape پیش‌فرض؛ محتوای قابل‌اعتماد اداری محدود؛ CSP (اختیاری/پیشنهادی در P04) | QA-006 |
| S-10 | IDOR | همه مسیرهای شناسه‌دار Policy/Object-level check؛ تست سراسری | QA-005، TEST-*-PERMISSION |
| S-11 | آپلود امن | اعتبارسنجی MIME واقعی (finfo)، پسوند allowlist، نام تصادفی، حجم محدود، ذخیره خارج وب‌روت، سرو از Endpoint Policyدار، ممنوعیت اجرای فایل | ADR-011، PET-013/MED-008..010/SET-008/009 |
| S-12 | خطا و افشا | پیام کاربرپسند بدون stack trace؛ `display_errors=Off` در تولید؛ correlation_id؛ لاگ فایل با ماسک | ERROR_HANDLING، QA-007 |
| S-13 | ماسک داده حساس در لاگ | کلیدهای حساس هرگز ذخیره نمی‌شوند؛ متن پزشکی در Audit ذخیره نمی‌شود | AUDIT-004، MED-007 |
| S-14 | فایل‌های بکاپ | خارج وب‌روت؛ رمزگذاری AES-256-GCM؛ Recovery Key جدا؛ دانلود با مجوز و Audit | BACKUP_MODULE |
| S-15 | توکن‌های پیام‌رسان | ماسک در UI/لاگ؛ فقط Admin؛ ذخیره‌نشده در خروجی‌های خطا | SET-006، BACKUP-011 |
| S-16 | نصب‌کننده | CSRF، Rate Limit، بدون رمز پیش‌فرض، قفل پس از نصب (فایل + فلگ DB)، محافظت دیتابیس موجود با تأیید صریح | WEB_INSTALLER |
| S-17 | Config حساس | `config/config.php` خارج وب‌روت/deny، permission محدود، هرگز در Git/بسته | CPANEL_INSTALLATION §8 |
| S-18 | هدرهای امنیتی | `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy`؛ HTTPS توصیه/الزام محیط واقعی | P04 |
| S-19 | بسته‌بندی | بدون `.env`/اسرار/داده تست/Git؛ اسکن پیش از انتشار | RELEASE_CHECKLIST |
| S-20 | ثبت و ممیزی | Audit تغییرات موجودیت و رویدادهای امنیتی (login, unauthorized, password, backup/restore, export) | Monitoring |

## 3. تهدیدهای اصلی و ارزیابی (طراحی)

| تهدید | مسیر | کنترل | باقیمانده |
|---|---|---|---|
| Brute Force ورود | `/login` | Rate Limit + قفل + پیام یکسان | حداقل (بدون 2FA در MVP — محدودیت ثبت‌شده) |
| دسترسی افقی (IDOR) | تغییر شناسه در URL/API | Policy + Scope + تست QA-005 | صفر طراحی‌شده |
| ارتقای دسترسی از طریق Route بدون Policy | مسیر فراموش‌شده | AuthorizeMiddleware + تست Route→Permission | نیازمند بازبینی کامل در IMPLEMENT |
| Double-booking (یکپارچگی) | درخواست هم‌زمان | SlotLock + قید UNIQUE | صفر طراحی‌شده (نیازمند تست واقعی) |
| آپلود فایل مخرب | تصاویر/مدارک/برند | MIME/allowlist/نام تصادفی/خارج وب‌روت/Endpoint | نیازمند تست‌های PERMISSION/SECURITY |
| افشای بکاپ | کانال/فایل | رمزگذاری + کلید جدا + مجوز + Audit | وابسته به امنیت کانال مدیر |
| SQL Injection | فیلترها/گزارش‌ها/جست‌وجو | Prepared + allowlist | نیازمند بازبینی Queryها در P19 |
| XSS در خروجی | نام مشتری/یادداشت/پیام | Escape پیش‌فرض + CSP اختیاری | نیازمند تست QA-006 |
| CSRF | فرم‌ها | توکن + SameSite + Rotation | نیازمند تست QA-006 |
| نشت خطا | 500 در تولید | نمایش عمومی + لاگ داخلی | نیازمند تست QA-007 |
| دسترسی نصب مجدد | `/install` | قفل + فلگ DB | نیازمند تست AUTH-011/012 |
| DoS/Volume | لاگ/گزارش/آپلود | Retention/محدودیت حجم/صفحه‌بندی | قابل‌پذیرش در مقیاس کلینیک |

## 4. شکاف‌های شناخته‌شده (برای تصمیم/پذیرش)

| # | شکاف | شدت | وضعیت |
|---|---|---|---|
| G-01 | بدون 2FA (در MVP) | Medium | پذیرفته با کاهش (Rate Limit/قفل/نشست امن)؛ پیشنهاد برای نسخه بعد |
| G-02 | توکن پیام‌رسان رمزگذاری‌شده در DB نیست (فقط ماسک/دسترسی) | Medium | نیازمند تصمیم در IMPLEMENT (رمزگذاری در سطح برنامه با APP_KEY پیشنهاد) |
| G-03 | عدم تست نفوذ مستقل/خارجی | Medium | خارج از دامنه PLAN؛ پیشنهاد پیش از انتشار عمومی به‌عنوان گزینه |
| G-04 | HTTPS وابسته به هاست | High اگر غیرفعال | نصب‌کننده هشدار می‌دهد؛ پیشنهاد اجباری‌سازی در مستندات استقرار |
| G-05 | بازبینی کد امنیتی نهایی انجام نشده | High (تازمانی‌که PLAN باشد) | در P19-T003 در IMPLEMENT انجام و بسته می‌شود |
| G-06 | وابستگی کتابخانه PDF (ADR-008) می‌تواند منبع آسیب باشد | Low/Medium | انتخاب نسخه پایدار/به‌روز و بازبینی در IMPLEMENT |

## 5. تست‌های امنیتی طراحی‌شده

TEST-AUTH-001..012، TEST-FOUND-002، TEST-PET-013، TEST-MED-008/010، TEST-SET-008/009، TEST-BACKUP-004/009/011، TEST-QA-005/006/007، و همه تست‌های `PERMISSION`/`SECURITY` در `MASTER_TEST_PLAN.md`.

## 6. معیار پذیرش امنیتی پیش از انتشار

- هیچ یافته باز با شدت Critical/High در بازبینی کد P19.
- همه تست‌های SECURITY/PERMISSION `PASSED` با Evidence.
- چک‌لیست بسته پاک (S-19) تأییدشده.
- `RELEASE_CHECKLIST` (RC-05/RC-08/RC-09) سبز.

## 7. محدودیت گزارش

این سند بازبینی **طراحی** در PLAN است و به‌هیچ‌وجه جایگزین تست نفوذ یا بازبینی کد در IMPLEMENT نیست.
