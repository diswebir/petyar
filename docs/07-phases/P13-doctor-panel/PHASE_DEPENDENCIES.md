# P13 — Phase Dependencies

## فازهای پیش‌نیاز

- [P11](../P11-booking/PHASE_OVERVIEW.md) — موتور رزرواسیون
- [P12](../P12-medical-records/PHASE_OVERVIEW.md) — پرونده پزشکی

## وابستگی‌های تسکی درون فاز و بین فازها

| Task | Depends On |
|---|---|
| P13-T001 | P12-T002, P11-T008 |
| P13-T002 | P13-T001 |
| P13-T003 | P13-T002, P12-T003 |
| P13-T004 | P13-T003 |
| P13-T005 | P13-T003 |

## قواعد ترتیب اجرا

- هیچ تسکی پیش از COMPLETED شدن وابستگی‌هایش شروع نمی‌شود.
- اگر وابستگی مسدود (BLOCKED) است، تسک وابسته نیز BLOCKED می‌شود و علت ثبت می‌گردد.
- شروع فاز بعدی فقط با تکمیل Exit Criteria این فاز و ثبت `PHASE_COMPLETION_REPORT.md` مجاز است.
