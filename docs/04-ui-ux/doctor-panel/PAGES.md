# Doctor Panel Pages — مستند صفحات پنل پزشک

## DOC-DASH — داشبورد پزشک
- **Route**: `GET /doctor/dashboard`
- **Components**: StatCard (نوبت امروز، در انتظار تأیید، مراجعات هفته، بیماران من)، فهرست نوبت‌های امروز، دسترسی سریع به تقویم
- **Data Source**: فقط داده‌های پزشک جاری (`doctor_id = auth doctor.id`)
- **Permissions**: `dashboard.view`, `appointment.view`
- **States**: Loading/Empty/Error

## DOC-CAL — تقویم اختصاصی
- **Route**: `GET /doctor/calendar`
- **Components**: نما روز/هفته/ماه، فیلتر وضعیت، جست‌وجوی مشتری، لایه تعطیلات/شیفت، Drawer جزئیات نوبت، دکمه ثبت نوبت
- **Permissions**: `appointment.view/create/edit/approve/cancel/complete` (scope=self)
- **Actions**: تأیید، رد (با دلیل)، لغو، شروع، تکمیل، ثبت نوبت از اسلات آزاد
- **States**: روز تعطیل، بدون نوبت، Loading، Error
- **UI Tests**: TEST-CAL-001..003

## DOC-APPT-LIST / DOC-APPT-SHOW
- **Routes**: `/doctor/appointments`, `/doctor/appointments/{id}`
- **Components**: فهرست با فیلتر وضعیت/تاریخ، جزئیات نوبت (مشتری، حیوان، نوع، توضیحات)، دکمه‌های وضعیت، دکمه «ثبت ویزیت»
- **Validation**: گذارهای مجاز فقط؛ دلیل لغو در لغو/رد الزامی
- **UI Tests**: TEST-BOOKING-011 (UI)

## DOC-APPT-CREATE
- **Route**: `GET/POST /doctor/appointments/create`
- **Components**: انتخاب مشتری/حیوان (از میان مجازها)، تاریخ شمسی، اسلات‌های سرور
- **Validation**: فقط اسلات آزاد؛ محدودیت‌های سمت سرور

## DOC-VISIT-FORM — ثبت/تکمیل ویزیت
- **Route**: `GET/POST /doctor/visits/{appointmentId}` (یا ایجاد ویزیت از پرونده)
- **Components**: فرم دسته‌بندی‌شده (شکایت اصلی، تشخیص، یادداشت، اقدامات، توصیه‌ها، تاریخ مراجعه بعدی، افزودن بیماری/حساسیت/واکسن)، دکمه ذخیره Draft و تکمیل
- **Permissions**: `medical_record.create/edit`
- **Business**: تکمیل → وضعیت `completed` نوبت + تغییر حیوان به Visited در صورت اولین ویزیت
- **UI Tests**: TEST-MED-001، TEST-PET-002

## DOC-PATIENTS / DOC-PET-SHOW
- **Routes**: `/doctor/patients`, `/doctor/pets/{id}`
- **Components**: فهرست مشتریان/حیوانات مجاز، پرونده حیوان (خواندن سوابق مجاز؛ ثبت ویزیت/بیماری/حساسیت/واکسن)
- **Permissions**: `pet.view`, `medical_record.view/create/edit` (scope=allowed)
- **Access Rule**: فقط حیوانات مشتریان اختصاص‌یافته یا دارای سابقه ویزیت این پزشک

## DOC-SCHEDULE
- **Route**: `GET/POST /doctor/schedule`
- **Components**: ویرایشگر بازه‌های هفتگی (زیرمجموعه ساعت کلینیک)، ثبت مرخصی/روز عدم فعالیت
- **Permissions**: `doctor_schedule.configure` (scope=self)

## DOC-PROFILE
- **Route**: `GET/POST /doctor/profile`
- **Components**: ویرایش اطلاعات پایه، تغییر رمز
