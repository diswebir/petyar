# P15 — Phase Dependencies

## فازهای پیش‌نیاز

- [P11](../P11-booking/PHASE_OVERVIEW.md) — موتور رزرواسیون
- [P12](../P12-medical-records/PHASE_OVERVIEW.md) — پرونده پزشکی
- [P13](../P13-doctor-panel/PHASE_OVERVIEW.md) — پنل پزشک
- [P14](../P14-customer-panel/PHASE_OVERVIEW.md) — پنل مشتری

## وابستگی‌های تسکی درون فاز و بین فازها

| Task | Depends On |
|---|---|
| P15-T001 | P12-T002 |
| P15-T002 | P15-T001 |
| P15-T003 | P15-T002 |
| P15-T004 | P15-T003, P11-T008 |

## قواعد ترتیب اجرا

- هیچ تسکی پیش از COMPLETED شدن وابستگی‌هایش شروع نمی‌شود.
- اگر وابستگی مسدود (BLOCKED) است، تسک وابسته نیز BLOCKED می‌شود و علت ثبت می‌گردد.
- شروع فاز بعدی فقط با تکمیل Exit Criteria این فاز و ثبت `PHASE_COMPLETION_REPORT.md` مجاز است.
