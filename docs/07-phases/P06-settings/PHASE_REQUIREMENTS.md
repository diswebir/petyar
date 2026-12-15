# Phase Requirements — P06: Core Settings & White Label (+ Activity Log Base)

## نیازمندی‌های تحت پوشش (خلاصه)
- `FR-008`
- `FR-009`
- `FR-005`

## نگاشت تسک → نیازمندی
| Task ID | عنوان | نیازمندی‌ها |
|---|---|---|
| `P06-T001` | جدول settings و ثبت‌نام (Registry) همه تنظیمات | FR-008 |
| `P06-T002` | SettingsRepository: Cache، اعتبارسنجی و رمزنگاری Secret | FR-008 |
| `P06-T003` | صفحه تنظیمات گروه‌بندی‌شده (Admin) | FR-008 |
| `P06-T004` | Helper/Facade تنظیمات و رویداد SettingsUpdated | FR-008 |
| `P06-T005` | تنظیمات White Label (نام برند، لوگو، فاوآیکون، تصویر ورود، رنگ‌ها، فوتر) | FR-009 |
| `P06-T006` | آپلود و اعتبارسنجی دارایی‌های برند (لوگو/فاوآیکون/تصویر ورود) | FR-009، NFR-08 |
| `P06-T007` | اعمال White Label در همه پنل‌ها و گزارش چاپی + تست‌های WL | FR-009 |
| `P06-T008` | زیرساخت Activity Log: جدول و ActivityLogger | FR-005 |
| `P06-T009` | Audit Hooks پایه و اتصال ActivityLogger به رویدادهای Auth/تغییرات | FR-005 |
