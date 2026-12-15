# Design System — سیستم طراحی

جهت‌گیری: **Persian First, RTL First, Mobile Friendly, Desktop Optimized, Accessible**.
نام سیستم: *Petyar UI*.

## 1. اصول طراحی

1. **شفافیت وضعیت**: هر صفحه حالت Loading/Empty/Error/Validation/Permission را دارد.
2. **یکنواختی**: همان دکمه، ورودی، کارت و جدول در همه پنل‌ها با یک رفتار.
3. **اولویت فارسی/RTL**: فاصله‌گذاری، آیکون‌ها و جهت پیمایش راست‌به‌چپ.
4. **دسترس‌پذیری**: کنتراست کافی، حالت Focus، برچسب متنی برای آیکون‌ها، عدم اتکای صرف به رنگ.
5. **تدریجی و سبک**: کامپوننت‌های بدون وابستگی سنگین JS.

## 2. توکن‌های پایه

### 2.1. رنگ (خلاصه — جزئیات در COLOR_SYSTEM.md)
- Primary: Teal `#0E7490` (قابل تغییر از White Label)
- Secondary: Amber `#F59E0B`
- Success `#16A34A`, Warning `#D97706`, Danger `#DC2626`, Info `#2563EB`
- Neutrals: خاکستری‌های 50 تا 900
- Surfaces: `--bg`, `--surface`, `--border`

### 2.2. تایپوگرافی (جزئیات در TYPOGRAPHY.md)
- فونت: Vazirmatn (محلی)
- مقیاس: 12/14/16/18/20/24/30/36
- وزن‌ها: 400/500/600/700
- اعداد نمایشی: فارسی (قابل تنظیم)

### 2.3. فاصله‌گذاری (Spacing)
مقیاس 4px: `4, 8, 12, 16, 20, 24, 32, 40, 48, 64` → کلاس‌های `space-1..space-12`.

### 2.4. Grid و Breakpoints
- Mobile `<640`, Tablet `640–1023`, Desktop `≥1024`, Wide `≥1280`.
- Grid 12 ستونه در Desktop؛ 1 ستونه موبایل.

### 2.5. شعاع گوشه، سایه، z-index
- Radius: `sm 6px`, `md 10px`, `lg 14px`, `full`.
- Shadow: `sm`, `md`, `lg` نرم.
- Z-index: dropdown 1000، drawer 1100، modal 1200، toast 1300.

### 2.6. آیکون‌ها
Lucide SVG (inline) با اندازه‌های 16/20/24.

## 3. کامپوننت‌های هسته (فهرست)

Button (primary/secondary/ghost/danger/loading/disabled) — Inputs — Select — Combobox — Textarea — Checkbox/Radio — Switch — DatePicker شمسی — TimePicker — FileUpload با پیش‌نمایش — Table (sort/paginate/empty/loading) — Card — StatCard — Modal — Drawer — Dropdown — Badge — Alert — Toast — Tooltip — Tabs — Pagination — Breadcrumbs — Stepper (Installer) — Calendar (روز/هفته/ماه) — Chart wrapper — EmptyState — Skeleton — ConfirmDialog — PermissionDeniedState — SearchBox — FilterPanel.

جزئیات رفتاری هر کامپوننت در `COMPONENT_LIBRARY.md`.

## 4. الگوهای صفحه

- **List Page**: Header + Search/Filter + Table/Cards + Pagination + Empty/Loading/Error.
- **Detail Page**: Header با اقدام‌ها + Tabs (اطلاعات/تاریخچه/مدارک) + Timeline.
- **Form Page/Modal**: بخش‌بندی، اعتبارسنجی inline، دکمه ذخیره با Loading، جلوگیری از دوبار ثبت.
- **Dashboard**: StatCards + Charts + Recent Activity.
- **Calendar**: نوار ابزار + نمای روز/هفته/ماه + Panel جزئیات.

## 5. وضعیت‌های UI (اجباری)

| وضعیت | نمایش | مثال |
|---|---|---|
| Default | محتوای عادی | — |
| Loading | Spinner/Skeleton در جای محتوا | بارگذاری جدول |
| Skeleton | اسکلت ردیف/کارت | داشبورد در حال بارگذاری |
| Empty State | آیکون + پیام + CTA | «هنوز حیوانی ثبت نشده» |
| Success | Toast سبز + پیام | ذخیره موفق |
| Error | Alert/Toast سرخ + راهنما | خطای سرور |
| Disabled | کاهش کنتراست + غیرفعال | دکمه در حین ارسال |
| Validation Error | پیام زیر فیلد + حاشیه سرخ | موبایل نامعتبر |
| Permission Denied | صفحه/پیام 403 فارسی | دسترسی پزشک به پرونده غیرمجاز |
| Connection Error | بنر «اتصال برقرار نیست» + تلاش مجدد | قطع اینترنت |
| No Search Results | «نتیجه‌ای یافت نشد» + پیشنهاد تغییر فیلتر | جست‌وجو |

## 6. قواعد RTL

- `dir="rtl"` روی `<html>`؛ کلاس‌های Tailwind منطقی (`ms-*`, `me-*`, `ps-*`, `pe-*`).
- آیکون‌های جهتی آینه می‌شوند (فلش‌ها)، آیکون‌های خنثی نه.
- شماره‌ها و تاریخ‌ها در جای مناسب LTR با جهت `unicode-bidi` صحیح نمایش داده می‌شوند.

## 7. دسترس‌پذیری (Accessibility)

- کنتراست حداقل WCAG AA.
- همه فیلدها `label` و پیام خطای مرتبط (`aria-describedby`).
- Modal/Drawer با Focus Trap و بستن با Esc.
- دکمه‌ها با متن یا `aria-label`.
- وضعیت‌ها با ترکیب رنگ + آیکون + متن.

## 8. الگوهای Persian First

- اعداد فارسی نمایشی؛ ارقام لاتین در ورودی‌های داده (پذیرش هر دو).
- تاریخ شمسی در همه نمایش‌ها؛ ذخیره میلادی.
- روزهای هفته: شنبه...جمعه؛ هفته از شنبه.
- پیام‌های خطا فارسی و روان، بدون اصطلاح فنی مبهم.
