# Phase Test Plan — P18: Backup & Integrations

## خلاصه
- تعداد تست طراحی‌شده: **14**
- وضعیت‌ها: PASSED=0، NOT_RUN=14

## تست‌های این فاز
| Test ID | Task | نوع | هدف | وضعیت |
|---|---|---|---|---|
| `TEST-BACKUP-000` | `P18-T001` | Database (دیتابیس) | ایجاد رکورد بکاپ و اجرای زمان‌بندی | `NOT_RUN` |
| `TEST-BACKUP-001` | `P18-T002` | Feature (فیچر) | تولید بکاپ دستی سالم | `NOT_RUN` |
| `TEST-BACKUP-002` | `P18-T002` | Unit (واحد) | اعتبارسنجی سلامت بکاپ با checksum | `NOT_RUN` |
| `TEST-BACKUP-003` | `P18-T003` | Unit (واحد) | رمزنگاری و رمزگشایی بکاپ | `NOT_RUN` |
| `TEST-BACKUP-004` | `P18-T004` | Feature (فیچر) | اعمال سیاست نگهداری تعداد نسخه | `NOT_RUN` |
| `TEST-RESTORE-001` | `P18-T005` | Restore (بازیابی) | بازیابی موفق یک نسخه پشتیبان (اجباری پیش از انتشار) | `NOT_RUN` |
| `TEST-RESTORE-002` | `P18-T005` | Permission (دسترسی) | عدم امکان بازیابی بدون مجوز | `NOT_RUN` |
| `TEST-BACKUP-005` | `P18-T006` | Feature (فیچر) | اجرای بکاپ دستی از UI | `NOT_RUN` |
| `TEST-BACKUP-006` | `P18-T007` | Feature (فیچر) | اجرای زمان‌بندی با توکن امن | `NOT_RUN` |
| `TEST-BACKUP-007` | `P18-T007` | Feature (فیچر) | اجرای بکاپ زمان‌بندی‌شده بر اساس تنظیمات | `NOT_RUN` |
| `TEST-NOTIFY-001` | `P18-T008` | Feature (فیچر) | ارسال بکاپ رمزنگاری‌شده به Telegram (mock) | `NOT_RUN` |
| `TEST-NOTIFY-002` | `P18-T008` | Feature (فیچر) | شکست ارسال نسخه محلی را از بین نمی‌برد | `NOT_RUN` |
| `TEST-NOTIFY-003` | `P18-T009` | Feature (فیچر) | ماسک توکن و تست اتصال در UI | `NOT_RUN` |
| `TEST-BACKUP-008` | `P18-T010` | Regression (بازگشتی) | اجرای رگرسیون بکاپ و بازیابی | `NOT_RUN` |

## رویه اجرا
- تست‌های خودکار (Unit/Feature/Integration/Concurrency) در `tests/` پروژه با PHPUnit اجرا می‌شوند.
- تست‌های UI/E2E با Playwright در محیط توسعه.
- چک‌لیست‌های مستند (ManualChecklist) با شواهد فایل/اسکرین‌شات/خروجی دستور ثبت می‌شوند.
- هیچ تستی بدون شواهد PASSED اعلام نمی‌شود؛ در غیر این صورت `NOT_RUN` یا `BLOCKED` ثبت می‌گردد.

## تست‌های اجباری مرتبط
- `TEST-RESTORE-001`
