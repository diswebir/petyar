# P14 — Phase Dependencies

## فازهای پیش‌نیاز

- [P11](../P11-booking/PHASE_OVERVIEW.md) — موتور رزرواسیون
- [P12](../P12-medical-records/PHASE_OVERVIEW.md) — پرونده پزشکی

## وابستگی‌های تسکی درون فاز و بین فازها

| Task | Depends On |
|---|---|
| P14-T001 | P11-T004, P08-T003, P12-T002 |
| P14-T002 | P14-T001, P08-T006 |
| P14-T003 | P14-T002, P08-T005 |
| P14-T004 | P14-T002, P10-T006, P11-T005 |
| P14-T005 | P14-T004 |
| P14-T006 | P14-T004, P12-T002 |

## قواعد ترتیب اجرا

- هیچ تسکی پیش از COMPLETED شدن وابستگی‌هایش شروع نمی‌شود.
- اگر وابستگی مسدود (BLOCKED) است، تسک وابسته نیز BLOCKED می‌شود و علت ثبت می‌گردد.
- شروع فاز بعدی فقط با تکمیل Exit Criteria این فاز و ثبت `PHASE_COMPLETION_REPORT.md` مجاز است.
