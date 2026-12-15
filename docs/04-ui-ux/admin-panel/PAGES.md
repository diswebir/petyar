# Admin Panel Pages — مستند صفحات پنل مدیریت

قالب هر صفحه: Page ID | Purpose | Route | Layout | Components | Data Source | Permissions | Actions | Validation | States | Responsive | Acceptance | UI Tests.

## ADM-DASH — داشبورد مدیریت
- **Route**: `GET /admin/dashboard`
- **Layout**: Header + StatCard Grid + Charts + Tables
- **Components**: StatCard×N، Chart (روند مراجعات)، Table (نوبت‌های امروز/در انتظار)، Filter بازه زمانی
- **Data Source**: appointments, visits, customers, pets, doctors (تجمیعی)
- **Permissions**: `dashboard.view`, `report.view`
- **Actions**: تغییر بازه، پرش به نوبت‌ها/گزارش‌ها
- **States**: Loading/Skeleton، Empty (بدون داده در بازه)، Error
- **Acceptance**: اعداد مطابق تعریف FR-004؛ تفکیک رزرو/مراجعه
- **UI Tests**: TEST-DASH-001..003

## ADM-CUST-LIST — فهرست مشتریان
- **Route**: `GET /admin/customers`
- **Components**: SearchBox، FilterPanel (وضعیت، پزشک)، Table (نام، موبایل، کد، پزشک، وضعیت، تعداد حیوان)، Pagination، دکمه «مشتری جدید»
- **Permissions**: `customer.view`
- **Actions**: مشاهده، ویرایش، بایگانی (ConfirmDialog)
- **States**: Loading/Empty/NoResults/Error
- **UI Tests**: TEST-CUST-001

## ADM-CUST-FORM — ایجاد/ویرایش مشتری
- **Route**: `GET/POST /admin/customers/create`, `/admin/customers/{id}/edit`
- **Components**: فرم گروه‌بندی‌شده (اطلاعات پایه، تماس، آدرس، توضیحات مدیریتی)
- **Validation**: نام الزامی، موبایل معتبر و یکتا، ایمیل معتبر (اختیاری)، کد ملی (اختیاری با بررسی قالب)
- **Actions**: ذخیره، انصراف
- **UI Tests**: TEST-CUST-001

## ADM-CUST-SHOW — پروفایل مشتری
- **Route**: `GET /admin/customers/{id}`
- **Components**: Header اطلاعات خلاصه، Tabs (حیوانات، نوبت‌ها، مراجعات، توضیحات، تاریخچه تغییرات)، بخش اختصاص پزشک
- **Permissions**: `customer.view`, `doctor.assign`
- **Actions**: ویرایش، بایگانی، افزودن حیوان، رزرو نوبت، تغییر پزشک
- **UI Tests**: TEST-CUST-002

## ADM-PET-LIST / ADM-PET-SHOW / ADM-PET-FORM
- **Routes**: `/admin/pets`, `/admin/pets/{id}`, `/admin/pets/create|edit`
- **Components**: جدول/کارت حیوانات، فیلتر نوع/وضعیت ویزیت، پروفایل حیوان با Tabs (اطلاعات، پرونده پزشکی، واکسن، بیمه، مدارک)، فرم افزودن/ویرایش
- **Permissions**: `pet.view/create/edit`
- **Validation**: نوع الزامی، نژاد وابسته، تاریخ تولد معتبر شمسی/میلادی، وزن مثبت، تصویر معتبر
- **UI Tests**: TEST-PET-003..006

## ADM-PET-TYPES — انواع حیوانات و نژادها
- **Route**: `GET/POST /admin/pet-types`
- **Components**: جدول نوع، نژادهای هر نوع، Modal/فرم افزودن/ویرایش، فعال/غیرفعال
- **Permissions**: `pet_type.configure`

## ADM-DOC-LIST / ADM-DOC-FORM / ADM-DOC-SCHED
- **Routes**: `/admin/doctors`, `/admin/doctors/create|edit`, `/admin/doctors/{id}/schedule`
- **Components**: جدول پزشکان، فرم پروفایل (تخصص، شماره پروانه، مدت ویزیت، استراحت)، ویرایشگر برنامه هفتگی و مرخصی
- **Permissions**: `doctor.view/create/edit/configure`
- **Validation**: نام کاربری یکتا، موبایل/ایمیل، بازه‌های معتبر و زیرمجموعه ساعت کلینیک
- **UI Tests**: TEST-DOCTOR-001..003

## ADM-CLINIC-HOURS / ADM-HOLIDAYS / ADM-APPT-TYPES
- **Routes**: `/admin/scheduling/hours`, `/admin/scheduling/holidays`, `/admin/appointment-types`
- **Components**: ویرایشگر بازه‌های هر روز هفته (چند بازه)، فهرست تعطیلات با نوع، CRUD انواع مراجعه
- **Permissions**: `schedule.configure`

## ADM-CALENDAR
- **Route**: `GET /admin/calendar`
- **Components**: نوار ابزار (پزشک تجمیعی/تکی، نما، تاریخ شمسی)، Calendar، Drawer جزئیات، دکمه ثبت نوبت
- **Permissions**: `appointment.view/create`
- **UI Tests**: TEST-CAL-001..002

## ADM-APPT-LIST / SHOW / CREATE
- **Routes**: `/admin/appointments`, `/admin/appointments/{id}`, `/admin/appointments/create`
- **Components**: فیلتر وضعیت/پزشک/بازه/مشتری، جدول، drawer جزئیات، فرم چندمرحله‌ای ثبت نوبت با اسلات‌های سرور
- **Permissions**: `appointment.view/create/edit/approve/cancel/complete`
- **Validation**: حیوان متعلق به مشتری، اسلات آزاد، محدودیت‌ها
- **UI Tests**: TEST-BOOKING-001 (UI)، TEST-BOOKING-010

## ADM-RECUR
- **Route**: `GET /admin/recurring-schedules`
- **Components**: جدول برنامه‌ها، فرم ایجاد (فرکانس، پایان، ساعت، حیوان/پزشک)، وضعیت، اقدام لغو

## ADM-MEDICAL
- **Route**: `GET /admin/pets/{id}/medical`
- **Components**: Timeline ویزیت‌ها، بخش بیماری/حساسیت/واکسن، مدارک، مشاهده کامل (بدون ویرایش بدون مجوز)

## ADM-SETTINGS / ADM-WHITELABEL
- **Routes**: `/admin/settings/{group}`, `/admin/settings/white-label`
- **Components**: منوی گروه‌های تنظیمات، فرم تایپ‌شده هر گروه (toggle/عدد/متن/فایل)، بخش White Label (لوگو/فاوآیکون/تصویر ورود/رنگ‌ها)
- **Permissions**: `settings.view/configure`, `white_label.configure`
- **Validation**: نوع/دامنه هر تنظیم؛ آپلود برند با محدودیت نوع/حجم
- **UI Tests**: TEST-SET-001، TEST-WL-001

## ADM-LOGS
- **Route**: `GET /admin/logs`
- **Components**: فیلترها (دسته، رویداد، کاربر، نقش، ماژول، بازه، وضعیت، جست‌وجو)، جدول، جزئیات رویداد (بدون داده حساس)
- **Permissions**: `activity_log.view/export`

## ADM-REPORTS
- **Routes**: `/admin/reports`, `/admin/reports/{report}`
- **Components**: انتخاب گزارش، فیلتر ترکیبی، جدول، نمودار، خروجی CSV/Excel/PDF/چاپ
- **Permissions**: `report.view/export`

## ADM-BACKUP
- **Route**: `GET /admin/backups`
- **Components**: دکمه بکاپ دستی، تنظیمات زمان‌بندی، فهرست بکاپ‌ها (وضعیت/حجم/سلامت/ارسال)، بازیابی (Confirm)، تنظیمات Telegram/Bale و تست اتصال
- **Permissions**: `backup.view/configure/run/restore`
- **UI Tests**: TEST-BACKUP-001..003

## ADM-USERS / ADM-PROFILE
- **Routes**: `/admin/users`, `/admin/profile`
- **Components**: فهرست کاربران، مدیریت نقش/فعال‌بودن، پروفایل شخصی و تغییر رمز
