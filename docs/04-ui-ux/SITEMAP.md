# Sitemap — نقشه صفحات سه پنل

## 1. صفحات عمومی (بدون احراز هویت یا نصب)

| Page ID | مسیر | توضیح |
|---|---|---|
| PUB-LOGIN | `/login` | ورود کاربران (صفحه اصلی دامنه) |
| PUB-INSTALL | `/install` | Web Installer ۸مرحله‌ای (فقط تا قبل از قفل‌شدن) |
| PUB-403/404/419/429/500 | `/403`, `/404`, ... | صفحات خطای فارسی |

> هیچ صفحه Landing یا ثبت‌نام عمومی وجود ندارد (FR بخش ۲ Master Prompt).

## 2. پنل مدیریت (`/admin`)

| Page ID | مسیر | توضیح |
|---|---|---|
| ADM-DASH | `/admin/dashboard` | داشبورد مدیریت |
| ADM-CUST-LIST | `/admin/customers` | فهرست مشتریان |
| ADM-CUST-FORM | `/admin/customers/create`, `/admin/customers/{id}/edit` | ایجاد/ویرایش مشتری |
| ADM-CUST-SHOW | `/admin/customers/{id}` | پروفایل مشتری (حیوانات، نوبت‌ها، توضیحات، تاریخچه) |
| ADM-PET-LIST | `/admin/pets` | فهرست حیوانات |
| ADM-PET-SHOW | `/admin/pets/{id}` | پروفایل حیوان (پرونده، واکسن، بیمه، مدارک) |
| ADM-PET-FORM | `/admin/pets/create`, `/admin/pets/{id}/edit` | ایجاد/ویرایش حیوان |
| ADM-PET-TYPES | `/admin/pet-types` | انواع حیوانات و نژادها |
| ADM-DOC-LIST | `/admin/doctors` | فهرست پزشکان |
| ADM-DOC-FORM | `/admin/doctors/create`, `/admin/doctors/{id}/edit` | ایجاد/ویرایش پزشک |
| ADM-DOC-SCHED | `/admin/doctors/{id}/schedule` | برنامه کاری و مرخصی پزشک |
| ADM-CLINIC-HOURS | `/admin/scheduling/hours` | ساعات کاری کلینیک |
| ADM-HOLIDAYS | `/admin/scheduling/holidays` | تعطیلات |
| ADM-CALENDAR | `/admin/calendar` | تقویم تجمیعی/اختصاصی پزشکان |
| ADM-APPT-LIST | `/admin/appointments` | فهرست و فیلتر نوبت‌ها |
| ADM-APPT-SHOW | `/admin/appointments/{id}` | جزئیات نوبت |
| ADM-APPT-CREATE | `/admin/appointments/create` | ثبت نوبت از پنل مدیریت |
| ADM-RECUR | `/admin/recurring-schedules` | برنامه‌های دوره‌ای |
| ADM-APPT-TYPES | `/admin/appointment-types` | انواع مراجعه |
| ADM-MEDICAL | `/admin/pets/{id}/medical` | پرونده پزشکی (مشاهده کامل) |
| ADM-SETTINGS | `/admin/settings/{group}` | تنظیمات گروه‌بندی‌شده |
| ADM-WHITELABEL | `/admin/settings/white-label` | برندسازی |
| ADM-LOGS | `/admin/logs` | مانیتورینگ و لاگ‌ها (فیلتر) |
| ADM-REPORTS | `/admin/reports` و `/admin/reports/{report}` | گزارش‌ها |
| ADM-BACKUP | `/admin/backups` | پشتیبان‌گیری و بازیابی |
| ADM-USERS | `/admin/users` | کاربران و نقش‌ها |
| ADM-PROFILE | `/admin/profile` | پروفایل و تغییر رمز |

## 3. پنل پزشک (`/doctor`)

| Page ID | مسیر | توضیح |
|---|---|---|
| DOC-DASH | `/doctor/dashboard` | داشبورد پزشک |
| DOC-CAL | `/doctor/calendar` | تقویم اختصاصی (روز/هفته/ماه) |
| DOC-APPT-LIST | `/doctor/appointments` | نوبت‌های من |
| DOC-APPT-SHOW | `/doctor/appointments/{id}` | جزئیات و اقدام‌ها (تأیید/رد/لغو/تکمیل) |
| DOC-APPT-CREATE | `/doctor/appointments/create` | ثبت نوبت از تقویم |
| DOC-VISIT-FORM | `/doctor/visits/{appointmentId}` یا `/doctor/pets/{petId}/visits/create` | ثبت/تکمیل ویزیت |
| DOC-PATIENTS | `/doctor/patients` | مشتریان/حیوانات مجاز |
| DOC-PET-SHOW | `/doctor/pets/{id}` | پرونده حیوان مجاز |
| DOC-SCHEDULE | `/doctor/schedule` | برنامه کاری و مرخصی من |
| DOC-PROFILE | `/doctor/profile` | پروفایل و تغییر رمز |

## 4. پنل مشتری (`/customer`)

| Page ID | مسیر | توضیح |
|---|---|---|
| CUS-DASH | `/customer/dashboard` | داشبورد مشتری |
| CUS-PETS | `/customer/pets` | حیوانات من (کارت‌ها) |
| CUS-PET-SHOW | `/customer/pets/{id}` | پروفایل حیوان و سوابق مجاز |
| CUS-PET-ADD | Modal در `/customer/pets` | افزودن حیوان (Modal) |
| CUS-BOOKING | `/customer/bookings/create` | رزرو نوبت (ویرد انتخاب پزشک/حیوان/زمان آزاد) |
| CUS-APPT-LIST | `/customer/appointments` | نوبت‌های من |
| CUS-APPT-SHOW | `/customer/appointments/{id}` | جزئیات و لغو |
| CUS-RECUR | `/customer/recurring` | مراجعات دوره‌ای من |
| CUS-PROFILE | `/customer/profile` | پروفایل و تغییر رمز |

## 5. ساختار منو (Navigation)

- **Admin**: داشبورد، مشتریان، حیوانات، پزشکان، تقویم، نوبت‌ها، برنامه‌های دوره‌ای، تنظیمات (زیرمنو گروه‌ها)، گزارش‌ها، مانیتورینگ، پشتیبان‌گیری، کاربران.
- **Doctor**: داشبورد، تقویم، نوبت‌های من، بیماران، برنامه کاری، پروفایل.
- **Customer**: داشبورد، حیوانات من، رزرو نوبت، نوبت‌های من، مراجعات دوره‌ای، پروفایل.
