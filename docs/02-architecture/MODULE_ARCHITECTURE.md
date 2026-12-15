# Module Architecture — معماری ماژول‌ها

## 1. اصول

- هر ماژول در `app/Modules/<Module>/` با ساختار استاندارد: `Controllers/`, `Services/`, `Models/`, `Requests/`, `Policies/`, `DTO/`, `Events/`, `Views/` (یا در `resources/views/modules/<module>`), `routes.php`.
- ماژول‌ها از طریق Serviceها با هم تعامل می‌کنند؛ دسترسی مستقیم یک ماژول به Model ماژول دیگر جز در حد خواندن/روابط مجاز نیست.
- رویدادهای دامنه (`Events`) برای واکنش‌های غیرهم‌زمان/جانبی (لاگ، اعلان، به‌روزرسانی وضعیت) استفاده می‌شوند.

## 2. فهرست ماژول‌ها و وابستگی‌ها

| ماژول | مسئولیت | وابسته به |
|---|---|---|
| Core | Bootstrap، Session، Locale، Helper تاریخ/اعداد فارسی، Base classes | — |
| Auth | ورود/خروج، Session، حساب‌ها، نقش‌ها، مجوزها، محدودیت تلاش | Core |
| Settings | تنظیمات مرکزی، گروه‌بندی، Cache، White Label، آپلود برند | Core |
| Monitoring | Activity/Audit/Authentication/System/Error/Booking/Backup Logs | Core |
| Customer | CRM مشتریان، بایگانی، توضیحات، تاریخچه تغییرات، اختصاص پزشک | Core, Auth, Doctor |
| Doctor | پروفایل پزشک، تخصص، وضعیت، برنامه کاری (پایه) | Core, Auth, Scheduling |
| Scheduling | ساعت کاری کلینیک/پزشک، شیفت، تعطیلات، مرخصی، استثناها | Core, Settings |
| Pet | حیوان، نوع/نژاد، تصویر، شناسنامه، بیمه، وضعیت ویزیت، سقف ویزیت‌نشده | Core, Customer, Settings |
| Booking | Availability Engine، نوبت، State Machine، محدودیت‌ها، رزرو دوره‌ای | Core, Pet, Doctor, Scheduling, Settings, Monitoring |
| Medical | پرونده پزشکی Append-Only، ویزیت، بیماری، حساسیت، واکسیناسیون، مستندات | Core, Pet, Doctor, Booking, Monitoring |
| Dashboard | شاخص‌ها و نمودارها برای سه نقش | Core, Booking, Pet, Customer, Doctor, Medical |
| Reporting | گزارش‌ها، فیلترها، خروجی CSV/Excel/PDF/Print | Core, همه ماژول‌های داده |
| Backup | بکاپ دستی/خودکار، رمزنگاری، پیام‌رسان، بازیابی، زمان‌بندی | Core, Settings, Monitoring |
| Installer | Web Installer، بررسی محیط، پیکربندی، Migration، قفل نصب | Core, Auth, Settings |

نمودار وابستگی سطح بالا:

```
Core ─┬─ Auth ─┬─ Settings ─┬─ Scheduling ─┬─ Booking ─┬─ Medical
      │       │            │              │           └─ Dashboard
      │       │            └─ Monitoring  └─ Pet ─┬─ Customer ─ Doctor
      │       │                                    └─ (Pet needs Customer)
      │       └─ Backup ── Reporting
      └─ Installer
```

## 3. Serviceهای کلیدی

| ماژول | Service | مسئولیت |
|---|---|---|
| Booking | `AvailabilityEngine` | تولید اسلات‌های آزاد با اعمال ساعات، تعطیلات، نوبت‌ها، Snapshot |
| Booking | `BookingService` | ایجاد/تغییر/لغو نوبت با تراکنش و قفل |
| Booking | `AppointmentStateMachine` | اعتبارسنجی و اجرای گذارهای وضعیت |
| Booking | `BookingLimitGuard` | اعمال محدودیت‌های روزانه/هفتگی/فعال/زمان |
| Booking | `RecurringBookingService` | تولید نمونه‌های دوره‌ای بر مبنای تقویم شمسی |
| Booking | `BookingExpiryService` | منقضی‌کردن Pendingهای گذشته |
| Pet | `PetVisitStatusService` | مدیریت گذار Unvisited→Visited و سقف ویزیت‌نشده |
| Medical | `MedicalRecordService` | افزودن/اصلاح Append-Only با تاریخچه |
| Settings | `SettingsRepository` | خواندن/نوشتن گروهی با Cache و اعتبارسنجی |
| Backup | `BackupService` | تولید آرشیو، رمزنگاری، ذخیره، ارسال، بازیابی |
| Monitoring | `ActivityLogger` | ثبت رویدادها با ماسک داده حساس |
| Installer | `InstallationManager` | مراحل نصب، Migration، ایجاد مدیر، قفل |

## 4. رویدادهای دامنه

| رویداد | تولیدکننده | مصرف‌کننده |
|---|---|---|
| `AppointmentCreated` | Booking | Monitoring, Dashboard cache invalidation |
| `AppointmentStatusChanged` | Booking | Monitoring, Pet (تکمیل ویزیت) |
| `VisitCompleted` | Medical | PetVisitStatusService, Dashboard |
| `PetCreated` | Pet | Monitoring |
| `SettingsUpdated` | Settings | Cache invalidation |
| `BackupCompleted` / `BackupFailed` | Backup | Monitoring, Notification |
| `AuthenticationFailed` | Auth | Monitoring, RateLimiter |

## 5. قواعد مرزی

- هیچ Controller مستقیماً به Model ماژول دیگر کوئری نمی‌زند مگر برای نمایش لیست‌های ساده؛ استفاده از Service ترجیح دارد.
- منطق زمان/تاریخ فقط در `Core` و `Scheduling`/`Booking` متمرکز است.
- مجوزها فقط در Policyها/Middleware و با کلیدهای `PERMISSION_MATRIX` تعریف می‌شوند.
