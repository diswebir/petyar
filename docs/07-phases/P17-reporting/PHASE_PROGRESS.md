# پیشرفت فاز `P17` — موتور گزارش‌گیری و خروجی‌ها (Reporting Engine)

**شناسه فاز:** `P17` | **وضعیت فاز:** `NOT_STARTED`  
**آخرین به‌روزرسانی:** `2026-12-15` (`1405/09/24`)

## ۱. خلاصه عددی واقعی

- **Total Tasks:** `10`
- **Completed Tasks:** `0`
- **In Review Tasks:** `0`
- **In Progress Tasks:** `0`
- **Not Started Tasks:** `10`
- **Failed Tasks:** `0`
- **Blocked Tasks:** `0`
- **Progress Percentage (فقط `COMPLETED / TOTAL`):** `0.0%`
- **Total Tests:** `30` (`Passed: 0`, `Failed: 0`, `Not Run: 30`, `Blocked: 0`)

> **فرمول محاسبه:** `(Completed Tasks / Total Tasks) * 100 = (0 / 10) * 100 = 0.0%`. 

## ۲. جدول وضعیت تسک‌ها

| تسک | عنوان | اولویت | وضعیت تسک | تست‌های PASSED | نتیجه DoD |
|---|---|---|---|---|---|
| `P17-T001` | پیاده‌سازی معماری پایه موتور گزارش‌گیری (`ReportRegistry`, `ReportContract`) | `HIGH` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P17-T002` | پیاده‌سازی گزارش‌های `RPT-01` تا `RPT-07` (مشتریان، حیوانات، مراجعات، روزانه/هفتگی/ماهانه/سالانه) | `HIGH` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P17-T003` | پیاده‌سازی گزارش‌های `RPT-08` تا `RPT-12` (پزشکان، عملکرد، رزروها، لغوها، عدم حضور) | `HIGH` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P17-T004` | پیاده‌سازی گزارش‌های `RPT-13` تا `RPT-17` (بیماری‌ها، نوع حیوان، بیمه، فعالیت، بکاپ) | `HIGH` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P17-T005` | پیاده‌سازی خروجی CSV سازگار با فارسی (UTF-8 BOM + ضد Formula Injection) | `HIGH` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P17-T006` | پیاده‌سازی خروجی Excel (XLSX) جریانی با `OpenSpout` | `MEDIUM` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P17-T007` | پیاده‌سازی خروجی PDF فارسی/RTL با `mPDF`، `Vazirmatn` و سربرگ White Label | `HIGH` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P17-T008` | پیاده‌سازی نسخه مناسب چاپ (`layouts/print`) | `MEDIUM` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P17-T009` | پیاده‌سازی صفحه مرکز گزارش‌گیری (`ADM-16`) | `HIGH` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P17-T010` | پیاده‌سازی دستور Cron یادآور بیمه‌های نزدیک به انقضا | `MEDIUM` | `NOT_STARTED` | `0 / 3` | `PENDING` |
