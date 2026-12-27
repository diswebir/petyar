# سیستم طراحی (Design System) — پتیار (Petyar)

**شناسه سند:** `DOC-UX-001` | **نسخه:** `1.0` | **تاریخ:** `2026-12-15` (`1405/09/24`)

## ۱. جهت‌گیری و هویت بصری
- **حس و حال:** مدرن، مینیمال، تمیز، آرامش‌بخش و طبی-مراقبتی — مناسب استفاده طولانی روزانه پرسنل کلینیک و ساده برای صاحب حیوان روی موبایل.
- **اصول طراحی:**
  - `Persian First & RTL First`: استفاده منحصراً از Logical Properties (`ms-`, `me-`, `ps-`, `pe-`, `text-start`, `text-end`, `rounded-s-`, `border-s-`).
  - `Content & Clarity`: پس‌زمینه خاکستری بسیار روشن (`#F8FAFC`)، کارت‌های سفید با حاشیه ظریف (`#E2E8F0`) و سایه نرم به‌جای کارت‌های شلوغ و رنگارنگ.
  - `Non-Color-Only Semantics`: هیچ وضعیت حیاتی (مانند `Visited`/`Unvisited` یا ۸ وضعیت نوبت) صرفاً با رنگ منتقل نمی‌شود؛ همیشه ترکیب **رنگ + آیکون + برچسب فارسی** (و در کارت حیوان، الگوی حاشیه/متن).
  - `White Label Ready`: تمام رنگ‌های اصلی و ثانویه از طریق CSS Custom Properties (`--brand-primary`, `--brand-primary-hover`, `--brand-primary-soft`, `--brand-secondary`) تزریق می‌شوند تا تغییر در `ADM-18` کل سامانه را یکپارچه به‌روزرسانی کند.

## ۲. سیستم فاصله‌گذاری (Spacing Scale — مبنای 4px)
| Token | مقدار | کاربرد |
|---|---|---|
| `space-1` | `4px` | فاصله آیکون و متن درون Badge |
| `space-2` | `8px` | فاصله داخلی دکمه‌های کوچک و فیلدهای فشرده |
| `space-3` | `12px` | فاصله بین لیبل و فیلد، فاصله آیتم‌های لیست |
| `space-4` | `16px` | Padding داخلی کارت موبایل، Gap بین ستون‌ها |
| `space-5` | `20px` | Padding داخلی کارت دسکتاپ |
| `space-6` | `24px` | فاصله بین بخش‌های صفحه و Padding Modal |
| `space-8` | `32px` | فاصله‌های عمودی کلان صفحه |

## ۳. سیستم شبکه (Grid) و چیدمان (Layouts)
- **`layouts/app.blade.php` (AppShell):**
  - Sidebar ثابت در سمت **راست** (عرض `264px` باز، `76px` جمع‌شده در دسکتاپ؛ Drawer کشویی از راست در موبایل/تبلت `< 1024px`).
  - Header چسبان بالا (ارتفاع `64px`): دکمه منو، Breadcrumb، جست‌وجوی سریع (در ادمین)، آیکون زنگ اعلان‌ها با شمارنده، منوی پروفایل کاربر.
  - ناحیه محتوای اصلی: `max-w-[1440px] mx-auto px-4 md:px-6 py-6`.
  - Grid استاندارد ۱۲ ستونه (`grid-cols-12 gap-4 md:gap-6`).
- **`layouts/guest.blade.php` (صفحه ورود):** دو‌ستونه در دسکتاپ (ستون راست: فرم ورود + لوگو و نام برند؛ ستون چپ: تصویر صفحه ورود White Label با پوشش خوانا و پیام خوشامد کلینیک)؛ تک‌ستونه متمرکز در موبایل.
- **`layouts/installer.blade.php`:** تک‌ستونه متمرکز (`max-w-3xl`) با نوار پیشرفت ۸ مرحله‌ای (Stepper) در بالا.
- **`layouts/print.blade.php`:** بدون Sidebar و Header؛ بهینه برای کاغذ A4 عمودی/افقی با سربرگ White Label.

## ۴. شعاع گوشه (Border Radius) و سایه‌ها (Shadows)
- دکمه و Input: `rounded-lg` (`8px`)
- کارت و جدول و Alert: `rounded-xl` (`12px`)
- Modal و Drawer: `rounded-2xl` (`16px`)
- Badge و Avatar: `rounded-full`
- سایه‌ها: `shadow-xs` (`0 1px 2px rgba(15,23,42,.04)`) برای کارت؛ `shadow-md` برای Dropdown/Popover؛ `shadow-xl` برای Modal/Drawer.

## ۵. آیکون‌ها (Icons)
- مجموعه **Lucide Icons** (ISC، خطی `stroke-width="1.75"`) به‌صورت کامپوننت Blade `<x-icon name="..." />` (بدون CDN).
- آیکون‌های جهت‌دار (`arrow-right`, `chevron-left`, `log-out`) دارای کلاس `rtl:rotate-180` باشند.
- اندازه‌های استاندارد: `16px` (دکمه/Badge)، `18px` (Input)، `20px` (منو/Sidebar)، `24px` (KPI/هدر)، `40px` (Empty State).

## ۶. پوشش ۱۱ وضعیت رابط کاربری (بخش ۱۴.۳)
تمام کامپوننت‌ها و صفحات در صورت کاربرد باید این ۱۱ وضعیت را پشتیبانی کنند:
`Default`, `Loading`, `Skeleton Loading`, `Empty State`, `Success`, `Error`, `Disabled`, `Validation Error`, `Permission Denied (403)`, `Connection Error`, `No Search Results`.
