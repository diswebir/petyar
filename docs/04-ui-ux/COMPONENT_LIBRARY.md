# کتابخانه کامپوننت‌های Blade/Alpine (Component Library)

**شناسه سند:** `DOC-UX-002` | **مسخه:** `1.0` | **پوشه:** `resources/views/components/`

تمام ۲۱ خانواده کامپوننت درخواستی بخش ۱۴.۲ `MASTER_PROMPT.md` پوشش داده شده‌اند:

| # | کامپوننت | فایل Blade | انواع / ویژگی‌ها | دسترس‌پذیری و حالت‌ها |
|---|---|---|---|---|
| 1 | Button | `x-button` | `primary`, `secondary`, `outline`, `ghost`, `danger`؛ اندازه `sm/md/lg` | `disabled`, `loading` (Spinner + جلوگیری از Double-Submit), `aria-busy` |
| 2 | Form & Field | `x-form.field` | Label، نشانگر الزامی (`*`)، متن راهنما، پیام خطای زیر فیلد | `for`/`id` و `aria-describedby` |
| 3 | Input | `x-form.input` | `text`, `password` (با دکمه نمایش/مخفی)، `tel`, `number`, `email`, `time` | `dir="ltr"` خودکار برای موبایل/ایمیل/کد |
| 4 | Textarea | `x-form.textarea` | شمارنده کاراکتر اختیاری | وضعیت خطا و `disabled` |
| 5 | Select / Combobox | `x-form.select` | ساده و جست‌وجوپذیر (Alpine)؛ پشتیبانی Cascading (نوع→نژاد) | `aria-expanded`, کیبورد بالا/پایین |
| 6 | Checkbox / Radio / Toggle | `x-form.toggle` | تک‌گزینه‌ای، چندگزینه‌ای، سوئیچ تنظیمات | `role="switch"`, `aria-checked` |
| 7 | File Upload | `x-form.file` | Drag & Drop، پیش‌نمایش تصویر، نمایش حجم/فرمت مجاز | اعتبارسنجی اولیه + نمایش خطای سرور |
| 8 | Table | `x-table` | هدر چسبان، ستون قابل مرتب‌سازی، اکشن ردیف، حالت کارت در موبایل | Skeleton، Empty، No Results |
| 9 | Card & KPI Card | `x-card`, `x-kpi-card` | هدر، بدنه، فوتر؛ KPI با عنوان، عدد، آیکون، زیرعنوان | Skeleton Loading |
| 10 | Pet Card | `x-pet-card` | اختصاصی `CUS-02` با ۱۰ مؤلفه و تمایز بصری `visited`/`unvisited` | حاشیه/آیکون/Badge/متن/پس‌زمینه |
| 11 | Modal | `x-modal` | اندازه `sm/md/lg/xl`، Backdrop، دکمه بستن | `role="dialog"`, `aria-modal`, Focus Trap, بستن با `Escape` |
| 12 | Drawer | `x-drawer` | کشویی از راست/چپ برای فیلتر پیشرفته، جزئیات نوبت و منوی موبایل | Focus Trap و `Escape` |
| 13 | Dropdown | `x-dropdown` | منوی اکشن ردیف و پروفایل کاربر | تراز خودکار RTL |
| 14 | Badge | `x-badge` | رنگ‌های معنایی + آیکون الزامی برای وضعیت‌ها | `x-status-badge` برای ۸ وضعیت نوبت و ۲ وضعیت ویزیت |
| 15 | Alert | `x-alert` | `info`, `success`, `warning`, `danger`، قابل بستن | `role="alert"` |
| 16 | Toast Notification | `x-toast` | بالا-چپ (مناسب RTL)، محوشدن خودکار ۵ ثانیه، قابل بستن | `aria-live="polite"` |
| 17 | Tooltip | `x-tooltip` | نمایش توضیح کوتاه با Hover و Focus | `role="tooltip"` |
| 18 | Tabs | `x-tabs` | تب‌های افقی (اسکرول‌پذیر در موبایل) | `role="tablist"`, `aria-selected` |
| 19 | Pagination | `x-pagination` | شماره‌صفحه فارسی، بعدی/قبلی، نمایش «نمایش ۱ تا ۱۵ از ۱۲۰» | `aria-current="page"` |
| 20 | Breadcrumbs | `x-breadcrumbs` | مسیر صفحه‌ها با جداکننده `chevron-left` (RTL) | `aria-label="مسیر صفحه"` |
| 21 | Calendar & Date Picker | `x-jalali-picker`, `x-jalali-calendar` | تقویم شمسی واقعی (`jalaali-js`)، شنبه-اول، کبیسه، تعطیلات، نمای روز/هفته/ماه | ارسال میلادی (`YYYY-MM-DD`) در فیلد مخفی + نمایش شمسی (`1405/09/24`) |
| 22 | Chart Wrapper | `x-chart` | پوشش Chart.js با فونت `Vazirmatn` و RTL Tooltip | Empty State و دکمه دانلود تصویر/چاپ |
| 23 | State Components | `x-skeleton`, `x-empty-state`, `x-confirm-modal` | لودینگ، حالت خالی، بدون نتیجه جست‌وجو، تأیید حذف/بازیابی | پیام فارسی روشن + CTA |
