# SITEMAP — نقشه صفحات سه پنل

نسخه: 1.0 (PLAN) — تاریخ: 2026-12-15  
تعداد کل شناسه‌های صفحه: **۸۶** (عمومی/سیستمی/نصب: ۱۶، مدیریت: ۴۴، پزشک: ۱۵، مشتری: ۱۱ — جمع دقیق در جدول پایین)

## 0. صفحات عمومی و سیستمی (بدون پنل)

| Page ID | صفحه | Route | نقش مجاز | یادداشت |
|---|---|---|---|---|
| PUB-001 | ورود | `GET /login` | مهمان | تنها صفحه عمومی اصلی |
| PUB-002 | پردازش ورود | `POST /login` | مهمان | CSRF؛ Rate Limit |
| PUB-003 | خروج | `POST /logout` | واردشده | CSRF |
| ERR-401 | نیاز به ورود | redirect `/login` | مهمان | — |
| ERR-403 | عدم دسترسی | `/403` | همه | Permission Denied |
| ERR-404 | یافت نشد | `/404` | همه | — |
| ERR-500 | خطای سیستمی | `/500` | همه | correlation_id |
| INST-001..008 | نصب‌کننده (۸ مرحله) | `/install/*` | نصب‌نشده | پس از نصب قفل |
| `GET /` | ریشه | `/` | همه | هدایت به `/login` یا داشبورد نقش |

## 1. پنل مدیریت (`/admin/*`)

| Page ID | صفحه | Route | مجوز |
|---|---|---|---|
| ADM-DASH-001 | داشبورد مدیریت | `GET /admin/dashboard` | `dashboard.view` |
| ADM-CUST-001 | فهرست مشتریان | `GET /admin/customers` | `customers.view` |
| ADM-CUST-002 | ایجاد مشتری | `GET/POST /admin/customers/create` | `customers.create` |
| ADM-CUST-003 | پروفایل مشتری | `GET /admin/customers/{id}` | `customers.view` |
| ADM-CUST-004 | ویرایش مشتری | `GET/PUT /admin/customers/{id}/edit` | `customers.edit` |
| ADM-CUST-005 | بایگانی/بازفعال‌سازی | `POST /admin/customers/{id}/archive` | `customers.archive` |
| ADM-CUST-006 | اختصاص پزشک | `POST /admin/customers/{id}/assign-doctor` | `customers.assign_doctor` |
| ADM-PET-001 | فهرست حیوانات | `GET /admin/pets` | `pets.view` |
| ADM-PET-002 | ایجاد حیوان | `GET/POST /admin/pets/create` | `pets.create` |
| ADM-PET-003 | پروفایل حیوان | `GET /admin/pets/{id}` | `pets.view` |
| ADM-PET-004 | ویرایش حیوان | `GET/PUT /admin/pets/{id}/edit` | `pets.edit` |
| ADM-PET-005 | شناسنامه و بیمه حیوان | `GET/POST /admin/pets/{id}/identity-insurance` | `pets.manage_insurance` |
| ADM-PET-006 | انواع/گونه/نژاد | `GET/POST /admin/pet-taxonomy` | `pets.configure_taxonomy` |
| ADM-DOC-001 | فهرست پزشکان | `GET /admin/doctors` | `doctors.view` |
| ADM-DOC-002 | ایجاد پزشک | `GET/POST /admin/doctors/create` | `doctors.create` |
| ADM-DOC-003 | پروفایل پزشک (مدیر) | `GET /admin/doctors/{id}` | `doctors.view` |
| ADM-DOC-004 | ویرایش پزشک | `GET/PUT /admin/doctors/{id}/edit` | `doctors.edit` |
| ADM-DOC-005 | برنامه کاری پزشک | `GET/POST /admin/doctors/{id}/schedule` | `doctors.configure_schedule` |
| ADM-DOC-006 | مرخصی‌های پزشک | `GET/POST /admin/doctors/{id}/leaves` | `doctors.configure_schedule` |
| ADM-SCHED-001 | ساعات کاری کلینیک | `GET/POST /admin/clinic-schedule` | `clinic_schedules.configure` |
| ADM-SCHED-002 | تعطیلات و استثناها | `GET/POST /admin/holidays` | `holidays.configure` |
| ADM-CAL-001 | تقویم تجمیعی/پزشکان | `GET /admin/calendar` | `calendar.view_all` |
| ADM-BOOK-001 | فهرست نوبت‌ها | `GET /admin/appointments` | `appointments.view` |
| ADM-BOOK-002 | جزئیات/ویرایش نوبت | `GET /admin/appointments/{id}` | `appointments.view` |
| ADM-BOOK-003 | ثبت نوبت (مدیر) | `GET/POST /admin/appointments/create` | `appointments.create` |
| ADM-BOOK-004 | رزرو دوره‌ای | `GET/POST /admin/recurring-appointments` | `appointments.recurring` |
| ADM-MED-001 | پرونده‌های پزشکی (جست‌وجو) | `GET /admin/medical-records` | `medical_records.view` |
| ADM-MED-002 | پرونده پزشکی حیوان | `GET /admin/pets/{id}/medical-record` | `medical_records.view` |
| ADM-MED-003 | ثبت ویزیت/ویزیت مستقیم | `GET/POST /admin/visits/create` | `visits.create` |
| ADM-MON-001 | مانیتورینگ و لاگ‌ها | `GET /admin/monitoring` | `monitoring.view` |
| ADM-MON-002 | جزئیات لاگ | `GET /admin/monitoring/{id}` | `monitoring.view` |
| ADM-REP-001 | فهرست گزارش‌ها | `GET /admin/reports` | `reports.view` |
| ADM-REP-002 | گزارش‌های استاندارد | `GET /admin/reports/{key}` | `reports.view` |
| ADM-REP-003 | خروجی گزارش | `GET /admin/reports/{key}/export` | `reports.export` |
| ADM-SET-001 | تنظیمات (کلی/ناوبری دسته‌ها) | `GET /admin/settings` | `settings.view` |
| ADM-SET-002 | تنظیمات هر دسته (۱۹ دسته) | `GET/POST /admin/settings/{group}` | `settings.edit` |
| ADM-SET-003 | White Label / برند | `GET/POST /admin/settings/white-label` | `branding.configure` |
| ADM-BAK-001 | فهرست/تاریخچه بکاپ | `GET /admin/backups` | `backup.view` |
| ADM-BAK-002 | اجرای بکاپ دستی | `POST /admin/backups/run` | `backup.run` |
| ADM-BAK-003 | بازیابی بکاپ | `GET/POST /admin/backups/{id}/restore` | `backup.restore` |
| ADM-BAK-004 | اتصال پیام‌رسان (Integration) | `GET/POST /admin/settings/integration` | `backup.configure` |
| ADM-PROF-001 | پروفایل کاربر جاری | `GET/PUT /admin/profile` | واردشده |
| ADM-LOGOUT | خروج | `POST /logout` | واردشده |
| ADM-ERR-403 | عدم دسترسی | `/403` | — |

> تعداد شناسه‌های صفحه پنل مدیریت (با احتساب create/edit در قالب دو Route جداگانه): ۴۴

## 2. پنل پزشک (`/doctor/*`)

| Page ID | صفحه | Route | مجوز |
|---|---|---|---|
| DOC-DASH-001 | داشبورد پزشک | `GET /doctor/dashboard` | `dashboard.view` (Scope خود) |
| DOC-CAL-001 | تقویم اختصاصی (روز/هفته/ماه) | `GET /doctor/calendar` | `calendar.view_own` |
| DOC-APPT-001 | فهرست نوبت‌های من | `GET /doctor/appointments` | `appointments.view_own` |
| DOC-APPT-002 | جزئیات نوبت | `GET /doctor/appointments/{id}` | `appointments.view_own` |
| DOC-APPT-003 | ثبت نوبت سریع | `POST /doctor/appointments` | `appointments.create` |
| DOC-VISIT-001 | فرم ثبت ویزیت | `GET/POST /doctor/appointments/{id}/visit` | `visits.complete` |
| DOC-VISIT-002 | ویرایش/تکمیل ویزیت جاری | `PUT /doctor/visits/{id}` | `visits.complete` |
| DOC-PAT-001 | مشتریان/بیماران اختصاصی | `GET /doctor/customers` | `customers.view` (Scope) |
| DOC-PAT-002 | پرونده حیوان مجاز | `GET /doctor/customers/{id}/pets/{petId}` | `medical_records.view` (Scope) |
| DOC-SCHED-001 | برنامه کاری من | `GET/POST /doctor/schedule` | `doctors.manage_own_schedule` |
| DOC-SCHED-002 | مرخصی‌های من | `GET/POST /doctor/leaves` | `doctors.manage_own_leaves` |
| DOC-REP-001 | گزارش عملکرد من | `GET /doctor/reports` | `reports.doctor_self` |
| DOC-PROF-001 | پروفایل من | `GET/PUT /doctor/profile` | `doctors.edit_self` |
| DOC-NOTIF-001 | اعلان‌های من | `GET /doctor/notifications` | واردشده |
| DOC-LOGOUT | خروج | `POST /logout` | واردشده |

> تعداد صفحات پنل پزشک: ۱۵

## 3. پنل مشتری (`/customer/*`)

| Page ID | صفحه | Route | مجوز |
|---|---|---|---|
| CUS-DASH-001 | داشبورد مشتری | `GET /customer/dashboard` | واردشده (Scope خود) |
| CUS-PETS-001 | حیوانات من | `GET /customer/pets` | `pets.view_own` |
| CUS-PETS-002 | Modal افزودن حیوان | `GET/POST /customer/pets` (Modal + Partial) | `pets.create_own` |
| CUS-PETS-003 | پروفایل حیوان من | `GET /customer/pets/{id}` | `pets.view_own` |
| CUS-PETS-004 | ویرایش حیوان من | `GET/PUT /customer/pets/{id}/edit` | `pets.edit_own` |
| CUS-PETS-005 | سوابق مجاز حیوان | `GET /customer/pets/{id}/records` | `medical_records.view_own` |
| CUS-BOOK-001 | رزرو نوبت | `GET/POST /customer/book` | `appointments.create` |
| CUS-APPT-001 | نوبت‌های من | `GET /customer/appointments` | `appointments.view_own` |
| CUS-APPT-002 | جزئیات/لغو نوبت | `GET /customer/appointments/{id}` | `appointments.view_own` |
| CUS-PROF-001 | پروفایل من | `GET/PUT /customer/profile` | واردشده |
| CUS-LOGOUT | خروج | `POST /logout` | واردشده |

> تعداد صفحات پنل مشتری: ۱۱

## جمع‌بندی

| بخش | تعداد شناسه صفحه |
|---|---|
| عمومی/سیستمی (ورود ۳، خطاها ۴، ریشه ۱، ۸ مرحله نصب ۸) | ۱۶ |
| مدیریت | ۴۴ |
| پزشک | ۱۵ |
| مشتری | ۱۱ |
| **جمع** | **۸۶** |

> هر Page ID در مستندات صفحه (`docs/04-ui-ux/<panel>/PAGES.md`) با جزئیات کامل قالب Page Spec آمده است. مسیرهای `/api/*` (مانند `/api/slots`) در SITEMAP به‌عنوان صفحه مستقل شمارش نمی‌شوند و در P14/P11 مستند شده‌اند.
