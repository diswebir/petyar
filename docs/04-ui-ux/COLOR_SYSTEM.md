# Color System — سیستم رنگ

## 1. رنگ‌های پایه (Semantic Tokens)

| توکن | مقدار پیش‌فرض | کاربرد |
|---|---|---|
| `--color-primary` | `#0E7490` (Teal 700) | دکمه اصلی، لینک، عناصر فعال |
| `--color-primary-600` | `#0891B2` | hover/روشن‌تر |
| `--color-secondary` | `#F59E0B` (Amber 500) | تأکید ثانویه، نمودار |
| `--color-success` | `#16A34A` | موفقیت، Completed |
| `--color-warning` | `#D97706` | هشدار، Pending/Expiring |
| `--color-danger` | `#DC2626` | خطا، Cancelled/Rejected |
| `--color-info` | `#2563EB` | اطلاع، In Progress |
| `--color-muted` | `#6B7280` | متن ثانویه |
| `--color-bg` | `#F8FAFC` | پس‌زمینه صفحه |
| `--color-surface` | `#FFFFFF` | کارت/مودال |
| `--color-border` | `#E2E8F0` | حاشیه‌ها |

## 2. رنگ وضعیت نوبت (شامل آیکون و برچسب)

| وضعیت | رنگ | آیکون | برچسب فارسی |
|---|---|---|---|
| pending | `warning` | ساعت | در انتظار تأیید |
| confirmed | `info` | تیک | تأییدشده |
| in_progress | `primary` | پلی | در حال ویزیت |
| completed | `success` | تیک دوبل | انجام‌شده |
| cancelled | `danger` | ضربدر | لغوشده |
| rejected | `danger` (تیره‌تر) | ممنوع | ردشده |
| no_show | `muted` | کاربر غایب | عدم حضور |
| expired | `muted` | ساعت منقضی | منقضی‌شده |

> قاعده: هر وضعیت علاوه بر رنگ، آیکون و متن دارد (NFR-12، FR-019).

## 3. رنگ وضعیت حیوان

| وضعیت | رنگ | آیکون | متن |
|---|---|---|---|
| unvisited | `warning` (نرم) | پنجه خالی | «هنوز ویزیت نشده» |
| visited | `success` | پنجه پر/تیک | «ویزیت‌شده» |

## 4. رنگ‌های Chart
پالت ۶ رنگی هماهنگ: primary, secondary, info, success, warning, danger (شفافیت‌های ملایم برای fill).

## 5. شخصی‌سازی (White Label)
- `--color-primary` و `--color-secondary` از تنظیمات `appearance.primary_color` / `appearance.secondary_color` خوانده و به‌صورت CSS Variable تزریق می‌شوند.
- رنگ‌های معنایی (success/danger) قابل تغییر نیستند تا معنای وضعیت حفظ شود؛ فقط shade هماهنگ اعمال می‌شود.

## 6. کنتراست و دسترس‌پذیری
- متن روی رنگ‌های اصلی با کنتراست ≥ 4.5:1.
- هرگز متن سفید روی secondary (Amber) بدون بررسی کنتراست استفاده نشود؛ متن تیره روی زرد.
- وضعیت focus با حلقه `--color-primary` مشخص.
