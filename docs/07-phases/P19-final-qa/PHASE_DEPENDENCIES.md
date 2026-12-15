# P19 — Phase Dependencies

## فازهای پیش‌نیاز

- [P13](../P13-doctor-panel/PHASE_OVERVIEW.md) — پنل پزشک
- [P14](../P14-customer-panel/PHASE_OVERVIEW.md) — پنل مشتری
- [P15](../P15-admin-dashboard/PHASE_OVERVIEW.md) — داشبورد مدیریت
- [P16](../P16-monitoring/PHASE_OVERVIEW.md) — مانیتورینگ و ممیزی
- [P17](../P17-reporting/PHASE_OVERVIEW.md) — موتور گزارش‌گیری
- [P18](../P18-backup/PHASE_OVERVIEW.md) — پشتیبان‌گیری و یکپارچه‌سازی

## وابستگی‌های تسکی درون فاز و بین فازها

| Task | Depends On |
|---|---|
| P19-T001 | P15-T004, P18-T004, P17-T003 |
| P19-T002 | P19-T001 |
| P19-T003 | P19-T002 |
| P19-T004 | P19-T003 |
| P19-T005 | P19-T004 |

## قواعد ترتیب اجرا

- هیچ تسکی پیش از COMPLETED شدن وابستگی‌هایش شروع نمی‌شود.
- اگر وابستگی مسدود (BLOCKED) است، تسک وابسته نیز BLOCKED می‌شود و علت ثبت می‌گردد.
- شروع فاز بعدی فقط با تکمیل Exit Criteria این فاز و ثبت `PHASE_COMPLETION_REPORT.md` مجاز است.
