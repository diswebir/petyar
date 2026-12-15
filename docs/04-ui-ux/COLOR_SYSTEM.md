# COLOR SYSTEM — سیستم رنگ

نسخه: 1.0 (PLAN) — تاریخ: 2026-12-15

## 1. رنگ‌های پایه و معنایی

| توکن | مقدار پیش‌فرض | کاربرد |
|---|---|---|
| `--color-primary` | `#0F766E` (Teal 700) | اقدام اصلی، لینک، Focus، برند پیش‌فرض (قابل تغییر White Label) |
| `--color-primary-hover` | `#0D5F59` | Hover/Active |
| `--color-primary-soft` | `#CCFBF1` | پس‌زمینه ملایم نشان/بج |
| `--color-secondary` | `#1E3A8A` (Blue 900) | برند ثانویه (قابل تغییر) |
| `--color-secondary-soft` | `#DBEAFE` | پس‌زمینه ملایم |
| `--color-success` | `#15803D` | موفقیت، Visited، Completed |
| `--color-success-soft` | `#DCFCE7` | پس‌زمینه |
| `--color-warning` | `#B45309` | هشدار، Pending، Expiring soon |
| `--color-warning-soft` | `#FEF3C7` | پس‌زمینه |
| `--color-danger` | `#B91C1C` | خطا، لغو، Rejected، NoShow |
| `--color-danger-soft` | `#FEE2E2` | پس‌زمینه |
| `--color-info` | `#0369A1` | اطلاعات، Confirmed |
| `--color-info-soft` | `#E0F2FE` | پس‌زمینه |
| `--color-neutral-0` | `#FFFFFF` | سطح کارت/پنل |
| `--color-neutral-50` | `#F8FAFC` | پس‌زمینه صفحه |
| `--color-neutral-100` | `#F1F5F9` | ردیف جدول/Zebra |
| `--color-neutral-200` | `#E2E8F0` | Border |
| `--color-neutral-400` | `#94A3B8` | متن غیرفعال/Placeholder |
| `--color-neutral-600` | `#475569` | متن فرعی |
| `--color-neutral-800` | `#1E293B` | متن اصلی |
| `--color-focus` | `#2563EB` | حلقه فوکوس کیبورد |
| `--color-overlay` | `rgba(15,23,42,.45)` | پس‌زمینه Modal/Drawer |

## 2. رنگ‌های وضعیت (نقش‌محور)

| وضعیت | رنگ متن/آیکون | پس‌زمینه Badge | Border |
|---|---|---|---|
| Pending | `--color-warning` | `--color-warning-soft` | `#FCD34D` |
| Confirmed | `--color-info` | `--color-info-soft` | `#7DD3FC` |
| InProgress | `#6D28D9` | `#EDE9FE` | `#C4B5FD` |
| Completed / Visited | `--color-success` | `--color-success-soft` | `#86EFAC` |
| Cancelled / Expired | `--color-neutral-600` | `--color-neutral-100` | `--color-neutral-200` |
| Rejected | `--color-danger` | `--color-danger-soft` | `#FCA5A5` |
| NoShow | `#C2410C` | `#FFEDD5` | `#FDBA74` |
| Unvisited | `#475569` | `#E2E8F0` | `#CBD5E1` |
| Expiring soon (بیمه/واکسن) | `--color-warning` | `--color-warning-soft` | — |
| Expired (بیمه/واکسن) | `--color-danger` | `--color-danger-soft` | — |

> هر وضعیت هم‌زمان با **آیکون + برچسب متنی** همراه است؛ رنگ به‌تنهایی هرگز پیام‌رسان نیست.

## 3. پالت خام (Tailwind)

پالت پایه Tailwind استفاده می‌شود: Slate (خنثی)، Teal (برند اصلی)، Blue (ثانویه/اطلاعات)، Green (موفقیت)، Amber/Orange (هشدار)، Red (خطا)، Violet (InProgress). رنگ‌های خام در کد مستقیم استفاده نمی‌شوند؛ همیشه از توکن‌های معنایی.

## 4. White Label و رنگ‌های برند

- مدیر می‌تواند `--color-primary` و `--color-secondary` را با مقدار HEX معتبر تغییر دهد (FR-009).
- اعتبارسنجی: الگوی `^#[0-9A-Fa-f]{6}$`.
- رنگ‌های مشتق (hover/soft) به‌صورت خودکار با mix با سفید/سیاه در CSS محاسبه می‌شوند یا مقادیر پیش‌فرض استفاده می‌شود.
- رنگ‌های معنایی (موفقیت/خطا/هشدار) توسط White Label تغییر نمی‌کنند تا معنای وضعیت حفظ شود.
- لوگو و Favicon از `uploaded_files` با ماسک/اعتبارسنجی نوع.

## 5. کنتراست و حالت تاریک

- کنتراست هر ترکیب متن/پس‌زمینه بررسی می‌شود (AA).
- حالت تاریک در MVP پیاده‌سازی نمی‌شود (خارج از دامنه)؛ طراحی توکن‌محور امکان افزودن بعدی را حفظ می‌کند.
