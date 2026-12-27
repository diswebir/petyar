# تایپوگرافی فارسی (Typography)

**شناسه سند:** `DOC-UX-004` | **نسخه:** `1.0`

## ۱. فونت منتخب
- **فونت اصلی:** **Vazirmatn** (نسخه `FD` یا Variable با `font-feature-settings` برای ارقام فارسی/لاتین)، مجوز `OFL-1.1`.
- **نحوه بارگذاری:** کاملاً **Self-Hosted** در `public/fonts/` (`Vazirmatn-Regular.woff2`, `Medium`, `SemiBold`, `Bold` + `Vazirmatn[wght].woff2`) با `font-display: swap` — **صفر درخواست به Google Fonts یا CDN**.
- **فونت جایگزین (Fallback):** `'Vazirmatn', system-ui, -apple-system, 'Segoe UI', Tahoma, sans-serif`.
- **فونت PDF (`mPDF`):** کپی TTF `Vazirmatn-Regular.ttf` و `Vazirmatn-Bold.ttf` در `storage/fonts/` برای اتصال دقیق حروف فارسی و RTL.

## ۲. مقیاس اندازه فونت (Type Scale)
| سطح | اندازه | وزن | ارتفاع خط (`line-height`) | کاربرد |
|---|---|---|---|---|
| `h1` (عنوان صفحه) | `24px` (`1.5rem`) | `700` (Bold) | `1.5` | تیتر اصلی بالای هر صفحه |
| `h2` (عنوان بخش) | `18px` (`1.125rem`) | `600` (SemiBold) | `1.55` | عنوان کارت‌ها و Modal |
| `h3` (زیرعنوان) | `16px` (`1rem`) | `600` (SemiBold) | `1.6` | تیتر تب‌ها و گروه‌های فرم |
| `body` (متن پایه) | `14px` (`0.875rem`) | `400` (Regular) | `1.75` | متن‌ها، جداول، فرم‌ها |
| `body-sm` | `13px` (`0.8125rem`) | `400/500` | `1.65` | توضیحات، راهنمای فیلد، ردیف فشرده |
| `caption` / `badge` | `12px` (`0.75rem`) | `500` (Medium) | `1.5` | Badge، تاریخ کوتاه، Breadcrumb، خطای فرم |
| `kpi` (عدد شاخص) | `28px` (`1.75rem`) | `700` (Bold) | `1.2` | عدد بزرگ کارت KPI با `tabular-nums` |

## ۳. قوانین تایپوگرافی RTL و ارقام
- کدهای یکتا (`CUS-1405-00001`، `PET-...`، `APT-...`)، شماره موبایل، ایمیل، ساعت (`09:30`) و تاریخ شمسی (`1405/09/24`) داخل `<span dir="ltr" class="tabular-nums">` قرار می‌گیرند تا جهت اسلش و خط تیره در RTL برعکس نشود.
- در جداول آماری از `font-variant-numeric: tabular-nums` استفاده می‌شود تا ستون اعداد هم‌تراز باشند.
- فیلدهای ورودی شماره موبایل، کد ملی، ایمیل و تاریخ به طور خودکار ارقام فارسی/عربی را به لاتین نرمال‌سازی می‌کنند.
