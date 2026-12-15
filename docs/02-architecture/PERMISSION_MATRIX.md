# PERMISSION MATRIX — ماتریس نقش‌ها و مجوزها

نسخه: 1.0 (PLAN) — تاریخ: 2026-12-15 — مبنای Seed جدول `permissions` و `role_permissions`

## 1. راهنمای نمادها

| نماد | معنا |
|---|---|
| ✅ | مجاز (Allow صریح) |
| ❌ | غیرمجاز — پیش‌فرض (Deny-by-default) |
| 🔒 | مجاز فقط با کنترل مالکیت/Scope (Ownership/Scope) — در Backend اعمال می‌شود |

عملیات استاندارد: **View, Create, Edit, Delete, Archive, Approve, Cancel, Export, Configure**

> هر سلول که در ماتریس نیامده یا `❌` است، در کد با `Authorizer::can()` مقدار `false` برمی‌گرداند. هیچ مجوز پنهانی در UI وجود ندارد و همه Allowها در Backend نیز اجبار می‌شوند.

## 2. ماتریس اصلی (نقش × منبع × عملیات)

### مشتریان (Customers)
| Resource | Operation | Admin | Doctor | Customer |
|---|---|---|---|---|
| customers | View (list/profile) | ✅ | 🔒 فقط مشتریان اختصاصی/دارای مراجعه | 🔒 فقط پروفایل خود |
| customers | Create | ✅ | ❌ | ❌ |
| customers | Edit | ✅ | ❌ | 🔒 فقط اطلاعات تماس خود (اختیاری مطابق سند پروفایل) |
| customers | Delete | ❌ (ممنوع؛ فقط Archive) | ❌ | ❌ |
| customers | Archive | ✅ | ❌ | ❌ |
| customers | Approve | ❌ | ❌ | ❌ |
| customers | Cancel | ❌ | ❌ | ❌ |
| customers | Export | ✅ | ❌ | ❌ |
| customers | Configure | ✅ (تنظیمات مرتبط) | ❌ | ❌ |

### حیوانات (Pets)
| Resource | Operation | Admin | Doctor | Customer |
|---|---|---|---|---|
| pets | View | ✅ | 🔒 حیوانات مشتریان مجاز | 🔒 حیوانات خود |
| pets | Create | ✅ | ❌ | 🔒 برای خود + سقف unvisited (FR-023) |
| pets | Edit | ✅ | ❌ | 🔒 حیوانات خود |
| pets | Delete | ❌ | ❌ | ❌ |
| pets | Archive | ✅ | ❌ | ❌ |
| pets | Approve | ❌ | ❌ | ❌ |
| pets | Cancel | ❌ | ❌ | ❌ |
| pets | Export | ✅ | ❌ | ❌ |
| pets | Configure (taxonomy: type/species/breed) | ✅ | ❌ | ❌ |
| pet_photos | View/Upload | ✅ | 🔒 (فقط مشاهده) | 🔒 حیوانات خود |
| pet_identities / pet_insurances | View | ✅ | 🔒 مجاز | 🔒 حیوانات خود |
| pet_identities / pet_insurances | Create/Edit | ✅ | ❌ | ❌ |
| pet_insurances | Export (گزارش انقضا) | ✅ | ❌ | ❌ |

### پزشکان (Doctors)
| Resource | Operation | Admin | Doctor | Customer |
|---|---|---|---|---|
| doctors | View (list/profile) | ✅ | 🔒 پروفایل خود | ❌ (فقط نمایش پزشک در نوبت/اختصاص) |
| doctors | Create | ✅ | ❌ | ❌ |
| doctors | Edit | ✅ | 🔒 فیلدهای مجاز پروفایل خود | ❌ |
| doctors | Delete | ❌ | ❌ | ❌ |
| doctors | Archive (غیرفعال‌سازی) | ✅ | ❌ | ❌ |
| doctors | Approve | ❌ | ❌ | ❌ |
| doctors | Cancel | ❌ | ❌ | ❌ |
| doctors | Export | ✅ | ❌ | ❌ |
| doctors | Configure (برنامه کاری/شیفت) | ✅ | 🔒 برنامه خود (در چارچوب کلینیک) | ❌ |
| doctor_assignments | View/Assign/Change | ✅ | 🔒 مشاهده انتساب‌های خود | ❌ |
| doctor_leaves | Create/Edit | ✅ | 🔒 مرخصی خود | ❌ |
| doctor_leaves | Approve/Cancel | ✅ | ❌ | ❌ |

### پرونده پزشکی و ویزیت (Medical)
| Resource | Operation | Admin | Doctor | Customer |
|---|---|---|---|---|
| visits | View | ✅ | 🔒 ویزیت‌های خود / پرونده‌های مجاز | ❌ (خلاصه در سوابق مجاز) |
| visits | Create (ثبت مستقیم) | ✅ (با مستندسازی) | 🔒 فقط برای نوبت‌های خود | ❌ |
| visits | Edit | ❌ (append-only؛ اصلاح با رکورد جدید) | ❌ | ❌ |
| visits | Complete | ✅ | 🔒 نوبت‌های خود | ❌ |
| medical_records | View | ✅ | 🔒 مجاز | 🔒 خلاصه مجاز حیوان خود (بدون یادداشت داخلی) |
| medical_entries | Create | ✅ | 🔒 مجاز | ❌ |
| medical_entries | Edit/Delete | ❌ | ❌ | ❌ |
| medical_entries | Export | ✅ | 🔒 گزارش خود (Scope) | ❌ |
| pet_documents | View | ✅ | 🔒 مجاز | 🔒 مدارک عمومی حیوان خود |
| pet_documents | Create/Upload | ✅ | 🔒 مجاز | ❌ |
| diseases (فهرست) | Configure | ✅ | ❌ | ❌ |
| vaccination_records | Create | ✅ | 🔒 مجاز | ❌ |
| vaccination_records | View/Export | ✅ | 🔒 مجاز | 🔒 حیوان خود |

### نوبت‌ها و رزرو (Booking)
| Resource | Operation | Admin | Doctor | Customer |
|---|---|---|---|---|
| appointments | View | ✅ | 🔒 نوبت‌های خود | 🔒 نوبت‌های خود |
| appointments | Create | ✅ | ✅ (برای مشتریان مجاز) | 🔒 حیوان خود + محدودیت‌ها |
| appointments | Edit (توضیحات/نوع) | ✅ | 🔒 نوبت‌های خود | 🔒 نوبت خود (محدود، پیش از تأیید) |
| appointments | Delete | ❌ (فقط Cancel) | ❌ | ❌ |
| appointments | Archive | ❌ | ❌ | ❌ |
| appointments | Approve (تأیید/رد) | ✅ | 🔒 نوبت‌های خود | ❌ |
| appointments | Cancel | ✅ | 🔒 نوبت‌های خود | 🔒 نوبت خود تا مهلت مجاز |
| appointments | NoShow | ✅ | 🔒 نوبت‌های خود (پس از زمان) | ❌ |
| appointments | Export | ✅ | 🔒 گزارش خود | ❌ |
| calendar | View | ✅ (همه پزشکان + تجمیعی) | 🔒 تقویم خود | ❌ (نمای اسلات‌ها در رزرو) |
| recurring_appointments | Create/Edit/Cancel | ✅ | ✅ | ✅ (برای حیوان خود) |
| booking_limits | Configure | ✅ | ❌ | ❌ |
| clinic_schedules / holidays | Configure | ✅ | ❌ | ❌ |

### تنظیمات، برند، مانیتورینگ، گزارش، بکاپ، نصب
| Resource | Operation | Admin | Doctor | Customer |
|---|---|---|---|---|
| settings (همه ۱۹ دسته) | View | ✅ | ❌ | ❌ |
| settings | Edit | ✅ | ❌ | ❌ |
| settings | Configure | ✅ | ❌ | ❌ |
| white_label / branding | View | ✅ | ✅ (نمایش) | ✅ (نمایش) |
| white_label / branding | Configure | ✅ | ❌ | ❌ |
| monitoring / activity_logs | View | ✅ | ❌ | ❌ |
| monitoring / activity_logs | Export | ✅ | ❌ | ❌ |
| monitoring / activity_logs | Delete/Purge | ✅ (فقط طبق Retention) | ❌ | ❌ |
| reports (مدیریتی) | View/Export | ✅ | ❌ | ❌ |
| reports.doctor_self (عملکرد خود پزشک) | View/Export | ✅ | 🔒 خود | ❌ |
| backup | View/Run | ✅ | ❌ | ❌ |
| backup | Restore | ✅ | ❌ | ❌ |
| backup | Configure (سیاست/Integration) | ✅ | ❌ | ❌ |
| backup | Export (دریافت فایل بکاپ) | ✅ | ❌ | ❌ |
| installer | Access/Configure | ✅ (فقط پیش از نصب) | ❌ | ❌ |

## 3. نقش‌های اضافی (آینده — در MVP غیرفعال)

| نقش | وضعیت | توضیح |
|---|---|---|
| Receptionist (پذیرش) | Proposed، خارج از MVP | در صورت تأیید Q-15: دسترسی Create/Edit نوبت و مشتری بدون تنظیمات/بکاپ/مانیتورینگ |

## 4. فهرست مجوزهای اتمیک (پیشنهاد Seed)

```text
customers.view, customers.create, customers.edit, customers.archive, customers.export, customers.assign_doctor
pets.view, pets.create, pets.edit, pets.archive, pets.export, pets.configure_taxonomy, pets.upload_photo
pets.view_insurance, pets.manage_insurance, pets.export_insurance
doctors.view, doctors.create, doctors.edit, doctors.archive, doctors.export, doctors.configure_schedule, doctors.view_self, doctors.edit_self, doctors.manage_own_schedule, doctors.manage_own_leaves
visits.view, visits.create, visits.complete, visits.export
medical_records.view, medical_records.view_own, medical_entries.create, medical_entries.export, medical_documents.view, medical_documents.upload
appointments.view, appointments.view_own, appointments.create, appointments.edit, appointments.approve, appointments.cancel, appointments.no_show, appointments.export, appointments.recurring
calendar.view_all, calendar.view_own
booking_limits.configure, clinic_schedules.configure, holidays.configure
settings.view, settings.edit
branding.configure
monitoring.view, monitoring.export, monitoring.retention
reports.view, reports.export, reports.doctor_self
backup.view, backup.run, backup.restore, backup.configure
installer.access
```

> Seed دقیق به تفکیک نقش در `PermissionSeeder` (P05-T003) پیاده‌سازی می‌شود و با این ماتریس در تست TEST-AUTH-008 مقایسه می‌گردد.

## 5. قواعد کلیدی کنترل

1. **Deny-by-default:** اگر مجوزی در نقش نباشد یا ثبت نشده باشد → غیرمجاز.
2. **مالکیت مقدم بر مجوز:** مجوز `appointments.view_own` به‌تنهایی کافی نیست؛ Query باید به `customer_id`/`doctor_id` کاربر جاری محدود شود (Scope در Repository).
3. **کنترل در Backend:** پنهان‌کردن دکمه در UI فقط UX است.
4. **ثبت رویداد:** هر 403 در `activity_logs` با `unauthorized_access` ثبت می‌شود.
5. **تغییر نقش/مجوز:** فقط Admin با `settings.edit`/مجوز نقش؛ با Audit before/after.
6. **دسترسی موردی پزشک:** با نوبت/ارجاع ثبت‌شده و Audit (`referral_access`).
7. **عدم افشا:** برای منابعی که کاربر مالک آن‌ها نیست، گزینه 403 یا 404 (برای جلوگیری از افشای وجود رکورد) طبق Policy انتخاب و در تست‌ها ثابت می‌شود.

## 6. نگاشت به تست‌ها

| تست | پوشش |
|---|---|
| TEST-AUTH-006 | Deny-by-default واحد |
| TEST-AUTH-007 | مسیر /admin برای مشتری → 403 |
| TEST-AUTH-008 | تطابق Seed با ماتریس |
| TEST-DOC-006..008 | Scope پزشک، پزشک قبلی، مراجعه به پزشک دیگر |
| TEST-QA-005 | IDOR همه مسیرهای شناسه‌دار |
| TEST-CUST-008/010/014/016 | مالکیت داده مشتری |
| TEST-SET-005 | رد ذخیره تنظیمات توسط غیرمجاز |
| TEST-AUDIT-006 | عدم دسترسی به مانیتورینگ |
| TEST-REP-003 | دسترسی گزارش بر اساس نقش |
| TEST-BACKUP-004 | مجوز بازیابی |
