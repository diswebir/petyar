# Component Library — کتابخانه کامپوننت‌ها

هر کامپوننت دارای Props/Variantها، حالت‌ها و قواعد استفاده است. نام‌گذاری با پیشوند `x-` در Blade (`<x-button>`, `<x-modal>`...).

## Button
- واریانت‌ها: `primary`, `secondary`, `ghost`, `danger`, `link`.
- اندازه: `sm`, `md`, `lg`.
- حالت‌ها: default, hover, focus, active, disabled, loading.
- قواعد: در حین ارسال `disabled` + spinner؛ عملیات مخرب با `danger` + ConfirmDialog.

## Input / Textarea / Select / Combobox
- ساختار: Label، Helper، Error، Required (*)، آیکون اختیاری.
- اعتبارسنجی inline پس از blur/ارسال؛ پیام فارسی.
- Combobox برای جست‌وجوی مشتری/پزشک/حیوان (debounce).

## DatePicker (شمسی)
- ورودی شمسی با نمایش `1403/09/24`، انتخاب با تقویم popover، پشتیبانی هفته از شنبه، مسدودسازی تاریخ‌های غیرمجاز (مثل تعطیلات/گذشته در رزرو).
- ذخیره، میلادی می‌شود؛ اعتبارسنجی کبیسه.

## TimePicker
- انتخاب ساعت با گام قابل تنظیم (مثلاً 10 یا 15 دقیقه) یا ورودی آزاد با اعتبارسنجی.

## FileUpload
- Drag & drop + کلیک، پیش‌نمایش تصویر، محدودیت نوع/حجم از تنظیمات، حذف قبل از ارسال، نوار پیشرفت، خطای قابل فهم.

## Table
- ستون‌های قابل مرتب‌سازی، Pagination، حالت Loading (skeleton)، Empty، Error، Responsive (کارت در موبایل یا اسکرول افقی).
- ردیف اقدام‌ها با Dropdown برای عملیات ثانویه.

## Card / StatCard
- StatCard: عنوان، مقدار، تغییر (اختیاری)، آیکون، رنگ معنایی.

## Modal
- اندازه `sm/md/lg/xl`، عنوان، بدنه، فوتر اقدام؛ Focus Trap؛ بستن با Esc/کلیک بیرون (پیکربندی)؛ اگر فرم حساس است، جلوگیری از دوبار ارسال.

## Drawer
- برای جزئیات نوبت/فیلترها در موبایل؛ از سمت راست (RTL).

## Badge
- رنگ معنایی + متن + آیکون اختیاری. برای وضعیت نوبت و وضعیت حیوان (Unvisited/Visited با آیکون متفاوت).

## Alert / Toast
- Alert ثابت داخل صفحه (خطا/هشدار/موفقیت/اطلاع).
- Toast گذرا (۳–۵ ثانیه) برای عملیات سریع.

## Tabs / Breadcrumbs / Pagination / Stepper
- Tabs برای بخش‌های پروفایل؛ Breadcrumbs برای مسیر صفحات؛ Pagination با شمارنده؛ Stepper برای Web Installer ۸مرحله‌ای.

## Calendar (اختصاصی)
- نماهای روز/هفته/ماه؛ رویدادها با رنگ+برچسب وضعیت؛ فیلتر وضعیت؛ کلیک روی اسلات آزاد برای رزرو؛ کلیک روی رویداد برای Drawer جزئیات.
- نمایش تعطیلات و شیفت‌ها به‌صورت لایه.

## Chart
- Wrapper روی Chart.js با پشتیبانی RTL و برچسب فارسی؛ حالت Loading/Empty.

## EmptyState / Skeleton / ConfirmDialog / PermissionDeniedState
- EmptyState: آیکون + عنوان + توضیح + CTA.
- ConfirmDialog: برای حذف/لغو/بازیابی با متن تأیید.
- PermissionDeniedState: صفحه ۴۰۳ فارسی با دکمه بازگشت به داشبورد.

## SearchBox / FilterPanel
- SearchBox با debounce؛ FilterPanel تاشو در موبایل، کنار در دسکتاپ.

## قواعد نام‌گذاری کلاس‌ها
- کلاس‌های Component بر پایه Utilityهای Tailwind + اجزای معنایی (`.btn`, `.card`, `.badge`). توکن رنگ/فاصله از CSS Variables.
