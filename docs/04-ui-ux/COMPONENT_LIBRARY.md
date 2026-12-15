# COMPONENT LIBRARY — کتابخانه کامپوننت‌ها

نسخه: 1.0 (PLAN) — تاریخ: 2026-12-15

> هر کامپوننت شامل واریانت‌ها، حالت‌ها (Default/Loading/Disabled/Error/Empty در صورت کاربرد)، قواعد RTL و دسترس‌پذیری است. کلاس‌های Tailwind + CSS variables؛ پیاده‌سازی در `resources/views/components/*` و `resources/assets/js/modules/*`.

| # | کامپوننت | واریانت‌ها | حالت‌ها | نکات RTL/دسترس‌پذیری |
|---|---|---|---|---|
| 1 | **Button** | primary, secondary, outline, ghost, danger, icon-only؛ اندازه sm/md/lg | Default, Hover, Active, Focus, Loading (spinner + disabled), Disabled | `aria-busy` در Loading؛ آیکون سمت راست متن در RTL |
| 2 | **Link** | inline, standalone | Hover, Focus, Visited | Focus ring |
| 3 | **Form / Field wrapper** | — | Default, Focus, Error, Disabled, Help | `label for`، `aria-describedby` برای راهنما/خطا |
| 4 | **Input** | text, number, tel, email, password (toggle), search | Default, Focus, Filled, Error, Disabled, Readonly | ورودی عددی/تاریخ `dir=ltr`؛ placeholder فارسی |
| 5 | **Textarea** | — | مشابه Input | auto-resize اختیاری |
| 6 | **Select** | native (استاندارد) + جست‌وجوپذیر (اختیاری) | Default, Open, Error, Disabled | گزینه خالی «انتخاب کنید» |
| 7 | **Checkbox / Radio / Switch** | — | Checked, Unchecked, Indeterminate, Disabled, Focus | برچسب کلیک‌پذیر |
| 8 | **Jalali Date Picker** | single date, datetime, range (اختیاری) | Default, Open, Selected, Today, Disabled, Error | شروع هفته شنبه؛ ناوبری ماه/سال؛ تعطیلات نشان‌دار؛ ارسال میلادی ISO |
| 9 | **Time Picker** | select ساعت/دقیقه یا input time | Default, Error | نمایش ۲۴ساعته `HH:MM` |
| 10 | **Table** | data table، compact | Default, Loading (skeleton rows), Empty, Sort, Row-hover | سرستون قابل مرتب‌سازی با `aria-sort`؛ در موبایل تبدیل به کارت |
| 11 | **Card** | stat card, pet card, info card | Default, Hover, Selected, Empty | Pet Card حالت Visited/Unvisited متمایز |
| 12 | **Modal** | small, medium, large, fullscreen-mobile | Open, Closing, Loading content | Focus trap، Esc، `role=dialog aria-modal` |
| 13 | **Drawer** | right (RTL) side panel | Open, Closing | برای منوی موبایل و جزئیات لاگ |
| 14 | **Dropdown / Menu** | action menu, user menu, filter menu | Open, Selected, Disabled | بستن با Esc/کلیک بیرون |
| 15 | **Badge** | status (8 وضعیت)، count، neutral | Default, With icon | همیشه آیکون + متن برای وضعیت |
| 16 | **Alert** | info, success, warning, error؛ dismissible | Default, Dismissed | `role=alert` برای خطا |
| 17 | **Toast** | success, error, info, warning | Enter, Visible (4s), Exit | `aria-live=polite`؛ صف پیام‌ها |
| 18 | **Tooltip** | top/bottom/start/end | Visible, Hidden | `aria-describedby`؛ فقط hover/focus |
| 19 | **Tabs** | line, pill | Active, Disabled | نقش‌های ARIA tablist/tab/tabpanel؛ ناوبری با جهت‌ها |
| 20 | **Pagination** | numbered + prev/next | Active, Disabled | نمایش «۱ از ۱۲»؛ تعداد در صفحه |
| 21 | **Breadcrumbs** | — | — | جداکننده `/`؛ `aria-label` |
| 22 | **Calendar (views)** | day, week, month؛ doctor personal, admin aggregate | Loading, Empty, Event states | Legend رنگ+آیکون؛ در موبایل نمای روز/لیست |
| 23 | **Charts** | line, bar, donut (ApexCharts محلی) | Loading skeleton, Empty, Error | alt/aria-label خلاصه داده؛ رنگ‌های Design System |
| 24 | **Skeleton / EmptyState / ErrorState** | card, table, chart | — | EmptyState با آیکون+عنوان+توضیح+CTA |
| 25 | **Filter Bar** | search + selectها + date range + دکمه پاک‌سازی | Collapsed در موبایل (Drawer) | برچسب‌های روشن؛ ذخیره در Query string |
| 26 | **Avatar / Pet Avatar** | initials, image, placeholder | — | alt معنادار |
| 27 | **File Upload** | image (preview+dropzone)، document | Empty, Preview, Uploading (progress), Error | اعتبارسنجی نوع/حجم؛ پیش‌نمایش تصویر؛ حذف قابل بازگشت |
| 28 | **Timeline** | medical timeline, history timeline | Empty | نشان نوع رکورد با آیکون+برچسب |
| 29 | **Stat Card** | KPI با delta اختیاری | Loading, Empty (0), Error | اعداد tabular؛ واحد/بازه زیر عدد |
| 30 | **Permission Denied page** | — | — | پیام فارسی + دکمه بازگشت داشبورد |

## قواعد پیاده‌سازی مشترک

- هر کامپوننت یک template قابل استفاده مجدد با ورودی‌های مشخص (props) دارد؛ منطق تجاری در آن نیست.
- کلاس‌های وضعیت (`is-loading`, `is-error`, `aria-invalid`) از CSS variables استفاده می‌کنند تا با White Label سازگار بمانند.
- در `COMPONENT_LIBRARY` هر کامپوننت باید حداقل یک UI Test Case در P19 داشته باشد (پوشش حداقل برای Modal، Table، DatePicker، Toast، Calendar، FileUpload).
- بدون استفاده از کتابخانه UI خارجی (Bootstrap/jQuery)؛ Alpine.js فقط برای رفتارهای سبک.
