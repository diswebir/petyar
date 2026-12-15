# Phase Requirements — P05: Authentication & Authorization

## نیازمندی‌های تحت پوشش (خلاصه)
- `NFR-04`
- `NFR-05`
- `NFR-06`
- `NFR-07`
- `NFR-09`
- `FR-001`

## نگاشت تسک → نیازمندی
| Task ID | عنوان | نیازمندی‌ها |
|---|---|---|
| `P05-T001` | Migration و مدل‌های هویت (users, roles, permissions, role_permissions, sessions, login_attempts) | NFR-04، NFR-05 |
| `P05-T002` | صفحه و فرایند ورود (نام‌کاربری یا موبایل + رمز) با محدودیت تلاش | NFR-04، NFR-06 |
| `P05-T003` | خروج، هدایت بر اساس نقش و مدیریت نشست | NFR-04 |
| `P05-T004` | Middleware نقش و کاربر فعال (EnsureRole, EnsureUserActive) | NFR-04، NFR-05 |
| `P05-T005` | پیاده‌سازی RBAC: ثبت مجوزها، Middleware `can:` و Gateها | NFR-05 |
| `P05-T006` | امنیت حساب: تغییر رمز، must_change_password و قفل حساب | NFR-04 |
| `P05-T007` | Scope مالکیت داده و Policyهای پایه | NFR-05 |
| `P05-T008` | مدیریت کاربران و نقش‌ها (Admin) و تست‌های احراز/مجوز | NFR-05 |
