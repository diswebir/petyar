# P17 — Phase Dependencies

## فازهای پیش‌نیاز

- [P12](../P12-medical-records/PHASE_OVERVIEW.md) — پرونده پزشکی
- [P15](../P15-admin-dashboard/PHASE_OVERVIEW.md) — داشبورد مدیریت
- [P16](../P16-monitoring/PHASE_OVERVIEW.md) — مانیتورینگ و ممیزی

## وابستگی‌های تسکی درون فاز و بین فازها

| Task | Depends On |
|---|---|
| P17-T001 | P15-T002, P16-T002 |
| P17-T002 | P17-T001 |
| P17-T003 | P17-T002 |

## قواعد ترتیب اجرا

- هیچ تسکی پیش از COMPLETED شدن وابستگی‌هایش شروع نمی‌شود.
- اگر وابستگی مسدود (BLOCKED) است، تسک وابسته نیز BLOCKED می‌شود و علت ثبت می‌گردد.
- شروع فاز بعدی فقط با تکمیل Exit Criteria این فاز و ثبت `PHASE_COMPLETION_REPORT.md` مجاز است.
