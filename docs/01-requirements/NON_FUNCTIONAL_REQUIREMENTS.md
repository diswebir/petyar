# نیازمندی‌های غیرعملکردی

| شناسه | الزام |
|---|---|
| NFR-SEC | احراز هویت خصوصی؛ RBAC+ownership سمت سرور؛ deny-by-default؛ session/password امن؛ throttle ورود؛ دفاع متناسب CSRF/XSS/SQLi؛ HTTPS؛ error بدون secrets. |
| NFR-PRIV | حداقل‌سازی داده؛ medical/files/exports محدود؛ logs redacted؛ retention/archive؛ backup encryption با کلید جدا. |
| NFR-DEPLOY | no SSH/Docker/root/Redis/worker دائمی/Composer-NPM روی host؛ prebuilt runtime/assets؛ safe installer؛ private storage؛ exact cPanel evidence. |
| NFR-DATA | InnoDB transactions/FK/constraints؛ migrations قابل تکرار؛ attribution؛ backup/restore. |
| NFR-TIME | UTC instant + timezone کلینیک؛ DATE برای birthday؛ Jalali conversion در مرز UI؛ boundary tests. |
| NFR-UX | فارسی، RTL، responsive؛ keyboard/focus/labels/contrast؛ وضعیت‌ها با متن/icon و نه فقط رنگ؛ loading/empty/error/denied. |
| NFR-PERF | pagination، query bounded/indexed؛ performance target پس از دانستن منابع host/data. |
| NFR-MAINT | modular monolith، مسئولیت مجزا، validation/error مرکزی، تست و docs. |
| NFR-OBS | correlation/error context غیرحساس؛ audit/activity/backup وضعیت قابل مشاهده. |
| NFR-REL | integration failure جدا؛ retry idempotent؛ ارسال backup نباید نسخه محلی را از بین ببرد؛ restore drill. |
| NFR-TEST | unit/integration/feature/permission/concurrency/calendar/UI/installation/restore حسب ریسک؛ evidence واقعی. |
| NFR-I18N | متن فارسی، locale-aware presentation؛ داده machine-readable مستقل از locale. |

عددی برای concurrency، latency، RPO/RTO، availability و retention تعیین نشده تا workload و host معلوم شوند.
