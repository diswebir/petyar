# Regression Tests — تست‌های بازگشتی

## 1. اصول
- پس از هر تغییر در ماژول‌های مشترک (Booking، Settings، Auth، Core تاریخ) مجموعه رگرسیون مرتبط اجرا می‌شود.
- هر باگ رفع‌شده یک تست Regression دائمی می‌گیرد.

## 2. تست‌های رگرسیون کلیدی

| شناسه | دامنه | چه چیزی را تضمین می‌کند | فاز فعال‌سازی |
|---|---|---|---|
| TEST-BOOKING-001 | Booking | عدم Double Booking هم‌زمان | P11, P19 |
| TEST-BOOKING-002 | Booking | سیاست استراحت/شبکه اسلات | P11, P19 |
| TEST-PET-001 | Pet/Customer | سقف حیوان ویزیت‌نشده | P08, P14 |
| TEST-PET-002 | Pet/Medical | گذار Visited پس از اولین ویزیت | P08, P12 |
| TEST-CALENDAR-001 | Core | صحت تبدیل تاریخ شمسی | P10, P19 |
| TEST-AUTH-001 | Auth | عدم دسترسی ناشناس | P05, P19 |
| TEST-PERM-000..006 | RBAC | عدم نشت داده بین نقش‌ها | P05, P19 |
| TEST-RESTORE-001 | Backup | صحت بازیابی بکاپ | P18, P19 |
| TEST-INSTALL-001 | Installer | نصب بدون SSH | P20 |
| TEST-BOOKING-026 | Booking | کل مجموعه Booking | P11 |
| TEST-MED-006 | Medical | همگام‌سازی تکمیل ویزیت/نوبت | P12 |
| TEST-LOG-001B | Monitoring | ثبت رویداد/تاریخچه وضعیت نوبت | P11 |
| TEST-DASH-002 | Dashboard | تفکیک رزرو از مراجعه | P15 |
| TEST-CP-010 / TEST-CAL-010 / TEST-RPT-009 / TEST-BACKUP-008 | پنل‌ها/گزارش/بکاپ | مجموعه‌های رگرسیون فاز | P14/P13/P17/P18 |

## 3. زمان‌بندی اجرای رگرسیون

| رویداد | مجموعه اجرا |
|---|---|
| پایان هر تسک | تست‌های همان تسک |
| پایان هر فاز | تست‌های همان فاز + رگرسیون‌های وابسته |
| پیش از هر Release | کل مجموعه (TEST-QA-002) |

## 4. معیار پذیرش رگرسیون
- هر تست Regression باید یا PASS باشد یا با دلیل مستند `NOT_RUN`/`BLOCKED` (بدون توجیه، تسک/فاز COMPLETED نمی‌شود).
