# Customer Panel Pages — مستند صفحات پنل مشتری

قاعده حاکم: هیچ داده‌ای خارج از مالکیت مشتری جاری نمایش داده یا قابل تغییر نیست.

## CUS-DASH — داشبورد مشتری
- **Route**: `GET /customer/dashboard`
- **Components**: StatCard (تعداد حیوانات، ویزیت‌شده، ویزیت‌نشده)، کارت «نزدیک‌ترین نوبت»، فهرست نوبت‌های آینده، آخرین مراجعات، کارت پزشک اختصاصی، دکمه‌های سریع «رزرو نوبت» و «افزودن حیوان»، اعلان‌های داخلی
- **Permissions**: `dashboard.view` (scope=self)
- **States**: Loading/Skeleton، Empty (بدون حیوان → CTA افزودن)، Error

## CUS-PETS — حیوانات من (کارت‌محور)
- **Route**: `GET /customer/pets`
- **Components**: گرید کارت حیوان: تصویر، نام، نوع، نژاد، سن محاسبه‌شده، Badge وضعیت ویزیت (رنگ+آیکون+متن)، تاریخ آخرین مراجعه، نوبت بعدی، دکمه پروفایل، دکمه «رزرو نوبت»، دکمه «افزودن حیوان»
- **Business**: نمایش شمارنده سقف ویزیت‌نشده (مثلاً «۲ از ۳ ظرفیت»)؛ در صورت پر بودن، دکمه افزودن با توضیح غیرفعال یا منجر به پیام مناسب
- **Permissions**: `pet.view/create`
- **UI Tests**: TEST-CP-002، TEST-PET-001

## CUS-PET-ADD — Modal افزودن حیوان (FR-024)
- **Route**: Modal از `/customer/pets` (`POST /customer/pets`)
- **Components**: فرم دسته‌بندی‌شده (اطلاعات پایه، مشخصات، تصویر، حساسیت‌ها)، آپلود+پیش‌نمایش تصویر، نوع→نژاد وابسته، تاریخ تولد شمسی، جنسیت، دکمه ذخیره با Loading، پیام موفقیت
- **Validation**: سمت کلاینت (لحظه‌ای) + سمت سرور؛ جلوگیری از ثبت مکرر (disable + idempotency)؛ سقف ویزیت‌نشده در سرور
- **States**: Loading، Validation Error فیلدی، Success (به‌روزرسانی فهرست بدون رفرش کامل)، خطای سرور
- **UI Tests**: TEST-PET-005، TEST-PET-006

## CUS-PET-SHOW — پروفایل حیوان
- **Route**: `GET /customer/pets/{id}`
- **Components**: اطلاعات حیوان، سوابق مجاز (ویزیت‌های خلاصه، واکسن‌ها، بیمه، شناسنامه)، مدارک مجاز
- **Permissions**: `pet.view` (owner check)

## CUS-BOOKING — رزرو نوبت
- **Route**: `GET/POST /customer/bookings/create`
- **Components**: انتخاب حیوان (فقط حیوانات خودم)، انتخاب پزشک (اختصاصی؛ در صورت مجاز بودن، پزشک دیگر)، DatePicker شمسی، نمایش اسلات‌های آزاد (AJAX از Availability Engine)، توضیحات
- **Validation**: اسلات آزاد سمت سرور، محدودیت‌های FR-018، حداقل فاصله و افق رزرو
- **States**: بدون اسلات آزاد («در این روز زمان آزادی نیست»)، تداخل هم‌زمان («این زمان دیگر آزاد نیست» + بازخوانی)، Loading ارسال
- **UI Tests**: TEST-BOOKING-001 (UI)، TEST-AVAIL-001

## CUS-APPT-LIST / CUS-APPT-SHOW
- **Routes**: `/customer/appointments`, `/customer/appointments/{id}`
- **Components**: فهرست نوبت‌های من با وضعیت (رنگ+آیکون+متن)، جزئیات، دکمه لغو (طبق سیاست لغو)
- **Validation**: لغو پس از `cancel_cutoff_minutes` غیرفعال با توضیح
- **UI Tests**: TEST-BOOKING-016

## CUS-RECUR — مراجعات دوره‌ای من
- **Route**: `GET /customer/recurring`
- **Components**: فهرست برنامه‌های دوره‌ای، نمونه‌های آینده، اقدام لغو یک نمونه/کل مجموعه

## CUS-PROFILE — پروفایل
- **Route**: `GET/POST /customer/profile`
- **Components**: ویرایش اطلاعات تماس، تغییر رمز
